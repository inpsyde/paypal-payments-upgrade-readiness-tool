<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration;

class DetectionResult
{
    /** @var list<string> */
    private array $activeIntegrations;

    /**
     * @param list<string> $activeIntegrations
     */
    public function __construct(array $activeIntegrations)
    {
        $this->activeIntegrations = $activeIntegrations;
    }

    /**
     * @return list<string>
     */
    public function activeIntegrations(): array
    {
        return $this->activeIntegrations;
    }

    public function has(string $integration): bool
    {
        return in_array($integration, $this->activeIntegrations, true);
    }

    public function hasLegacyPlugin(): bool
    {
        return $this->has(DetectedIntegration::WPS)
            || $this->has(DetectedIntegration::PPEC)
            || $this->has(DetectedIntegration::PAYPAL_PRO);
    }
}
