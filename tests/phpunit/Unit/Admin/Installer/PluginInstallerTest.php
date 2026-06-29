<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\Unit\Admin\Installer;

use Brain\Monkey\Functions;
use Mockery;
use Plugin_Upgrader;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Installer\PluginInstaller;
use WooCommerce\PayPalCommerce\UpgradeReadinessTool\Tests\AbstractTestCase;
use WP_Error;

class PluginInstallerTest extends AbstractTestCase
{
    /**
     * GIVEN the upgrader successfully upgrades the plugin
     * AND activate_plugin() reports no error
     * WHEN update() is called
     * THEN it returns true because the plugin is upgraded and active
     */
    public function testUpdateReturnsTrueWhenUpgradeSucceedsAndActivationSucceeds(): void
    {
        $upgrader = Mockery::mock(Plugin_Upgrader::class);
        $upgrader->allows('upgrade')
            ->with(PluginInstaller::PLUGIN_FILE)
            ->andReturn(true);

        Functions\when('is_wp_error')
            ->alias(static fn ($value): bool => $value instanceof WP_Error); // phpcs:ignore Syde.Functions.ArgumentTypeDeclaration.NoArgumentType

        Functions\when('activate_plugin')
            ->justReturn('');

        $installer = new PluginInstaller($upgrader);

        $this->assertTrue($installer->update());
    }

    /**
     * GIVEN the upgrader returns a WP_Error indicating the upgrade failed
     * WHEN update() is called
     * THEN it returns false and activate_plugin() is never invoked
     */
    public function testUpdateReturnsFalseWhenUpgraderReturnsWpError(): void
    {
        $upgrader = Mockery::mock(Plugin_Upgrader::class);
        $upgrader->allows('upgrade')
            ->with(PluginInstaller::PLUGIN_FILE)
            ->andReturn(new WP_Error('upgrade_failed', 'Upgrade failed.'));

        Functions\when('is_wp_error')
            ->alias(static fn ($value): bool => $value instanceof WP_Error); // phpcs:ignore Syde.Functions.ArgumentTypeDeclaration.NoArgumentType

        Functions\expect('activate_plugin')->never();

        $installer = new PluginInstaller($upgrader);

        $this->assertFalse($installer->update());
    }

    /**
     * GIVEN the upgrader successfully upgrades the plugin
     * AND activate_plugin() returns a WP_Error indicating activation failed
     * WHEN update() is called
     * THEN it returns false because the plugin could not be activated after upgrading
     */
    public function testUpdateReturnsFalseWhenActivationReturnsWpError(): void
    {
        $upgrader = Mockery::mock(Plugin_Upgrader::class);
        $upgrader->allows('upgrade')
            ->with(PluginInstaller::PLUGIN_FILE)
            ->andReturn(true);

        Functions\when('is_wp_error')
            ->alias(static fn ($value): bool => $value instanceof WP_Error); // phpcs:ignore Syde.Functions.ArgumentTypeDeclaration.NoArgumentType

        Functions\when('activate_plugin')
            ->justReturn(new WP_Error('activation_failed', 'Activation failed.'));

        $installer = new PluginInstaller($upgrader);

        $this->assertFalse($installer->update());
    }
}
