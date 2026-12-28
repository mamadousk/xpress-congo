<?php
/**
 * Page d'accueil éditoriale.
 *
 * @package Xpress_Congo
 */

get_header();

$xc_sticky  = get_option( 'sticky_posts' );
$xc_lead_q  = array(
	'posts_per_page'      => 1,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
	'post_status'         => 'publish',
);
if ( ! empty( $xc_sticky ) ) {
	$xc_lead_q['post__in'] = $xc_sticky;
}
$xc_lead      = new WP_Query( $xc_lead_q );
$xc_lead_id   = $xc_lead->have_posts() ? (int) $xc_lead->posts[0]->ID : 0;
$xc_exclude   = $xc_lead_id ? array( $xc_lead_id ) : array();
$xc_secondary = new WP_Query( array(
	'posts_per_page'      => 7,
	'post__not_in'        => $xc_exclude,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
	'post_status'         => 'publish',
) );

// Rubriques réellement présentes sur le site (toutes, dans l'ordre éditorial du thème).
$xc_sections = array_slice( xc_site_categories( true ), 0, 7 );

/**
 * Affiche une section de rubrique si des articles existent.
 *
 * @param string $slug     Slug de la catégorie.
 * @param string $label    Titre affiché.
 * @param int    $count    Nombre d'articles.
 * @param string $layout   'grid' ou 'split'.
 * @param bool   $with_ad  Insère une annonce native dans la grille (1 par page).
 */
function xc_home_section( $slug, $label, $count = 3, $layout = 'grid', $with_ad = false ) {
	// Accepte un slug, puis se rabat sur le nom de la rubrique (les installations
	// n'ont pas toujours les slugs attendus : « affaires » vs « economie »…).
	$cat = get_category_by_slug( (string) $slug );
	if ( ! $cat ) {
		$cat = xc_find_category( array( $slug, $label ) );
	}
	if ( ! $cat || is_wp_error( $cat ) ) {
		return;
	}
	$q = new WP_Query( array(
		'cat'                 => $cat->term_id,
		'posts_per_page'      => $count,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'post_status'         => 'publish',
	) );
	if ( ! $q->have_posts() ) {
		return;
	}
	?>
	<section class="xc-section xc-cat--<?php echo esc_attr( $slug ); ?>">
		<div class="xc-section__head">
			<h2 class="xc-section__title"><?php echo esc_html( $label ); ?></h2>
			<a class="xc-section__more" href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"><?php esc_html_e( 'Tout voir', 'xpress-congo' ); ?> <span aria-hidden="true">→</span></a>
		</div>

		<?php if ( 'split' === $layout ) : ?>
			<div class="xc-split">
				<div class="xc-grid-2">
					<?php
					$i = 0;
					while ( $q->have_posts() ) :
						$q->the_post();
						$i++;
						if ( $i <= 2 ) :
							?>
							<article <?php post_class( 'xc-card' ); ?>>
								<?php xc_thumbnail( 'xc-card', '16x9' ); ?>
								<?php echo xc_category_link(); ?>
								<h3 class="xc-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<?php xc_the_excerpt( 16 ); ?>
								<div class="xc-meta"><?php echo xc_date(); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="xc-meta__sep">·</span><?php echo esc_html( xc_reading_time() ); ?></div>
							</article>
							<?php
						else :
							if ( 3 === $i ) {
								echo '<ul class="xc-list">';
							}
							?>
							<li>
								<h4 class="xc-list__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
								<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
							</li>
							<?php
						endif;
					endwhile;
					if ( $i >= 3 ) {
						echo '</ul>';
					}
					?>
				</div>
				<aside class="xc-side-bar">
					<aside class="xc-widget">
				<h3 class="xc-widget__title"><?php esc_html_e( 'Les plus lus', 'xpress-congo' ); ?></h3>
				<ol class="xc-numbered">
					<?php
					$xc_pop = new WP_Query( array(
						'cat'                 => $cat->term_id,
						'posts_per_page'      => 4,
						'orderby'             => 'comment_count',
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
					) );
					while ( $xc_pop->have_posts() ) :
						$xc_pop->the_post();
						?>
						<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</ol>
			</aside>
				</aside>
			</div>
		<?php else : ?>
			<div class="xc-grid-3">
				<?php
				$n = 0;
				while ( $q->have_posts() ) :
					$q->the_post();
					$n++;
					?>
					<article <?php post_class( 'xc-card' ); ?>>
						<?php xc_thumbnail( 'xc-card', '16x9' ); ?>
						<?php echo xc_category_link(); ?>
						<h3 class="xc-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<?php xc_the_excerpt( 18 ); ?>
						<div class="xc-meta"><?php echo xc_date(); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="xc-meta__sep">·</span><?php echo esc_html( xc_reading_time() ); ?></div>
					</article>
					<?php
					// Annonce native insérée entre deux cartes (xc_ad limite à une par page).
					if ( $with_ad && 2 === $n ) {
						xc_ad( 'feed' );
					}
				endwhile;
				?>
			</div>
		<?php endif; ?>
	</section>
	<?php
	wp_reset_postdata();
}
?>

