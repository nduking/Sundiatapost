<?php get_header(); ?>

<?php
/**
 * Front Page – Hero + Dynamic Featured Sections
 *
 * The homepage shows a hero banner (static content) followed by one
 * section per "Featured Category" selected in the Customizer. Each section
 * displays the three most recent posts (or products) that belong to the
 * taxonomy term.
 */

// ---------- HERO ----------
$hero_title   = get_bloginfo( 'name' ); // e.g. "Sovereignty Call"
$hero_tagline = get_option( 'sundiatapost_hero_tagline', 'Ideas That Govern – A Monthly Deep‑Dive into Statehood, Governance & Africa’s Future' );
$hero_copy    = get_option( 'sundiatapost_hero_copy', 'A premium intellectual publishing platform delivering one rigorously‑researched article every month.' );
?>
<div class="hero">
    <h1><?php echo esc_html( $hero_title ); ?></h1>
    <p><?php echo esc_html( $hero_tagline ); ?></p>
    <p><?php echo esc_html( $hero_copy ); ?></p>
    <a href="#featured-0" class="btn-primary">Read This Month’s Edition</a>
</div>

<?php
// ---------- FETCH Selected Featured Categories ----------
$csv = get_theme_mod( 'sundiatapost_home_categories', '' ); // stored as CSV of term IDs
$selected_ids = array_filter( array_map( 'trim', explode( ',', $csv ) ) );

if ( empty( $selected_ids ) ) {
    // Fallback – show the default "monthly_product" category if nothing is set.
    $selected_ids = array();
    $default_term = get_term_by( 'slug', 'monthly-product', 'featured' );
    if ( $default_term ) {
        $selected_ids[] = $default_term->term_id;
    }
}

$section_index = 0;
foreach ( $selected_ids as $term_id ) {
    $term = get_term_by( 'id', $term_id, 'featured' );
    if ( ! $term || is_wp_error( $term ) ) continue;

    // Query latest 3 posts or products belonging to this term (both post types).
    $q = new WP_Query( array(
        'post_type'      => array( 'post', 'product' ),
        'posts_per_page' => 3,
        'tax_query'      => array(
            array(
                'taxonomy' => 'featured',
                'field'    => 'term_id',
                'terms'    => $term_id,
            ),
        ),
    ) );
    if ( $q->have_posts() ) :
?>
<section id="featured-<?php echo $section_index; ?>" class="carousel">
    <h2><?php echo esc_html( $term->name ); ?></h2>
    <?php while ( $q->have_posts() ) : $q->the_post(); ?>
    <article class="carousel-item">
        <?php if ( has_post_thumbnail() ) : ?>
            <a href="<?php the_permalink(); ?>">
                <?php the_post_thumbnail( 'medium' ); ?>
            </a>
        <?php endif; ?>
        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <p><?php echo wp_trim_words( get_the_excerpt(), 20 ); ?></p>
        <a href="<?php the_permalink(); ?>" class="btn-primary">Read More</a>
    </article>
    <?php endwhile; wp_reset_postdata(); ?>
</section>
<?php
    endif; // have posts
    $section_index++;
}
?>

<?php get_footer(); ?>
