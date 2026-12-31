<?php
/**
 * Comments.
 *
 * @package ChaitanyaCoachways
 */

defined( 'ABSPATH' ) || exit;

// Do not load for password-protected posts until the password is entered.
if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="cc-comments">

	<?php if ( have_comments() ) : ?>

		<h2 class="cc-h4">
			<?php
			$cc_count = (int) get_comments_number();

			printf(
				esc_html(
					/* translators: %s: comment count. */
					_n( '%s comment', '%s comments', $cc_count, 'chaitanya-coachways' )
				),
				esc_html( number_format_i18n( $cc_count ) )
			);
			?>
		</h2>

		<ol class="cc-comments__list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
					'callback'    => 'cc_comment_markup',
				)
			);
			?>
		</ol>

		<?php
		the_comments_pagination(
			array(
				'class'     => 'cc-pagination',
				'prev_text' => esc_html__( 'Previous', 'chaitanya-coachways' ),
				'next_text' => esc_html__( 'Next', 'chaitanya-coachways' ),
			)
		);
		?>

	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="cc-post__meta"><?php esc_html_e( 'Comments are closed.', 'chaitanya-coachways' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply'        => esc_html__( 'Leave a comment', 'chaitanya-coachways' ),
			'title_reply_before' => '<h2 class="cc-h4">',
			'title_reply_after'  => '</h2>',
			'class_submit'       => 'submit cc-btn',
		)
	);
	?>

</div>
