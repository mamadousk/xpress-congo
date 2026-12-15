<?php
/**
 * Carte d'article réutilisable.
 *
 * @package Xpress_Congo
 */

$xc_ratio = isset( $args['ratio'] ) ? $args['ratio'] : '16x9';
$xc_words = isset( $args['words'] ) ? (int) $args['words'] : 18;
?>
<article <?php post_class( 'xc-card' ); ?>>
	<?php xc_thumbnail( 'xc-card', $xc_ratio ); ?>
	<?php echo xc_category_link(); ?>
	<h3 class="xc-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
	<?php xc_the_excerpt( $xc_words ); ?>
	<div class="xc-meta">
		<?php echo xc_date(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<span class="xc-meta__sep">·</span>
		<span><?php echo esc_html( xc_reading_time() ); ?></span>
	</div>
</article>
