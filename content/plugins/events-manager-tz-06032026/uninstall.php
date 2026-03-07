<?php
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

global $wpdb;
$post_ids = $wpdb->get_col(
    "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'events-manager'"
);

foreach ($post_ids as $post_id) {
    wp_delete_post($post_id, true);
}


