<?php
get_header();

global $post;

$experience = get_post_meta($post->ID, '_doctor_experience', true);
$price      = get_post_meta($post->ID, '_doctor_price', true); // используем как цену
$rating     = get_post_meta($post->ID, '_doctor_rating', true);

$specializations = get_the_terms($post->ID, 'specialization');
$cities          = get_the_terms($post->ID, 'city');

?>

<article id="post-<?php the_ID(); ?>" <?php post_class('doctor-single'); ?>>

    <h1><?php the_title(); ?></h1>

    <div class="doctor-details-wrapper">
        <?php if (has_post_thumbnail()): ?>
            <div class="doctor-image">
                <?php the_post_thumbnail('large'); ?>
            </div>
        <?php endif; ?>



        <div class="doctor-details">
            <div class="doctor-meta">
                <div>
                    <?php if ($experience): ?>
                        <span class="doctor-experience"><strong><?php _e('Experience:', 'doctors'); ?></strong> <?php echo esc_html($experience); ?> <?php _e('years', 'doctors'); ?></span>
                    <?php endif; ?>
                </div>
                    <?php if ($price): ?>
                        <span class="doctor-price"><strong><?php _e('Price from:', 'doctors'); ?></strong> <?php echo esc_html($price); ?></span>
                    <?php endif; ?>
            </div>   

            <div class="doctor-taxonomies">
                <?php if ($specializations && !is_wp_error($specializations)): ?>
                    <ul class="doctor-specialization taxonom-entries"><?php _e('Specializations:', 'doctors'); ?>
                    <?php
                    foreach ($specializations as $specialization): ?>
                            <li>
                                <a href="<?php echo esc_url(get_term_link($specialization)); ?>">
                                    <?php echo esc_html($specialization->name); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if ($cities && !is_wp_error($cities)): ?>
                    <ul class="doctor-city taxonom-entries"><?php _e('City:', 'doctors'); ?>
                    <?php
                        foreach ($cities as $city): ?>
                                <li>
                                    <a href="<?php echo esc_url(get_term_link($city)); ?>">
                                        <?php echo esc_html($city->name); ?>
                                    </a>
                                </li>
                            <?php endforeach;
                    ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="doctor-content">
        <?php the_content(); ?>
    </div>
    <div class="doctor-meta">                    
        <?php if ($rating): ?>
            <span class="doctor-rating"><strong><?php _e('Rating:', 'doctors'); ?></strong> <?php echo esc_html($rating); ?></span>
        <?php endif; ?>
    </div>

</article>

<?php get_footer(); ?>
