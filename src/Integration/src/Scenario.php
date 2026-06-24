<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Integration;

final class Scenario
{
    public const INSTALL = 'install';
    public const UPDATE = 'update';
    public const NEEDS_ONBOARDING = 'needs_onboarding';
    public const ONBOARDED = 'onboarded';
    public const COLLISION = 'collision';
}
