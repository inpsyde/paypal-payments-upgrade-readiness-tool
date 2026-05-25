<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\Unit\Integration;

use Mockery;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectedIntegration;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\IntegrationDetectorInterface;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\LegacyIntegrationDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\AbstractTestCase;

class LegacyIntegrationDetectorTest extends AbstractTestCase
{
    /**
     * GIVEN a detector with no individual detectors registered
     * WHEN detect() is called
     * THEN the result contains an empty list of active integrations
     */
    public function testDetectReturnsEmptyResultWhenNoDetectorsRegistered(): void
    {
        $detector = new LegacyIntegrationDetector([]);

        $result = $detector->detect();

        $this->assertSame([], $result->activeIntegrations());
    }

    /**
     * GIVEN a detector with multiple registered detectors that are all inactive
     * WHEN detect() is called
     * THEN the result contains an empty list of active integrations
     */
    public function testDetectReturnsEmptyResultWhenAllDetectorsInactive(): void
    {
        $wps = Mockery::mock(IntegrationDetectorInterface::class);
        $wps->allows('isActive')->andReturn(false);

        $ppec = Mockery::mock(IntegrationDetectorInterface::class);
        $ppec->allows('isActive')->andReturn(false);

        $detector = new LegacyIntegrationDetector([$wps, $ppec]);

        $result = $detector->detect();

        $this->assertSame([], $result->activeIntegrations());
    }

    /**
     * GIVEN a detector with one active detector among several
     * WHEN detect() is called
     * THEN the result contains only that detector's integration key
     */
    public function testDetectReturnsOnlyActiveDetectorKey(): void
    {
        $inactive = Mockery::mock(IntegrationDetectorInterface::class);
        $inactive->allows('isActive')->andReturn(false);

        $active = Mockery::mock(IntegrationDetectorInterface::class);
        $active->allows('isActive')->andReturn(true);
        $active->allows('integrationKey')->andReturn(DetectedIntegration::WPS);

        $detector = new LegacyIntegrationDetector([$inactive, $active]);

        $result = $detector->detect();

        $this->assertSame([DetectedIntegration::WPS], $result->activeIntegrations());
    }

    /**
     * GIVEN a detector with multiple active detectors simultaneously
     * WHEN detect() is called
     * THEN the result contains all of their integration keys
     */
    public function testDetectReturnsAllKeysWhenMultipleDetectorsActiveSimultaneously(): void
    {
        $wps = Mockery::mock(IntegrationDetectorInterface::class);
        $wps->allows('isActive')->andReturn(true);
        $wps->allows('integrationKey')->andReturn(DetectedIntegration::WPS);

        $ppec = Mockery::mock(IntegrationDetectorInterface::class);
        $ppec->allows('isActive')->andReturn(true);
        $ppec->allows('integrationKey')->andReturn(DetectedIntegration::PPEC);

        $pcp = Mockery::mock(IntegrationDetectorInterface::class);
        $pcp->allows('isActive')->andReturn(true);
        $pcp->allows('integrationKey')->andReturn(DetectedIntegration::OUTDATED_PCP);

        $detector = new LegacyIntegrationDetector([$wps, $ppec, $pcp]);

        $result = $detector->detect();

        $this->assertSame(
            [DetectedIntegration::WPS, DetectedIntegration::PPEC, DetectedIntegration::OUTDATED_PCP],
            $result->activeIntegrations()
        );
    }

    /**
     * GIVEN a detector with a mix of active and inactive detectors
     * WHEN detect() is called
     * THEN the result contains only the active detectors' keys, in registration order
     */
    public function testDetectIncludesOnlyActiveKeysFromMixedSet(): void
    {
        $wps = Mockery::mock(IntegrationDetectorInterface::class);
        $wps->allows('isActive')->andReturn(true);
        $wps->allows('integrationKey')->andReturn(DetectedIntegration::WPS);

        $ppec = Mockery::mock(IntegrationDetectorInterface::class);
        $ppec->allows('isActive')->andReturn(false);

        $pro = Mockery::mock(IntegrationDetectorInterface::class);
        $pro->allows('isActive')->andReturn(true);
        $pro->allows('integrationKey')->andReturn(DetectedIntegration::PAYPAL_PRO);

        $detector = new LegacyIntegrationDetector([$wps, $ppec, $pro]);

        $result = $detector->detect();

        $this->assertSame(
            [DetectedIntegration::WPS, DetectedIntegration::PAYPAL_PRO],
            $result->activeIntegrations()
        );
    }
}
