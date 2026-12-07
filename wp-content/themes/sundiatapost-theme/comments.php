<?php
/**
 * Comments: the list of responses and the reply form.
 * Shown only where comments are open or already exist (Settings → Discussion, or per post).
 *
 * @package sundiatapost
 */

if ( post_password_required() ) {
	return;
}
?>

<section id="comments" class="sp-comments" aria-labelledby="sp-comments-title">
	<?php if ( have_comments() ) : ?>
		<h2 id="sp-comments-title" class="t-headline-md">
			<?php
			$sp_count = get_comments_number();
			/* translators: %s: number of responses */
			printf( esc_html( _n( '%s response', '%s responses', $sp_count, 'sundiatapost' ) ), esc_html( number_format_i18n( $sp_count ) ) );
			?>
		</h2>

		<ol class="sp-comment-list">
			<?php
			wp_list_comments( array(
				'style'       => 'ol',
				'short_ping'  => true,
				'avatar_size' => 40,
			) );
			?>
		</ol>

		<?php
		the_comments_navigation( array(
			'prev_text' => __( 'Older responses', 'sundiatapost' ),
			'next_text' => __( 'Newer responses', 'sundiatapost' ),
		) );
		?>

		<?php if ( ! comments_open() ) : ?>
			<p class="sp-comments__closed t-body-md c-muted"><?php esc_html_e( 'Responses are closed.', 'sundiatapost' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	comment_form( array(
		'title_reply'          => have_comments() ? __( 'Add a response', 'sundiatapost' ) : __( 'Respond to this essay', 'sundiatapost' ),
		'title_reply_before'   => '<h2 id="reply-title" class="comment-reply-title t-headline-md">',
		'title_reply_after'    => '</h2>',
		'class_submit'         => 'sp-btn sp-btn--primary',
		'label_submit'         => __( 'Post response', 'sundiatapost' ),
		'comment_notes_after'  => '',
	) );
	?>
</section>
