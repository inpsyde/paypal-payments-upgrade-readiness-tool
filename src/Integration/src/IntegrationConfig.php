<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration;

class IntegrationConfig
{
    public static function outdatedPcpBefore(): string
    {
        return '4.1.0';
    }

    public static function pcpPluginFile(): string
    {
        return 'woocommerce-paypal-payments/woocommerce-paypal-payments.php';
    }
}
