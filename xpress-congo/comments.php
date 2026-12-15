<?php
/**
 * Commentaires.
 *
 * @package Xpress_Congo
 */

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="xc-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="xc-section__title" style="font-size:1.1rem;">
			<?php
			$xc_count = get_comments_number();
			printf(
				esc_html( _n( '%s commentaire', '%s commentaires', $xc_count, 'xpress-congo' ) ),
				esc_html( number_format_i18n( $xc_count ) )
			);
			?>
		</h2>
		<ol class="comment-list">
			<?php
			wp_list_comments( array(
				'style'      => 'ol',
				'short_ping' => true,
				'avatar_size'=> 40,
			) );
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php
	comment_form( array(
		'title_reply'        => __( 'Laisser un commentaire', 'xpress-congo' ),
		'comment_notes_before' => '<p style="font-size:.82rem;color:#616d7e;">' . esc_html__( 'Les commentaires sont modérés. Les insultes, menaces et propos haineux ne sont pas publiés.', 'xpress-congo' ) . '</p>',
	) );
	?>
</div>
