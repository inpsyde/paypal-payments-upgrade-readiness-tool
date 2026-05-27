<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool;

use Inpsyde\Modularity\Module\ModuleClassNameIdTrait;
use Inpsyde\Modularity\Module\ServiceModule;
use Inpsyde\Modularity\Package;
use Inpsyde\Modularity\Properties\PluginProperties;
use Psr\Container\ContainerInterface;

class UpgradeReadinessToolModule implements ServiceModule
{
    use ModuleClassNameIdTrait;

    public function services(): array
    {
        return [
            'paypal-ppcp-upgrade.plugin-basename' =>
                static function (ContainerInterface $c): string {
                    $properties = $c->get(Package::PROPERTIES);
                    assert($properties instanceof PluginProperties);
                    return plugin_basename($properties->pluginMainFile());
                },
            'paypal-ppcp-upgrade.plugin-url' =>
                static function (ContainerInterface $c): string {
                    $properties = $c->get(Package::PROPERTIES);
                    assert($properties instanceof PluginProperties);
                    return plugin_dir_url($properties->pluginMainFile());
                },
        ];
    }
}
