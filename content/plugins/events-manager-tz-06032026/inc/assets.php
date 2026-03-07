<?php

defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', function (): void {
    // to prevent including assets on the pages without our shortcode
    global $post;
    if (!is_a($post, 'WP_Post') || !has_shortcode($post->post_content, 'events_list')) {
        return;
    }

    wp_enqueue_style(
        'em-styles',
        EVENTS_MANAGER__URL . 'assets/css/styles.css',
        [],
        EVENTS_MANAGER__VERSION
    );

    // region yandex-map
    $api_key = EmEventsRepository::get_yandex_api_key();
    $ymaps_args = ['lang' => 'ru_RU'];
    if ($api_key) {
        $ymaps_args['apikey'] = $api_key;
    }
    wp_enqueue_script(
        'yandex-maps',
        add_query_arg($ymaps_args, 'https://api-maps.yandex.ru/2.1/'),
        [],
        null,
        true
    );
    // endregion

    wp_enqueue_script(
        'em-script',
        EVENTS_MANAGER__URL . 'assets/js/scripts.js',
        ['yandex-maps'],
        EVENTS_MANAGER__VERSION,
        true
    );

    wp_localize_script('em-script', 'emConfig', [
        'hasApiKey' => !empty($api_key),
    ]);
});
