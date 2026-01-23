<?php
get_header();

// filtration query params
$current_specialization = isset($_GET['specialization']) ? sanitize_text_field($_GET['specialization']) : '';
$current_city           = isset($_GET['city']) ? sanitize_text_field($_GET['city']) : '';
$current_sort           = isset($_GET['sort']) ? sanitize_key($_GET['sort']) : '';
$current_order          = isset($_GET['order']) ? strtoupper($_GET['order']) : 'ASC';

// specialization list for filter
$specializations = get_terms([
    'taxonomy' => 'specialization',
    'hide_empty' => false,
]);

// city list for filter
$cities = get_terms([
    'taxonomy' => 'city',
    'hide_empty' => false,
]);

?>
    <main class="doctor-archive-page">
            <form method="get" class="doctor-filters">

        <select name="specialization">
            <option value=""><?php _e('All specializations', 'doctors'); ?></option>
            <?php foreach ($specializations as $term): ?>
                <option value="<?= esc_attr($term->slug); ?>"
                    <?= selected($current_specialization, $term->slug); ?>>
                    <?= esc_html($term->name); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="city">
            <option value=""><?php _e('All cities', 'doctors'); ?></option>
            <?php foreach ($cities as $term): ?>
                <option value="<?= esc_attr($term->slug); ?>"
                    <?= selected($current_city, $term->slug); ?>>
                    <?= esc_html($term->name); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="sort">
            <option value=""><?php _e('Sort by', 'doctors'); ?></option>
            <option value="rating" <?= selected($current_sort, 'rating'); ?>><?php _e('Rating', 'doctors'); ?></option>
            <option value="price" <?= selected($current_sort, 'price'); ?>><?php _e('Price', 'doctors'); ?></option>
            <option value="experience" <?= selected($current_sort, 'experience'); ?>><?php _e('Experience', 'doctors'); ?></option>
        </select>

        <select name="order">
            <option value="ASC" <?= selected($current_order, 'ASC'); ?>>ASC</option>
            <option value="DESC" <?= selected($current_order, 'DESC'); ?>>DESC</option>
        </select>

        <button type="submit"><?php _e('Apply', 'doctors'); ?></button>
    </form>

    <?php if (have_posts()): ?>
        <div class="doctors-grid">
            <?php while (have_posts()): the_post(); ?>

                <?php
                $experience = get_post_meta(get_the_ID(), '_doctor_experience', true);
                $price      = get_post_meta(get_the_ID(), '_doctor_price', true);
                $rating     = get_post_meta(get_the_ID(), '_doctor_rating', true);
                $specs      = get_the_terms(get_the_ID(), 'specialization');
                ?>

                <article class="doctor-card">
                    <a href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail('medium'); ?>
                    </a>

                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>

                    <?php if ($specs): ?>
                        <div class="doctor-specs">
                            <?= esc_html(implode(', ', wp_list_pluck(array_slice($specs, 0, 2), 'name'))); ?>
                        </div>
                    <?php endif; ?>

                    <div class="doctor-meta">
                        <span><?= __('Experience:', 'doctors'); ?> <?= esc_html($experience); ?></span>
                        <span><?= __('Price from:', 'doctors'); ?> <?= esc_html($price); ?></span>
                        <span><?= __('Rating:', 'doctors'); ?> <?= esc_html($rating); ?></span>
                    </div>
                </article>

            <?php endwhile; ?>
        </div>

        <div class="pagination">
            <?php
                echo paginate_links([
                    'current'  => max(1, get_query_var('paged')),
                    'total'    => $wp_query->max_num_pages,
                    'add_args' => $_GET,
                    'type'     => 'list', // вернёт <ul class="page-numbers">...</ul>
                    'before_page_number' => '<span class="page-number">', // можно добавить span вокруг номера
                    'after_page_number'  => '</span>',
                ]);
        ?>
        </div>


    <?php else: ?>
        <p><?php _e('No doctors found', 'doctors'); ?></p>
    <?php endif; ?>
    </main>


<?php get_footer(); ?>
