<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\Unit\Integration\Detector;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\DetectedIntegration;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\Pcp\OnboardedPcpDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\AbstractTestCase;

class OnboardedPcpDetectorTest extends AbstractTestCase
{
    /**
     * GIVEN the onboarded PCP detector is constructed with an active flag
     * WHEN isActive() is called
     * THEN the returned value matches the flag passed to the constructor
     *
     * @dataProvider activeStateProvider
     */
    public function testIsActiveReflectsConstructorFlag(bool $active): void
    {
        $detector = new OnboardedPcpDetector($active);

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
     * GIVEN an onboarded PCP detector instance
     * WHEN integrationKey() is called
     * THEN it returns the ONBOARDED_PCP constant from DetectedIntegration
     */
    public function testIntegrationKeyReturnsOnboardedPcpConstant(): void
    {
        $detector = new OnboardedPcpDetector(true);

        $this->assertSame(DetectedIntegration::ONBOARDED_PCP, $detector->integrationKey());
    }
}
