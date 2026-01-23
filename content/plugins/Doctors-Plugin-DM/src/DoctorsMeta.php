<?php

namespace Doctors\Plugin;

class DoctorsMeta
{
    public function __construct()
    {
        add_action('add_meta_boxes', [$this, 'addMetaBox']);
        add_action('save_post', [$this, 'metaBoxSave']);
    }

    /**
     * Linking metabox with the doctorpost type
     */
    public function addMetaBox(): void
    {
        add_meta_box(
            'doctor_details',
            __('Doctor Details', 'doctors'),
            [$this, 'metaBoxView'],
            'doctor', // post type
            'normal',
            'high'
        );
    }

    /**
     * the metabox view
     * @param \WP_Post $post
     */
    public function metaBoxView(\WP_Post $post): void
    {
        wp_nonce_field('save_doctor_meta', 'doctor_meta_nonce');

        $experience = get_post_meta($post->ID, '_doctor_experience', true);
        $price      = get_post_meta($post->ID, '_doctor_price', true);
        $rating     = get_post_meta($post->ID, '_doctor_rating', true);

        ?>
        <p>
            <label for="doctor_experience"><?php _e('Experience (years):', 'doctors'); ?></label>
            <input type="number" id="doctor_experience" name="doctor_experience" value="<?php echo esc_attr($experience); ?>" min="0">
        </p>
        <p>
            <label for="doctor_price"><?php _e('Price:', 'doctors'); ?></label>
            <input type="text" id="doctor_price" name="doctor_price" value="<?php echo esc_attr($price); ?>">
        </p>
        <p>
            <label for="doctor_rating"><?php _e('Rating (1-5):', 'doctors'); ?></label>
            <input type="number" id="doctor_rating" name="doctor_rating" value="<?php echo esc_attr($rating); ?>" min="1" max="5" step="0.1">
        </p>
        <?php
    }

    /**
     * metabox value saving
     * @param int $post_id
     */
    public function metaBoxSave(int $post_id): void
    {
        // check nonce
        if (!isset($_POST['doctor_meta_nonce']) || !wp_verify_nonce($_POST['doctor_meta_nonce'], 'save_doctor_meta')) {
            return;
        }
        // ignode autosave
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        // check post type
        if (get_post_type($post_id) !== 'doctor') {
            return;
        }

        //save meta
        if (isset($_POST['doctor_experience'])) {
            update_post_meta($post_id, '_doctor_experience', intval($_POST['doctor_experience']));
        }

        if (isset($_POST['doctor_price'])) {
            update_post_meta($post_id, '_doctor_price', sanitize_text_field($_POST['doctor_price']));
        }

        if (isset($_POST['doctor_rating'])) {
            update_post_meta($post_id, '_doctor_rating', floatval($_POST['doctor_rating']));
        }
    }
}
