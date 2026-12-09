<?php
/**
 * Comments template.
 *
 * @package Hotmess_Sweets
 */

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="hs-comments">

	<?php if ( have_comments() ) : ?>
		<h2 class="hs-comments-title">
			<?php
			$hotmess_sweets_comment_count = get_comments_number();
			if ( '1' === $hotmess_sweets_comment_count ) {
				printf(
					/* translators: 1: post title */
					esc_html__( 'One thought on “%1$s”', 'hotmess-sweets' ),
					'<span>' . esc_html( get_the_title() ) . '</span>' // phpcs:ignore WordPress.Security.EscapeOutput
				);
			} else {
				printf(
					/* translators: 1: comment count, 2: post title */
					esc_html( _nx( '%1$s thought on “%2$s”', '%1$s thoughts on “%2$s”', $hotmess_sweets_comment_count, 'comments title', 'hotmess-sweets' ) ),
					esc_html( number_format_i18n( $hotmess_sweets_comment_count ) ),
					'<span>' . esc_html( get_the_title() ) . '</span>' // phpcs:ignore WordPress.Security.EscapeOutput
				);
			}
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
					'avatar_size' => 56,
				)
			);
			?>
		</ol>

		<?php
		the_comments_navigation(
			array(
				'prev_text' => esc_html__( '← Older comments', 'hotmess-sweets' ),
				'next_text' => esc_html__( 'Newer comments →', 'hotmess-sweets' ),
			)
		);

		if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) :
			?>
			<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'hotmess-sweets' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'class_form'    => 'hs-form hs-comment-form',
			'title_reply'   => esc_html__( 'Leave a sweet comment', 'hotmess-sweets' ),
			'label_submit'  => esc_html__( 'Send it 🍬', 'hotmess-sweets' ),
		)
	);
	?>

</div>