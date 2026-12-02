<?php

namespace App\Traits;

use App\Models\IpTable;
use App\Models\Review;
use App\Models\Tour;
use Exception;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

trait ImagesUtility
{
    function storeImage($imageRequest, $type): string|array|JsonResource
    {

        $image = $imageRequest;
        /** @var string $directoryPath */
        $directoryPath = $this->generatePath($type); // Images/Category/ || Images/TourLarge/, Images/TourSmall/

        $this->makeDirectory($directoryPath);

        $uniqueName = $this->generateUniqueImageName($image, $type);
        $manager = new ImageManager(new Driver());
        try {
            $img = $manager->read($image);
            $resizedImages = $this->resizeImage($img, $type); // Small and Large Images
            $resizedImages->toWebp()->save(storage_path('app/public/' . $directoryPath . $uniqueName));

            return url('storage/' . $directoryPath . $uniqueName);

        } catch (Exception $e) {
            return response()->json(['message' => 'Error processing image: ' . $e->getMessage()], 500);
        }
    }

    function makeDirectory($directoryPath): void
    {
        if (!$this->isDirectoryExists($directoryPath)) {
            mkdir(storage_path('app/public/' . $directoryPath), 0755, true);
        }
    }

    function isDirectoryExists($directoryPath): bool
    {
        if (file_exists(storage_path('app/public/' . $directoryPath))) {
            return true;
        }
        return false;
    }


    function getRelativePath($path)
    {
        return str_replace(url('storage'), '', $path);
    }

    /** Only files uploaded for $type are deleted; seeded records share demo images. */
    function deleteStoredImage(?string $url, string $type): void
    {
        if ($url !== null && str_starts_with($url, url('storage/' . $this->generatePath($type)))) {
            File::delete(storage_path('app/public' . $this->getRelativePath($url)));
        }
    }

    function generatePath($type): string|array
    {
        return match ($type) {
            'category' => 'Images/Category/',
            'avatar' => 'Images/Avatars/',
            'compound' => 'Images/Compounds/',
            'developer' => 'Images/Developers/',
            'tour', 'tourCover' =>
               'Images/Tour/',
            default => 'Images/Default/',
        };
    }

    function generateUniqueImageName($image, $type): string|array
    {
        $imageOriginalName = $image->getClientOriginalName(); // Get the original name of the image
        $imageExtension = $image->getClientOriginalExtension(); // Get the file extension
        return uniqid() .'.'. $imageExtension;
    }

    function resizeImage($image, $type)
    {
        return match ($type) {
            'property' => $image->resize(1250, 750 , function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            }),
            'avatar' => $image->cover(400, 400),
            'compound' => $image->scaleDown(1600, 1200),
            'developer' => $image->scaleDown(400, 400),
            'propertyType' => $image->resize(800, 550, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            }),
            default => $image
        };
    }
}

