<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectedIntegration;

class WpsDetector implements IntegrationDetectorInterface
{
    private bool $active;

    public function __construct(bool $active)
    {
        $this->active = $active;
    }

    public static function create(): self
    {
        $settings = (array) get_option('woocommerce_paypal_settings', []);
        return new self(($settings['enabled'] ?? 'no') === 'yes');
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function integrationKey(): string
    {
        return DetectedIntegration::WPS;
    }
}
