<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\Unit\Integration\Detector;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectedIntegration;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\Pcp\CurrentPcpDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\AbstractTestCase;

class CurrentPcpDetectorTest extends AbstractTestCase
{
    /**
     * GIVEN the current PCP detector is constructed with an active flag
     * WHEN isActive() is called
     * THEN the returned value matches the flag passed to the constructor
     *
     * @dataProvider activeStateProvider
     */
    public function testIsActiveReflectsConstructorFlag(bool $active): void
    {
        $detector = new CurrentPcpDetector($active);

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
     * GIVEN a current PCP detector instance
     * WHEN integrationKey() is called
     * THEN it returns the CURRENT_PCP constant from DetectedIntegration
     */
    public function testIntegrationKeyReturnsCurrentPcpConstant(): void
    {
        $detector = new CurrentPcpDetector(true);

        $this->assertSame(DetectedIntegration::CURRENT_PCP, $detector->integrationKey());
    }
}
