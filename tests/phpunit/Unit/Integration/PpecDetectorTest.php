<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\Unit\Integration;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectedIntegration;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\Legacy\PpecDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\AbstractTestCase;

class PpecDetectorTest extends AbstractTestCase
{
    /**
     * GIVEN the PPEC detector is constructed with an active flag
     * WHEN isActive() is called
     * THEN the returned value matches the flag passed to the constructor
     *
     * @dataProvider activeStateProvider
     */
    public function testIsActiveReflectsConstructorFlag(bool $active): void
    {
        $detector = new PpecDetector($active);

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
     * GIVEN a PPEC detector instance
     * WHEN integrationKey() is called
     * THEN it returns the PPEC constant from DetectedIntegration
     */
    public function testIntegrationKeyReturnsPpecConstant(): void
    {
        $detector = new PpecDetector(true);

        $this->assertSame(DetectedIntegration::PPEC, $detector->integrationKey());
    }
}
