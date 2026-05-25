<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectedIntegration;

class PpecDetector implements IntegrationDetectorInterface
{
    private bool $active;

    public function __construct(bool $active)
    {
        $this->active = $active;
    }

    public static function create(): self
    {
        return new self(function_exists('wc_gateway_ppec'));
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function integrationKey(): string
    {
        return DetectedIntegration::PPEC;
    }
}
