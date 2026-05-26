<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\Unit\Integration;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectedIntegration;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\Legacy\WpsDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\AbstractTestCase;

class WpsDetectorTest extends AbstractTestCase
{
    /**
     * GIVEN the WPS detector is constructed with an active flag
     * WHEN isActive() is called
     * THEN the returned value matches the flag passed to the constructor
     *
     * @dataProvider activeStateProvider
     */
    public function testIsActiveReflectsConstructorFlag(bool $active): void
    {
        $detector = new WpsDetector($active);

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
     * GIVEN a WPS detector instance
     * WHEN integrationKey() is called
     * THEN it returns the WPS constant from DetectedIntegration
     */
    public function testIntegrationKeyReturnsWpsConstant(): void
    {
        $detector = new WpsDetector(true);

        $this->assertSame(DetectedIntegration::WPS, $detector->integrationKey());
    }
}
