<?php

namespace Doctors\Plugin\Admin;

class DemoImporter
{
    private $attachment_id = null;

    public function __construct()
    {
        add_action('admin_menu', [$this, 'addMenuPage']);
        add_action('admin_post_generate_fake_doctors', [$this, 'handleGenerateFakeDoctors']);
    }

    /**
     * init settings page
     */
    public function addMenuPage(): void
    {
        add_submenu_page(
            'edit.php?post_type=doctor',
            __('Fake Generator', 'doctors'),
            __('Fake Generator', 'doctors'),
            'manage_options',
            'doctors-fake-import',
            [$this, 'settingsPageView']
        );
    }

    /**
     * Settings page View
     */
    public function settingsPageView(): void
    {
        ?>
        <div class="wrap">
            <h1><?php _e('Generate fake Doctors', 'doctors'); ?></h1>
            <p><?php _e('Нажмите кнопку, чтобы сгенерировать 10 случайных докторов.', 'doctors'); ?></p>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="generate_fake_doctors">
                <?php wp_nonce_field('generate_fake_doctors_nonce', 'generate_fake_doctors_nonce_field'); ?>
                <button type="submit" class="button button-primary"><?php _e('Generate', 'doctors'); ?></button>
            </form>
        </div>
        <?php
    }

    /**
     * Обработчик генерации
     */
    public function handleGenerateFakeDoctors(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die(__('Insufficient permissions', 'doctors'));
        }

        if (!isset($_POST['generate_fake_doctors_nonce_field']) || !wp_verify_nonce($_POST['generate_fake_doctors_nonce_field'], 'generate_fake_doctors_nonce')) {
            wp_die(__('Wrong nonce', 'doctors'));
        }

        $this->generateDoctors(10);

        wp_redirect(admin_url('edit.php?post_type=doctor'));
        exit;
    }

    /**
     * Generation fake doctors
     * @param int $count
     */
    protected function generateDoctors(int $count = 10): void
    {
        // get existing taxonomies
        $specializations = get_terms(['taxonomy' => 'specialization', 'hide_empty' => false]);
        $cities = get_terms(['taxonomy' => 'city', 'hide_empty' => false]);

        // create specializations if not exist
        if (empty($specializations) || is_wp_error($specializations)) {
            $defaultSpecializations = ['Кардиология','Дерматология','Педиатрия','Неврология','Офтальмология'];
            $specializations = [];
            foreach ($defaultSpecializations as $term) {
                $termObj = wp_insert_term($term, 'specialization');
                if (!is_wp_error($termObj)) {
                    $specializations[] = get_term($termObj['term_id'], 'specialization');
                }
            }
        }

        // create cities if not exist
        if (empty($cities) || is_wp_error($cities)) {
            $defaultCities = ['Москва','Санкт-Петербург','Екатеринбург','Казань','Тула'];
            $cities = [];
            foreach ($defaultCities as $city) {
                $termObj = wp_insert_term($city, 'city');
                if (!is_wp_error($termObj)) {
                    $cities[] = get_term($termObj['term_id'], 'city');
                }
            }
        }


        for ($i = 0; $i < $count; $i++) {
            $specialization = $specializations[array_rand($specializations)];
            $city = $cities[array_rand($cities)];

            $faker = $this->getFaker(); // generate fake doctor

            $post_id = wp_insert_post([
                'post_type' => 'doctor',
                'post_title' => $faker['first_name'] . ' ' . $faker['last_name'],
                'post_content' => $faker['bio'],
                'post_excerpt' => wp_trim_words($faker['bio'], 20),
                'post_status' => 'publish',
            ]);

            if ($post_id) {
                wp_set_post_terms($post_id, [$specialization->term_id], 'specialization');
                wp_set_post_terms($post_id, [$city->term_id], 'city');

                update_post_meta($post_id, '_doctor_experience', rand(1, 20));
                update_post_meta($post_id, '_doctor_price', rand(50, 500));
                update_post_meta($post_id, '_doctor_rating', rand(10, 50) / 10);

                $this->setDefaultThumbnail($post_id);
            }
        }
    }

    protected function setDefaultThumbnail(int $post_id): void
    {
        $image_path = plugin_dir_path(dirname(__DIR__)) . 'src/assets/img/doctor.webp';

        if (!file_exists($image_path)) {
            return; // no image found, something went wrong
        }

        require_once(ABSPATH . 'wp-admin/includes/file.php');
        require_once(ABSPATH . 'wp-admin/includes/media.php');
        require_once(ABSPATH . 'wp-admin/includes/image.php');

        if (!$this->attachment_id) {
            $tmp_file = wp_tempnam($image_path);
            copy($image_path, $tmp_file);

            $this->attachment_id = media_handle_sideload([
                'name'     => basename($image_path),
                'tmp_name' => $tmp_file
            ], $post_id);

            @unlink($tmp_file);
        }

        if (!is_wp_error($this->attachment_id)) {
            set_post_thumbnail($post_id, $this->attachment_id);
        }
    }

    protected function getFaker(): array
    {
        $firstNames = ['Евгений','Максим','Антон','Михаил','Олег','Роберт','Софран','Вильям','Эммир','Джеймс'];
        $lastNames = ['Смирнов','Иванов','Петров','Сидоров','Козлов','Морозов','Волков','Новиков','Медведев'];

        $descriptions = [
            'Опытный врач с многолетним стажем.',
            'Специалист в современной медицине и заботе о пациентах.',
            'Страстный сторонник здоровья и благополучия.',
            'Предоставляет персонализированные планы лечения.',
            'Приверженец улучшения результатов лечения пациентов.',
        ];

        return [
            'first_name' => $firstNames[array_rand($firstNames)],
            'last_name' => $lastNames[array_rand($lastNames)],
            'bio' => $descriptions[array_rand($descriptions)],
        ];
    }
}
