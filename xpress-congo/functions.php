<?php
/**
 * Xpress Congo — fonctions du thème.
 *
 * @package Xpress_Congo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'XC_VERSION', '1.1.4' );

/* -------------------------------------------------------------------------
 * 1. Configuration du thème
 * ---------------------------------------------------------------------- */
function xc_setup() {
	load_theme_textdomain( 'xpress-congo', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 60,
		'width'       => 260,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	add_image_size( 'xc-hero', 1280, 720, true );
	add_image_size( 'xc-card', 720, 450, true );
	add_image_size( 'xc-thumb', 300, 300, true );

	register_nav_menus( array(
		'primary' => __( 'Menu principal (rubriques)', 'xpress-congo' ),
		'top'     => __( 'Liens du bandeau supérieur', 'xpress-congo' ),
		'footer_1' => __( 'Pied de page — colonne 1', 'xpress-congo' ),
		'footer_2' => __( 'Pied de page — colonne 2', 'xpress-congo' ),
		'footer_3' => __( 'Pied de page — colonne 3', 'xpress-congo' ),
		'legal'   => __( 'Liens légaux (bas de page)', 'xpress-congo' ),
	) );
}
add_action( 'after_setup_theme', 'xc_setup' );

function xc_content_width() {
	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'xc_content_width', 0 );

/* -------------------------------------------------------------------------
 * 2. Scripts et styles
 * ---------------------------------------------------------------------- */
function xc_assets() {
	$families = 'family=Archivo:wght@600;700;800;900&family=Barlow+Condensed:ital,wght@0,600;0,700;0,800;1,700;1,800&family=Inter:wght@400;500;600;700;800&family=Newsreader:ital,opsz,wght@0,6..72,400;1,6..72,400&display=swap';
	wp_enqueue_style( 'xc-fonts', 'https://fonts.googleapis.com/css2?' . $families, array(), null );
	wp_enqueue_style( 'xc-style', get_stylesheet_uri(), array(), xc_asset_ver( '/style.css' ) );
	wp_enqueue_script( 'xc-main', get_template_directory_uri() . '/assets/js/main.js', array(), xc_asset_ver( '/assets/js/main.js' ), true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'xc_assets' );

/**
 * Version de cache basée sur la date de modification du fichier.
 *
 * Permet aux lecteurs d'obtenir immédiatement une feuille de style ou un
 * script mis à jour, sans vidage manuel du cache.
 *
 * @param string $relative Chemin du fichier, relatif à la racine du thème.
 * @return string
 */
function xc_asset_ver( $relative ) {
	$path = get_template_directory() . $relative;
	if ( file_exists( $path ) ) {
		return (string) filemtime( $path );
	}
	return XC_VERSION;
}

function xc_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous' );
		$urls[] = 'https://fonts.googleapis.com';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'xc_resource_hints', 10, 2 );

/* -------------------------------------------------------------------------
 * 3. Zones de widgets
 * ---------------------------------------------------------------------- */
function xc_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Sidebar article', 'xpress-congo' ),
		'id'            => 'sidebar-article',
		'description'   => __( 'Colonne de droite des articles (les plus lus, publicité…).', 'xpress-congo' ),
		'before_widget' => '<section id="%1$s" class="xc-widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="xc-widget__title">',
		'after_title'   => '</h2>',
	) );
}
add_action( 'widgets_init', 'xc_widgets_init' );

/* -------------------------------------------------------------------------
 * 4. Réglages du Customizer
 * ---------------------------------------------------------------------- */
