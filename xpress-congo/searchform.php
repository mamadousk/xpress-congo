<?php
/**
 * Formulaire de recherche.
 *
 * @package Xpress_Congo
 */
?>
<form role="search" method="get" class="xc-form-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="xc-sr-only" for="xc-s-<?php echo esc_attr( wp_unique_id() ); ?>"><?php esc_html_e( 'Rechercher sur le site', 'xpress-congo' ); ?></label>
	<input type="search" id="xc-s-<?php echo esc_attr( wp_unique_id() ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Rechercher un sujet, un pays, une personnalité…', 'xpress-congo' ); ?>">
	<button type="submit" class="xc-btn xc-btn--primary"><?php esc_html_e( 'Rechercher', 'xpress-congo' ); ?></button>
</form>
