<?php
/**
 * Liste d'articles (blog, archives, rubriques).
 *
 * @package Xpress_Congo
 */

get_header();
?>

<main id="xc-content" class="xc-main">
	<div class="xc-container">

		<header class="xc-page-head">
			<?php if ( is_category() || is_tag() || is_tax() ) : ?>
				<span class="xc-kicker"><?php esc_html_e( 'Rubrique', 'xpress-congo' ); ?></span>
				<h1><?php single_term_title(); ?></h1>
				<?php
				$xc_desc = term_description();
				if ( $xc_desc ) :
					?>
					<div class="xc-page-head__desc"><?php echo wp_kses_post( $xc_desc ); ?></div>
					<?php
				endif;
				?>
			<?php elseif ( is_search() ) : ?>
				<span class="xc-kicker"><?php esc_html_e( 'Recherche', 'xpress-congo' ); ?></span>
				<h1><?php printf( esc_html__( 'Résultats pour « %s »', 'xpress-congo' ), esc_html( get_search_query() ) ); ?></h1>
				<p class="xc-page-head__desc">
					<?php
					global $wp_query;
					printf(
						/* translators: %d: nombre de résultats */
						esc_html( _n( '%d article trouvé.', '%d articles trouvés.', (int) $wp_query->found_posts, 'xpress-congo' ) ),
						(int) $wp_query->found_posts
					);
					?>
				</p>
			<?php elseif ( is_author() ) : ?>
				<span class="xc-kicker"><?php esc_html_e( 'Auteur', 'xpress-congo' ); ?></span>
				<h1><?php the_archive_title(); ?></h1>
				<?php if ( get_the_author_meta( 'description' ) ) : ?>
					<p class="xc-page-head__desc"><?php echo esc_html( get_the_author_meta( 'description' ) ); ?></p>
				<?php endif; ?>
			<?php elseif ( is_home() ) : ?>
				<h1><?php esc_html_e( 'Toutes les actualités', 'xpress-congo' ); ?></h1>
				<p class="xc-page-head__desc"><?php esc_html_e( 'L\'ensemble des publications de la rédaction, de la plus récente à la plus ancienne.', 'xpress-congo' ); ?></p>
			<?php else : ?>
				<h1><?php the_archive_title(); ?></h1>
				<?php the_archive_description( '<div class="xc-page-head__desc">', '</div>' ); ?>
			<?php endif; ?>
		</header>

		<?php if ( have_posts() ) : ?>

			<?php if ( is_search() ) : ?>
				<div style="max-width:640px;margin-bottom:32px;"><?php get_search_form(); ?></div>
			<?php endif; ?>

			<div class="xc-grid-3">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/card', null, array( 'words' => 18 ) );
				endwhile;
				?>
			</div>

			<?php xc_pagination(); ?>

		<?php else : ?>
			<div class="xc-empty">
				<h2><?php esc_html_e( 'Aucun article pour le moment', 'xpress-congo' ); ?></h2>
				<p><?php esc_html_e( 'Essayez une autre recherche ou revenez plus tard : la rédaction publie régulièrement.', 'xpress-congo' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>

	</div>
</main>

<?php
get_footer();