function xc_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'xc_options', array(
		'title'    => __( 'Xpress Congo — réglages du site', 'xpress-congo' ),
		'priority' => 30,
	) );

	$wp_customize->add_section( 'xc_menu_section', array(
		'title'       => __( 'Xpress Congo — menu et rubriques', 'xpress-congo' ),
		'description' => __( 'Le thème lit les rubriques réellement présentes sur le site : aucune n\'est imposée par le code.', 'xpress-congo' ),
		'priority'    => 31,
	) );


	$wp_customize->add_section( 'xc_banner_section', array(
		'title'       => __( 'Xpress Congo — bannière personnalisée', 'xpress-congo' ),
		'description' => __( 'Affichez une image publicitaire ou événementielle (Bonne Année, sponsor…) en haut de page, sans AdSense. L\'image remplace la bannière AdSense si elle est activée.', 'xpress-congo' ),
		'priority'    => 32,
	) );

	$wp_customize->add_section( 'xc_ticker_section', array(
		'title'       => __( 'Xpress Congo — bandeau « Dernières minutes »', 'xpress-congo' ),
		'description' => __( 'Le bandeau défile en boucle continue. Réglez le contenu et l\\'allure du défilement.', 'xpress-congo' ),
		'priority'    => 33,
	) );

	$wp_customize->add_section( 'xc_ads_section', array(
		'title'       => __( 'Xpress Congo — publicité Google AdSense', 'xpress-congo' ),
		'description' => __( 'Créez chaque bloc dans AdSense (Type = Annonce), puis collez son identifiant ci-dessous : un emplacement rempli est un emplacement affiché. Pensez aussi à déclarer votre ads.txt dans Réglages → Lecture.', 'xpress-congo' ),
		'priority'    => 34,
	) );

	$fields = array(
		/* --- Menu et rubriques --- */
		'xc_menu_autofill'        => array(
			'label'       => __( 'Ajouter les rubriques oubliées du menu', 'xpress-congo' ),
			'default'     => 1,
			'type'        => 'checkbox',
			'section'     => 'xc_menu_section',
			'description' => __( 'Case conseillée : les rubriques du site qui ne sont pas dans le menu affecté sont ajoutées à la suite, avec leurs sous-rubriques. Décochez pour garder exactement votre menu.', 'xpress-congo' ),
		),
		'xc_menu_keep_parents'    => array(
			'label'       => __( 'Le menu automatique affiche aussi les sous-rubriques', 'xpress-congo' ),
			'default'     => 1,
			'type'        => 'checkbox',
			'section'     => 'xc_menu_section',
			'description' => __( 'Utilisé quand aucun menu n\'est affecté (menu de secours). Les sous-rubriques apparaissent en déroulant.', 'xpress-congo' ),
		),

		/* --- Publicité : Google AdSense --- */
		'xc_ads_enabled'          => array( 'label' => __( 'Activer Google AdSense', 'xpress-congo' ), 'default' => 0, 'type' => 'checkbox', 'section' => 'xc_ads_section' ),
		'xc_ad_client'            => array( 'label' => __( 'Identifiant éditeur', 'xpress-congo' ), 'default' => '', 'section' => 'xc_ads_section', 'description' => __( 'Format ca-pub-XXXXXXXXXXXXXXXX (seul le numéro est accepté aussi).', 'xpress-congo' ) ),
		'xc_ad_slot_header'       => array( 'label' => __( 'Sous l\'en-tête — identifiant du bloc', 'xpress-congo' ), 'default' => '', 'type' => 'digits', 'section' => 'xc_ads_section', 'description' => __( 'Bannière 320 × 100 / 728 × 90 / 970 × 250.', 'xpress-congo' ) ),
		'xc_ad_slot_hero'         => array( 'label' => __( 'Accueil, colonne droite — identifiant du bloc', 'xpress-congo' ), 'default' => '', 'type' => 'digits', 'section' => 'xc_ads_section', 'description' => __( 'Rectangle 300 × 250.', 'xpress-congo' ) ),
		'xc_ad_slot_feed'         => array( 'label' => __( 'Accueil, dans le fil — identifiant du bloc', 'xpress-congo' ), 'default' => '', 'type' => 'digits', 'section' => 'xc_ads_section', 'description' => __( 'Annonce native « dans le fil » : une seule par page.', 'xpress-congo' ) ),
		'xc_ad_slot_feed_layout'  => array( 'label' => __( 'Fil — clé de mise en page', 'xpress-congo' ), 'default' => '-fb+5w+4e-db+86', 'section' => 'xc_ads_section' ),
		'xc_ad_slot_article'      => array( 'label' => __( 'Article, dans le texte — identifiant du bloc', 'xpress-congo' ), 'default' => '', 'type' => 'digits', 'section' => 'xc_ads_section', 'description' => __( 'Annonce « dans l\'article », format fluide.', 'xpress-congo' ) ),
		'xc_ad_slot_article_layout' => array( 'label' => __( 'Article — clé de mise en page', 'xpress-congo' ), 'default' => '-fb+5w+4e-db+86', 'section' => 'xc_ads_section' ),
		'xc_ad_after_paragraph'   => array( 'label' => __( 'Insertion dans l\'article après le paragraphe n°', 'xpress-congo' ), 'default' => 3, 'type' => 'number', 'input_attrs' => array( 'min' => 2, 'max' => 8, 'step' => 1 ), 'section' => 'xc_ads_section' ),
		'xc_ad_slot_sidebar'      => array( 'label' => __( 'Colonne latérale — identifiant du bloc', 'xpress-congo' ), 'default' => '', 'type' => 'digits', 'section' => 'xc_ads_section', 'description' => __( 'Demi-page 300 × 600.', 'xpress-congo' ) ),
		'xc_ad_slot_footer'       => array( 'label' => __( 'Avant le pied de page — identifiant du bloc', 'xpress-congo' ), 'default' => '', 'type' => 'digits', 'section' => 'xc_ads_section', 'description' => __( 'Rectangle 300 × 250 (jamais cumulé avec l\'annonce d\'article).', 'xpress-congo' ) ),
		'xc_ad_label'             => array( 'label' => __( 'Afficher le libellé « Publicité »', 'xpress-congo' ), 'default' => 1, 'type' => 'checkbox', 'section' => 'xc_ads_section', 'description' => __( 'Obligatoire pour les annonces natives ; recommandé partout.', 'xpress-congo' ) ),
		'xc_ad_channel'           => array( 'label' => __( 'Canal d\'URL (facultatif)', 'xpress-congo' ), 'default' => '', 'type' => 'digits', 'section' => 'xc_ads_section' ),
		'xc_ad_test'              => array( 'label' => __( 'Mode test (data-adtest="on")', 'xpress-congo' ), 'default' => 0, 'type' => 'checkbox', 'section' => 'xc_ads_section', 'description' => __( 'À cocher pendant vos essais : les annonces affichées ne génèrent aucun revenu.', 'xpress-congo' ) ),

		/* --- Bannière personnalisée --- */
		'xc_banner_enabled'       => array( 'label' => __( 'Afficher la bannière personnalisée', 'xpress-congo' ), 'default' => 0, 'type' => 'checkbox', 'section' => 'xc_banner_section', 'description' => __( 'Active une image publicitaire ou événementielle en haut de page (Bonne Année, sponsor…). Elle remplace la bannière AdSense sous l\'en-tête quand elle est activée.', 'xpress-congo' ) ),
		'xc_banner_url'           => array( 'label' => __( 'Lien de la bannière (optionnel)', 'xpress-congo' ), 'default' => '', 'section' => 'xc_banner_section', 'description' => __( 'URL vers laquelle la bannière doit rediriger au clic. Laissez vide pour désactiver le clic.', 'xpress-congo' ) ),
		'xc_banner_alt'           => array( 'label' => __( 'Texte alternatif (accessibilité)', 'xpress-congo' ), 'default' => '', 'section' => 'xc_banner_section', 'description' => __( 'Description courte de l\'image pour les lecteurs d\'écran. Ex : « Bonne Année 2027 ». Vide = l\'alt de l\'image médiathèque est utilisé.', 'xpress-congo' ) ),

		'xc_ticker_show'     => array( 'label' => __( 'Afficher le bandeau défilant', 'xpress-congo' ), 'default' => 1, 'type' => 'checkbox', 'section' => 'xc_ticker_section' ),
		'xc_ticker_all'      => array( 'label' => __( 'Afficher aussi sur les pages d\'article', 'xpress-congo' ), 'default' => 0, 'type' => 'checkbox', 'section' => 'xc_ticker_section' ),
		'xc_ticker_label'    => array( 'label' => __( 'Libellé du bandeau défilant', 'xpress-congo' ), 'default' => 'Dernières minutes', 'section' => 'xc_ticker_section' ),
		'xc_ticker_count'    => array( 'label' => __( 'Nombre de titres dans le bandeau (2 à 20)', 'xpress-congo' ), 'default' => 8, 'type' => 'number', 'input_attrs' => array( 'min' => 2, 'max' => 20, 'step' => 1 ), 'section' => 'xc_ticker_section' ),
		'xc_ticker_speed'    => array( 'label' => __( 'Vitesse de défilement — pixels par seconde (20 à 140)', 'xpress-congo' ), 'default' => 62, 'type' => 'number', 'input_attrs' => array( 'min' => 20, 'max' => 140, 'step' => 2 ), 'section' => 'xc_ticker_section' ),
		'xc_ticker_cat'      => array( 'label' => __( 'Rubrique à mettre en avant (toutes par défaut)', 'xpress-congo' ), 'default' => '', 'type' => 'category', 'section' => 'xc_ticker_section' ),
		'xc_newsletter_title'=> array( 'label' => __( 'Titre du bloc newsletter', 'xpress-congo' ), 'default' => 'L\'essentiel de l\'actualité, chaque matin' ),
		'xc_newsletter_text' => array( 'label' => __( 'Texte du bloc newsletter', 'xpress-congo' ), 'default' => 'Recevez la sélection de la rédaction : ce qui est confirmé, ce qui est en cours de vérification, et ce qu\'il faut retenir.' ),
		'xc_newsletter_url'  => array( 'label' => __( 'Lien d\'inscription newsletter', 'xpress-congo' ), 'default' => '#newsletter' ),
		'xc_contact_email'   => array( 'label' => __( 'E-mail de contact (pied de page)', 'xpress-congo' ), 'default' => 'contact@xpresscongo.com' ),
		'xc_ad_email'        => array( 'label' => __( 'E-mail commercial / publicité', 'xpress-congo' ), 'default' => 'publicite@xpresscongo.com' ),
		'xc_facebook'        => array( 'label' => __( 'URL Facebook', 'xpress-congo' ), 'default' => '' ),
		'xc_x'               => array( 'label' => __( 'URL X / Twitter', 'xpress-congo' ), 'default' => '' ),
		'xc_instagram'       => array( 'label' => __( 'URL Instagram', 'xpress-congo' ), 'default' => '' ),
		'xc_youtube'         => array( 'label' => __( 'URL YouTube', 'xpress-congo' ), 'default' => '' ),
		'xc_tiktok'          => array( 'label' => __( 'URL TikTok', 'xpress-congo' ), 'default' => '' ),
		'xc_linkedin'        => array( 'label' => __( 'URL LinkedIn', 'xpress-congo' ), 'default' => '' ),
	);

	foreach ( $fields as $key => $conf ) {
		$type    = isset( $conf['type'] ) ? $conf['type'] : 'text';
		$default = $conf['default'];

		$wp_customize->add_setting( $key, array(
			'default'           => $default,
			'sanitize_callback' => xc_sanitize_callback( $type ),
			'transport'         => 'refresh',
			'type'              => 'theme_mod',
		) );

		$control = array(
			'label'   => $conf['label'],
			'section' => isset( $conf['section'] ) ? $conf['section'] : 'xc_options',
			'type'    => 'text',
		);
		if ( isset( $conf['description'] ) ) {
			$control['description'] = $conf['description'];
		}
		if ( 'checkbox' === $type ) {
			$control['type'] = 'checkbox';
		} elseif ( 'number' === $type ) {
			$control['type']       = 'number';
			$control['input_attrs'] = isset( $conf['input_attrs'] ) ? $conf['input_attrs'] : array( 'min' => 1, 'step' => 1 );
		} elseif ( 'digits' === $type ) {
			$control['input_attrs'] = array( 'inputmode' => 'numeric', 'autocomplete' => 'off', 'placeholder' => '0123456789' );
		} elseif ( 'category' === $type ) {
			$control['type']    = 'select';
			$control['choices'] = xc_category_choices();
		}
		$wp_customize->add_control( $key, $control );
	}

	/* --- Bannière personnalisée : sélecteur d'image via la médiathèque --- */
	$wp_customize->add_setting( 'xc_banner_image', array(
		'default'           => 0,
		'sanitize_callback' => 'absint',
		'transport'         => 'refresh',
		'type'              => 'theme_mod',
	) );
	$wp_customize->add_control( new WP_Customize_Media_Control(
		$wp_customize,
		'xc_banner_image',
		array(
			'label'       => __( 'Image de la bannière', 'xpress-congo' ),
			'section'     => 'xc_banner_section',
			'description' => __( 'Choisissez l\'image à afficher en haut de page (uploadée dans la médiathèque). Taille conseillée : 970 × 250 px ou plus large.', 'xpress-congo' ),
			'mime_type'   => 'image',
		)
	) );
}
add_action( 'customize_register', 'xc_customize_register' );

/**
 * Fonction d'assainissement selon le type de champ.
 *
 * @param string $type Type de champ du Customizer.
 * @return callable
 */
function xc_sanitize_callback( $type ) {
	if ( 'checkbox' === $type ) {
		return 'xc_sanitize_checkbox';
	}
	if ( 'number' === $type ) {
		return 'absint';
	}
	if ( 'digits' === $type ) {
		return 'xc_sanitize_digits';
	}
	if ( 'category' === $type ) {
		return 'sanitize_key';
	}
	if ( 'image' === $type ) {
		return 'absint';
	}
	return 'wp_kses_post';
}

/**
 * Case à cocher : renvoie 1 ou 0.
 */
function xc_sanitize_checkbox( $value ) {
	return ( isset( $value ) && ( true === $value || 1 === $value || '1' === $value ) ) ? 1 : 0;
}

/**
 * Identifiant de bloc AdSense : uniquement des chiffres.
 */
function xc_sanitize_digits( $value ) {
	return preg_replace( '/[^0-9]/', '', (string) $value );
}

/**
 * Liste des rubriques pour le Customizer.
 */
function xc_category_choices() {
	$choices = array( '' => __( 'Toutes les rubriques', 'xpress-congo' ) );
	$cats    = get_categories( array( 'hide_empty' => false, 'orderby' => 'name' ) );
	foreach ( $cats as $cat ) {
		$choices[ $cat->slug ] = $cat->name;
	}
	return $choices;
}

/* -------------------------------------------------------------------------
 * 5. Fonctions utilitaires
 * ---------------------------------------------------------------------- */

/**
 * Valeur d'un réglage avec valeur de repli.
 */
function xc_opt( $key, $fallback = '' ) {
	$value = get_theme_mod( $key, $fallback );
	return ( '' === $value || null === $value ) ? $fallback : $value;
}

/**
 * Temps de lecture estimé.
 */
function xc_reading_time( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$words   = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
	$minutes = max( 1, (int) round( $words / 220 ) );
	/* translators: %d: nombre de minutes */
	return sprintf( _n( '%d min de lecture', '%d min de lecture', $minutes, 'xpress-congo' ), $minutes );
}

/**
 * Date de publication au format lisible.
 */
function xc_date( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	return sprintf(
		'<time class="xc-entry-date" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( 'c', $post_id ) ),
		esc_html( get_the_date( '', $post_id ) )
	);
}

/**
 * Étiquette de rubrique (première catégorie).
 */
function xc_category_link( $post_id = null, $class = 'xc-kicker' ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$cats    = get_the_category( $post_id );
	if ( empty( $cats ) ) {
		return '';
	}
	$cat = $cats[0];
	return sprintf(
		'<a class="%1$s xc-cat--%2$s" href="%3$s"><span class="xc-kicker__mark" aria-hidden="true"></span>%4$s</a>',
		esc_attr( $class ),
		esc_attr( $cat->slug ),
		esc_url( get_category_link( $cat->term_id ) ),
		esc_html( $cat->name )
	);
}

