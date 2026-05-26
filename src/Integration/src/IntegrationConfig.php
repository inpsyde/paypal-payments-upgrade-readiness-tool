<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration;

class IntegrationConfig
{
    public static function outdatedPcpBefore(): string
    {
        // TODO: confirm the minimum acceptable PCP version with the team.
        return '2.9.0';
    }

    public static function pcpPluginFile(): string
    {
        return 'woocommerce-paypal-payments/woocommerce-paypal-payments.php';
    }
}
