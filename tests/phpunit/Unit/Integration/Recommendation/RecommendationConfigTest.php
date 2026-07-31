<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\Unit\Integration\Recommendation;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Recommendation\RecommendationConfig;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\AbstractTestCase;

class RecommendationConfigTest extends AbstractTestCase
{
    /**
     * GIVEN the recommendation configuration
     * WHEN entries() is called
     * THEN it returns exactly the WooCommerce Subscriptions class signal
     */
    public function testEntriesReturnsExactlyTheWooCommerceSubscriptionsSignal(): void
    {
        $entries = RecommendationConfig::entries();

        $this->assertSame(
            [
                [
                    'name' => 'WooCommerce Subscriptions',
                    'signal_type' => 'class',
                    'signal' => 'WC_Subscriptions',
                ],
            ],
            $entries
        );
    }
}
