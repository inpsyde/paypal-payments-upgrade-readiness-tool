<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\Unit\Integration\Collision;

use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Collision\CollisionConfig;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\AbstractTestCase;

class CollisionConfigTest extends AbstractTestCase
{
    /**
     * GIVEN the collision configuration
     * WHEN entries() is called
     * THEN no entry signals WC_Subscriptions, since that check moved to RecommendationConfig
     */
    public function testEntriesNoLongerContainsWcSubscriptionsSignal(): void
    {
        $entries = CollisionConfig::entries();

        $signals = array_column($entries, 'signal');

        $this->assertNotContains('WC_Subscriptions', $signals);
    }
}
