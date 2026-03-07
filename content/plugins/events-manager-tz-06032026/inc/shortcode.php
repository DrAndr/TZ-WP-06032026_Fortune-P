<?php
defined('ABSPATH') || exit;

/**
 * An anonymous class, used to limit the scope of methods that are only needed to process the "[events_list]" shortcode
 * Appropriated params:
 * @param per_page integer, range from 1 to 100
 */
new class {
    public function __construct()
    {
        add_shortcode('events_list', [$this, 'init']);
    }

    /**
     * The events_list shortcode handler
     * @param array $atts
     * @return string
     */
    public function init(array $atts): string
    {
        $atts = shortcode_atts(['per_page' => EVENTS_MANAGER__PER_PAGE], $atts, 'events_list');
        $per_page = absint($atts['per_page']);


        $events = EmEventsRepository::get_events(0, $per_page);
        $event_row_builder = [$this, 'event_row'];

        ob_start();
        include_once(EVENTS_MANAGER__DIR . '/templates/events-list.view.php');
        return ob_get_clean();
    }

    /**
     * Render single row, used while events looping
     * @param WP_Post $event
     * @return string
     * @throws Exception
     */
    private function event_row(WP_Post $event): string
    {
        $date_raw = get_post_meta($event->ID, 'em_event_date', true);
        $place = get_post_meta($event->ID, 'em_event_place', true);
        $lat = get_post_meta($event->ID, 'em_event_lat', true);
        $lng = get_post_meta($event->ID, 'em_event_lng', true);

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
};

