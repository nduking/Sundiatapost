<?php
/**
 * Category desk — Sovereignty Call.
 *
 * @package sundiatapost
 */

get_header();

$sp_term  = get_queried_object();
$sp_paged = max( 1, (int) get_query_var( 'paged' ) );
$sp_desc  = term_description( $sp_term );
?>

<main id="sp-main" class="sp-main">

	<section class="sp-page-header">
		<div class="sp-container sp-stack-md">
			<nav class="sp-breadcrumb t-mono-sm" aria-label="<?php esc_attr_e( 'Breadcrumb', 'sundiatapost' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'sundiatapost' ); ?></a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( sp_editions_url() ); ?>"><?php esc_html_e( 'Archive', 'sundiatapost' ); ?></a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php echo esc_html( single_cat_title( '', false ) ); ?></span>
			</nav>

			<div class="sp-page-header__row">
				<div class="sp-stack-xs">
					<span class="sp-kicker"><?php esc_html_e( 'Category Desk', 'sundiatapost' ); ?></span>
					<h1 class="t-display t-balance"><?php echo esc_html( single_cat_title( '', false ) ); ?></h1>
					<?php if ( $sp_desc ) : ?>
						<div class="t-body-lg c-muted t-pretty sp-prose-width"><?php echo wp_kses_post( $sp_desc ); ?></div>
					<?php endif; ?>
				</div>
			</div>
			<?php get_template_part( 'template-parts/topic-tabs', null, array( 'current' => $sp_term->term_id, 'limit' => 4 ) ); ?>
		</div>
	</section>

	<?php if ( have_posts() ) : ?>

		<?php if ( 1 === $sp_paged ) : the_post(); $sp_edition = sp_edition_label(); ?>
			<section class="sp-container sp-section sp-section--first" aria-labelledby="sp-cat-lead-heading">
				<div class="sp-section-head sp-section-head--center">
					<div class="sp-stack-xs">
						<span class="sp-kicker"><?php esc_html_e( 'Category Lead Article', 'sundiatapost' ); ?></span>
						<h2 id="sp-cat-lead-heading" class="t-headline-lg"><?php esc_html_e( 'Featured Analysis', 'sundiatapost' ); ?></h2>
					</div>
					<?php if ( $sp_edition ) : ?><span class="sp-badge"><?php echo esc_html( $sp_edition ); ?></span><?php endif; ?>
				</div>
				<?php get_template_part( 'template-parts/card-lead', null, array( 'cta' => __( 'Read Lead Article', 'sundiatapost' ) ) ); ?>
			</section>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<section class="sp-container sp-section sp-section--last" aria-labelledby="sp-cat-posts-heading">
				<div class="sp-section-head">
					<div class="sp-stack-xs">
						<span class="sp-kicker"><?php esc_html_e( 'Desk Briefings', 'sundiatapost' ); ?></span>
						<h2 id="sp-cat-posts-heading" class="t-headline-lg"><?php /* translators: %s: category */ echo esc_html( sprintf( __( 'More in %s', 'sundiatapost' ), single_cat_title( '', false ) ) ); ?></h2>
					</div>
					<span class="t-mono-sm c-outline">
						<?php
						$sp_more = max( 0, (int) $wp_query->found_posts - 1 );
						/* translators: %d: number of briefings */
						echo esc_html( sprintf( _n( '%d Briefing', '%d Briefings', $sp_more, 'sundiatapost' ), $sp_more ) );
						?>
					</span>
				</div>
				<div class="sp-grid sp-grid--3">
					<?php while ( have_posts() ) : the_post(); ?>
						<?php get_template_part( 'template-parts/card-brief' ); ?>
					<?php endwhile; ?>
				</div>
				<?php get_template_part( 'template-parts/pagination' ); ?>
			</section>
		<?php else : ?>
			<div style="padding-bottom:var(--sp-section-lg)"></div>
		<?php endif; ?>

	<?php else : ?>
		<section class="sp-container sp-section sp-section--first sp-section--last">
			<div class="sp-card sp-empty">
				<h2 class="t-title-lg"><?php esc_html_e( 'No briefings on this desk yet', 'sundiatapost' ); ?></h2>
				<a href="<?php echo esc_url( sp_editions_url() ); ?>" class="sp-link-arrow"><span><?php esc_html_e( 'Browse the archive', 'sundiatapost' ); ?></span><?php echo sp_icon( 'arrow_forward' ); ?></a>
			</div>
		</section>
	<?php endif; ?>

</main>

<?php get_footer(); ?>
