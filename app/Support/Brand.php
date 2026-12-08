<?php

namespace App\Support;

class Brand
{
    private const BRANDS = [
        'tepuktangan' => ['logo' => 'tepuktangan_white.png', 'alt' => 'Tepuk Tangan', 'whatsapp' => '628115808000'],
        'photobooth' => ['logo' => 'logo_photobooth.png', 'alt' => 'Lifetime', 'whatsapp' => '6282226677018'],
        'livestreaming' => ['logo' => 'logo_livestream.png', 'alt' => 'Liveplus', 'whatsapp' => '628132948854'],
        'lumenara' => ['logo' => 'lumenaara_white.png', 'alt' => 'Lumenara', 'whatsapp' => '628115808000'],
    ];

    private static function current(): array
    {
        $category = explode('.', request()->route()?->getName() ?? '')[0];

        return self::BRANDS[$category] ?? self::BRANDS['tepuktangan'];
    }

    public static function whatsappNumber(): string
    {
        return self::current()['whatsapp'];
    }

    public static function whatsappUrl(): string
    {
        return 'https://wa.me/'.self::whatsappNumber();
    }

    public static function logo(): array
    {
        return self::current();
    }
}
