<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\Unit\Environment;

use Mockery;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Environment\CompatibilityChecker;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Environment\EnvironmentReader;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\AbstractTestCase;

class CompatibilityCheckerTest extends AbstractTestCase
{
    /**
     * GIVEN all installed versions meet the minimum requirements
     * WHEN the compatibility check runs
     * THEN exactly 3 results are returned in PHP, WordPress, WooCommerce order
     * AND every result reports the component name and minimum version correctly
     */
    public function testCheckAlwaysReturnsThreeResultsInOrder(): void
    {
        $reader = Mockery::mock(EnvironmentReader::class);
        $reader->allows('read')->andReturn([
            'php' => '8.1',
            'wp' => '6.6',
            'woocommerce' => '9.7',
        ]);

        $results = (new CompatibilityChecker($reader))->check();

        $this->assertCount(3, $results);
        $this->assertSame('PHP', $results[0]->component());
        $this->assertSame('WordPress', $results[1]->component());
        $this->assertSame('WooCommerce', $results[2]->component());
    }

    /**
     * GIVEN a controlled environment with specific version numbers
     * WHEN the compatibility check runs
     * THEN each result carries the detected version and the minimum required version
     *
     * @dataProvider versionMetadataProvider
     */
    public function testCheckResultsCarryDetectedAndRequiredVersions(
        string $php,
        string $wp,
        string $woocommerce
    ): void {

        $reader = Mockery::mock(EnvironmentReader::class);
        $reader->allows('read')->andReturn([
            'php' => $php,
            'wp' => $wp,
            'woocommerce' => $woocommerce,
        ]);

        $results = (new CompatibilityChecker($reader))->check();

        $this->assertSame($php, $results[0]->detected());
        $this->assertSame('7.4', $results[0]->required());

        $this->assertSame($wp, $results[1]->detected());
        $this->assertSame('6.5', $results[1]->required());

        $this->assertSame($woocommerce, $results[2]->detected());
        $this->assertSame('9.6', $results[2]->required());
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public function versionMetadataProvider(): array
    {
        return [
            'all above minimum' => ['8.1', '6.6', '9.7'],
            'all at minimum' => ['7.4', '6.5', '9.6'],
            'all below minimum' => ['7.3', '6.4', '8.7'],
        ];
    }

    /**
     * GIVEN all installed versions are above their respective minimums
     * WHEN the compatibility check runs
     * THEN all three results pass
     *
     * @dataProvider passingVersionSetsProvider
     */
    public function testCheckAllPassWhenAllVersionsAboveMinimum(
        string $php,
        string $wp,
        string $woocommerce
    ): void {

        $reader = Mockery::mock(EnvironmentReader::class);
        $reader->allows('read')->andReturn([
            'php' => $php,
            'wp' => $wp,
            'woocommerce' => $woocommerce,
        ]);

        $results = (new CompatibilityChecker($reader))->check();

        $this->assertTrue($results[0]->passes(), 'PHP should pass');
        $this->assertTrue($results[1]->passes(), 'WordPress should pass');
        $this->assertTrue($results[2]->passes(), 'WooCommerce should pass');
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public function passingVersionSetsProvider(): array
    {
        return [
            'all well above minimum' => ['8.1', '6.6', '9.7'],
            'all exactly at minimum' => ['7.4', '6.5', '9.6'],
            'patch version above minimum' => ['7.4.1', '6.5.1', '9.6.1'],
        ];
    }

    /**
     * GIVEN each component's version falls below its individual minimum
     * WHEN the compatibility check runs
     * THEN only that component fails while the others pass
     *
     * @dataProvider singleFailureProvider
     */
    public function testCheckOnlyFailingComponentFailsWhenOneVersionIsBelowMinimum(
        string $php,
        string $wp,
        string $woocommerce,
        bool $phpPasses,
        bool $wpPasses,
        bool $wcPasses
    ): void {

        $reader = Mockery::mock(EnvironmentReader::class);
        $reader->allows('read')->andReturn([
            'php' => $php,
            'wp' => $wp,
            'woocommerce' => $woocommerce,
        ]);

        $results = (new CompatibilityChecker($reader))->check();

        $this->assertSame($phpPasses, $results[0]->passes(), 'PHP passes assertion');
        $this->assertSame($wpPasses, $results[1]->passes(), 'WordPress passes assertion');
        $this->assertSame($wcPasses, $results[2]->passes(), 'WooCommerce passes assertion');
    }

    /**
     * @return array<string, array{string, string, string, bool, bool, bool}>
     */
    public function singleFailureProvider(): array
    {
        return [
            'PHP below minimum, others pass' => ['7.3', '6.6', '9.7', false, true, true],
            'WordPress below minimum, others pass' => ['8.1', '6.4', '9.7', true, false, true],
            'WooCommerce below minimum, others pass' => ['8.1', '6.6', '8.7', true, true, false],
        ];
    }

    /**
     * GIVEN all installed versions are below their respective minimums
     * WHEN the compatibility check runs
     * THEN all three results fail
     */
    public function testCheckAllFailWhenAllVersionsBelowMinimum(): void
    {
        $reader = Mockery::mock(EnvironmentReader::class);
        $reader->allows('read')->andReturn([
            'php' => '7.3',
            'wp' => '6.4',
            'woocommerce' => '8.7',
        ]);

        $results = (new CompatibilityChecker($reader))->check();

        $this->assertFalse($results[0]->passes(), 'PHP should fail');
        $this->assertFalse($results[1]->passes(), 'WordPress should fail');
        $this->assertFalse($results[2]->passes(), 'WooCommerce should fail');
    }
}
