<?php
/**
 * Komentar
 *
 * @package Damarbirawa_V2
 */

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="dbv2-comments">

	<?php if ( have_comments() ) : ?>
		<h2 class="dbv2-comments-title">
			<?php
			$count = get_comments_number();
			/* translators: %s: jumlah komentar */
			printf( esc_html( _n( '%s Komentar', '%s Komentar', $count, 'damarbirawa-v2' ) ), esc_html( number_format_i18n( $count ) ) );
			?>
		</h2>

		<ol class="dbv2-comment-list">
			<?php
			wp_list_comments( array(
				'style'       => 'ol',
				'avatar_size' => 44,
				'short_ping'  => true,
			) );
			?>
		</ol>

		<?php
		the_comments_navigation( array(
			'prev_text' => '&larr;',
			'next_text' => '&rarr;',
		) );

		if ( ! comments_open() ) :
			?>
			<p class="dbv2-no-comments"><?php esc_html_e( 'Komentar ditutup.', 'damarbirawa-v2' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	comment_form( array(
		'title_reply'        => __( 'Tinggalkan Komentar', 'damarbirawa-v2' ),
		'label_submit'       => __( 'Kirim Komentar', 'damarbirawa-v2' ),
		'class_submit'       => 'dbv2-btn dbv2-btn-primary',
		'comment_notes_before' => '',
	) );
	?>
</div>
