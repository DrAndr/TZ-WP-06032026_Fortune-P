<?php

class EmEventsRepository
{

    static public function get_events(int $offset = 0, int $limit = EVENTS_MANAGER__PER_PAGE): array
    {
        // normalize limit. appropriated range from 1 to 100
        $limit = max(EVENTS_MANAGER__PER_PAGE_MIN, min($limit, EVENTS_MANAGER__PER_PAGE_MAX));

        // define today date
        $today = (new DateTimeImmutable('today', wp_timezone())) // include today date (even in pastime, but not yesterday)
        ->setTimezone(new DateTimeZone('UTC'))
            ->format('Y-m-d H:i:s');

        return get_posts([
            'post_type' => 'events-manager',
            'post_status' => 'publish',
            'posts_per_page' => $limit,
            'offset' => $offset,
            'meta_key' => 'em_event_date',
            'orderby' => 'meta_value',
            'order' => 'ASC',
            'meta_query' => [[
                'key' => 'em_event_date',
                'value' => $today,
                'compare' => '>=',
                'type' => 'DATETIME',
            ]],
        ]);
    }

    static public function get_yandex_api_key(): string
    {
        return (string)get_option('em_yandex_api_key', '');
    }
}
