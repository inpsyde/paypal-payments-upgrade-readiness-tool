<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Recommendation;

final class RecommendationConfig
{
    /**
     * @return list<array{name: string, signal_type: string, signal: string}>
     */
    public static function entries(): array
    {
        return [
            [
                'name' => 'WooCommerce Subscriptions',
                'signal_type' => 'class',
                'signal' => 'WC_Subscriptions',
            ],
        ];
    }
}
