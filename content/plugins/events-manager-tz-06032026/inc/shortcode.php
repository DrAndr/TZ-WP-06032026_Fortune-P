<?php
defined('ABSPATH') || exit;

add_shortcode('events_list', function (array $atts): string {
    $atts = shortcode_atts(['per_page' => EVENTS_MANAGER_PER_PAGE], $atts, 'events_list');
    $per_page = absint($atts['per_page']);


    $events = EmEventsRepository::get_events(0, $per_page);

    ob_start();
    include_once(EVENTS_MANAGER_DIR . '/templates/events-list.view.php');
    return ob_get_clean();
});
