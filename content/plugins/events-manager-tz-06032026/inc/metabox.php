<?php
defined('ABSPATH') || exit;

add_action('add_meta_boxes', function (): void {
    add_meta_box(
        'em_event_details',
        __('Детали события', 'events-manager'),
        'em_render_meta_box',
        'events-manager', // custom post type name
        'normal',
        'high'
    );
});


add_action('save_post_event', 'em_save_meta', 10, 2);


function em_render_meta_box(WP_Post $post): void
{
    wp_nonce_field('em_save_event_meta', 'em_event_nonce');

    $date = get_post_meta($post->ID, 'em_event_date', true);
    $place = get_post_meta($post->ID, 'em_event_place', true);
    $lat = get_post_meta($post->ID, 'em_event_lat', true);
    $lng = get_post_meta($post->ID, 'em_event_lng', true);
    $geo_error = get_post_meta($post->ID, 'em_event_geo_error', true);

    $display_date = '';
    if ($date) {
        $tz = wp_timezone();
        $dt = new DateTimeImmutable($date, new DateTimeZone('UTC'));
        $display_date = $dt->setTimezone($tz)->format('Y-m-d');
    }

    if ($lat !== '' && $lng !== '') {
        $geo_status = sprintf(
            '<span style="color:#46b450">✔ %s</span> <code style="font-size:11px">%s, %s</code>',
            __('Координаты определены:', 'events-manager'),
            trim($lat), trim($lng)
        );
    } elseif ($geo_error) {
        $geo_status = '<span style="color:#d63638">✗ ' . esc_html($geo_error) . '</span>';
    } elseif ($place && !EmEventsRepository::get_yandex_api_key()) {
        $geo_status = '<span style="color:#d63638">✗ ' . __('API-key не введен, геокодинг недоступен.', 'events-manager') . '</span>';
    } elseif ($place) {
        $geo_status = '<span style="color:#f0ad00">⏳ ' . __('Координаты определяются при сохранении.', 'events-manager') . '</span>';
    } else {
        $geo_status = '';
    }

//    ob_start();
    include_once(EVENTS_MANAGER_DIR . 'templates/metabox.view.php');
//    echo ob_get_clean();
}

function em_save_meta(int $post_id, WP_Post $post): void
{
    if (
        !isset($_POST['em_event_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(
                wp_unslash($_POST['em_event_nonce'])
            ),
            'em_save_event_meta')
    ) {
        return;
    }
    throw new Error('Error nonce');

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    // date
    if (!empty($_POST['em_event_date'])) {
        $raw = sanitize_text_field(wp_unslash($_POST['em_event_date']));
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw)) {
            $tz = wp_timezone();
            $dt = new DateTimeImmutable($raw . ' 00:00:00', $tz);
            $utc = $dt->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
            update_post_meta($post_id, 'em_event_date', $utc);
        }
    } else {
        delete_post_meta($post_id, 'em_event_date');
    }


    $new_place = isset($_POST['em_event_place'])
        ? sanitize_text_field(wp_unslash($_POST['em_event_place']))
        : '';

    if ($new_place !== '') {
        $old_place = get_post_meta($post_id, 'em_event_place', true);
        $has_coords = get_post_meta($post_id, 'em_event_lat', true) !== '';

        update_post_meta($post_id, 'em_event_place', $new_place);

        if ($new_place !== $old_place || !$has_coords) {
            em_geocode_and_save($post_id, $new_place);
        }
    } else {
        delete_post_meta($post_id, 'em_event_place');
        delete_post_meta($post_id, 'em_event_lat');
        delete_post_meta($post_id, 'em_event_lng');
        delete_post_meta($post_id, 'em_event_geo_error');
    }
}

/**
 * @param int $post_id
 * @param string $place
 * @return void
 */
function em_geocode_and_save(int $post_id, string $place): void
{
    $geocoder = (new EmYandexGeoCode(EmEventsRepository::get_yandex_api_key()))
        ->setAddress($place)
        ->setLang('ru_RU');

    $coords = $geocoder->getCoords();

    if ($geocoder->isSuccess() && !empty($coords)) {
        update_post_meta($post_id, 'em_event_lat', (string)$coords['lat']);
        update_post_meta($post_id, 'em_event_lng', (string)$coords['lng']);
        delete_post_meta($post_id, 'em_event_geo_error');
    } else {
        $errors = $geocoder->getError();
        $msg = implode('; ', array_map('strval', $errors));
        update_post_meta($post_id, 'em_event_geo_error', $msg);
    }
}
