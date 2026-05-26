<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration;

class ScenarioResolver
{
    public function resolve(DetectionResult $result): string
    {
        if ($result->has(DetectedIntegration::OUTDATED_PCP)) {
            return Scenario::UPDATE;
        }

        return Scenario::INSTALL;
    }
}
