<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\Unit\Integration;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectedIntegration;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\Pcp\PcpDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\AbstractTestCase;

class PcpDetectorTest extends AbstractTestCase
{
    /**
     * GIVEN the PCP detector is constructed with an active flag
     * WHEN isActive() is called
     * THEN the returned value matches the flag passed to the constructor
     *
     * @dataProvider activeStateProvider
     */
    public function testIsActiveReflectsConstructorFlag(bool $active): void
    {
        $detector = new PcpDetector($active);

        $this->assertSame($active, $detector->isActive());
    }

    /**
     * @return array<string, array{bool}>
     */
    public function activeStateProvider(): array
    {
        return [
            'constructed as active' => [true],
            'constructed as inactive' => [false],
        ];
    }

    /**
     * GIVEN a PCP detector instance
     * WHEN integrationKey() is called
     * THEN it returns the OUTDATED_PCP constant from DetectedIntegration
     */
    public function testIntegrationKeyReturnsOutdatedPcpConstant(): void
    {
        $detector = new PcpDetector(true);

        $this->assertSame(DetectedIntegration::OUTDATED_PCP, $detector->integrationKey());
    }
}
