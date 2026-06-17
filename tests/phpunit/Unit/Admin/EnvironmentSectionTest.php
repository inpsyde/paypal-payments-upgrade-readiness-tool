<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\Unit\Admin;

use Mockery;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Section\EnvironmentSection;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Support\SupportFormRenderer;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Environment\CompatibilityChecker;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Environment\CompatibilityResult;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\AbstractTestCase;

class EnvironmentSectionTest extends AbstractTestCase
{
    /**
     * GIVEN the checker returns no compatibility results
     * WHEN hasBlockers() is called
     * THEN it returns false because there is nothing that can block the upgrade
     */
    public function testHasBlockersReturnsFalseWhenResultsAreEmpty(): void
    {
        $checker = Mockery::mock(CompatibilityChecker::class);
        $checker->allows('check')->andReturn([]);

        $supportForm = Mockery::mock(SupportFormRenderer::class);
        $section = new EnvironmentSection($checker, $supportForm);

        $this->assertFalse($section->hasBlockers());
    }

    /**
     * GIVEN the checker returns results where every check passes
     * WHEN hasBlockers() is called
     * THEN it returns false because no requirement blocks the upgrade
     *
     * @dataProvider allPassingResultsProvider
     *
     * @param list<CompatibilityResult> $results
     */
    public function testHasBlockersReturnsFalseWhenAllResultsPass(array $results): void
    {
        $checker = Mockery::mock(CompatibilityChecker::class);
        $checker->allows('check')->andReturn($results);

        $supportForm = Mockery::mock(SupportFormRenderer::class);
        $section = new EnvironmentSection($checker, $supportForm);

        $this->assertFalse($section->hasBlockers());
    }

    /**
     * @return array<string, array{list<CompatibilityResult>}>
     */
    public function allPassingResultsProvider(): array
    {
        return [
            'single passing result' => [
                [new CompatibilityResult('PHP', '8.1', '7.4', true)],
            ],
            'multiple passing results' => [
                [
                    new CompatibilityResult('PHP', '8.1', '7.4', true),
                    new CompatibilityResult('WordPress', '6.5', '5.9', true),
                    new CompatibilityResult('WooCommerce', '9.0', '7.0', true),
                ],
            ],
        ];
    }

    /**
     * GIVEN the checker returns a single result that fails
     * WHEN hasBlockers() is called
     * THEN it returns true because that failure blocks the upgrade
     */
    public function testHasBlockersReturnsTrueWhenOneResultFails(): void
    {
        $checker = Mockery::mock(CompatibilityChecker::class);
        $checker->allows('check')->andReturn([
            new CompatibilityResult('PHP', '7.2', '7.4', false),
        ]);

        $supportForm = Mockery::mock(SupportFormRenderer::class);
        $section = new EnvironmentSection($checker, $supportForm);

        $this->assertTrue($section->hasBlockers());
    }

    /**
     * GIVEN the checker returns a mixed set of results where at least one fails
     * WHEN hasBlockers() is called
     * THEN it returns true because any single failure is enough to block the upgrade
     *
     * @dataProvider mixedResultsProvider
     *
     * @param list<CompatibilityResult> $results
     */
    public function testHasBlockersReturnsTrueWhenSomeResultsFail(array $results): void
    {
        $checker = Mockery::mock(CompatibilityChecker::class);
        $checker->allows('check')->andReturn($results);

        $supportForm = Mockery::mock(SupportFormRenderer::class);
        $section = new EnvironmentSection($checker, $supportForm);

        $this->assertTrue($section->hasBlockers());
    }

    /**
     * @return array<string, array{list<CompatibilityResult>}>
     */
    public function mixedResultsProvider(): array
    {
        return [
            'first fails, rest pass' => [
                [
                    new CompatibilityResult('PHP', '7.2', '7.4', false),
                    new CompatibilityResult('WordPress', '6.5', '5.9', true),
                    new CompatibilityResult('WooCommerce', '9.0', '7.0', true),
                ],
            ],
            'last fails, rest pass' => [
                [
                    new CompatibilityResult('PHP', '8.1', '7.4', true),
                    new CompatibilityResult('WordPress', '6.5', '5.9', true),
                    new CompatibilityResult('WooCommerce', '5.0', '7.0', false),
                ],
            ],
            'middle fails, rest pass' => [
                [
                    new CompatibilityResult('PHP', '8.1', '7.4', true),
                    new CompatibilityResult('WordPress', '4.8', '5.9', false),
                    new CompatibilityResult('WooCommerce', '9.0', '7.0', true),
                ],
            ],
            'multiple fail simultaneously' => [
                [
                    new CompatibilityResult('PHP', '7.2', '7.4', false),
                    new CompatibilityResult('WordPress', '4.8', '5.9', false),
                    new CompatibilityResult('WooCommerce', '9.0', '7.0', true),
                ],
            ],
        ];
    }
}
