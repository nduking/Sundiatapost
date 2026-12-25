<?php
/**
 * Homepage — Sovereignty Call.
 *
 * The sections live in template-parts/home/. Which of them show, their order and all
 * their text are set in Appearance → Customize → Homepage (see inc/customizer.php).
 *
 * @package sundiatapost
 */

get_header();
?>

<main id="sp-main" class="sp-main">

	<?php
	foreach ( sp_home_visible_sections() as $sp_home_section ) {
		sp_home_render_section( $sp_home_section );
	}
	?>

</main>

<?php get_footer(); ?>
