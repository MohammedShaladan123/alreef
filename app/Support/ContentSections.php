<?php

namespace App\Support;

class ContentSections
{
    public const ALL = [
        'services' => ['name' => 'الخدمات', 'image' => false, 'description' => true],
        'equipment' => ['name' => 'المعدات الطبية', 'image' => true, 'description' => true],
        'features' => ['name' => 'لماذا نحن', 'image' => false, 'description' => true],
        'certifications' => ['name' => 'الاعتمادات', 'image' => false, 'description' => true],
        'partners' => ['name' => 'الشركاء', 'image' => true, 'description' => false],
        'gallery' => ['name' => 'معرض الصور', 'image' => true, 'description' => false],
    ];

    public static function get(string $key): array
    {
        abort_unless(isset(self::ALL[$key]), 404);
        return self::ALL[$key];
    }
}
