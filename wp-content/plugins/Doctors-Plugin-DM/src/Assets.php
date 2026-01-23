<?php

namespace Doctors\Plugin;

class Assets
{
    public function __construct()
    {
        add_action('wp_enqueue_scripts', [$this, 'enqueueStyles']);
        add_action('wp_enqueue_scripts', [$this, 'enqueueScripts']);
    }

    public function enqueueStyles(): void
    {
        wp_enqueue_style('doctors-plugin-css', plugins_url('assets/css/styles.css', __DIR__ . '/../'), [], '1.0.0');
    }

    public function enqueueScripts(): void
    {
        wp_enqueue_script('doctors-plugin-js', plugins_url('assets/js/scripts.js', __DIR__ . '/../'), ['jquery'], '1.0.0', true);
    }
}
