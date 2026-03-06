<?php

class EmEventsRepository
{

    static public function get_events(int $offset = 0, int $limit = EVENTS_MANAGER_PER_PAGE): array
    {
        $limit = EVENTS_MANAGER_PER_PAGE > EVENTS_MANAGER_PER_PAGE_MAX ?? EVENTS_MANAGER_PER_PAGE_MAX;
        
        $tz = wp_timezone();
        $now = (new DateTimeImmutable('now', $tz))
            ->setTimezone(new DateTimeZone('UTC'))
            ->format('Y-m-d H:i:s');

        return get_posts([
            'post_type' => 'event',
            'post_status' => 'publish',
            'posts_per_page' => $limit,
            'offset' => $offset,
            'meta_key' => 'event_date',
            'orderby' => 'meta_value',
            'order' => 'ASC',
            'meta_query' => [[
                'key' => 'event_date',
                'value' => $now,
                'compare' => '>=',
                'type' => 'DATETIME',
            ]],
        ]);
    }
}

function em_get_events(int $offset = 0, int $limit = EM_PER_PAGE): array
{
    $tz = wp_timezone();
    $now = (new DateTimeImmutable('now', $tz))
        ->setTimezone(new DateTimeZone('UTC'))
        ->format('Y-m-d H:i:s');

    return get_posts([
        'post_type' => 'event',
        'post_status' => 'publish',
        'posts_per_page' => $limit,
        'offset' => $offset,
        'meta_key' => 'event_date',
        'orderby' => 'meta_value',
        'order' => 'ASC',
        'meta_query' => [[
            'key' => 'event_date',
            'value' => $now,
            'compare' => '>=',
            'type' => 'DATETIME',
        ]],
    ]);
}
