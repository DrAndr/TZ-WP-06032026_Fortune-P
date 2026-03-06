<?php

defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', function (): void
{
    // to prevent including assets on the pages without our shortcode
    global $post;
    if (!is_a($post, 'WP_Post') || !has_shortcode($post->post_content, 'events_list')) {
        return;
    }

    wp_enqueue_style(
        'em-styles',
        EVENTS_MANAGER_URL . 'assets/css/styles.css',
        [],
        EVENTS_MANAGER_VERSION
    );

    wp_enqueue_script(
        'em-script',
        EVENTS_MANAGER_URL . 'assets/js/events.js',
        ['yandex-maps'],
        EVENTS_MANAGER_VERSION,
        true
    );
});
