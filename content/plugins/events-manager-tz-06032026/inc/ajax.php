<?php
defined('ABSPATH') || exit;

add_action('wp_ajax_em_load_more', 'em_ajax_load_more');
add_action('wp_ajax_nopriv_em_load_more', 'em_ajax_load_more');

function em_ajax_load_more(): void
{
    $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';

    if (!wp_verify_nonce($nonce, 'em_load_more')) {
        wp_send_json_error(['message' => __('Надостаточно прав.', 'events-manager')], 403);// forbidden
    }

    $offset = isset($_POST['offset']) ? absint($_POST['offset']) : 0;
    $per_page = isset($_POST['per_page']) ? absint($_POST['per_page']) : EVENTS_MANAGER__PER_PAGE;
    if ($per_page < 1 || $per_page > 50) {
        $per_page = EVENTS_MANAGER__PER_PAGE;
    }

    $posts = EmEventsRepository::get_events($offset, $per_page);
    $events = [];
    foreach ($posts as $post) {
        $meta = EmEventsRepository::get_event_meta($post);
        if (!empty($meta['lat']) && !empty($meta['lng'])) {
            $events[] = [
                'id' => $post->ID,
                'title' => get_the_title($post),
                'place' => get_post_meta($post->ID, 'event_place', true),
                'lat' => (float)$meta['lat'],
                'lng' => (float)$meta['lng'],
            ];
        }
    }
    $html = '';
    foreach ($posts as $post) {
        $html .= em_get_event_row($post);
    }

    wp_send_json_success([
        'html' => $html,
        'has_more' => count($posts) >= $per_page,
        'offset' => $offset + count($posts),
        'events' => $events,
    ]);
}
