<?php

class EmEventsRepository
{

    static public function get_events(int $offset = 0, int $limit = EVENTS_MANAGER_PER_PAGE): array
    {
        $limit = min(EVENTS_MANAGER_PER_PAGE, EVENTS_MANAGER_PER_PAGE_MAX);

        $tz = wp_timezone();
        $now = (new DateTimeImmutable('today', $tz))
            ->setTimezone(new DateTimeZone('UTC'))
            ->format('Y-m-d H:i:s');

        $posts = get_posts([
            'post_type' => 'events-manager',
            'post_status' => 'publish',
            'posts_per_page' => $limit,
            'offset' => $offset,
            'meta_key' => 'em_event_date',
            'orderby' => 'meta_value',
            'order' => 'ASC',
            'meta_query' => [[
                'key' => 'em_event_date',
                'value' => $now,
                'compare' => '>=',
                'type' => 'DATETIME',
            ]],
        ]);
        print_r(['===' => $posts]);
        die();
        return $posts;
    }

    static public function get_yandex_api_key(): string
    {
        return (string)get_option('em_yandex_api_key', '');
    }
}
