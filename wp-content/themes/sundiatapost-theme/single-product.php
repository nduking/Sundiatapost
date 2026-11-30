<?php
/**
 * Template: Single Product
 * Shows a product (custom post type "product") and runs the PressPaywall filter
 * so only allowed readers see the full article.
 */

get_header(); ?>

<article id="product-<?php the_ID(); ?>" <?php post_class(); ?>>

    <?php if ( has_post_thumbnail() ) : ?>
        <figure>
            <?php the_post_thumbnail( 'large' ); ?>
        </figure>
    <?php endif; ?>

    <header class="entry-header">
        <h1 class="entry-title"><?php the_title(); ?></h1>
    </header>

    <div class="entry-content">
        <?php
        // Apply the PressPaywall content filter if the plugin is active.
        if ( class_exists( 'PressPaywall' ) ) {
            echo apply_filters( 'the_content', get_the_content() );
        } else {
            the_content();
        }
        ?>
    </div>

    <?php
    // Optional: price & purchase link (populate via ACF or native meta).
    $price = get_post_meta( get_the_ID(), '_product_price', true );
    $link  = get_post_meta( get_the_ID(), '_product_link', true );
    ?>
    <?php if ( $price ) : ?>
        <p class="price"><strong>Price:</strong> <?php echo esc_html( $price ); ?></p>
    <?php endif; ?>

    <?php if ( $link ) : ?>
        <a href="<?php echo esc_url( $link ); ?>" class="btn-primary">Buy / Subscribe</a>
    <?php endif; ?>

</article>

<?php get_footer(); ?>
