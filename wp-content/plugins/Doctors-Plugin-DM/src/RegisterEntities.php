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
                'name' => __('Specializations'),
                'singular_name' => __('Specialization'),
                'search_items' => __('Search Specializations'),
                'all_items' => __('All Specializations'),
                'edit_item' => __('Edit Specialization'),
                'update_item' => __('Update Specialization'),
                'add_new_item' => __('Add New Specialization'),
                'new_item_name' => __('New Specialization Name'),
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
                'name' => __('Cities'),
                'singular_name' => __('City'),
                'search_items' => __('Search Cities'),
                'all_items' => __('All Cities'),
                'edit_item' => __('Edit City'),
                'update_item' => __('Update City'),
                'add_new_item' => __('Add New City'),
                'new_item_name' => __('New City'),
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
                'name'                  => __('Doctors'),
                'singular_name'         => __('Doctor'),
                'menu_name'             => __('Doctors'),
                'name_admin_bar'        => __('Doctor'),
                'add_new'               => __('Add New'),
                'add_new_item'          => __('Add New Doctor'),
                'new_item'              => __('New Doctor'),
                'edit_item'             => __('Edit Doctor'),
                'view_item'             => __('View Doctor'),
                'all_items'             => __('All Doctors'),
                'search_items'          => __('Search Doctors'),
                'parent_item_colon'     => __('Parent Doctors:'),
                'not_found'             => __('No doctors found.'),
                'not_found_in_trash'    => __('No doctors found in Trash.'),
            ],
            'show_in_rest' => true,
        ]);
    }

}
