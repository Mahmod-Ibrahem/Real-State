<?php

namespace Modules\Compound\Database\Seeders;

use Database\Seeders\Support\DemoImages;
use Illuminate\Database\Seeder;
use Modules\Compound\Models\Developer;

class DeveloperSeeder extends Seeder
{
    private const DEVELOPERS = [
        ['en' => 'Nile Crest Developments', 'ar' => 'نايل كرست للتطوير'],
        ['en' => 'Sahara Gate Properties', 'ar' => 'بوابة الصحراء العقارية'],
        ['en' => 'Delta Stone Group', 'ar' => 'مجموعة دلتا ستون'],
        ['en' => 'Lotus Ridge Developers', 'ar' => 'لوتس ريدج للتطوير'],
        ['en' => 'Red Sea Horizon', 'ar' => 'أفق البحر الأحمر'],
    ];

    public function run(): void
    {
        $log = fn (string $level, string $message) => $this->command?->{$level}($message);
        $logos = DemoImages::pool('modern building', count(self::DEVELOPERS), 'square', $log);

        foreach (self::DEVELOPERS as $index => $name) {
            $developer = new Developer(['name' => $name]);
            $developer->logo = $logos[$index] ?? DemoImages::placeholder();
            $developer->save();
        }
    }
}
