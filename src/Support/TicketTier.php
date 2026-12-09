<?php
declare(strict_types=1);

namespace App\Support;

final class TicketTier
{
    private const TIERS = [
        'regular' => [
            'label' => 'Regular',
            'seating' => 'Standard seating area',
            'price_column' => 'ticket_price',
        ],
        'vip' => [
            'label' => 'VIP',
            'seating' => 'Reserved front section',
            'price_column' => 'vip_price',
        ],
        'vvip' => [
            'label' => 'VVIP',
            'seating' => 'Premium front-row seating',
            'price_column' => 'vvip_price',
        ],
    ];

    public static function all(): array
    {
        return self::TIERS;
    }

    public static function get(string $type): ?array
    {
        return self::TIERS[$type] ?? null;
    }

    public static function label(string $type): string
    {
        return self::get($type)['label'] ?? 'Unknown';
    }

    public static function seating(string $type): string
    {
        return self::get($type)['seating'] ?? 'Unspecified seating';
    }
}
