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
        wp_enqueue_style('doctors-plugin-css', __DIR__.'/assets/css/styles.css', [], '1.0.0');
    }

    public function enqueueScripts(): void
    {
        wp_enqueue_script('doctors-plugin-js', __DIR__.'/assets/js/scripts.js', ['jquery'], '1.0.0', true);
    }
}
