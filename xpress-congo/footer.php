<?php
/**
 * Pied de page.
 *
 * @package Xpress_Congo
 */
?>
	<?php
	// Dernier rectangle avant le pied de page (désactivé sur les articles).
	xc_ad( 'before_footer' );
	?>

	<footer class="xc-footer">
		<div class="xc-container">
			<div class="xc-footer__top">
				<div class="xc-footer__brand">
					<a class="xc-brand__text" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<span class="xc-brand__words">
							<span class="xc-brand__name">Xpress <span>Congo</span></span>
							<span class="xc-brand__tagline"><?php esc_html_e( 'L\'information avec clarté. La confiance dans la durée.', 'xpress-congo' ); ?></span>
						</span>
					</a>
					<p><?php esc_html_e( 'Média numérique né à Kinshasa. Nous couvrons la RDC, l\'Afrique et le monde avec une exigence : vérifier avant de publier.', 'xpress-congo' ); ?></p>
					<?php echo xc_social_icons(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>

				<div>
					<h2 class="xc-footer__title"><?php esc_html_e( 'Rubriques', 'xpress-congo' ); ?></h2>
					<?php
					wp_nav_menu( array(
						'theme_location' => 'footer_1',
						'container'      => false,
						'menu_class'     => 'xc-footer__list',
						'depth'          => 1,
						'fallback_cb'    => 'wp_list_categories',
					) );
					?>
				</div>

				<div>
					<h2 class="xc-footer__title"><?php esc_html_e( 'Le média', 'xpress-congo' ); ?></h2>
					<?php
					wp_nav_menu( array(
						'theme_location' => 'footer_2',
						'container'      => false,
						'menu_class'     => 'xc-footer__list',
						'depth'          => 1,
						'fallback_cb'    => false,
					) );
					?>
					<ul>
						<li><a href="<?php echo esc_url( 'mailto:' . xc_opt( 'xc_contact_email', 'contact@xpresscongo.com' ) ); ?>"><?php echo esc_html( xc_opt( 'xc_contact_email', 'contact@xpresscongo.com' ) ); ?></a></li>
					</ul>
				</div>

				<div>
					<h2 class="xc-footer__title"><?php esc_html_e( 'Recevoir l\'essentiel', 'xpress-congo' ); ?></h2>
					<p class="xc-footer__note"><?php esc_html_e( 'Un e-mail le matin : les faits confirmés, le contexte, et ce qu\'il faut suivre.', 'xpress-congo' ); ?></p>
					<form class="xc-footer__newsletter" action="<?php echo esc_url( xc_opt( 'xc_newsletter_url', '#newsletter' ) ); ?>" method="post">
						<label class="xc-sr-only" for="xc-footer-email"><?php esc_html_e( 'Adresse e-mail', 'xpress-congo' ); ?></label>
						<input id="xc-footer-email" type="email" name="email" placeholder="<?php esc_attr_e( 'votre@email.com', 'xpress-congo' ); ?>" required>
						<button type="submit" class="xc-btn xc-btn--primary"><?php esc_html_e( 'Je m\'inscris', 'xpress-congo' ); ?></button>
					</form>
				</div>
			</div>

			<div class="xc-footer__bottom">
				<span>© <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> — <?php esc_html_e( 'Tous droits réservés.', 'xpress-congo' ); ?></span>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'legal',
					'container'      => 'div',
					'container_class'=> 'xc-footer__legal',
					'menu_class'     => 'xc-footer__legal-list',
					'depth'          => 1,
					'fallback_cb'    => false,
				) );
				?>
			</div>
		</div>
	</footer>
</div><!-- #page -->

<button type="button" class="xc-to-top" aria-label="<?php esc_attr_e( 'Revenir en haut de la page', 'xpress-congo' ); ?>">
	<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
	<span class="xc-sr-only"><?php esc_html_e( 'Haut de page', 'xpress-congo' ); ?></span>
</button>

<?php wp_footer(); ?>
</body>
</html>
