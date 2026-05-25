<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Environment;

class EnvironmentReader
{
    /**
     * @return array{php: string, wp: string, woocommerce: string}
     */
    public function read(): array
    {
        return [
            'php' => PHP_VERSION,
            'wp' => (string) get_bloginfo('version'),
            'woocommerce' => WC()->version,
        ];
    }
}
