<?php
/**
 * Template Name: Specializations Page
 */
get_header();

$terms = get_terms([
    'taxonomy' => 'specialization',
    'hide_empty' => false,
]);

if (empty($terms) || is_wp_error($terms)) {
    return '<p>No specializations found</p>';
}

$out = '<ul class="specializations-list">';
foreach ($terms as $term) {
    $out .= sprintf(
        '<li><a href="%s">%s</a></li>',
        esc_url(get_term_link($term)),
        esc_html($term->name)
    );
}
$out .= '</ul>';

?>

	<main id="primary" class="site-main">

        <?php echo $out; ?>

	</main><!-- #main -->

<?php
// get_sidebar();
get_footer();
