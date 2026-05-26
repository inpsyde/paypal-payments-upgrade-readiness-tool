<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\Legacy;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectedIntegration;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\IntegrationDetectorInterface;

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
