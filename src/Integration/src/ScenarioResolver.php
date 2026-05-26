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

        if ($result->has(DetectedIntegration::ONBOARDED_PCP)) {
            return Scenario::ONBOARDED;
        }

        if ($result->has(DetectedIntegration::CURRENT_PCP)) {
            return Scenario::NEEDS_ONBOARDING;
        }

        return Scenario::INSTALL;
    }
}
