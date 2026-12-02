<?php

namespace Modules\Compound\Database\Seeders;

use Database\Seeders\Support\DemoImages;
use Illuminate\Database\Seeder;
use Modules\Compound\Models\Developer;

class DeveloperSeeder extends Seeder
{
    private const DEVELOPERS = [
        [
            'name' => ['en' => 'Nile Crest Developments', 'ar' => 'نايل كرست للتطوير'],
            'description' => [
                'en' => "Nile Crest has built gated communities in East and West Cairo since 2004.\nThey are known for wide green spaces and delivering phases on schedule.",
                'ar' => "تبني نايل كرست مجتمعات سكنية مغلقة في شرق وغرب القاهرة منذ عام 2004.\nتشتهر بمساحاتها الخضراء الواسعة وتسليم المراحل في مواعيدها.",
            ],
        ],
        [
            'name' => ['en' => 'Sahara Gate Properties', 'ar' => 'بوابة الصحراء العقارية'],
            'description' => [
                'en' => 'Sahara Gate focuses on family compounds in Sheikh Zayed and 6th of October, with clubhouses, schools and retail inside every project.',
                'ar' => 'تركز بوابة الصحراء على الكمبوندات العائلية في الشيخ زايد و6 أكتوبر، مع نادٍ ومدارس ومحلات داخل كل مشروع.',
            ],
        ],
        [
            'name' => ['en' => 'Delta Stone Group', 'ar' => 'مجموعة دلتا ستون'],
            'description' => [
                'en' => 'Delta Stone Group develops mid-rise residential compounds with long, interest-free payment plans.',
                'ar' => 'تطوّر مجموعة دلتا ستون كمبوندات سكنية متوسطة الارتفاع بأنظمة سداد طويلة بدون فوائد.',
            ],
        ],
        [
            'name' => ['en' => 'Lotus Ridge Developers', 'ar' => 'لوتس ريدج للتطوير'],
            'description' => [
                'en' => 'Lotus Ridge delivers fully finished apartments and townhouses in New Cairo, ready to move into on handover.',
                'ar' => 'تسلّم لوتس ريدج شققًا وتاون هاوس كاملة التشطيب في القاهرة الجديدة، جاهزة للسكن عند الاستلام.',
            ],
        ],
        [
            'name' => ['en' => 'Red Sea Horizon', 'ar' => 'أفق البحر الأحمر'],
            'description' => [
                'en' => 'Red Sea Horizon builds coastal and city resorts, from Alexandria to the Red Sea.',
                'ar' => 'تبني أفق البحر الأحمر منتجعات ساحلية وحضرية من الإسكندرية حتى البحر الأحمر.',
            ],
        ],
    ];

    public function run(): void
    {
        $log = fn (string $level, string $message) => $this->command?->{$level}($message);
        $logos = DemoImages::pool('modern building', count(self::DEVELOPERS), 'square', $log);

        foreach (self::DEVELOPERS as $index => $attributes) {
            $developer = new Developer($attributes);
            $developer->logo = $logos[$index] ?? DemoImages::placeholder();
            $developer->save();
        }
    }
}
