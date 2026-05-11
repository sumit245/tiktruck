<?php

namespace App\Support\Ui;

class ComponentSchema
{
    /**
     * @param  array<string, mixed>  $props
     * @param  array<int, array<string, mixed>>  $actions
     * @param  array<string, mixed>  $meta
     * @return array<string, mixed>
     */
    public static function make(
        string $type,
        array $props = [],
        array $actions = [],
        array $meta = [],
        string $version = '1.0.0'
    ): array {
        return [
            'type' => $type,
            'version' => $version,
            'props' => $props,
            'actions' => $actions,
            'meta' => $meta,
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function mobileHomeFeed(): array
    {
        return [
            self::make(
                type: 'banner',
                props: [
                    'id' => 'welcome-offer',
                    'title' => 'Save more on shared truck space',
                    'subtitle' => 'Book by cubic volume and reduce transport cost today.',
                    'imageUrl' => 'https://placehold.co/1200x400',
                    'theme' => 'primary',
                    'priority' => 1,
                ],
                actions: [
                    ['type' => 'navigate', 'payload' => ['screen' => 'searchRoutes']],
                ],
                meta: ['cacheTtlSeconds' => 300]
            ),
            self::make(
                type: 'coupon',
                props: [
                    'id' => 'FIRSTLOAD20',
                    'code' => 'FIRSTLOAD20',
                    'title' => 'First booking discount',
                    'description' => 'Get 20% off up to ₹500 on your first booking.',
                    'expiryIso' => now()->addDays(14)->toIso8601String(),
                    'isClaimed' => false,
                ],
                actions: [
                    ['type' => 'applyCoupon', 'payload' => ['code' => 'FIRSTLOAD20']],
                ],
                meta: ['cacheTtlSeconds' => 120]
            ),
            self::make(
                type: 'skeleton',
                props: [
                    'id' => 'booking-list-loading',
                    'variant' => 'list',
                    'items' => 3,
                ],
                meta: ['cacheTtlSeconds' => 60]
            ),
        ];
    }
}
