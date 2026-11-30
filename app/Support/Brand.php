<?php

namespace App\Support;

class Brand
{
    public const TEPUK_TANGAN = 'tepuktangan';

    public const LIFETIME = 'lifetime';

    public const LIVEPLUS = 'liveplus';

    public const LUMENARA = 'lumenara';

    private const WHATSAPP = [
        self::TEPUK_TANGAN => '628115808000',
        self::LIFETIME => '6282226677018',
        self::LIVEPLUS => '628132948854',
        self::LUMENARA => '628115808000',
    ];

    public static function current(): string
    {
        $route = request()->route()?->getName() ?? '';

        return match (true) {
            str_starts_with($route, 'photobooth') => self::LIFETIME,
            str_starts_with($route, 'livestreaming') => self::LIVEPLUS,
            str_starts_with($route, 'lumenara') => self::LUMENARA,
            default => self::TEPUK_TANGAN,
        };
    }

    public static function whatsappNumber(?string $brand = null): string
    {
        return self::WHATSAPP[$brand ?? self::current()] ?? self::WHATSAPP[self::TEPUK_TANGAN];
    }

    public static function whatsappUrl(?string $brand = null): string
    {
        return 'https://wa.me/'.self::whatsappNumber($brand);
    }
}
