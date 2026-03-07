<?php
defined('ABSPATH') || exit;


add_shortcode('events_list', function (array $atts): string {
    $atts = shortcode_atts(['per_page' => EVENTS_MANAGER__PER_PAGE], $atts, 'events_list');
    $per_page = absint($atts['per_page']);

    $events = EmEventsRepository::get_events(0, $per_page);

    ob_start();
    include_once(EVENTS_MANAGER__DIR . '/templates/events-list.view.php');
    return ob_get_clean();
}
);

/**
 * Render single row, used while events looping
 * @param WP_Post $event
 * @return string
 * @throws Exception
 */
function em_get_event_row(WP_Post $event): string
{
    // [date_raw, place, lat, lng]
    extract(EmEventsRepository::get_event_meta($event));

    $date_formatted = '';
    $date_iso = '';
    if ($date_raw) {
        $tz = wp_timezone();
        $dt = new DateTimeImmutable($date_raw, new DateTimeZone('UTC'));
        $local = $dt->setTimezone($tz);
        $date_formatted = $local->format('d.m.Y');
        $date_iso = $local->format('Y-m-d');
    }
    $title = get_the_title($event);
    
    ob_start();
    include(EVENTS_MANAGER__DIR . '/templates/events-list-row.view.php');
    return ob_get_clean();
}

