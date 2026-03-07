<?php
defined('ABSPATH') || exit;

add_action('admin_menu', function (): void {
    add_submenu_page(
        'edit.php?post_type=events-manager',
        __('Настройки Events Manager', 'events-manager'),
        __('Настройки', 'events-manager'),
        'manage_options',
        'em-settings',
        'em_render_settings_page'
    );
});
add_action('admin_init', function (): void {
    register_setting('em_settings_group', 'em_yandex_api_key', [
        'type' => 'string',
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ]);

    add_settings_section(
        'em_yandex_section',
        __('Ключ Яндекс API', 'events-manager'),
        'em_yandex_section_description',
        'em-settings'
    );

    add_settings_field(
        'em_yandex_api_key',
        __('API-ключ', 'events-manager'),
        'em_yandex_api_key_field',
        'em-settings',
        'em_yandex_section'
    );
});


function em_yandex_section_description(): void
{
    echo '<p>'
        . __('Для работы Яндекс карты, API ключ обязателен!', 'events-manager')
        . ' <a href="https://developer.tech.yandex.ru/" target="_blank" rel="noopener">'
        . __('Получить ключ, можно по этой ссылке.', 'events-manager')
        . '</a></p>'
        . '<ol style="margin:.5em 0 0 1.2em;line-height:1.8">'
        . '<li>' . __('Перейдите на developer.tech.yandex.ru и войдите под аккаунтом Яндекс.', 'events-manager') . '</li>'
        . '<li>' . __('Нажмите «Подключить API», выберите «JavaScript API и HTTP Геокодер».', 'events-manager') . '</li>'
        . '<li>' . __('Создайте проект, укажите домен вашего сайта в разрешённых хостах.', 'events-manager') . '</li>'
        . '<li>' . __('Скопируйте полученный ключ и вставьте в поле ниже.', 'events-manager') . '</li>'
        . '</ol>';
}

function em_yandex_api_key_field(): void
{
    $key = get_option('em_yandex_api_key', '');
    ?>
    <input
            type="text"
            id="em_yandex_api_key"
            name="em_yandex_api_key"
            value="<?= trim($key); ?>"
            class="regular-text"
            placeholder="**dea***-dc**-****-***c-a***ef***eb*"
            autocomplete="off"
    />
    <?php if ($key) : ?>
    <span style="color:#46b450; margin-left:8px"><?= __('Ключ добавлен.', 'events-manager'); ?></span>
<?php else : ?>
    <p class="description" style="color:#d63638">
        <?= __('Без ключа карта работать не будет.', 'events-manager'); ?>
    </p>
<?php endif;

}

function em_render_settings_page(): void
{
    if (!current_user_can('manage_options')) return;
    ?>
    <div class="wrap">
        <h1><?= __('Настройки', 'events-manager'); ?></h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('em_settings_group');
            do_settings_sections('em-settings');
            submit_button(__('Сохранить', 'events-manager'));
            ?>
        </form>
    </div>
    <?php
}

