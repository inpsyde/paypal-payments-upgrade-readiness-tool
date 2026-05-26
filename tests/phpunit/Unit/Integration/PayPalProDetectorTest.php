<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\Unit\Integration;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectedIntegration;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\Legacy\PayPalProDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\AbstractTestCase;

class PayPalProDetectorTest extends AbstractTestCase
{
    /**
     * GIVEN the PayPal Pro detector is constructed with an active flag
     * WHEN isActive() is called
     * THEN the returned value matches the flag passed to the constructor
     *
     * @dataProvider activeStateProvider
     */
    public function testIsActiveReflectsConstructorFlag(bool $active): void
    {
        $detector = new PayPalProDetector($active);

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
     * GIVEN a PayPal Pro detector instance
     * WHEN integrationKey() is called
     * THEN it returns the PAYPAL_PRO constant from DetectedIntegration
     */
    public function testIntegrationKeyReturnsPayPalProConstant(): void
    {
        $detector = new PayPalProDetector(true);

        $this->assertSame(DetectedIntegration::PAYPAL_PRO, $detector->integrationKey());
    }
}
