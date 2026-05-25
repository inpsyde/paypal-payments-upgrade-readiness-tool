<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\IntegrationDetectorInterface;

class LegacyIntegrationDetector
{
    /** @var list<IntegrationDetectorInterface> */
    private array $detectors;

    /**
     * @param list<IntegrationDetectorInterface> $detectors
     */
    public function __construct(array $detectors)
    {
        $this->detectors = $detectors;
    }

    public function detect(): DetectionResult
    {
        $active = [];

        foreach ($this->detectors as $detector) {
            if ($detector->isActive()) {
                $active[] = $detector->integrationKey();
            }
        }

        return new DetectionResult($active);
    }
}
