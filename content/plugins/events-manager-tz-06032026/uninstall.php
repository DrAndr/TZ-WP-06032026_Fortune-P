<?php
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

global $wpdb;
$doctor_ids = $wpdb->get_col(
    "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'events-manager'"
);

foreach ($doctor_ids as $post_id) {
    delete_post_meta($post_id, 'em_event_date');
    delete_post_meta($post_id, 'em_event_place');
    delete_post_meta($post_id, 'em_event_lat');
    delete_post_meta($post_id, 'em_event_lng');
    delete_post_meta($post_id, 'em_event_geo_error');

    wp_delete_post($post_id, true);
}