/**
 * Le contenu est-il signalé comme sponsorisé ?
 */
function xc_is_sponsored( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( has_category( array( 'sponsorise', 'sponsorisé', 'publireportage' ), $post_id ) ) {
		return true;
	}
	$tags = get_the_tags( $post_id );
	if ( $tags ) {
		foreach ( $tags as $tag ) {
			if ( in_array( $tag->slug, array( 'sponsorise', 'publireportage', 'partenariat' ), true ) ) {
				return true;
			}
		}
	}
	return false;
}

/**
 * Badge "Contenu sponsorisé" si nécessaire (obligation de transparence).
 */
function xc_sponsored_badge( $post_id = null ) {
	if ( ! xc_is_sponsored( $post_id ) ) {
		return;
	}
	echo '<span class="xc-badge xc-badge--sponsored">' . esc_html__( 'Contenu sponsorisé', 'xpress-congo' ) . '</span>';
}

/**
 * Image mise en avant avec repli graphique aux couleurs de la marque.
 *
 * @param string $size    Taille d'image.
 * @param string $ratio   Classe de ratio (16x9, 4x3, 1x1).
 * @param bool   $link    Envelopper dans un lien.
 */
function xc_thumbnail( $size = 'xc-card', $ratio = '16x9', $link = true ) {
	$ratio_class = 'xc-thumb--' . str_replace( 'x', 'x', $ratio );
	$open  = $link ? '<a class="xc-thumb xc-thumb--' . esc_attr( $ratio ) . '" href="' . esc_url( get_permalink() ) . '" tabindex="-1" aria-hidden="true">' : '<div class="xc-thumb xc-thumb--' . esc_attr( $ratio ) . '">';
	$close = $link ? '</a>' : '</div>';

	if ( has_post_thumbnail() ) {
		echo $open; // phpcs:ignore WordPress.Security.EscapeOutput
		the_post_thumbnail( $size, array( 'loading' => 'lazy' ) );
		echo $close; // phpcs:ignore WordPress.Security.EscapeOutput
		return;
	}

	// Repli graphique : le nom de la rubrique plutôt qu'un texte générique.
	$label = __( 'Xpress Congo', 'xpress-congo' );
	$cats    = get_the_category();
	if ( ! empty( $cats ) ) {
		$label = $cats[0]->name;
	}
	echo '<div class="xc-thumb xc-thumb--' . esc_attr( $ratio ) . ' xc-thumb--placeholder" aria-hidden="true">'
		. '<span class="xc-thumb__mono" aria-hidden="true">X</span>'
		. '<span>' . esc_html( $label ) . '</span></div>';
}

/**
 * Nom de l'auteur avec avatar.
 */
function xc_author_inline() {
	$author_id = get_the_author_meta( 'ID' );
	$avatar    = get_avatar( $author_id, 34, '', '', array( 'class' => 'avatar' ) );
	printf(
		'<span class="xc-article-meta__author">%1$s<span>%2$s</span></span>',
		$avatar, // phpcs:ignore WordPress.Security.EscapeOutput
		esc_html( get_the_author() )
	);
}

/**
 * Boutons de partage (sans script tiers — RGPD friendly).
 */
function xc_share_buttons() {
	$url   = rawurlencode( get_permalink() );
	$title = rawurlencode( wp_strip_all_tags( get_the_title() ) );
	?>
	<div class="xc-share" aria-label="<?php esc_attr_e( 'Partager cet article', 'xpress-congo' ); ?>">
		<a href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $url ); ?>" target="_blank" rel="noopener noreferrer" title="Facebook">
			<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.7-3.9 1.1 0 2.2.2 2.2.2v2.4h-1.2c-1.2 0-1.6.8-1.6 1.6V12h2.7l-.4 2.9h-2.3v7A10 10 0 0 0 22 12Z"/></svg>
			<span class="xc-sr-only">Facebook</span>
		</a>
		<a href="<?php echo esc_url( 'https://api.whatsapp.com/send?text=' . $title . '%20' . $url ); ?>" target="_blank" rel="noopener noreferrer" title="WhatsApp">
			<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.5 15.3L2 22l4.8-1.4A10 10 0 1 0 12 2Zm5.6 14.2c-.2.7-1.4 1.3-2 1.4-.5.1-1.2.1-1.9-.1-.4-.1-1-.3-1.7-.6-3-1.3-4.9-4.3-5-4.5-.2-.2-1.2-1.6-1.2-3s.7-2.1 1-2.4c.2-.3.5-.4.7-.4h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .6l-.4.6-.3.4c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.3 2.4 1.5.3.1.5.1.6-.1.2-.1.7-.8.9-1.1.2-.3.4-.2.6-.1l2 1c.2.1.4.2.4.3.1.2.1.8-.1 1.5Z"/></svg>
			<span class="xc-sr-only">WhatsApp</span>
		</a>
		<a href="<?php echo esc_url( 'https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title ); ?>" target="_blank" rel="noopener noreferrer" title="X">
			<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M17.5 3h3.2l-7 8 8.3 10h-6.5l-5-6.2-5.8 6.2H1.5l7.5-8.6L1 3h6.7l4.6 5.8L17.5 3Zm-1.1 16h1.8L7.7 4.9H5.8L16.4 19Z"/></svg>
			<span class="xc-sr-only">X</span>
		</a>
		<a href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url ); ?>" target="_blank" rel="noopener noreferrer" title="LinkedIn">
			<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3 9h4v12H3V9Zm7 0h3.8v1.7h.1c.5-1 1.8-2 3.7-2 4 0 4.7 2.4 4.7 5.6V21h-4v-5.6c0-1.3 0-3-1.9-3s-2.2 1.4-2.2 2.9V21h-4V9Z"/></svg>
			<span class="xc-sr-only">LinkedIn</span>
		</a>
		<button type="button" class="xc-copy-link" data-url="<?php echo esc_url( get_permalink() ); ?>" title="<?php esc_attr_e( 'Copier le lien', 'xpress-congo' ); ?>">
			<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10.6 13.4a1 1 0 0 1 0-1.4l1.4-1.4a1 1 0 0 1 1.4 1.4l-1.4 1.4a1 1 0 0 1-1.4 0Zm5.6-8.4-1.4 1.4a1 1 0 0 0 1.4 1.4l1.4-1.4a1 1 0 0 1 1.4 1.4l-1.4 1.4a1 1 0 0 1-1.4 0 1 1 0 0 0-1.4 1.4 3 3 0 0 0 4.2 0l1.4-1.4a3 3 0 0 0-4.2-4.2Zm-4.2 8.4a1 1 0 0 1-1.4 0 1 1 0 0 1 0-1.4l1.4-1.4a1 1 0 0 0-1.4-1.4l-1.4 1.4a3 3 0 0 0 4.2 4.2l1.4-1.4a1 1 0 0 0-1.4-1.4l-1.4 1.4Z"/></svg>
			<span class="xc-sr-only"><?php esc_html_e( 'Copier le lien', 'xpress-congo' ); ?></span>
		</button>
	</div>
	<?php
}

/* -------------------------------------------------------------------------
 * 6. Contenus courts : extraits
 * ---------------------------------------------------------------------- */
function xc_excerpt_length( $length ) {
	return is_admin() ? $length : 26;
}
add_filter( 'excerpt_length', 'xc_excerpt_length' );

function xc_excerpt_more( $more ) {
	return is_admin() ? $more : '…';
}
add_filter( 'excerpt_more', 'xc_excerpt_more' );

/**
 * Longueur d'extrait personnalisée (en mots) pour les cartes.
 */
function xc_the_excerpt( $words = 22 ) {
	$excerpt = get_the_excerpt();
	if ( ! $excerpt ) {
		$excerpt = wp_strip_all_tags( get_the_content() );
	}
	$excerpt = wp_trim_words( $excerpt, $words, '…' );
	if ( $excerpt ) {
		echo '<p class="xc-card__excerpt">' . esc_html( $excerpt ) . '</p>';
	}
}

/* -------------------------------------------------------------------------
 * 7. SEO / partage social de base (désactivé si Yoast/RankMath actif)
 * ---------------------------------------------------------------------- */