<main id="xc-content" class="xc-main">
	<div class="xc-container">

		<?php if ( ! $xc_lead->have_posts() && ! $xc_secondary->have_posts() ) : ?>
			<div class="xc-empty">
				<h2><?php esc_html_e( 'Votre site est prêt à publier', 'xpress-congo' ); ?></h2>
				<p><?php esc_html_e( 'Publiez votre premier article dans « Articles » pour voir apparaître la une, les rubriques et le bandeau d\'actualité.', 'xpress-congo' ); ?></p>
				<a class="xc-btn xc-btn--primary" href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>"><?php esc_html_e( 'Écrire un article', 'xpress-congo' ); ?></a>
			</div>
		<?php else : ?>

			<div class="xc-front-hero">
				<?php
				if ( $xc_lead->have_posts() ) :
					while ( $xc_lead->have_posts() ) :
						$xc_lead->the_post();
						?>
						<article <?php post_class( 'xc-lead' ); ?>>
							<a class="xc-lead__figure" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
								<?php xc_thumbnail( 'xc-hero', '16x9', false ); ?>
							</a>
							<div class="xc-lead__body">
								<?php echo xc_category_link(); ?>
								<h1 class="xc-lead__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
								<?php $xc_dek = get_the_excerpt(); ?>
								<?php if ( $xc_dek ) : ?>
									<p class="xc-lead__excerpt"><?php echo esc_html( wp_trim_words( $xc_dek, 26, '…' ) ); ?></p>
								<?php endif; ?>
								<div class="xc-meta">
									<?php echo xc_date(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
									<span class="xc-meta__sep">·</span>
									<span><?php echo esc_html( xc_reading_time() ); ?></span>
									<?php if ( xc_is_sponsored() ) : ?>
										<span class="xc-meta__sep">·</span>
										<?php xc_sponsored_badge(); ?>
									<?php endif; ?>
								</div>
							</div>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
				endif;
				?>

				<div class="xc-side-stack">
					<?php
					$xc_i = 0;
					while ( $xc_secondary->have_posts() && $xc_i < 4 ) :
						$xc_secondary->the_post();
						$xc_i++;
						?>
						<article <?php post_class( 'xc-side-card' ); ?>>
							<?php xc_thumbnail( 'xc-thumb', '1x1' ); ?>
							<div>
								<?php echo xc_category_link(); ?>
								<h2 class="xc-side-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<div class="xc-meta"><span><?php echo esc_html( get_the_time( 'H\hi' ) ); ?></span></div>
							</div>
						</article>
						<?php
					endwhile;
					?>

					<?php // Rectangle AdSense en bas de la colonne de l'Une. ?>
					<?php xc_ad( 'hero' ); ?>
				</div>
			</div>

			<?php
			// Trois articles suivants.
			if ( $xc_i < 7 ) :
				?>
				<div class="xc-front-secondary">
					<?php
					while ( $xc_secondary->have_posts() && $xc_i < 7 ) :
						$xc_secondary->the_post();
						$xc_i++;
						?>
						<article <?php post_class( 'xc-card' ); ?>>
							<?php xc_thumbnail( 'xc-card', '16x9' ); ?>
							<?php echo xc_category_link(); ?>
							<h3 class="xc-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<?php xc_the_excerpt( 18 ); ?>
							<div class="xc-meta"><?php echo xc_date(); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			<?php endif; ?>

		<?php endif; ?>

		<?php
		// « Top articles » : les plus commentés, hors articles déjà affichés à la une.
		$xc_shown = $xc_exclude;
		foreach ( array_slice( (array) $xc_secondary->posts, 0, 7 ) as $xc_p ) {
			$xc_shown[] = (int) $xc_p->ID;
		}
		$xc_top = new WP_Query( array(
			'posts_per_page'      => 4,
			'post__not_in'        => $xc_shown,
			'orderby'             => 'comment_count',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'post_status'         => 'publish',
		) );
		if ( $xc_top->have_posts() ) :
			$xc_rank = 0;
			?>
			<section class="xc-section xc-top" aria-labelledby="xc-top-title">
				<div class="xc-section__head">
					<h2 class="xc-section__title" id="xc-top-title"><?php esc_html_e( 'Top articles', 'xpress-congo' ); ?></h2>
				</div>
				<ol class="xc-top-list">
					<?php
					while ( $xc_top->have_posts() ) :
						$xc_top->the_post();
						$xc_rank++;
						?>
						<li>
							<span class="xc-top-list__rank" aria-hidden="true"><?php echo esc_html( str_pad( (string) $xc_rank, 2, '0', STR_PAD_LEFT ) ); ?></span>
							<div>
								<?php echo xc_category_link(); ?>
								<h3 class="xc-top-list__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<div class="xc-meta"><?php echo xc_date(); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
							</div>
						</li>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</ol>
			</section>
			<?php
		endif;
		?>

		<?php
		// Les trois premières rubriques : la première en layout « split », la suivante avec l'annonce native.
		foreach ( array_slice( $xc_sections, 0, 3 ) as $xc_i => $xc_sec ) :
			xc_home_section(
				$xc_sec['slug'],
				$xc_sec['label'],
				0 === $xc_i ? 5 : 3,
				0 === $xc_i ? 'split' : 'grid',
				1 === $xc_i
			);
		endforeach;
		?>

		<section class="xc-newsletter" id="newsletter">
			<div class="xc-newsletter__grid">
				<div>
					<span class="xc-badge"><?php esc_html_e( 'Newsletter', 'xpress-congo' ); ?></span>
					<h2><?php echo esc_html( xc_opt( 'xc_newsletter_title', __( 'L\'essentiel de l\'actualité, chaque matin', 'xpress-congo' ) ) ); ?></h2>
					<p><?php echo esc_html( xc_opt( 'xc_newsletter_text', __( 'Recevez la sélection de la rédaction : ce qui est confirmé, ce qui est en cours de vérification, et ce qu\'il faut retenir.', 'xpress-congo' ) ) ); ?></p>
				</div>
				<div>
					<form class="xc-newsletter__form" action="<?php echo esc_url( xc_opt( 'xc_newsletter_url', '#newsletter' ) ); ?>" method="post">
						<label class="xc-sr-only" for="xc-nl-email"><?php esc_html_e( 'Adresse e-mail', 'xpress-congo' ); ?></label>
						<input id="xc-nl-email" type="email" name="email" placeholder="<?php esc_attr_e( 'votre@email.com', 'xpress-congo' ); ?>" required>
						<button type="submit" class="xc-btn xc-btn--primary"><?php esc_html_e( 'S\'inscrire', 'xpress-congo' ); ?></button>
					</form>
					<small><?php esc_html_e( 'Gratuit. Désinscription en un clic. Nous ne partageons jamais votre adresse.', 'xpress-congo' ); ?></small>
				</div>
			</div>
		</section>

		<?php
		// Les rubriques suivantes (elles aussi détectées automatiquement).
		foreach ( array_slice( $xc_sections, 3 ) as $xc_sec ) :
			xc_home_section( $xc_sec['slug'], $xc_sec['label'], 3 );
		endforeach;
		?>

	</div>
</main>

<?php
get_footer();
