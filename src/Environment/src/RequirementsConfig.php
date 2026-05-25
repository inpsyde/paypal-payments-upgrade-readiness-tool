<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Environment;

class RequirementsConfig
{
    /**
     * @return array{php: string, wp: string, woocommerce: string}
     */
    public static function minimums(): array
    {
        return [
            'php' => '7.4',
            'wp' => '6.5',
            'woocommerce' => '8.8',
        ];
    }
}
