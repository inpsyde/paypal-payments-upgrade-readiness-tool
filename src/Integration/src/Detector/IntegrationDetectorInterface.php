<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector;

interface IntegrationDetectorInterface
{
    public function isActive(): bool;

    /** Returns a DetectedIntegration constant identifying this integration. */
    public function integrationKey(): string;
}
