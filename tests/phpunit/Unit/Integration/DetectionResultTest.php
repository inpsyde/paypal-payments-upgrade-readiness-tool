<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\Unit\Integration;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectedIntegration;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectionResult;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\AbstractTestCase;

class DetectionResultTest extends AbstractTestCase
{
    /**
     * GIVEN a detection result constructed with a list of integration keys
     * WHEN has() is called with a key present in the list
     * THEN it returns true
     */
    public function testHasReturnsTrueForPresentIntegration(): void
    {
        $result = new DetectionResult([DetectedIntegration::WPS]);

        $this->assertTrue($result->has(DetectedIntegration::WPS));
    }

    /**
     * GIVEN a detection result constructed with a list of integration keys
     * WHEN has() is called with a key absent from the list
     * THEN it returns false
     */
    public function testHasReturnsFalseForAbsentIntegration(): void
    {
        $result = new DetectionResult([DetectedIntegration::WPS]);

        $this->assertFalse($result->has(DetectedIntegration::PPEC));
    }

    /**
     * GIVEN a detection result constructed with a specific list of integration keys
     * WHEN activeIntegrations() is called
     * THEN it returns the exact same list that was passed to the constructor
     *
     * @dataProvider integrationListProvider
     * @param list<string> $integrations
     */
    public function testActiveIntegrationsReturnsConstructorList(array $integrations): void
    {
        $result = new DetectionResult($integrations);

        $this->assertSame($integrations, $result->activeIntegrations());
    }

    /**
     * @return array<string, array{array<int, string>}>
     */
    public function integrationListProvider(): array
    {
        return [
            'empty list' => [[]],
            'single integration' => [[DetectedIntegration::WPS]],
            'multiple integrations' => [[DetectedIntegration::WPS, DetectedIntegration::PPEC]],
            'all legacy integrations' => [[
                DetectedIntegration::WPS,
                DetectedIntegration::PPEC,
                DetectedIntegration::PAYPAL_PRO,
            ],],
            'outdated PCP only' => [[DetectedIntegration::OUTDATED_PCP]],
        ];
    }

    /**
     * GIVEN a detection result that contains a legacy plugin integration
     * WHEN hasLegacyPlugin() is called
     * THEN it returns true for each individual legacy plugin key
     *
     * @dataProvider legacyPluginPresentProvider
     */
    public function testHasLegacyPluginReturnsTrueWhenLegacyIntegrationPresent(string $integration): void
    {
        $result = new DetectionResult([$integration]);

        $this->assertTrue($result->hasLegacyPlugin());
    }

    /**
     * @return array<string, array{string}>
     */
    public function legacyPluginPresentProvider(): array
    {
        return [
            'WPS is present' => [DetectedIntegration::WPS],
            'PPEC is present' => [DetectedIntegration::PPEC],
            'PayPal Pro is present' => [DetectedIntegration::PAYPAL_PRO],
        ];
    }

    /**
     * GIVEN a detection result that contains only OUTDATED_PCP with no legacy plugins
     * WHEN hasLegacyPlugin() is called
     * THEN it returns false because outdated PCP is not a legacy plugin
     */
    public function testHasLegacyPluginReturnsFalseWhenOnlyOutdatedPcpPresent(): void
    {
        $result = new DetectionResult([DetectedIntegration::OUTDATED_PCP]);

        $this->assertFalse($result->hasLegacyPlugin());
    }

    /**
     * GIVEN a detection result constructed with an empty list
     * WHEN hasLegacyPlugin() is called
     * THEN it returns false because no integrations are active
     */
    public function testHasLegacyPluginReturnsFalseForEmptyList(): void
    {
        $result = new DetectionResult([]);

        $this->assertFalse($result->hasLegacyPlugin());
    }
}
