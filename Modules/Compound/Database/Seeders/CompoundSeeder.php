<?php

namespace Modules\Compound\Database\Seeders;

use Database\Seeders\Support\DemoImages;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Modules\Compound\Models\Compound;
use Modules\Compound\Models\Developer;
use Modules\Location\Models\Area;
use Modules\Property\Models\Feature;

class CompoundSeeder extends Seeder
{
    private const MIN_GALLERY_IMAGES = 4;
    private const MAX_GALLERY_IMAGES = 6;
    private const AMENITY_TYPES = ['Outdoor', 'Building', 'Security'];

    /** Compound name → the area (English name) it sits in. */
    private const COMPOUNDS = [
        ['en' => 'Palm Crescent', 'ar' => 'بالم كريسنت', 'area' => 'New Cairo'],
        ['en' => 'Cedar Park', 'ar' => 'سيدار بارك', 'area' => 'New Cairo'],
        ['en' => 'Olive Hills', 'ar' => 'أوليف هيلز', 'area' => 'New Cairo'],
        ['en' => 'Jasmine Gardens', 'ar' => 'حدائق الياسمين', 'area' => 'Sheikh Zayed'],
        ['en' => 'Sycamore Square', 'ar' => 'ميدان الجميز', 'area' => 'Sheikh Zayed'],
        ['en' => 'Amber Terraces', 'ar' => 'تراسات العنبر', 'area' => '6th of October'],
        ['en' => 'Desert Rose', 'ar' => 'وردة الصحراء', 'area' => '6th of October'],
        ['en' => 'Coral Walk', 'ar' => 'كورال ووك', 'area' => 'Smouha'],
    ];

    private const DESCRIPTION = [
        'en' => '<p>A gated community with landscaped gardens, walking paths and shared pools.</p>'
            . '<p>Apartments, townhouses and villas around a central park, with retail and a clubhouse a short walk away.</p>',
        'ar' => '<p>مجمع سكني مسوّر به حدائق ومسارات للمشي وحمامات سباحة مشتركة.</p>'
            . '<p>شقق وتاون هاوس وفيلات حول حديقة مركزية، مع محلات ونادٍ اجتماعي على مسافة قريبة.</p>',
    ];

    public function run(): void
    {
        $log = fn (string $level, string $message) => $this->command?->{$level}($message);
        $covers = DemoImages::pool('gated community aerial', count(self::COMPOUNDS), 'landscape', $log);
        $gallery = DemoImages::pool('resort swimming pool', 20, 'landscape', $log);
        $developerIds = Developer::pluck('id');
        $amenityIds = Feature::whereHas('featureType', fn ($types) => $types->whereIn('name->en', self::AMENITY_TYPES))->pluck('id');

        foreach (self::COMPOUNDS as $index => $data) {
            $area = Area::firstWhere('name->en', $data['area']);
            if (! $area || $developerIds->isEmpty()) {
                continue;
            }

            $compound = new Compound([
                'name' => Arr::only($data, ['en', 'ar']),
                'description' => self::DESCRIPTION,
                'developer_id' => $developerIds[$index % $developerIds->count()],
                'area_id' => $area->id,
            ]);
            $compound->image = $covers[$index] ?? DemoImages::placeholder();
            $compound->save();

            $this->addGallery($compound, $gallery);
            if ($amenityIds->isNotEmpty()) {
                $compound->features()->attach($amenityIds->random(min($amenityIds->count(), random_int(4, 7))));
            }
        }
    }

    private function addGallery(Compound $compound, array $gallery): void
    {
        $pool = Arr::shuffle($gallery ?: [DemoImages::placeholder()]);
        $count = random_int(self::MIN_GALLERY_IMAGES, self::MAX_GALLERY_IMAGES);

        $compound->images()->createMany(
            array_map(fn (int $i) => ['image' => $pool[$i % count($pool)]], range(0, $count - 1))
        );
    }
}
