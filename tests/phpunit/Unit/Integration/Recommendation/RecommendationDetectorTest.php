<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\Unit\Integration\Recommendation;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Recommendation\RecommendationDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\AbstractTestCase;

if (!defined('RECOMMENDATION_DETECTOR_TEST_ACTIVE_CONSTANT')) {
    define('RECOMMENDATION_DETECTOR_TEST_ACTIVE_CONSTANT', true);
}

class RecommendationDetectorTest extends AbstractTestCase
{
    /**
     * GIVEN a class signal pointing at a class that exists at runtime
     * WHEN detect() is called
     * THEN the entry's name is included in the result
     */
    public function testDetectReturnsNameWhenClassSignalExists(): void
    {
        $detector = new RecommendationDetector([
            ['name' => 'Existing Class Plugin', 'signal_type' => 'class', 'signal' => 'stdClass'],
        ]);

        $this->assertSame(['Existing Class Plugin'], $detector->detect());
    }

    /**
     * GIVEN a class signal pointing at a class that does not exist
     * WHEN detect() is called
     * THEN the entry's name is not included in the result
     */
    public function testDetectOmitsNameWhenClassSignalDoesNotExist(): void
    {
        $detector = new RecommendationDetector([
            [
                'name' => 'Missing Class Plugin',
                'signal_type' => 'class',
                'signal' => 'RecommendationDetectorTest_NonExistentClass',
            ],
        ]);

        $this->assertSame([], $detector->detect());
    }

    /**
     * GIVEN a defined signal pointing at a constant that is defined
     * WHEN detect() is called
     * THEN the entry's name is included in the result
     */
    public function testDetectReturnsNameWhenDefinedSignalIsDefined(): void
    {
        $detector = new RecommendationDetector([
            [
                'name' => 'Defined Constant Plugin',
                'signal_type' => 'defined',
                'signal' => 'RECOMMENDATION_DETECTOR_TEST_ACTIVE_CONSTANT',
            ],
        ]);

        $this->assertSame(['Defined Constant Plugin'], $detector->detect());
    }

    /**
     * GIVEN a defined signal pointing at a constant that is not defined
     * WHEN detect() is called
     * THEN the entry's name is not included in the result
     */
    public function testDetectOmitsNameWhenDefinedSignalIsNotDefined(): void
    {
        $detector = new RecommendationDetector([
            [
                'name' => 'Undefined Constant Plugin',
                'signal_type' => 'defined',
                'signal' => 'RECOMMENDATION_DETECTOR_TEST_UNDEFINED_CONSTANT',
            ],
        ]);

        $this->assertSame([], $detector->detect());
    }

    /**
     * GIVEN multiple entries with a mix of active and inactive signals
     * WHEN detect() is called
     * THEN only the active entries' names are returned, preserving entry order
     */
    public function testDetectReturnsOnlyActiveNamesInRegistrationOrder(): void
    {
        $detector = new RecommendationDetector([
            [
                'name' => 'Inactive Class Plugin',
                'signal_type' => 'class',
                'signal' => 'RecommendationDetectorTest_NonExistentClass',
            ],
            [
                'name' => 'Active Class Plugin',
                'signal_type' => 'class',
                'signal' => 'stdClass',
            ],
            [
                'name' => 'Inactive Constant Plugin',
                'signal_type' => 'defined',
                'signal' => 'RECOMMENDATION_DETECTOR_TEST_UNDEFINED_CONSTANT',
            ],
            [
                'name' => 'Active Constant Plugin',
                'signal_type' => 'defined',
                'signal' => 'RECOMMENDATION_DETECTOR_TEST_ACTIVE_CONSTANT',
            ],
        ]);

        $this->assertSame(
            ['Active Class Plugin', 'Active Constant Plugin'],
            $detector->detect()
        );
    }

    /**
     * GIVEN a detector constructed with no entries
     * WHEN detect() is called
     * THEN an empty list is returned
     */
    public function testDetectReturnsEmptyListWhenNoEntriesConfigured(): void
    {
        $detector = new RecommendationDetector([]);

        $this->assertSame([], $detector->detect());
    }
}
