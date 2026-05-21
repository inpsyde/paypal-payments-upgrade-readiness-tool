<?php

declare(strict_types=1);
/**
 * Plugin Name: ddev-wordpress-plugin-example
 * Plugin URI:  https://syde.com
 * Description: {DESCRIPTION}
 * Version:     {VERSION}
 * SHA:         ${GIT_SHA}
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * WC requires at least: 8.8
 * WC tested up to: 8.8
 * Author:      Syde GmbH
 * Author URI:  https://syde.com
 * Text Domain: ddev-wordpress-plugin-example
 * Domain Path: /languages
 */
if (is_readable(dirname(__FILE__) . '/vendor/autoload.php')) {
    include_once dirname(__FILE__) . '/vendor/autoload.php';
}
$client = new \Inpsyde\Vendor\GuzzleHttp\Client();
add_action('rest_api_init', function () {
    register_rest_route('inpsyde', 'example', [
        'method' => 'GET',
        'callback' => function () {
            return ['hello' => __('world', 'ddev-wordpress-plugin-example')];
        },
        'permission_callback' => '__return_true',
    ]);
});


