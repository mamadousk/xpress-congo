<?php
/**
 * En-tête du site.
 *
 * @package Xpress_Congo
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#0b1f3a">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#xc-content"><?php esc_html_e( 'Aller au contenu', 'xpress-congo' ); ?></a>

<div id="page" class="xc-site">

	<div class="xc-topbar">
		<div class="xc-container">
			<div class="xc-topbar__left">
				<span class="xc-topbar__date"><?php echo esc_html( ucfirst( date_i18n( 'l j F Y' ) ) ); ?></span>
				<span class="xc-topbar__live"><span class="xc-dot"></span><?php esc_html_e( 'Kinshasa · RDC', 'xpress-congo' ); ?></span>
			</div>
			<div class="xc-topbar__right">
				<?php
				if ( has_nav_menu( 'top' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'top',
						'container'      => false,
						'menu_class'     => 'xc-topbar__menu',
						'depth'          => 1,
						'fallback_cb'    => false,
					) );
				}
				echo xc_social_icons(); // phpcs:ignore WordPress.Security.EscapeOutput
				?>
			</div>
		</div>
	</div>

	<header class="xc-header">
		<div class="xc-container">
			<div class="xc-header__main">
				<div class="xc-brand">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<a class="xc-brand__text" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
							<span class="xc-brand__name">Xpress <span>Congo</span></span>
							<span class="xc-brand__tagline"><?php esc_html_e( 'L\'information avec clarté', 'xpress-congo' ); ?></span>
						</a>
					<?php endif; ?>
				</div>

				<div class="xc-header__actions">
					<a class="xc-btn-subscribe" href="<?php echo esc_url( xc_opt( 'xc_newsletter_url', '#newsletter' ) ); ?>">
						<?php esc_html_e( 'Newsletter', 'xpress-congo' ); ?>
					</a>
					<button type="button" class="xc-search-toggle" aria-expanded="false" aria-controls="xc-search-panel">
						<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m16.5 16.5 4 4"/></svg>
						<span><?php esc_html_e( 'Rechercher', 'xpress-congo' ); ?></span>
					</button>
					<button type="button" class="xc-menu-toggle" aria-expanded="false" aria-controls="xc-primary-nav">
						<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
						<span><?php esc_html_e( 'Menu', 'xpress-congo' ); ?></span>
					</button>
				</div>
			</div>

			<div class="xc-header__search" id="xc-search-panel">
				<?php get_search_form(); ?>
			</div>
		</div>

		<nav class="xc-nav" id="xc-primary-nav" aria-label="<?php esc_attr_e( 'Navigation principale', 'xpress-congo' ); ?>">
			<div class="xc-container">
				<div class="xc-nav__inner">
					<?php
					wp_nav_menu( array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'xc-menu',
						'menu_id'        => 'primary-menu',
						'fallback_cb'    => 'xc_fallback_menu',
					) );
					?>
				</div>
			</div>
		</nav>
	</header>

	<?php
	// Bandeau "dernières minutes" : 4 derniers articles, masqué sur les articles eux-mêmes.
	if ( is_front_page() || is_home() || is_archive() || is_search() ) :
		$xc_ticker = new WP_Query( array(
			'posts_per_page'      => 4,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'post_status'         => 'publish',
		) );
		if ( $xc_ticker->have_posts() ) :
			?>
			<div class="xc-ticker">
				<div class="xc-container">
					<span class="xc-ticker__label">
						<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" aria-hidden="true"><circle cx="12" cy="12" r="6"/></svg>
						<?php echo esc_html( xc_opt( 'xc_ticker_label', __( 'Dernières minutes', 'xpress-congo' ) ) ); ?>
					</span>
					<ul class="xc-ticker__list">
						<?php
						while ( $xc_ticker->have_posts() ) :
							$xc_ticker->the_post();
							?>
							<li>
								<a href="<?php the_permalink(); ?>"><?php echo esc_html( wp_trim_words( get_the_title(), 12, '…' ) ); ?></a>
								<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_time( 'H\hi' ) ); ?></time>
							</li>
							<?php
						endwhile;
						wp_reset_postdata();
						?>
					</ul>
				</div>
			</div>
			<?php
		endif;
	endif;
	?>

	<div class="xc-progress" aria-hidden="true"><span class="xc-progress__bar"></span></div>
