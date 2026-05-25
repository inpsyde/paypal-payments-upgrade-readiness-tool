<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Environment;

use Inpsyde\Modularity\Module\ModuleClassNameIdTrait;
use Inpsyde\Modularity\Module\ServiceModule;
use Psr\Container\ContainerInterface;

class EnvironmentModule implements ServiceModule
{
    use ModuleClassNameIdTrait;

    public function services(): array
    {
        return [
            EnvironmentReader::class => static fn (): EnvironmentReader => new EnvironmentReader(),

            CompatibilityChecker::class => static function (ContainerInterface $c): CompatibilityChecker {
                $reader = $c->get(EnvironmentReader::class);
                assert($reader instanceof EnvironmentReader);
                return new CompatibilityChecker($reader);
            },
        ];
    }
}
