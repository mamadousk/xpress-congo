<?php
/**
 * Page 404.
 *
 * @package Xpress_Congo
 */

get_header();
?>

<main id="xc-content" class="xc-main">
	<div class="xc-container">
		<div class="xc-empty" style="max-width:720px;margin-inline:auto;">
			<span class="xc-kicker"><?php esc_html_e( 'Erreur 404', 'xpress-congo' ); ?></span>
			<h1 style="font-size:clamp(2rem,6vw,3.4rem);margin:10px 0;"><?php esc_html_e( 'Cette page n\'existe pas', 'xpress-congo' ); ?></h1>
			<p><?php esc_html_e( 'Le lien est peut-être erroné, ou l\'article a été déplacé. Voici comment retrouver votre chemin.', 'xpress-congo' ); ?></p>
			<div style="max-width:520px;margin:22px auto;"><?php get_search_form(); ?></div>
			<a class="xc-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Retour à l\'accueil', 'xpress-congo' ); ?></a>
		</div>

		<?php
		$xc_latest = new WP_Query( array( 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
		if ( $xc_latest->have_posts() ) :
			?>
			<section class="xc-section">
				<div class="xc-section__head">
					<h2 class="xc-section__title"><?php esc_html_e( 'Dernières actualités', 'xpress-congo' ); ?></h2>
				</div>
				<div class="xc-grid-3">
					<?php
					while ( $xc_latest->have_posts() ) :
						$xc_latest->the_post();
						get_template_part( 'template-parts/card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</section>
			<?php
		endif;
		?>
	</div>
</main>

<?php
get_footer();
