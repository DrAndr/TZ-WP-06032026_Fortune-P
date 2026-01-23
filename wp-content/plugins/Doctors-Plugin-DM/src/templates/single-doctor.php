<?php
get_header();

// Получаем текущий пост
global $post;

// Метаполя
$experience = get_post_meta($post->ID, '_doctor_experience', true);
$price      = get_post_meta($post->ID, '_doctor_tax', true); // используем как цену
$rating     = get_post_meta($post->ID, '_doctor_rating', true);

// Таксономии
$specializations = get_the_terms($post->ID, 'specialization');
$cities          = get_the_terms($post->ID, 'city');

echo '<h1>======= Single Doctor Template ========</h1>';
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('doctor-single'); ?>>

    <!-- Заголовок -->
    <h1><?php the_title(); ?></h1>

    <!-- Миниатюра -->
    <?php if (has_post_thumbnail()): ?>
        <div class="doctor-image">
            <?php the_post_thumbnail('large'); ?>
        </div>
    <?php endif; ?>

    <!-- Краткое описание -->
    <?php if (has_excerpt()): ?>
        <div class="doctor-excerpt">
            <?php the_excerpt(); ?>
        </div>
    <?php endif; ?>

    <!-- Основной контент -->
    <div class="doctor-content">
        <?php the_content(); ?>
    </div>

    <!-- Метаполя -->
    <div class="doctor-meta">
        <?php if ($experience): ?>
            <p><strong><?php _e('Experience:', 'doctors'); ?></strong> <?php echo esc_html($experience); ?> <?php _e('years', 'doctors'); ?></p>
        <?php endif; ?>

        <?php if ($price): ?>
            <p><strong><?php _e('Price from:', 'doctors'); ?></strong> <?php echo esc_html($price); ?></p>
        <?php endif; ?>

        <?php if ($rating): ?>
            <p><strong><?php _e('Rating:', 'doctors'); ?></strong> <?php echo esc_html($rating); ?></p>
        <?php endif; ?>
    </div>

    <!-- Таксономии -->
    <div class="doctor-taxonomies">
        <?php if ($specializations && !is_wp_error($specializations)): ?>
            <p><strong><?php _e('Specializations:', 'doctors'); ?></strong>
                <?php
                $spec_names = wp_list_pluck($specializations, 'name');
            echo implode(', ', $spec_names);
            ?>
            </p>
        <?php endif; ?>

        <?php if ($cities && !is_wp_error($cities)): ?>
            <p><strong><?php _e('City:', 'doctors'); ?></strong>
                <?php
            $city_names = wp_list_pluck($cities, 'name');
            echo implode(', ', $city_names);
            ?>
            </p>
        <?php endif; ?>
    </div>

</article>

<?php get_footer(); ?>