function xc_seo_tags() {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) ) {
		return;
	}

	$title = wp_get_document_title();
	$desc  = get_bloginfo( 'description' );
	$image = '';

	if ( is_singular() ) {
		$desc = get_the_excerpt() ? wp_strip_all_tags( get_the_excerpt() ) : $desc;
		if ( has_post_thumbnail() ) {
			$image = get_the_post_thumbnail_url( null, 'xc-hero' );
		}
	}

	$desc = wp_trim_words( $desc, 30, '…' );

	echo "\n<!-- Xpress Congo SEO -->\n";
	echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta property="og:type" content="' . ( is_singular( 'post' ) ? 'article' : 'website' ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( home_url( add_query_arg( array() ) ) ) . '">' . "\n";
	echo '<meta property="og:locale" content="' . esc_attr( get_locale() ) . '">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
	}
	if ( is_singular( 'post' ) ) {
		echo '<meta property="article:published_time" content="' . esc_attr( get_the_date( 'c' ) ) . '">' . "\n";
		echo '<meta property="article:modified_time" content="' . esc_attr( get_the_modified_date( 'c' ) ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'xc_seo_tags', 2 );

/**
 * Données structurées NewsArticle (schema.org).
 */
function xc_schema_article() {
	if ( ! is_singular( 'post' ) ) {
		return;
	}
	$schema = array(
		'@context'      => 'https://schema.org',
		'@type'         => 'NewsArticle',
		'mainEntityOfPage' => array(
			'@type' => 'WebPage',
			'@id'   => get_permalink(),
		),
		'headline'      => wp_strip_all_tags( get_the_title() ),
		'datePublished' => get_the_date( 'c' ),
		'dateModified'  => get_the_modified_date( 'c' ),
		'author'        => array(
			'@type' => 'Person',
			'name'  => get_the_author(),
		),
		'publisher'     => array(
			'@type' => 'NewsMediaOrganization',
			'name'  => get_bloginfo( 'name' ),
		),
		'description'   => wp_strip_all_tags( get_the_excerpt() ),
		'inLanguage'    => get_bloginfo( 'language' ),
	);
	if ( has_post_thumbnail() ) {
		$schema['image'] = array( get_the_post_thumbnail_url( null, 'xc-hero' ) );
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>' . "\n";
}
add_action( 'wp_head', 'xc_schema_article', 3 );

/* -------------------------------------------------------------------------
 * 8. Menu de secours (si aucun menu n'est encore défini)
 * ---------------------------------------------------------------------- */
/**
 * Ordre éditorial préféré. Un slug absent du site est simplement ignoré :
 * le menu reste complet quelle que soit l'orthographe des rubriques.
 *
 * @return array slug => titre affiché
 */
function xc_preferred_categories() {
	return apply_filters(
		'xc_preferred_categories',
		array(
			'Actualité RDC' => array( 'rdc', 'actualite-rdc', 'congo', 'actualite' ),
			'Affaires'      => array( 'affaires', 'economie', 'business', 'argent' ),
			'Afrique'       => array( 'afrique', 'afrique-centrale', 'ceafrique', 'afrique-de-l-ouest' ),
			'International' => array( 'international', 'monde', 'diplomatie' ),
			'Sport'         => array( 'sport', 'sports' ),
			'Culture'       => array( 'culture', 'musique', 'arts' ),
			'Technologie'   => array( 'technologie', 'tech', 'innovation', 'numerique' ),
			'Opinion'       => array( 'opinion', 'debats', 'editorial' ),
		)
	);
}

/**
 * Trouve une catégorie réelle à partir de plusieurs slugs ou noms possibles.
 *
 * @param array $candidates Slugs (puis noms) recherchés.
 * @param array $taken      Term ids déjà utilisés.
 * @return object|null
 */
function xc_find_category( $candidates, $taken = array() ) {
	foreach ( (array) $candidates as $slug ) {
		$cat = get_category_by_slug( $slug );
		if ( $cat && ! in_array( (int) $cat->term_id, $taken, true ) ) {
			return $cat;
		}
	}
	// Repli sur le nom exact (les installations ne suivent pas toujours les slugs).
	$all = get_categories( array( 'hide_empty' => false, 'parent' => 0 ) );
	foreach ( (array) $candidates as $needle ) {
		foreach ( $all as $cat ) {
			$norm = function_exists( 'remove_accents' ) ? strtolower( remove_accents( $cat->name ) ) : strtolower( $cat->name );
			if ( ! in_array( (int) $cat->term_id, $taken, true )
				&& ( $norm === strtolower( $needle ) || strtolower( $cat->slug ) === strtolower( $needle ) ) ) {
				return $cat;
			}
		}
	}
	return null;
}

/**
 * Rubriques du site, dans l'ordre du thème, puis le reste par ordre personalisé.
 *
 * Toutes les catégories de premier niveau sont incluses : le menu et l'accueil
 * ne peuvent plus se retrouver vides parce qu'un slug diffère.
 *
 * @param bool $hide_empty Masquer les rubriques sans article.
 * @return array[] { label, id, slug }
 */
function xc_site_categories( $hide_empty = false ) {
	$preferred = xc_preferred_categories();
	$taken     = array();
	$list      = array();

	foreach ( $preferred as $label => $slugs ) {
		$cat = xc_find_category( $slugs, $taken );
		if ( $cat ) {
			$taken[] = (int) $cat->term_id;
			$list[]  = array(
				'label' => $cat->name, // le nom réel du site, jamais un nom imposé
				'id'    => (int) $cat->term_id,
				'slug'  => $cat->slug,
			);
		}
	}

	$rest = get_categories(
		array(
			'hide_empty' => $hide_empty,
			'parent'     => 0,
			'orderby'    => 'name',
			'order'      => 'ASC',
			'exclude'    => $taken,
			'exclude_tree' => array( (int) get_option( 'default_category', 1 ) ),
		)
	);
	foreach ( $rest as $cat ) {
		$list[] = array(
			'label' => $cat->name,
			'id'    => (int) $cat->term_id,
			'slug'  => $cat->slug,
		);
	}

	return apply_filters( 'xc_site_categories', $list, $hide_empty );
}

/**
 * Menu de secours : Accueil + TOUTES les rubriques (sous-rubriques en déroulant).
 *
 * Utilisé quand aucun menu n'est affecté à l'emplacement « primary », ou quand
 * le menu affecté est vide.
 */
function xc_fallback_menu() {
	$items = array();

	$items[] = array(
		'title' => __( 'Accueil', 'xpress-congo' ),
		'url'   => home_url( '/' ),
		'current' => is_front_page() || is_home(),
		'kids'  => array(),
	);

	$cats = xc_site_categories( true ); // rubriques avec des articles
	if ( ! $cats ) {
		$cats = xc_site_categories( false ); // site tout neuf : on montre déjà la structure
	}

	$with_kids = get_theme_mod( 'xc_menu_keep_parents', 1 );

	foreach ( $cats as $entry ) {
		$kids = array();

		if ( $with_kids ) {
			$children = get_categories(
				array(
					'parent'     => $entry['id'],
					'hide_empty' => true,
					'orderby'    => 'name',
					'order'      => 'ASC',
				)
			);
			foreach ( $children as $child ) {
				$kids[] = array(
					'title'   => $child->name,
					'url'     => get_category_link( $child->term_id ),
					'current' => is_category( $child->term_id ),
				);
			}
		}

		$items[] = array(
			'title'   => $entry['label'],
			'url'     => get_category_link( $entry['id'] ),
			'current' => is_category( $entry['id'] ),
			'kids'    => $kids,
		);
	}

	echo '<ul id="primary-menu" class="xc-menu">';
	foreach ( $items as $item ) {
		$classes = trim( ( $item['current'] ? 'current-menu-item' : '' ) . ( $item['kids'] ? ' menu-item-has-children' : '' ) );
		printf( '<li class="%s">', esc_attr( $classes ) );
		printf( '<a href="%1$s">%2$s</a>', esc_url( $item['url'] ), esc_html( $item['title'] ) );
		if ( $item['kids'] ) {
			echo '<ul class="sub-menu">';
			foreach ( $item['kids'] as $kid ) {
				printf(
					'<li class="%1$s"><a href="%2$s">%3$s</a></li>',
					$kid['current'] ? 'current-menu-item' : '',
					esc_url( $kid['url'] ),
					esc_html( $kid['title'] )
				);
			}
			echo '</ul>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Rubriques absentes d'un menu donné.
 *
 * Sert au complément automatique : un menu affecté à l'emplacement mais oublié
 * à moitié rempli (deux pages, aucune rubrique) ne laisse plus la barre vide.
 *
 * @param int $menu_id Identifiant du menu.
 * @return array[] { label, id, slug }
 */
function xc_menu_missing_categories( $menu_id ) {
	$present = array();
	foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $item ) {
		if ( isset( $item->object, $item->object_id ) && 'category' === $item->object ) {
			$present[] = (int) $item->object_id;
		}
	}

	$missing = array();
	foreach ( xc_site_categories( false ) as $cat ) {
		if ( ! in_array( (int) $cat['id'], $present, true ) ) {
			$missing[] = $cat;
		}
	}

	return apply_filters( 'xc_menu_missing_categories', $missing, (int) $menu_id, $present );
}

/**
 * Items de menu synthétiques pour les rubriques absentes du menu.
 *
 * Les objets respectent le contrat de wp_get_nav_menu_items() (ID,
 * menu_item_parent, type, object, object_id, title, url, classes...). Les
 * identifiants sont negatifs pour ne jamais entrer en collision avec un vrai
 * item de menu.
 *
 * @param int $menu_id Identifiant du menu.
 * @return object[]
 */
function xc_menu_category_items( $menu_id ) {
	$with_kids = get_theme_mod( 'xc_menu_keep_parents', 1 );
	$items     = array();

	foreach ( xc_menu_missing_categories( $menu_id ) as $cat ) {
		$term_id = (int) $cat['id'];
		$link    = get_category_link( $term_id );
		if ( ! $link || is_wp_error( $link ) ) {
			continue;
		}

		$items[] = (object) array(
			'ID'               => -$term_id,
			'menu_item_parent' => 0,
			'type'             => 'taxonomy',
			'object'           => 'category',
			'object_id'        => $term_id,
			'title'            => $cat['label'],
			'url'              => $link,
			'target'           => '',
			'attr_title'       => '',
			'description'      => '',
			'xfn'              => '',
			'classes'          => array( 'xc-menu-auto' ),
		);

		if ( ! $with_kids ) {
			continue;
		}

		$children = get_categories(
			array(
				'parent'     => $term_id,
				'hide_empty' => true,
				'orderby'    => 'name',
				'order'      => 'ASC',
			)
		);

		foreach ( $children as $child ) {
			$child_link = get_category_link( $child->term_id );
			if ( ! $child_link || is_wp_error( $child_link ) ) {
				continue;
			}
			$items[] = (object) array(
				'ID'               => -(int) $child->term_id,
				'menu_item_parent' => -$term_id,
				'type'             => 'taxonomy',
				'object'           => 'category',
				'object_id'        => (int) $child->term_id,
				'title'            => $child->name,
				'url'              => $child_link,
				'target'           => '',
				'attr_title'       => '',
				'description'      => '',
				'xfn'              => '',
				'classes'          => array( 'xc-menu-auto' ),
			);
		}
	}

	return $items;
}

/**
 * Le thème rend-il lui-même le menu ? false = laisser wp_nav_menu() décider.
 *
 * Le rendu maison est necessaire pour le complement automatique : le coeur
 * n'appelle jamais Walker::end() (seul start_lvl()/end_lvl() le sont), et
 * ajouter un item via le filtre wp_nav_menu_objects ne lui donne pas les
 * classes d'etat courant.
 *
 * @return bool
 */
function xc_use_theme_menu_renderer() {
	return apply_filters( 'xc_use_theme_menu_renderer', true );
}

/**
 * Rend le menu affecte, complete par les rubriques du site qui y manquent.
 *
 * Les entrees choisies par la rédaction restent dans l'ordre decide ; les
 * rubriques sont ajoutees a la suite, avec leurs sous-rubriques en deroulant.
 *
 * @param int $menu_id Identifiant du menu.
 * @return bool true si un menu a ete imprime.
 */
function xc_render_primary_menu( $menu_id ) {
	$items = (array) wp_get_nav_menu_items( $menu_id );
	if ( ! $items ) {
		return false;
	}

	if ( get_theme_mod( 'xc_menu_autofill', 1 ) ) {
		$items = array_merge( $items, xc_menu_category_items( $menu_id ) );
	}

	$known = array();
	foreach ( $items as $item ) {
		if ( isset( $item->ID ) ) {
			$known[ (int) $item->ID ] = true;
		}
	}

	$tree = array();
	foreach ( $items as $item ) {
		if ( ! isset( $item->ID ) ) {
			continue;
		}
		$id     = (int) $item->ID;
		$parent = isset( $item->menu_item_parent ) ? (int) $item->menu_item_parent : 0;
		// Parent inexistant ou auto-referencement : on remonte a la racine.
		if ( $parent && ( ! isset( $known[ $parent ] ) || $parent === $id ) ) {
			$parent = 0;
		}
		$tree[ $parent ][] = $item;
	}

	echo '<ul id="primary-menu" class="xc-menu">';
	xc_render_nav_level( $tree, 0, 0 );
	echo '</ul>';

	return true;
}

/**
 * Fil d'un niveau de menu (recursif, 5 niveaux maximum).
 *
 * @param array $tree   Items regroupes par parent.
 * @param int   $parent Identifiant du parent (0 = racine).
 * @param int   $depth  Niveau courant.
 */
function xc_render_nav_level( $tree, $parent, $depth ) {
	if ( empty( $tree[ $parent ] ) || $depth > 4 ) {
		return;
	}

	foreach ( $tree[ $parent ] as $item ) {
		$id      = isset( $item->ID ) ? (int) $item->ID : 0;
		$has_kid = ! empty( $tree[ $id ] );
		$title   = isset( $item->title ) ? (string) $item->title : '';
		$url     = empty( $item->url ) ? home_url( '/' ) : (string) $item->url;

		$classes = array( 'menu-item' );
		if ( ! empty( $item->classes ) && is_array( $item->classes ) ) {
			foreach ( $item->classes as $class ) {
				if ( is_string( $class ) && '' !== trim( $class ) ) {
					$classes[] = sanitize_html_class( $class );
				}
			}
		}
		if ( $has_kid ) {
			$classes[] = 'menu-item-has-children';
		}
		if ( xc_nav_item_current( $item ) ) {
			$classes[] = 'current-menu-item';
			$classes[] = 'current-menu-' . ( isset( $item->object ) ? sanitize_html_class( $item->object ) : 'item' );
		}

		$attrs = '';
		if ( ! empty( $item->target ) ) {
			$attrs .= ' target="' . esc_attr( $item->target ) . '" rel="noopener noreferrer"';
		}
		if ( ! empty( $item->attr_title ) ) {
			$attrs .= ' title="' . esc_attr( $item->attr_title ) . '"';
		}
		if ( ! empty( $item->xfn ) ) {
			$attrs .= ' rel="' . esc_attr( $item->xfn ) . '"';
		}

		printf(
			'<li class="%1$s"><a href="%2$s"%3$s>%4$s</a>',
			esc_attr( implode( ' ', array_unique( $classes ) ) ),
			esc_url( $url ),
			$attrs,
			esc_html( $title )
		);

		if ( $has_kid ) {
			echo '<ul class="sub-menu">';
			xc_render_nav_level( $tree, $id, $depth + 1 );
			echo '</ul>';
		}
		echo '</li>';
	}
}

/**
 * Un item de menu pointe-t-il vers la page en cours ?
 *
 * @param object $item Item de menu.
 * @return bool
 */
function xc_nav_item_current( $item ) {
	if ( ! is_object( $item ) ) {
		return false;
	}

	if ( isset( $item->object, $item->object_id ) ) {
		if ( 'category' === $item->object && is_category( (int) $item->object_id ) ) {
			return true;
		}
		if ( 'page' === $item->object && is_page( (int) $item->object_id ) ) {
			return true;
		}
		if ( 'post_type' === $item->type && 'post' === $item->object && is_singular( 'post' ) && get_queried_object_id() === (int) $item->object_id ) {
			return true;
		}
	}

	$url = isset( $item->url ) ? trim( (string) $item->url ) : '';
	if ( '' === $url ) {
		return false;
	}

	$path = untrailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) );

	$request = '';
	if ( isset( $GLOBALS['wp'] ) && is_object( $GLOBALS['wp'] ) && isset( $GLOBALS['wp']->request ) ) {
		$request = (string) $GLOBALS['wp']->request;
	}
	$here = untrailingslashit( (string) wp_parse_url( home_url( '/' . $request ), PHP_URL_PATH ) );

	return '' !== $path && $path === $here;
}

/**
 * Identifiant du menu à afficher : celui de l'emplacement, sinon un menu
 * portant un nom évident (« Menu principal », « Navigation principale »…) et
 * contenant des éléments. 0 si aucun.
 *
 * Dénouage du cas « j'ai créé mon menu mais rien ne change » : un menu jamais
 * affecté à l'emplacement est malgré tout reconnu.
 *
 * @return int
 */
function xc_resolve_primary_menu() {
	$locations = get_nav_menu_locations();
	if ( ! empty( $locations['primary'] ) ) {
		$menu = wp_get_nav_menu_object( $locations['primary'] );
		if ( $menu && wp_get_nav_menu_items( $menu->term_id ) ) {
			return (int) $menu->term_id;
		}
	}

	$wanted = array(
		strtolower( __( 'Menu principal', 'xpress-congo' ) ),
		strtolower( __( 'Navigation principale', 'xpress-congo' ) ),
		'menu principal',
		'main menu',
		'primary menu',
		'navigation',
	);

	foreach ( wp_get_nav_menus() as $menu ) {
		$name = strtolower( $menu->name );
		$hit  = false;
		foreach ( $wanted as $needle ) {
			if ( $needle && ( $name === $needle || false !== strpos( $name, $needle ) ) ) {
				$hit = true;
				break;
			}
		}
		if ( $hit && wp_get_nav_menu_items( $menu->term_id ) ) {
			return (int) $menu->term_id;
		}
	}

	return 0;
}

/**
 * Menu principal : menu affecte s'il contient des elements, sinon menu de secours.
 *
 * Trois niveaux de repli, pour qu'aucune configuration ne laisse la barre vide :
 * 1. le menu affecte a l'emplacement, complete par les rubriques oubliees ;
 * 2. a defaut, un menu du site portant un nom evident (« Menu principal ») ;
 * 3. a defaut, le menu automatique construit sur toutes les rubriques
 *    (xc_fallback_menu) — jamais la liste des pages, balise par defaut de
 *    wp_nav_menu() qui donnait « Charte editoriale / Publicite » en guise de menu.
 */
function xc_primary_menu() {
	$menu_id = xc_resolve_primary_menu();

	if ( $menu_id ) {
		if ( xc_use_theme_menu_renderer() ) {
			if ( xc_render_primary_menu( $menu_id ) ) {
				return;
			}
		} else {
			$args = array(
				'menu'        => $menu_id,
				'container'   => false,
				'menu_class'  => 'xc-menu',
				'menu_id'     => 'primary-menu',
				'fallback_cb' => 'xc_fallback_menu',
			);

			$locations = get_nav_menu_locations();
			if ( ! empty( $locations['primary'] ) && (int) $locations['primary'] === $menu_id ) {
				unset( $args['menu'] );
				$args['theme_location'] = 'primary';
			}

			wp_nav_menu( $args );
			return;
		}
	}

	xc_fallback_menu();
}

/**
 * À l'activation du thème : crée un menu complet à partir des rubriques du site
 * et l'affecte à l'emplacement principal, si rien n'est déjà en place.
 *
 * Rien n'écrase un menu existant : l'opération est annulée si un menu est déjà
 * affecté, et le menu créé reste modifiable dans Apparence → Menus.
 */
function xc_setup_default_menu() {
	if ( ! current_user_can( 'assign_theme_menus' ) ) {
		return;
	}
	$locations = get_nav_menu_locations();
	if ( ! empty( $locations['primary'] ) ) {
		return; // un menu est déjà affecté
	}
	if ( ! taxonomy_exists( 'nav_menu' ) || ! function_exists( 'wp_create_nav_menu' ) ) {
		return;
	}

	$cats = xc_site_categories( false );
	if ( ! $cats ) {
		return; // aucune catégorie : le menu de secours affichera déjà « Accueil »
	}

	$name    = __( 'Menu Xpress Congo', 'xpress-congo' );
	$menu_id = wp_create_nav_menu( $name );
	if ( is_wp_error( $menu_id ) ) {
		return;
	}

	wp_update_nav_menu_item(
		$menu_id,
		0,
		array(
			'menu-item-title'  => __( 'Accueil', 'xpress-congo' ),
			'menu-item-url'    => home_url( '/' ),
			'menu-item-type'   => 'custom',
			'menu-item-status' => 'publish',
		)
	);
	foreach ( $cats as $cat ) {
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => $cat['label'],
				'menu-item-object'    => 'category',
				'menu-item-object-id' => $cat['id'],
				'menu-item-type'      => 'taxonomy',
				'menu-item-status'    => 'publish',
			)
		);
	}

	$locations['primary'] = (int) $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}
