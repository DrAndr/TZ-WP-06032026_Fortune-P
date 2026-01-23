<?php

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

global $wpdb;
$doctor_ids = $wpdb->get_col(
    "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'doctor'"
);

foreach ($doctor_ids as $post_id) {
    delete_post_meta($post_id, '_doctor_price');
    delete_post_meta($post_id, '_doctor_experience');
    delete_post_meta($post_id, '_doctor_rating');

    wp_delete_post($post_id, true);
}


$taxonomies = ['specialization', 'city'];

foreach ($taxonomies as $taxonomy) {
    $terms = get_terms([
        'taxonomy'   => $taxonomy,
        'hide_empty' => false,
    ]);

    foreach ($terms as $term) {
        wp_delete_term($term->term_id, $taxonomy);
    }
}
