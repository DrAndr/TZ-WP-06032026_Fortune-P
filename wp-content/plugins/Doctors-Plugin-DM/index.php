<?php

/**
 * Plugin Name: Doctors Plugin
 * Description: A demo plugin for managing doctors profiles.
 * Author: Yanush Andrey
 * Version: 1.0.0
 */
defined('ABSPATH') || exit;

require_once __DIR__ . '/src/autoload.php';
use Doctors\Plugin\Init;

function doctors_plugin_init(): void
{
    (new Init())->run();
}
add_action('plugins_loaded', 'doctors_plugin_init');


function doctors_plugin_activate(): void
{
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'doctors_plugin_activate');


function doctors_plugin_deactivate(): void
{
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'doctors_plugin_deactivate');
