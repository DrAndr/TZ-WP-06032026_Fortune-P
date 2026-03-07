<?php
/**
 * Plugin Name: Events Manager [TZ]
 * Description: Создание и редактирование списка событий, для вывода на странице через шорткод
 * Version:     1.0.0
 * Author:      Януш Андрей
 */
defined('ABSPATH') || exit;
define('EVENTS_MANAGER__DIR', plugin_dir_path(__FILE__));

require_once EVENTS_MANAGER__DIR . 'constants.php';

require_once EVENTS_MANAGER__DIR . 'inc/services/geocoder/geocode.abstract.class.php';
require_once EVENTS_MANAGER__DIR . 'inc/services/geocoder/yandex-geocode.class.php';

require_once EVENTS_MANAGER__DIR . 'inc/post-type.php';
require_once EVENTS_MANAGER__DIR . 'inc/metabox.php';
require_once EVENTS_MANAGER__DIR . 'inc/settings.php';
require_once EVENTS_MANAGER__DIR . 'inc/repository.php';

require_once EVENTS_MANAGER__DIR . 'inc/shortcode.php'; // 0
require_once EVENTS_MANAGER__DIR . 'inc/ajax.php'; // 1
require_once EVENTS_MANAGER__DIR . 'inc/assets.php'; // 2


