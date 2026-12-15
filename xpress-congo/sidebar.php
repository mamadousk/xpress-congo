<?php
/**
 * Colonne latérale.
 *
 * @package Xpress_Congo
 */

if ( ! is_active_sidebar( 'sidebar-article' ) ) {
	$xc_recent = new WP_Query( array(
		'posts_per_page'      => 5,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	) );
	?>
	<aside class="xc-sidebar" aria-label="<?php esc_attr_e( 'Colonne latérale', 'xpress-congo' ); ?>">
		<section class="xc-widget">
			<h2 class="xc-widget__title"><?php esc_html_e( 'À la une', 'xpress-congo' ); ?></h2>
			<ul>
				<?php
				while ( $xc_recent->have_posts() ) :
					$xc_recent->the_post();
					?>
					<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</ul>
		</section>
		<div class="xc-ad"><?php esc_html_e( 'Emplacement publicitaire — 300 × 250', 'xpress-congo' ); ?></div>
	</aside>
	<?php
	return;
}
?>
<aside class="xc-sidebar" aria-label="<?php esc_attr_e( 'Colonne latérale', 'xpress-congo' ); ?>">
	<?php dynamic_sidebar( 'sidebar-article' ); ?>
</aside>
