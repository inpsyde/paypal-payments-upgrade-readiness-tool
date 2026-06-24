<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Collision;

final class CollisionConfig
{
    /**
     * @return list<array{name: string, signal_type: string, signal: string}>
     */
    public static function entries(): array
    {
        return [
            ['name' => 'CheckoutWC', 'signal_type' => 'defined', 'signal' => 'CFW_NAME'],
            [
                'name' => 'Direct Checkout for WooCommerce',
                'signal_type' => 'defined',
                'signal' => 'QLWCDC_PLUGIN_NAME',
            ],
            [
                'name' => 'Multi-Step Checkout for WooCommerce',
                'signal_type' => 'class',
                'signal' => 'WPMultiStepCheckout',
            ],
            [
                'name' => 'Fluid Checkout for WooCommerce',
                'signal_type' => 'class',
                'signal' => 'FluidCheckout',
            ],
            [
                'name' => 'MultiStep Checkout for WooCommerce',
                'signal_type' => 'class',
                'signal' => 'THWMSCF_Multistep_Checkout',
            ],
            [
                'name' => 'WooCommerce Subscriptions',
                'signal_type' => 'class',
                'signal' => 'WC_Subscriptions',
            ],
            ['name' => 'CartFlows', 'signal_type' => 'class', 'signal' => 'Cartflows_Loader'],
            [
                'name' => 'FunnelKit Funnel Builder',
                'signal_type' => 'class',
                'signal' => 'WFFN_Core',
            ],
            [
                'name' => 'WooCommerce One Page Checkout',
                'signal_type' => 'class',
                'signal' => 'PP_One_Page_Checkout',
            ],
            [
                'name' => 'All Products for Woo Subscriptions',
                'signal_type' => 'class',
                'signal' => 'WCS_ATT',
            ],
        ];
    }
}
