<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\Unit\Integration;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectedIntegration;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectionResult;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Scenario;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\ScenarioResolver;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\AbstractTestCase;

class ScenarioResolverTest extends AbstractTestCase
{
    /**
     * GIVEN a detection result containing OUTDATED_PCP
     * WHEN the scenario is resolved
     * THEN Scenario UPDATE is returned because an outdated PCP installation requires upgrade
     *
     * @dataProvider scenarioUpdateProvider
     * @param list<string> $integrations
     */
    public function testResolveReturnsScenarioUpdateWhenOutdatedPcpPresent(array $integrations): void
    {
        $result = new DetectionResult($integrations);

        $scenario = (new ScenarioResolver())->resolve($result);

        $this->assertSame(Scenario::UPDATE, $scenario);
    }

    /**
     * @return array<string, array{array<int, string>}>
     */
    public function scenarioUpdateProvider(): array
    {
        return [
            'outdated PCP only' => [[DetectedIntegration::OUTDATED_PCP]],
            'WPS and outdated PCP together' => [[
                DetectedIntegration::WPS,
                DetectedIntegration::OUTDATED_PCP,
            ],],
            'outdated PCP takes priority over current PCP' => [[
                DetectedIntegration::OUTDATED_PCP,
                DetectedIntegration::CURRENT_PCP,
            ],],
            'outdated PCP takes priority over onboarded PCP' => [[
                DetectedIntegration::OUTDATED_PCP,
                DetectedIntegration::ONBOARDED_PCP,
            ],],
        ];
    }

    /**
     * GIVEN a detection result that does not contain OUTDATED_PCP
     * WHEN the scenario is resolved
     * THEN Scenario INSTALL is returned as the default path
     *
     * @dataProvider scenarioInstallProvider
     * @param list<string> $integrations
     */
    public function testResolveReturnsScenarioInstallWhenOutdatedPcpAbsent(array $integrations): void
    {
        $result = new DetectionResult($integrations);

        $scenario = (new ScenarioResolver())->resolve($result);

        $this->assertSame(Scenario::INSTALL, $scenario);
    }

    /**
     * @return array<string, array{array<int, string>}>
     */
    public function scenarioInstallProvider(): array
    {
        return [
            'empty result' => [[]],
            'WPS only' => [[DetectedIntegration::WPS]],
            'WPS and PPEC simultaneously' => [[
                DetectedIntegration::WPS,
                DetectedIntegration::PPEC,
            ],],
        ];
    }

    /**
     * GIVEN a detection result containing ONBOARDED_PCP but not OUTDATED_PCP
     * WHEN the scenario is resolved
     * THEN Scenario ONBOARDED is returned because the merchant is already onboarded to PCP
     *
     * @dataProvider scenarioOnboardedProvider
     * @param list<string> $integrations
     */
    public function testResolveReturnsScenarioOnboardedWhenOnboardedPcpPresent(array $integrations): void
    {
        $result = new DetectionResult($integrations);

        $scenario = (new ScenarioResolver())->resolve($result);

        $this->assertSame(Scenario::ONBOARDED, $scenario);
    }

    /**
     * @return array<string, array{array<int, string>}>
     */
    public function scenarioOnboardedProvider(): array
    {
        return [
            'onboarded PCP only' => [[DetectedIntegration::ONBOARDED_PCP]],
            'onboarded PCP alongside current PCP' => [[
                DetectedIntegration::ONBOARDED_PCP,
                DetectedIntegration::CURRENT_PCP,
            ],],
        ];
    }

    /**
     * GIVEN a detection result containing CURRENT_PCP but not OUTDATED_PCP
     * WHEN the scenario is resolved
     * THEN Scenario NEEDS_ONBOARDING is returned because the merchant already has a current PCP
     *
     * @dataProvider scenarioNeedsOnboardingProvider
     * @param list<string> $integrations
     */
    public function testResolveReturnsScenarioNeedsOnboardingWhenCurrentPcpPresent(array $integrations): void
    {
        $result = new DetectionResult($integrations);

        $scenario = (new ScenarioResolver())->resolve($result);

        $this->assertSame(Scenario::NEEDS_ONBOARDING, $scenario);
    }

    /**
     * @return array<string, array{array<int, string>}>
     */
    public function scenarioNeedsOnboardingProvider(): array
    {
        return [
            'current PCP only' => [[DetectedIntegration::CURRENT_PCP]],
            'current PCP alongside legacy WPS' => [[
                DetectedIntegration::WPS,
                DetectedIntegration::CURRENT_PCP,
            ],],
        ];
    }
}
