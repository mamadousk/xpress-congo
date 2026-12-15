<?php
/**
 * En-tête du site.
 *
 * @package Xpress_Congo
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#0b1f3a">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<script>document.documentElement.className = document.documentElement.className.replace('no-js', 'js');</script>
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
				<span class="xc-topbar__sep" aria-hidden="true"></span>
				<span class="xc-topbar__live"><span class="xc-dot"></span><?php esc_html_e( 'Kinshasa · RDC', 'xpress-congo' ); ?></span>
				<span class="xc-topbar__clock" data-xc-clock aria-hidden="true"></span>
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
							<span class="xc-brand__mark" aria-hidden="true">
								<svg viewBox="0 0 48 48" width="44" height="44" aria-hidden="true">
									<circle cx="24" cy="24" r="21.5" fill="none" stroke="#0b1f3a" stroke-width="3"/>
									<path d="M14 15 L24 24 L34 15" fill="none" stroke="#0b1f3a" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round"/>
									<path d="M14 33 L24 24 L34 33" fill="none" stroke="#f26522" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
							</span>
							<span class="xc-brand__words">
								<span class="xc-brand__name">Xpress <span>Congo</span></span>
								<span class="xc-brand__tagline"><?php esc_html_e( 'L\'information avec clarté', 'xpress-congo' ); ?></span>
							</span>
						</a>
					<?php endif; ?>
				</div>

				<div class="xc-header__actions">
					<a class="xc-btn-subscribe" href="<?php echo esc_url( xc_opt( 'xc_newsletter_url', '#newsletter' ) ); ?>">
						<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 6h18v12H3z"/><path d="m3 7 9 6 9-6"/></svg>
						<?php esc_html_e( 'Newsletter', 'xpress-congo' ); ?>
					</a>
					<button type="button" class="xc-search-toggle" aria-expanded="false" aria-controls="xc-search-panel">
						<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m16.5 16.5 4 4"/></svg>
						<span><?php esc_html_e( 'Rechercher', 'xpress-congo' ); ?></span>
					</button>
					<button type="button" class="xc-menu-toggle" aria-expanded="false" aria-controls="xc-primary-nav">
						<span class="xc-burger" aria-hidden="true"><span></span><span></span><span></span></span>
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
					<a class="xc-nav__live" href="<?php echo esc_url( home_url( '/' ) ); ?>#newsletter">
						<span class="xc-dot"></span><?php esc_html_e( 'S\'abonner', 'xpress-congo' ); ?>
					</a>
				</div>
			</div>
		</nav>
	</header>

	<?php
	// Bandeau « dernières minutes » : défilement infini (voir xc_ticker()).
	xc_ticker();

	// Emplacement AdSense « sous l'en-tête » (bannière large, poussée immédiate).
	xc_ad( 'below_header' );
	?>

	<div class="xc-progress" aria-hidden="true"><span class="xc-progress__bar"></span></div>
