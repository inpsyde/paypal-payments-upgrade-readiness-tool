<?php

declare(strict_types=1);

namespace WooCommerce\PayPalCommerce\UpgradeReadinessTool\Admin\Support;

final class SupportConfig
{
    public static function recipientEmail(): string
    {
        // TODO: replace with official support address before release.
        return 'n.zakarian@syde.com';
    }
}
