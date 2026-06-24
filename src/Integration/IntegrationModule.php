<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration;

use Inpsyde\Modularity\Module\ModuleClassNameIdTrait;
use Inpsyde\Modularity\Module\ServiceModule;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Collision\CollisionDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\Legacy\PayPalProDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\Legacy\PpecDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\Legacy\WpsDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\Pcp\CurrentPcpDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\Pcp\OnboardedPcpDetector;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration\Detector\Pcp\PcpDetector;

class IntegrationModule implements ServiceModule
{
    use ModuleClassNameIdTrait;

    public function services(): array
    {
        return [
            LegacyIntegrationDetector::class => static function (): LegacyIntegrationDetector {
                return new LegacyIntegrationDetector([
                    WpsDetector::create(),
                    PpecDetector::create(),
                    PayPalProDetector::create(),
                    PcpDetector::create(),
                    CurrentPcpDetector::create(),
                    OnboardedPcpDetector::create(),
                ]);
            },

            ScenarioResolver::class => static fn (): ScenarioResolver => new ScenarioResolver(),

            CollisionDetector::class => static fn (): CollisionDetector => CollisionDetector::create(),
        ];
    }
}
