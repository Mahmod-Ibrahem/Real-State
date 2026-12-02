<?php

namespace Modules\Compound\Services;

use App\Traits\ImagesUtility;
use Illuminate\Http\UploadedFile;
use Modules\Compound\Models\Compound;
use Modules\Compound\Models\CompoundImage;

final class CompoundGalleryService
{
    use ImagesUtility;

    private const IMAGE_TYPE = 'compound';

    /** @param list<UploadedFile> $images */
    public function add(Compound $compound, array $images): void
    {
        foreach ($images as $image) {
            $compound->images()->create(['image' => $this->storeImage($image, self::IMAGE_TYPE)]);
        }
    }

    /** @param list<int> $imageIds */
    public function remove(Compound $compound, array $imageIds): void
    {
        $compound->images()->whereIn('id', $imageIds)->get()->each($this->deleteImage(...));
    }

    public function clear(Compound $compound): void
    {
        $compound->images()->get()->each($this->deleteImage(...));
    }

    private function deleteImage(CompoundImage $image): void
    {
        $image->delete();
        $this->deleteStoredImage($image->image, self::IMAGE_TYPE);
    }
}
