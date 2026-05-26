<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration;

final class DetectedIntegration
{
    public const WPS = 'wps';
    public const PPEC = 'ppec';
    public const PAYPAL_PRO = 'paypal_pro';
    public const OUTDATED_PCP = 'outdated_pcp';
    public const CURRENT_PCP = 'current_pcp';
    public const ONBOARDED_PCP = 'onboarded_pcp';

    public static function name(string $key): string
    {
        $names = [
            self::WPS => 'WooCommerce PayPal Standard',
            self::PPEC => 'PayPal Express Checkout (PPEC)',
            self::PAYPAL_PRO => 'WooCommerce PayPal Pro',
            self::OUTDATED_PCP => 'WooCommerce PayPal Payments (outdated)',
            self::CURRENT_PCP => 'WooCommerce PayPal Payments',
            self::ONBOARDED_PCP => 'WooCommerce PayPal Payments',
        ];

        return $names[$key] ?? $key;
    }
}
