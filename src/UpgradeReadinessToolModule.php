<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool;

use Inpsyde\Modularity\Module\ModuleClassNameIdTrait;
use Inpsyde\Modularity\Module\ServiceModule;

class UpgradeReadinessToolModule implements ServiceModule
{
    use ModuleClassNameIdTrait;

    public function services(): array
    {
        return [];
    }
}
