<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\Legacy;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectedIntegration;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\IntegrationDetectorInterface;

class PayPalProDetector implements IntegrationDetectorInterface
{
    private bool $active;

    public function __construct(bool $active)
    {
        $this->active = $active;
    }

    public static function create(): self
    {
        return new self(class_exists('WC_Paypal_Pro'));
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function integrationKey(): string
    {
        return DetectedIntegration::PAYPAL_PRO;
    }
}
