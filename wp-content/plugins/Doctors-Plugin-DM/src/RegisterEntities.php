<?php

namespace Doctors\Plugin;

class RegisterEntities
{
    public function __construct()
    {
        add_action('init', [$this, 'register']);
    }
    public function register(): void
    {
        $this->postTypeDoctor();
        $this->taxonomySpecialization();
        $this->taxonomyCity();
    }

    public function taxonomySpecialization(): void
    {
        register_taxonomy('specialization', 'doctor', [
            'public' => true,
            'hierarchical' => true,
            'show_ui' => true,
            'show_admin_column' => true,
            'show_in_rest' => true,
            'rewrite' => ['slug' => 'specializations'],
            'labels' => [
                'name' => __('Specializations', 'doctors'),
                'singular_name' => __('Specialization', 'doctors'),
                'search_items' => __('Search Specializations', 'doctors'),
                'all_items' => __('All Specializations', 'doctors'),
                'edit_item' => __('Edit Specialization', 'doctors'),
                'update_item' => __('Update Specialization', 'doctors'),
                'add_new_item' => __('Add New Specialization', 'doctors'),
                'new_item_name' => __('New Specialization Name', 'doctors'),
            ],
        ]);
    }

    public function taxonomyCity(): void
    {
        register_taxonomy('city', 'doctor', [
            'public' => true,
            'hierarchical' => false,
            'rewrite' => ['slug' => 'city'],
            'show_ui' => true,
            'show_in_rest' => true,
            'show_admin_column' => true,
            'labels' => [
                'name' => __('Cities', 'doctors'),
                'singular_name' => __('City', 'doctors'),
                'search_items' => __('Search Cities', 'doctors'),
                'all_items' => __('All Cities', 'doctors'),
                'edit_item' => __('Edit City', 'doctors'),
                'update_item' => __('Update City', 'doctors'),
                'add_new_item' => __('Add New City', 'doctors'),
                'new_item_name' => __('New City', 'doctors'),
            ],
        ]);
    }

    public function postTypeDoctor(): void
    {
        register_post_type('doctor', [
            'public' => true,
            'has_archive' => 'doctors',
            'rewrite' => ['slug' => 'doctors/%specialization%'],
            'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
            'labels' => [
                'name' => __('Doctors', 'doctors'),
                'singular_name' => __('Doctor', 'doctors'),
                'search_items' => __('Search Doctors', 'doctors'),
                'all_items' => __('All Doctors', 'doctors'),
                'edit_item' => __('Edit Doctors profile', 'doctors'),
                'update_item' => __('Update Doctors profile', 'doctors'),
                'add_new_item' => __('Add New Doctor', 'doctors'),
                'new_item_name' => __('New Doctor', 'doctors'),
            ],
            'show_in_rest' => true,
        ]);
    }

}