add_action( 'after_switch_theme', 'xc_setup_default_menu' );

/* -------------------------------------------------------------------------
 * 9. Améliorations diverses
 * ---------------------------------------------------------------------- */
// Nettoyage du <head> : en-têtes inutiles ou révélant la version de WordPress.
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );

// Attribut loading=lazy et décodage asynchrone sur les images de contenu.
add_filter( 'wp_get_attachment_image_attributes', function( $attr ) {
	$attr['decoding'] = 'async';
	return $attr;
} );

// Empêche l'accès direct aux pièces jointes (sécurité relative).
function xc_redirect_attachment() {
	if ( is_attachment() ) {
		wp_safe_redirect( get_permalink( get_post()->post_parent ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'xc_redirect_attachment' );

/**
 * Pagination accessible et sobre.
 */
function xc_pagination() {
	the_posts_pagination( array(
		'mid_size'  => 1,
		'prev_text' => '← ' . __( 'Précédent', 'xpress-congo' ),
		'next_text' => __( 'Suivant', 'xpress-congo' ) . ' →',
		'class'     => 'xc-pagination',
	) );
}

/* -------------------------------------------------------------------------
 * 10. Icônes sociales + liens
 * ---------------------------------------------------------------------- */
function xc_social_icons() {
	$networks = array(
		'facebook'  => array( 'xc_facebook', 'Facebook', '<path d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.7-3.9 1.1 0 2.2.2 2.2.2v2.4h-1.2c-1.2 0-1.6.8-1.6 1.6V12h2.7l-.4 2.9h-2.3v7A10 10 0 0 0 22 12Z"/>' ),
		'instagram' => array( 'xc_instagram', 'Instagram', '<path d="M12 2.2c3.2 0 3.6 0 4.9.1 1.2.1 2 .3 2.5.5.6.2 1 .5 1.5 1 .5.5.8.9 1 1.5.2.5.4 1.3.5 2.5.1 1.3.1 1.7.1 4.9s0 3.6-.1 4.9c-.1 1.2-.3 2-.5 2.5-.2.6-.5 1-1 1.5-.5.5-.9.8-1.5 1-.5.2-1.3.4-2.5.5-1.3.1-1.7.1-4.9.1s-3.6 0-4.9-.1c-1.2-.1-2-.3-2.5-.5-.6-.2-1-.5-1.5-1-.5-.5-.8-.9-1-1.5-.2-.5-.4-1.3-.5-2.5C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.9c.1-1.2.3-2 .5-2.5.2-.6.5-1 1-1.5.5-.5.9-.8 1.5-1 .5-.2 1.3-.4 2.5-.5C8.4 2.2 8.8 2.2 12 2.2Zm0 3.2a6.6 6.6 0 1 0 0 13.2 6.6 6.6 0 0 0 0-13.2Zm0 10.9a4.3 4.3 0 1 1 0-8.6 4.3 4.3 0 0 1 0 8.6Zm6.9-11.1a1.6 1.6 0 1 1-3.1 0 1.6 1.6 0 0 1 3.1 0Z"/>' ),
		'x'         => array( 'xc_x', 'X', '<path d="M17.5 3h3.2l-7 8 8.3 10h-6.5l-5-6.2-5.8 6.2H1.5l7.5-8.6L1 3h6.7l4.6 5.8L17.5 3Zm-1.1 16h1.8L7.7 4.9H5.8L16.4 19Z"/>' ),
		'youtube'   => array( 'xc_youtube', 'YouTube', '<path d="M23 12s0-3.3-.4-4.9a2.6 2.6 0 0 0-1.8-1.8C19.2 4.9 12 4.9 12 4.9s-7.2 0-8.8.4A2.6 2.6 0 0 0 1.4 7.1C1 8.7 1 12 1 12s0 3.3.4 4.9a2.6 2.6 0 0 0 1.8 1.8c1.6.4 8.8.4 8.8.4s7.2 0 8.8-.4a2.6 2.6 0 0 0 1.8-1.8C23 15.3 23 12 23 12ZM9.8 15.5v-7l6 3.5-6 3.5Z"/>' ),
		'tiktok'    => array( 'xc_tiktok', 'TikTok', '<path d="M16.5 2h-3v13.2a2.6 2.6 0 1 1-1.9-2.5V9.5a5.9 5.9 0 1 0 4.9 5.8V8.5a6.6 6.6 0 0 0 3.9 1.3V6.7a3.7 3.7 0 0 1-3.9-3.5V2Z"/>' ),
		'linkedin'  => array( 'xc_linkedin', 'LinkedIn', '<path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3 9h4v12H3V9Zm7 0h3.8v1.7h.1c.5-1 1.8-2 3.7-2 4 0 4.7 2.4 4.7 5.6V21h-4v-5.6c0-1.3 0-3-1.9-3s-2.2 1.4-2.2 2.9V21h-4V9Z"/>' ),
	);

	$out = '<div class="xc-social">';
	foreach ( $networks as $key => $data ) {
		$url = xc_opt( $data[0], '' );
		if ( ! $url ) {
			continue;
		}
		$out .= sprintf(
			'<a href="%1$s" target="_blank" rel="noopener noreferrer" aria-label="%2$s"><svg viewBox="0 0 24 24" aria-hidden="true">%3$s</svg></a>',
			esc_url( $url ),
			esc_attr( $data[1] ),
			$data[2]
		);
	}
	$out .= '</div>';

	return $out;
}

/* -------------------------------------------------------------------------
 * 11. Bandeau « Dernières minutes » — défilement infini
 * ---------------------------------------------------------------------- */

/**
 * Temps relatif en français, propre à un fil d'actualité.
 *
 * @param int|null $post_id Article.
 * @return string
 */
function xc_time_ago( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$ts      = (int) get_post_time( 'U', true, $post_id );
	if ( ! $ts ) {
		return '';
	}
	$diff = time() - $ts;

	if ( $diff < 60 ) {
		return __( 'à l\'instant', 'xpress-congo' );
	}
	if ( $diff < 3600 ) {
		/* translators: %d: minutes écoulées */
		return sprintf( __( 'il y a %d min', 'xpress-congo' ), (int) round( $diff / 60 ) );
	}
	if ( $diff < 86400 ) {
		/* translators: %d: heures écoulées */
		return sprintf( __( 'il y a %d h', 'xpress-congo' ), (int) round( $diff / 3600 ) );
	}
	if ( $diff < 172800 ) {
		return __( 'hier', 'xpress-congo' );
	}
	return get_the_date( '', $post_id );
}

/**
 * L'article est-il assez récent pour être signalé « flash » ?
 *
 * @param int $post_id Article.
 * @return bool
 */
function xc_is_flash( $post_id ) {
	$age = (int) get_post_time( 'U', true, $post_id );
	return $age && ( time() - $age ) < (int) apply_filters( 'xc_flash_age', 5400, $post_id );
}

/**
 * Rendu d'un titre du bandeau.
 *
 * @param int  $post_id Article.
 * @param bool $clone   Exemplaire dupliqué pour la boucle : hors navigation clavier.
 */
function xc_ticker_item( $post_id, $clone = false ) {
	$cats    = get_the_category( $post_id );
	$cat     = $cats ? $cats[0] : null;
	$title   = wp_strip_all_tags( get_the_title( $post_id ) );
	$trimmed = wp_trim_words( $title, 14, '…' );
	$tab     = $clone ? ' tabindex="-1"' : '';
	?>
	<li class="xc-ticker__item<?php echo xc_is_flash( $post_id ) ? ' is-flash' : ''; ?>">
		<span class="xc-ticker__bullet" aria-hidden="true"></span>
		<a class="xc-ticker__link" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"<?php echo $tab; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
			<time class="xc-ticker__time" datetime="<?php echo esc_attr( get_the_date( 'c', $post_id ) ); ?>" data-xc-ts="<?php echo esc_attr( (int) get_post_time( 'U', true, $post_id ) ); ?>">
				<?php echo esc_html( xc_time_ago( $post_id ) ); ?>
			</time>
			<?php if ( $cat ) : ?>
				<span class="xc-ticker__cat xc-cat--<?php echo esc_attr( $cat->slug ); ?>"><?php echo esc_html( $cat->name ); ?></span>
			<?php endif; ?>
			<span class="xc-ticker__title"><?php echo esc_html( $trimmed ); ?></span>
		</a>
	</li>
	<?php
}

/**
 * Bandeau « dernières minutes » : boucle infinie, pause au survol, contrôle clavier.
 *
 * Le second groupe est rendu côté serveur (et non cloné en JS) afin que le
 * défilement fonctionne même si le script est bloqué.
 *
 * @param array $args count, speed, label, cat.
 */
function xc_ticker( $args = array() ) {
	$defaults = array(
		'label' => xc_opt( 'xc_ticker_label', __( 'Dernières minutes', 'xpress-congo' ) ),
		'count' => (int) xc_opt( 'xc_ticker_count', 8 ),
		'speed' => (int) xc_opt( 'xc_ticker_speed', 62 ),
		'cat'   => xc_opt( 'xc_ticker_cat', '' ),
	);
	$r = wp_parse_args( $args, $defaults );

	// Interrupteur général.
	if ( ! (int) get_theme_mod( 'xc_ticker_show', 1 ) ) {
		return;
	}

	// Par défaut : pas de bandeau sur les articles et pages individuelles.
	if ( ! (int) get_theme_mod( 'xc_ticker_all', 0 ) && ( is_singular() || is_404() ) ) {
		return;
	}

	$r['count'] = max( 2, min( 20, (int) $r['count'] ) );
	$r['speed'] = max( 20, min( 140, (int) $r['speed'] ) );
	$r['label'] = $r['label'] ? $r['label'] : __( 'Dernières minutes', 'xpress-congo' );

	$query = array(
		'posts_per_page'      => $r['count'],
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'post_status'         => 'publish',
		'orderby'             => 'date',
		'order'               => 'DESC',
	);
	if ( ! empty( $r['cat'] ) ) {
		$query['category_name'] = $r['cat'];
	}

	$items = get_posts( $query );
	if ( empty( $items ) ) {
		return;
	}

	$ids   = wp_list_pluck( $items, 'ID' );
	$flash = 0;
	foreach ( $ids as $id ) {
		if ( xc_is_flash( $id ) ) {
			$flash++;
		}
	}
	?>
	<section class="xc-ticker<?php echo count( $ids ) < 2 ? ' is-static' : ''; ?><?php echo $flash ? ' has-flash' : ''; ?>"
		aria-label="<?php echo esc_attr( $r['label'] ); ?>"
		data-xc-ticker
		data-xc-speed="<?php echo esc_attr( $r['speed'] ); ?>">
		<div class="xc-ticker__bar">
			<h2 class="xc-ticker__label">
				<span class="xc-ticker__live" aria-hidden="true"><span class="xc-dot"></span></span>
				<span class="xc-ticker__label-text"><?php echo esc_html( $r['label'] ); ?></span>
			</h2>

			<div class="xc-ticker__viewport" data-xc-viewport>
				<ul class="xc-ticker__track" data-xc-track role="list">
					<?php for ( $g = 0 ; $g < 2 ; $g++ ) : ?>
						<li class="xc-ticker__group-wrap" data-xc-group<?php echo $g ? ' aria-hidden="true"' : ''; ?>>
							<ul class="xc-ticker__group" role="list">
								<?php foreach ( $ids as $id ) : ?>
									<?php xc_ticker_item( $id, (bool) $g ); ?>
								<?php endforeach; ?>
							</ul>
						</li>
					<?php endfor; ?>
				</ul>
			</div>

			<div class="xc-ticker__controls">
				<button type="button" class="xc-ticker__btn" data-xc-toggle
					aria-pressed="false"
					title="<?php esc_attr_e( 'Mettre le défilement en pause', 'xpress-congo' ); ?>">
					<svg class="xc-icon xc-icon--pause" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5h3v14H8zM13 5h3v14h-3z"/></svg>
					<svg class="xc-icon xc-icon--play" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5l11 7-11 7z"/></svg>
					<span class="xc-ticker__btn-text"><?php esc_html_e( 'Pause', 'xpress-congo' ); ?></span>
				</button>
			</div>
		</div>
	</section>
	<?php
}

/* -------------------------------------------------------------------------
 * 12. Publicité — Google AdSense (formats, densité, CLS, consentement)
 * ---------------------------------------------------------------------- */

/**
 * Formats d'annonces pris en charge, avec l'espace réservé côté CSS.
 *
 * Les hauteurs minimales correspondent aux tailles réellement servies par
 * AdSense selon la largeur de l'écran : sans réservation, l'annonce qui
 * arrive plus tard décale la page (Core Web Vitals / CLS).
 *
 * @return array
 */
function xc_ad_formats() {
	return array(
		'leaderboard' => array(
			'label'  => __( 'Bannière haute', 'xpress-congo' ),
			'sizes'  => '320 × 100 · 728 × 90 · 970 × 250',
			'format' => 'auto',
			'full'   => true,
			'wide'   => true,
		),
		'rectangle'   => array(
			'label'  => __( 'Rectangle', 'xpress-congo' ),
			'sizes'  => '320 × 100 · 300 × 250',
			'format' => 'auto',
		),
		'halfpage'    => array(
			'label'  => __( 'Demi-page', 'xpress-congo' ),
			'sizes'  => '300 × 250 · 300 × 600',
			'format' => 'auto',
		),
		'infeed'      => array(
			'label'     => __( 'Annonce dans le fil', 'xpress-congo' ),
			'sizes'     => 'native fluide',
			'format'    => 'fluid',
			'layout'    => true,
			'label_req' => true,
		),
		'inarticle'   => array(
			'label'     => __( 'Annonce dans l\'article', 'xpress-congo' ),
			'sizes'     => 'fluide · 336 × 280',
			'format'    => 'fluid',
			'layout'    => true,
			'label_req' => true,
		),
	);
}

/**
 * Emplacements du site : format, ID d'annonce et chargement différé.
 *
 * Un emplacement n'est imprimé que si son identifiant de bloc est renseigné
 * dans le Customizer — remplir le champ suffit donc à l'activer.
 *
 * @return array
 */
function xc_ad_slots() {
	return array(
		'below_header' => array(
			'format' => 'leaderboard',
			'mod'    => 'xc_ad_slot_header',
			'name'   => __( 'Sous l\'en-tête (bannière large)', 'xpress-congo' ),
			'lazy'   => false,
		),
		'hero'         => array(
			'format' => 'rectangle',
			'mod'    => 'xc_ad_slot_hero',
			'name'   => __( 'Accueil — colonne de droite', 'xpress-congo' ),
			'lazy'   => true,
		),
		'feed'         => array(
			'format'   => 'infeed',
			'mod'      => 'xc_ad_slot_feed',
			'layout'   => 'xc_ad_slot_feed_layout',
			'name'     => __( 'Accueil — insérée dans une rubrique', 'xpress-congo' ),
			'lazy'     => true,
			'max_page' => 1,
		),
		'in_article'   => array(
			'format' => 'inarticle',
			'mod'    => 'xc_ad_slot_article',
			'layout' => 'xc_ad_slot_article_layout',
			'name'   => __( 'Article — dans le corps du texte', 'xpress-congo' ),
			'lazy'   => true,
		),
		'sidebar'      => array(
			'format' => 'halfpage',
			'mod'    => 'xc_ad_slot_sidebar',
			'name'   => __( 'Article — colonne latérale (demi-page)', 'xpress-congo' ),
			'lazy'   => true,
		),
		'before_footer' => array(
			'format' => 'rectangle',
			'mod'    => 'xc_ad_slot_footer',
			'name'   => __( 'Avant le pied de page', 'xpress-congo' ),
			'lazy'   => true,
			'skip_singular' => true,
		),
	);
}

/**
 * Identifiant éditeur normalisé (ca-pub-XXXXXXXXXXXXXXXX).
 *
 * @return string Vide si absent ou invalide.
 */
function xc_adsense_client() {
	$raw = trim( (string) xc_opt( 'xc_ad_client', '' ) );
	if ( '' === $raw ) {
		return '';
	}
	$raw = preg_replace( '/\s+/', '', $raw );
	if ( preg_match( '/^ca-pub-\d{6,20}$/', $raw ) ) {
		return $raw;
	}
	if ( preg_match( '/^\d{6,20}$/', $raw ) ) {
		return 'ca-pub-' . $raw;
	}
	return '';
}

/**
 * La publicité est-elle activée globalement ?
 */
function xc_ads_enabled() {
	if ( ! (int) get_theme_mod( 'xc_ads_enabled', 0 ) ) {
		return false;
	}
	return (bool) xc_adsense_client();
}

/**
 * Un emplacement est-il prêt à être servi ?
 *
 * @param string $slot Clé de xc_ad_slots().
 * @return bool
 */
function xc_ad_ready( $slot ) {
	$slots = xc_ad_slots();
	if ( empty( $slots[ $slot ] ) ) {
		return false;
	}
	$conf = $slots[ $slot ];
	if ( ! empty( $conf['skip_singular'] ) && is_singular() ) {
		return false;
	}
	return '' !== trim( (string) get_theme_mod( $conf['mod'], '' ) );
}

/**
 * Pages où l'on peut insérer des annonces (politique Google : pas de pub sur
 * les pages pauvres en contenu, ni sur les pages d'erreur).
 *
 * @return bool
 */
function xc_ads_allowed() {
	if ( is_404() || ( is_search() && ! have_posts() ) ) {
		return false;
	}
	if ( is_feed() || is_trackback() || is_robots() ) {
		return false;
	}
	if ( ! empty( $GLOBALS['post'] ) && is_singular() ) {
		$words = str_word_count( wp_strip_all_tags( (string) get_post_field( 'post_content', get_the_ID() ) ) );
		if ( $words < (int) apply_filters( 'xc_ads_min_words', 200 ) ) {
			return false;
		}
	}
	return (bool) apply_filters( 'xc_ads_allowed', true );
}

/**
 * Affiche-t-on les réservations vides (maquette) ? Réservé aux éditeurs.
 */
function xc_ad_show_placeholder() {
	$show = is_user_logged_in() && current_user_can( 'manage_options' );
	return (bool) apply_filters( 'xc_ads_show_placeholders', $show );
}

/**
 * Libellé « Publicité » — obligatoire pour les formats natifs (fil / article).
 *
 * @param array $conf Format.
 * @return string
 */
function xc_ad_label( $conf ) {
	if ( ! get_theme_mod( 'xc_ad_label', 1 ) && empty( $conf['label_req'] ) ) {
		return '';
	}
	return __( 'Publicité', 'xpress-congo' );
}

/**
 * Imprime un emplacement publicitaire conforme AdSense.
 *
 * @param string $slot  Clé de xc_ad_slots().
 * @param array  $args  extra : 'class'.
 * @return string|void
 */
function xc_ad( $slot, $args = array() ) {
	$slots   = xc_ad_slots();
	$formats = xc_ad_formats();
	if ( empty( $slots[ $slot ] ) || empty( $formats[ $slots[ $slot ]['format'] ] ) ) {
		return;
	}
	$conf = $formats[ $slots[ $slot ]['format'] ];
	$meta = $slots[ $slot ];

	// Densité maximale par page (recommandation Google : 3 annonces de contenu).
	static $served = array();
	$served[ $slot ] = isset( $served[ $slot ] ) ? $served[ $slot ] + 1 : 1;
	$max             = (int) apply_filters( 'xc_ad_max_per_page', isset( $meta['max_page'] ) ? $meta['max_page'] : 0, $slot );
	if ( $max > 0 && $served[ $slot ] > $max ) {
		return;
	}

	$ready    = xc_ad_ready( $slot ) && xc_ads_enabled() && xc_ads_allowed();
	$show_mb  = ! $ready && xc_ad_show_placeholder() && xc_ad_slot_exists( $slot );
	if ( ! $ready && ! $show_mb ) {
		return;
	}

	$client   = xc_adsense_client();
	$slot_id  = preg_replace( '/[^0-9]/', '', (string) get_theme_mod( $meta['mod'], '' ) );
	$format   = $conf['format'];
	$layout   = ! empty( $conf['layout'] ) && ! empty( $meta['layout'] )
		? trim( (string) get_theme_mod( $meta['layout'], '' ) )
		: '';
	$channel  = trim( (string) xc_opt( 'xc_ad_channel', '' ) );
	$test     = (int) get_theme_mod( 'xc_ad_test', 0 );
	$label    = xc_ad_label( $conf );
	// Modificateur de rendu : fluide (natif) ou responsive (tailles fixes).
	$render   = 'fluid' === $conf['format'] ? 'fluid' : 'responsive';
	$classes  = 'xc-ad xc-ad--' . esc_attr( $slot ) . ' xc-ad--' . $render;
	$classes .= $ready ? '' : ' is-placeholder';
	$classes .= ! empty( $conf['wide'] ) ? ' is-wide' : '';
	$extra    = isset( $args['class'] ) ? ' ' . esc_attr( $args['class'] ) : '';

	$out  = '<aside class="' . $classes . $extra . '" data-xc-ad="' . esc_attr( $slot ) . '" aria-label="' . esc_attr( $conf['label'] ) . '"' . ( $ready ? ' data-xc-ad-ready="1"' : '' ) . '>';
	if ( '' !== $label ) {
		$out .= '<span class="xc-ad__label">' . esc_html( $label ) . '</span>';
	}
	$out .= '<div class="xc-ad__box">';

	if ( $ready ) {
		$attrs = 'class="adsbygoogle"'
			. ' style="display:block"'
			. ' data-ad-client="' . esc_attr( $client ) . '"'
			. ' data-ad-slot="' . esc_attr( $slot_id ) . '"'
			. ' data-ad-format="' . esc_attr( $format ) . '"';
		if ( 'auto' === $format ) {
			$attrs .= ' data-full-width-responsive="true"';
		}
		if ( $layout ) {
			$attrs .= ' data-ad-layout-key="' . esc_attr( $layout ) . '"';
		}
		if ( $channel ) {
			$attrs .= ' data-ad-channel="' . esc_attr( preg_replace( '/[^0-9]/', '', $channel ) ) . '"';
		}
		if ( $test ) {
			$attrs .= ' data-adtest="on"';
		}
		if ( ! empty( $meta['lazy'] ) ) {
			$attrs .= ' data-xc-ad-lazy';
		}
		$out .= '<ins ' . $attrs . '></ins>';
		// Les unités du haut de page sont poussées immédiatement (extrait officiel Google),
		// les autres le sont au défilement par assets/js/main.js.
		if ( empty( $meta['lazy'] ) ) {
			$out .= '<script>(adsbygoogle = window.adsbygoogle || []).push({});</script>';
		}
	} else {
		$out .= '<span class="xc-ad__hint">' . esc_html( $conf['label'] ) . ' — ' . esc_html( $conf['sizes'] ) . '</span>';
		$out .= '<span class="xc-ad__note">' . esc_html__( 'Emplacement réservé : renseignez l\'identifiant du bloc dans Réglages → Xpress Congo → Publicité', 'xpress-congo' ) . '</span>';
	}

	$out .= '</div></aside>';

	if ( isset( $args['echo'] ) && false === $args['echo'] ) {
		return $out;
	}
	echo $out; // phpcs:ignore WordPress.Security.EscapeOutput
}

/**
 * L'emplacement existe-t-il (même non configuré) ? Sert à la maquette éditeur.
 *
 * @param string $slot Clé.
 * @return bool
 */
function xc_ad_slot_exists( $slot ) {
	$slots = xc_ad_slots();
	if ( empty( $slots[ $slot ] ) ) {
		return false;
	}
	$conf = $slots[ $slot ];
	if ( ! empty( $conf['skip_singular'] ) && is_singular() ) {
		return false;
	}
	return true;
}

/* -------------------------------------------------------------------------
 * 13. Bannière personnalisée (image, sans AdSense)
 * ---------------------------------------------------------------------- */

/**
 * La bannière personnalisée est-elle activée et prête ?
 */
function xc_banner_ready() {
	if ( ! (int) get_theme_mod( 'xc_banner_enabled', 0 ) ) {
		return false;
	}
	$img_id = (int) get_theme_mod( 'xc_banner_image', 0 );
	return $img_id && wp_attachment_is_image( $img_id );
}

/**
 * Imprime la bannière personnalisée (image uploadée via la médiathèque).
 *
 * Elle s'affiche à la place de la bannière AdSense « below_header » quand elle
 * est activée dans le Customizer. L'image est responsive, cliquable si un lien
 * est renseigné, et accessible (alt configurable).
 *
 * @param array $args extra : 'class'.
 * @return string|void
 */
function xc_custom_banner( $args = array() ) {
	if ( ! xc_banner_ready() ) {
		return;
	}

	$img_id = (int) get_theme_mod( 'xc_banner_image', 0 );
	$url    = trim( (string) get_theme_mod( 'xc_banner_url', '' ) );
	$alt    = trim( (string) get_theme_mod( 'xc_banner_alt', '' ) );

	// Alt : explicite > alt médiathèque > vide.
	if ( '' === $alt ) {
		$alt = get_post_meta( $img_id, '_wp_attachment_image_alt', true );
	}
	if ( '' === $alt ) {
		$alt = get_the_title( $img_id );
	}

	// L'image responsive est servie par WordPress (srcset + sizes).
	$size     = apply_filters( 'xc_banner_image_size', 'full', $img_id );
	$image    = wp_get_attachment_image( $img_id, $size, false, array(
		'alt'      => $alt,
		'loading'  => 'eager',
		'decoding' => 'async',
	) );

	$classes = 'xc-banner' . ( isset( $args['class'] ) ? ' ' . esc_attr( $args['class'] ) : '' );

	$out = '<aside class="' . $classes . '" aria-label="Bannière">';
	if ( '' !== $url ) {
		$out .= '<a class="xc-banner__link" href="' . esc_url( $url ) . '">';
	}
	$out .= $image;
	if ( '' !== $url ) {
		$out .= '</a>';
	}
	$out .= '</aside>';

	if ( isset( $args['echo'] ) && false === $args['echo'] ) {
		return $out;
	}
	echo $out; // phpcs:ignore WordPress.Security.EscapeOutput
}

/**
 * Script AdSense unique, chargé en asynchrone dans le <head>.
 */
function xc_ad_script() {
	if ( ! xc_ads_enabled() || ! xc_ads_allowed() ) {
		return;
	}
	$client = xc_adsense_client();
	$url    = 'https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' . rawurlencode( $client );

	// Paramètres additionnels éventuels (expérimentations, correlator…).
	$url .= (string) apply_filters( 'xc_adsense_script_params', '' );

	// Un seul et unique tag par page : c'est une exigence Google. Le contrôle
	// « Expérience utilisateur renforcée » (UEP) s'active depuis le tableau de
	// bord AdSense, il ne nécessite pas second script.
	echo '<script async src="' . esc_url( $url ) . '" crossorigin="anonymous"></script>' . "\n";
}
add_action( 'wp_head', 'xc_ad_script', 1 );

/**
 * Prises de contact réseau anticipées vers la régie.
 *
 * @param array  $urls        URLs.
 * @param string $relation_type Relation.
 * @return array
 */
function xc_ad_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type && xc_ads_enabled() ) {
		$urls[] = 'https://pagead2.googlesyndication.com';
		$urls[] = 'https://googleads.g.doubleclick.net';
		$urls[] = 'https://adservice.google.com';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'xc_ad_resource_hints', 10, 2 );

/**
 * Insertion « dans l'article » après un paragraphe, sans casser le balisage.
 *
 * @param string $content Contenu.
 * @return string
 */
function xc_ad_in_content( $content ) {
	if ( is_admin() || ! is_main_query() || ! is_singular( 'post' ) ) {
		return $content;
	}
	if ( ! xc_ad_ready( 'in_article' ) || ! xc_ads_enabled() || ! xc_ads_allowed() ) {
		return $content;
	}
	$after = max( 2, (int) get_theme_mod( 'xc_ad_after_paragraph', 3 ) );
	if ( false === strpos( $content, '</p>' ) ) {
		return $content;
	}
	$parts      = explode( '</p>', $content );
	$paragraphs = count( $parts ) - 1; // nombre de </p> réellement présents
	if ( $paragraphs <= $after ) {
		return $content; // article trop court pour y insérer une annonce
	}
	$ad = xc_ad( 'in_article', array( 'echo' => false ) );
	if ( ! $ad ) {
		return $content;
	}

	// On recolle bloc par bloc, en glissant l'annonce après le nième paragraphe.
	$out = '';
	foreach ( $parts as $i => $part ) {
		$out .= ( $i < $paragraphs ) ? $part . '</p>' : $part;
		if ( $i === $after - 1 ) {
			$out .= $ad;
		}
	}
	return $out;
}
add_filter( 'the_content', 'xc_ad_in_content', 12 );
