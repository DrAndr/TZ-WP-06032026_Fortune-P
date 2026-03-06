<?php

defined('ABSPATH') || exit;

add_action('init', function (): void
{
    register_post_type('events-manager', [
        'labels' => [
            'name' => __('События', 'events-manager'),
            'singular_name' => __('Событие', 'events-manager'),
            'add_new' => __('Добавить событие', 'events-manager'),
            'add_new_item' => __('Новое событие', 'events-manager'),
            'edit_item' => __('Редактировать событие', 'events-manager'),
            'view_item' => __('Просмотреть событие', 'events-manager'),
            'search_items' => __('Найти событие', 'events-manager'),
            'not_found' => __('Событий не найдено', 'events-manager'),
            'not_found_in_trash' => __('Корзина пуста', 'events-manager'),
        ],
        'public' => true,
        'show_in_menu' => true,
        'show_in_rest' => false,
        'has_archive' => false,
        'menu_icon' => 'dashicons-calendar-alt',
        'supports' => ['title'],
        'rewrite' => ['slug' => 'events-manager'],
    ]);
});
