<?php

namespace Doctors\Plugin;

class Filter
{
    public function __construct()
    {
        add_action('pre_get_posts', [$this, 'applyFilters']);
        add_filter('post_type_link', [$this, 'customDoctorPermalink'], 10, 2);
        add_action('init', [$this, 'addRewriteRules']);
    }

    public function applyFilters($query)
    {
        if (is_admin() || !$query->is_main_query() || !is_post_type_archive('doctor')) {
            return;
        }

        $tax_query = [];

        if (!empty($_GET['specialization'])) {
            $tax_query[] = [
                'taxonomy' => 'specialization',
                'field' => 'slug',
                'terms' => sanitize_text_field($_GET['specialization']),
            ];
        }

        if (!empty($_GET['city'])) {
            $tax_query[] = [
                'taxonomy' => 'city',
                'field' => 'slug',
                'terms' => sanitize_text_field($_GET['city']),
            ];
        }

        if ($tax_query) {
            $query->set('tax_query', $tax_query);
        }

        $sortingFields = ['rating', 'price', 'experience'];
        if (!empty($_GET['sort']) && !empty($_GET['order'])) {
            $sort = strtolower($_GET['sort']);
            $order = strtoupper($_GET['order']);

            if (in_array($order, ['ASC', 'DESC'], true) && in_array($sort, $sortingFields, true)) {
                $query->set('meta_key', '_doctor_'.$sort);
                $query->set('orderby', 'meta_value_num');
                $query->set('order', $order);
            }
        }

        $query->set('posts_per_page', 9);

        // refresh pagination when filters are applied
        if (!empty($_GET['specialization']) || !empty($_GET['city']) || (!empty($_GET['sort']) && !empty($_GET['order']))) {
            $query->set('paged', 1);
        }
    }

    public function customDoctorPermalink($permalink, $post): string
    {
        if ($post->post_type !== 'doctor') {
            return $permalink;
        }

        $terms = get_the_terms($post->ID, 'specialization');

        if (!$terms || is_wp_error($terms)) {
            return str_replace('%specialization%', 'no-specialization', $permalink);
        }

        return str_replace('%specialization%', $terms[0]->slug, $permalink);

    }

    public function addRewriteRules()
    {
        add_rewrite_rule(
            '^doctors/([^/]+)/([^/]+)/?$',
            '/doctors/$matches[2]',
            'top'
        );
    }
}
