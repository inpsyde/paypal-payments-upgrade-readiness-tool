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

}
