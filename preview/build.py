#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Aperçu statique du thème Xpress Congo.

Génère preview/index.html à partir du même balisage que rendent header.php,
xc_ticker() et front-page.php, afin de valider le CSS/JS hors WordPress.
Le dossier preview/ n'est pas livré dans le thème : il sert uniquement à
visualiser le rendu dans un navigateur.

Usage :  python3 preview/build.py
"""
import html
import json
import os
import time

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
NOW = int(time.time())

# --- Contenu de démonstration (reprend les titres de la maquette) ---------
TICKER = [
    dict(t="L'inspecteur principal Christian Mbumba arrêté à Kinshasa pour trafic présumé de plaques",
         cat="Affaires", slug="affaires", ago=8),
    dict(t="Kinshasa adopte un nouveau plan de mobilité pour ses 14 communes dès janvier",
         cat="Société", slug="societe", ago=24),
    dict(t="La RDC et la Zambie relancent la liaison électrique de 570 km",
         cat="Afrique", slug="afrique", ago=47),
    dict(t="Réforme foncière : ce qui change vraiment pour les propriétaires",
         cat="Politique", slug="politique", ago=63),
    dict(t="Dédouanement au port de Matadi : les délais ramenés à 72 heures annoncées",
         cat="Économie", slug="economie", ago=140),
    dict(t="Fintech : Pay Congo lève 4 M$ pour son réseau de paiement mobile",
         cat="Technologie", slug="technologie", ago=210),
    dict(t="Ligue 1 : le TP Mazembe s'impose à Lubumbashi et reprend la tête",
         cat="Sport", slug="sport", ago=330),
    dict(t="Climat : le bassin du Congo reçoit 120 M$ de nouveaux financements",
         cat="International", slug="international", ago=480),
]

LEAD = dict(t="Souveraineté numérique : la RDC veut héberger ses données avant 2027",
            cat="Affaires", slug="affaires",
            dek="Le gouvernement affiche un objectif clair rapatrier les serveurs, former les ingénieurs, et réduire la dépendance aux hébergeurs étrangers. Mais l'ambition tient-elle face aux coûts réels ?",
            time="07:33", rt="4 min de lecture")

SIDE = [
    dict(t="Économie : ce que change la réforme du code des investissements", cat="À la une", slug="rdc"),
    dict(t="Santé publique : la couverture vaccinale progresse dans 9 provinces", cat="À la une", slug="rdc"),
    dict(t="Transports : le projet de périphérique nord de Kinshasa validé", cat="À la une", slug="rdc"),
    dict(t="Énergie : Inga 3, où en est réellement le chantier ?", cat="À la une", slug="rdc"),
]

SECONDARY = [
    dict(t="Affaires : le nouveau code des investissements entre en vigueur", cat="Affaires", slug="affaires",
         dek="Moins de démarches, un guichet unique et des incitations ciblées : les entreprises attendaient ce texte depuis trois ans.",
         date="15 décembre 2025", rt="6 min de lecture"),
    dict(t="Résilience urbaine : la capitale veut désengorner ses artères", cat="Actualité RDC", slug="rdc",
         dek="Trois corridors prioritaires, des pistes cyclables et un plan de bus à haut niveau de service.",
         date="15 décembre 2025", rt="5 min de lecture"),
    dict(t="Culture et musique : les festivals d'hiver se structurent", cat="Culture", slug="culture",
         dek="Producteurs, communes et sponsors cherchent un modèle économique qui tienne au-delà d'une édition.",
         date="14 décembre 2025", rt="3 min de lecture"),
]

RDC = [
    dict(t="Décentralisation : les provinces réclament davantage de recettes propres", cat="Actualité RDC", slug="rdc",
         dek="Le débat fiscal revient au Parlement, entre transferts promis et capacités de gestion réellement évaluées.",
         date="15 décembre 2025", rt="7 min de lecture"),
    dict(t="Agriculture : la filière manioc se professionnalise dans le Kwango", cat="Actualité RDC", slug="rdc",
         dek="Coopératives, unités de transformation et contrats stables : une filière qui crée des emplois ruraux.",
         date="14 décembre 2025", rt="4 min de lecture"),
]
RDC_LIST = [
    "Éducation : 1 200 nouvelles salles de classe annoncées",
    "Justice : la cour d'appel de Kinshasa teste le dépôt dématérialisé",
    "Eau potable : 38 zones de desserte ajoutées au calendrier",
]

AFRIQUE = [
    dict(t="CEDEAO : la zone monétaire commune gagne en précision", cat="Afrique", slug="afrique",
         dek="Chronologie, ancrage et gouvernance : ce que dit le dernier calendrier technique.",
         date="14 décembre 2025", rt="5 min"),
    dict(t="Commerce intra-africain : le corridor Lubumbashi–Dar es Salaam accélère", cat="Afrique", slug="afrique",
         dek="Moins de formalités aux postes frontaliers, des temps de transit en baisse de 22 %.",
         date="13 décembre 2025", rt="6 min"),
    dict(t="Énergie : six pays s'accordent sur un marché électrique régional", cat="Afrique", slug="afrique",
         dek="Un texte qui permet enfin d'échanger de l'électricité comme une marchandise.",
         date="12 décembre 2025", rt="4 min"),
]

INTER = [
    dict(t="COP climat : le fonds « pertes et préjudices » devient opérationnel", cat="International", slug="international",
         dek="Premiers versements attendus au printemps, avec des critères d'éligibilité discutés.",
         date="13 décembre 2025", rt="8 min"),
    dict(t="Numérique : la régulation des plateformes change de braquet", cat="International", slug="international",
         dek="Obligations de transparence, délais de retrait : ce que les États appliquent vraiment.",
         date="12 décembre 2025", rt="6 min"),
    dict(t="Santé mondiale : la recherche sur les maladies négligées retrouve des budgets", cat="International", slug="international",
         dek="Une enveloppe pluriannuelle pour dix programmes prioritaires.",
         date="11 décembre 2025", rt="5 min"),
]

MENU = ["Accueil", "Actualité RDC", "Affaires", "Afrique", "International",
        "Sport", "Culture", "Technologie", "Opinion"]

e = html.escape

def fr_date(ts=None, weekday=True):
    """Date longue en franais, aligne sur l'horloge de la machine."""
    st = time.localtime(ts if ts is not None else NOW)
    jours = ["lundi", "mardi", "mercredi", "jeudi", "vendredi", "samedi", "dimanche"]
    mois = ["janvier", "f" + chr(233) + "vrier", "mars", "avril", "mai", "juin", "juillet",
            "ao" + chr(255) + "t", "septembre", "octobre", "novembre", "d" + chr(233) + "cembre"]
    label = "%d %s %d" % (st.tm_mday, mois[st.tm_mon - 1], st.tm_year)
    jour = jours[st.tm_wday]
    if weekday:
        return (jour[0].upper() + jour[1:]) + " " + label
    return label




def ago_label(minutes):
    if minutes < 60:
        return "il y a %d min" % minutes
    if minutes < 1440:
        return "il y a %d h" % (minutes // 60)
    return "hier"


def ticker_items():
    out = []
    for it in TICKER:
        ts = NOW - it["ago"] * 60
        iso = time.strftime("%Y-%m-%dT%H:%M:%SZ", time.gmtime(ts))
        flash = " is-flash" if it["ago"] < 90 else ""
        out.append(
            '\t\t\t\t\t<li class="xc-ticker__item%s">\n'
            '\t\t\t\t\t\t<span class="xc-ticker__bullet" aria-hidden="true"></span>\n'
            '\t\t\t\t\t\t<a class="xc-ticker__link" href="#">\n'
            '\t\t\t\t\t\t\t<time class="xc-ticker__time" datetime="%s" data-xc-ts="%s">%s</time>\n'
            '\t\t\t\t\t\t\t<span class="xc-ticker__cat xc-cat--%s">%s</span>\n'
            '\t\t\t\t\t\t\t<span class="xc-ticker__title">%s</span>\n'
            '\t\t\t\t\t\t</a>\n'
            '\t\t\t\t\t</li>' % (flash, iso, ts, ago_label(it["ago"]), it["slug"], e(it["cat"]), e(it["t"]))
        )
    return "\n".join(out)


def ticker():
    group = ('<li class="xc-ticker__group-wrap" data-xc-group>\n'
             '\t\t\t\t\t\t<ul class="xc-ticker__group" role="list">\n%s\n\t\t\t\t\t\t</ul>\n'
             '\t\t\t\t\t</li>') % ticker_items()
    clone = ('<li class="xc-ticker__group-wrap" data-xc-group aria-hidden="true">\n'
             '\t\t\t\t\t\t<ul class="xc-ticker__group" role="list">\n%s\n\t\t\t\t\t\t</ul>\n'
             '\t\t\t\t\t</li>') % ticker_items()
    return """
	<section class="xc-ticker" aria-label="Dernières minutes" data-xc-ticker data-xc-speed="62">
		<div class="xc-ticker__bar">
			<h2 class="xc-ticker__label">
				<span class="xc-ticker__live" aria-hidden="true"><span class="xc-dot"></span></span>
				<span class="xc-ticker__label-text">Dernières minutes</span>
			</h2>

			<div class="xc-ticker__viewport" data-xc-viewport>
				<ul class="xc-ticker__track" data-xc-track role="list">
					%s
					%s
				</ul>
			</div>

			<div class="xc-ticker__controls">
				<button type="button" class="xc-ticker__btn" data-xc-toggle aria-pressed="false" title="Mettre le défilement en pause">
					<svg class="xc-icon xc-icon--pause" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5h3v14H8zM13 5h3v14h-3z"/></svg>
					<svg class="xc-icon xc-icon--play" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5l11 7-11 7z"/></svg>
					<span class="xc-ticker__btn-text">Pause</span>
				</button>
			</div>
		</div>
	</section>""" % (group, clone)


def placeholder(ratio, label, mono=True):
    span = '<span class="xc-thumb__mono" aria-hidden="true">X</span>' if mono else ""
    return ('<div class="xc-thumb xc-thumb--%s xc-thumb--placeholder" aria-hidden="true">%s<span>%s</span></div>'
            % (ratio, span, e(label)))


def kicker(cat, slug):
    return ('<a class="xc-kicker xc-cat--%s" href="#"><span class="xc-kicker__mark" aria-hidden="true"></span>%s</a>'
            % (slug, e(cat)))


def card(a, ratio="16x9", words=18, h="h3"):
    return """
		<article class="xc-card">
			%s
			%s
			<%s class="xc-card__title"><a href="#">%s</a></%s>
			<p class="xc-card__excerpt">%s</p>
			<div class="xc-meta"><time class="xc-entry-date" datetime="2025-12-15">%s</time><span class="xc-meta__sep">·</span><span>%s</span></div>
		</article>""" % (placeholder(ratio, a["cat"]), kicker(a["cat"], a["slug"]), h, e(a["t"]), h,
                        e(a["dek"]), a.get("date", "15 décembre 2025"), a.get("rt", "5 min de lecture"))


def section(title, slug, body, more="Tout voir"):
    return """
		<section class="xc-section xc-cat--%s">
			<div class="xc-section__head">
				<h2 class="xc-section__title">%s</h2>
				<a class="xc-section__more" href="#">%s <span aria-hidden="true">→</span></a>
			</div>
			%s
		</section>""" % (slug, e(title), e(more), body)


AD_SLOTS = {
    "below_header": ("Bannière haute", "320 × 100 · 728 × 90 · 970 × 250", "auto"),
    "hero": ("Rectangle", "320 × 100 · 300 × 250", "auto"),
    "feed": ("Annonce dans le fil", "native fluide", "fluid"),
    "in_article": ("Annonce dans l'article", "fluide · 336 × 280", "fluid"),
    "sidebar": ("Demi-page", "300 × 250 · 300 × 600", "auto"),
    "before_footer": ("Rectangle", "320 × 100 · 300 × 250", "auto"),
}

# Unités poussées dès le chargement (extrait officiel) vs chargées au défilement.
AD_INLINE_PUSH = ("below_header",)


def ad(slot, filled=False, client="ca-pub-1234567890123456", slot_id="1234567890"):
    """Markup d'un emplacement, calqué sur xc_ad() : maquette ou annonce réelle."""
    label, sizes, fmt = AD_SLOTS[slot]
    render = "fluid" if fmt == "fluid" else "responsive"
    cls = "xc-ad xc-ad--%s xc-ad--%s" % (slot, render)
    if slot == "below_header":
        cls += " is-wide"
    out = '\t<aside class="%s%s" data-xc-ad="%s" aria-label="%s"%s>\n' % (
        cls, "" if filled else " is-placeholder", slot, e(label),
        ' data-xc-ad-ready="1"' if filled else "")
    out += '\t\t<span class="xc-ad__label">Publicité</span>\n'
    out += '\t\t<div class="xc-ad__box">\n'
    if filled:
        attrs = ('class="adsbygoogle" style="display:block" data-ad-client="%s" '
                 'data-ad-slot="%s" data-ad-format="%s"') % (client, slot_id, fmt)
        if fmt == "auto":
            attrs += ' data-full-width-responsive="true"'
        if slot not in AD_INLINE_PUSH:
            attrs += " data-xc-ad-lazy"
        out += '\t\t\t<ins %s></ins>\n' % attrs
        if slot in AD_INLINE_PUSH:
            out += '\t\t\t<script>(adsbygoogle = window.adsbygoogle || []).push({});</script>\n'
    else:
        out += '\t\t\t<span class="xc-ad__hint">%s — %s</span>\n' % (e(label), e(sizes))
        out += ('\t\t\t<span class="xc-ad__note">Emplacement réservé : renseignez l\'identifiant '
                'du bloc dans Réglages → Xpress Congo → Publicité</span>\n')
    out += '\t\t</div>\n\t</aside>\n'
    return out


def grid(items, cls="xc-grid-3", ad_after=None):
    parts = []
    for i, a in enumerate(items, 1):
        parts.append(card(a))
        if ad_after == i:
            parts.append("\n\t\t\t" + ad("feed"))
    return '<div class="%s">%s\n\t\t</div>' % (cls, "".join(parts))


HEAD = """<!DOCTYPE html>
<html lang="fr-FR" class="no-js">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0b1f3a">
<title>XPRESS CONGO — L'information avec clarté</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;700;800;900&family=Inter:wght@400;500;600;700;800&family=Newsreader:ital,opsz,wght@0,6..72,400;1,6..72,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="theme/style.css">
<script>document.documentElement.className = document.documentElement.className.replace('no-js', 'js');</script>
</head>
<body class="home blog">
<a class="skip-link" href="#xc-content">Aller au contenu</a>
<div id="page" class="xc-site">
"""

TOPBAR = """
	<div class="xc-topbar">
		<div class="xc-container">
			<div class="xc-topbar__left">
				<span class="xc-topbar__date">Mardi 15 décembre 2025</span>
				<span class="xc-topbar__sep" aria-hidden="true"></span>
				<span class="xc-topbar__live"><span class="xc-dot"></span>Kinshasa · RDC</span>
				<span class="xc-topbar__clock" data-xc-clock aria-hidden="true"></span>
			</div>
			<div class="xc-topbar__right">
				<ul class="xc-topbar__menu">
					<li><a href="#">Rédaction</a></li>
					<li><a href="#">Publicité</a></li>
					<li><a href="#">Contact</a></li>
				</ul>
				<div class="xc-social">
					<a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.7-3.9 1.1 0 2.2.2 2.2.2v2.4h-1.2c-1.2 0-1.6.8-1.6 1.6V12h2.7l-.4 2.9h-2.3v7A10 10 0 0 0 22 12Z"/></svg></a>
					<a href="#" aria-label="X"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M17.5 3h3.2l-7 8 8.3 10h-6.5l-5-6.2-5.8 6.2H1.5l7.5-8.6L1 3h6.7l4.6 5.8L17.5 3Zm-1.1 16h1.8L7.7 4.9H5.8L16.4 19Z"/></svg></a>
					<a href="#" aria-label="WhatsApp"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.5 15.3L2 22l4.8-1.4A10 10 0 1 0 12 2Zm5.6 14.2c-.2.7-1.4 1.3-2 1.4-.5.1-1.2.1-1.9-.1-.4-.1-1-.3-1.7-.6-3-1.3-4.9-4.3-5-4.5-.2-.2-1.2-1.6-1.2-3s.7-2.1 1-2.4c.2-.3.5-.4.7-.4h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .6l-.4.6-.3.4c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.3 2.4 1.5.3.1.5.1.6-.1.2-.1.7-.8.9-1.1.2-.3.4-.2.6-.1l2 1c.2.1.4.2.4.3.1.2.1.8-.1 1.5Z"/></svg></a>
					<a href="#" aria-label="YouTube"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M23 12s0-3.3-.4-4.9a2.6 2.6 0 0 0-1.8-1.8C19.2 4.9 12 4.9 12 4.9s-7.2 0-8.8.4A2.6 2.6 0 0 0 1.4 7.1C1 8.7 1 12 1 12s0 3.3.4 4.9a2.6 2.6 0 0 0 1.8 1.8c1.6.4 8.8.4 8.8.4s7.2 0 8.8-.4a2.6 2.6 0 0 0 1.8-1.8C23 15.3 23 12 23 12ZM9.8 15.5v-7l6 3.5-6 3.5Z"/></svg></a>
				</div>
			</div>
		</div>
	</div>
"""

HEADER = """
	<header class="xc-header">
		<div class="xc-container">
			<div class="xc-header__main">
				<div class="xc-brand">
					<a class="xc-brand__text" href="#" rel="home">
						<span class="xc-brand__mark" aria-hidden="true">
							<svg viewBox="0 0 48 48" width="44" height="44" aria-hidden="true">
								<circle cx="24" cy="24" r="21.5" fill="none" stroke="#0b1f3a" stroke-width="3"/>
								<path d="M14 15 L24 24 L34 15" fill="none" stroke="#0b1f3a" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M14 33 L24 24 L34 33" fill="none" stroke="#f26522" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</span>
						<span class="xc-brand__words">
							<span class="xc-brand__name">Xpress <span>Congo</span></span>
							<span class="xc-brand__tagline">L'information avec clarté</span>
						</span>
					</a>
				</div>
				<div class="xc-header__actions">
					<button type="button" class="xc-search-toggle" aria-expanded="false" aria-controls="xc-search-panel">
						<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m16.5 16.5 4 4"/></svg>
						<span>Rechercher</span>
					</button>
					<button type="button" class="xc-menu-toggle" aria-expanded="false" aria-controls="xc-primary-nav">
						<span class="xc-burger" aria-hidden="true"><span></span><span></span><span></span></span>
						<span>Menu</span>
					</button>
				</div>
			</div>
			<div class="xc-header__search" id="xc-search-panel">
				<form role="search" method="get" class="xc-form-search" action="#">
					<label class="xc-sr-only" for="xc-s-1">Rechercher sur le site</label>
					<input type="search" id="xc-s-1" name="s" placeholder="Rechercher un sujet, un pays, une personnalité…">
					<button type="submit" class="xc-btn xc-btn--primary">Rechercher</button>
				</form>
			</div>
		</div>

		<nav class="xc-nav" id="xc-primary-nav" aria-label="Navigation principale">
			<div class="xc-container">
				<div class="xc-nav__inner">
					<ul id="primary-menu" class="xc-menu">
						%s
					</ul>
				</div>
			</div>
		</nav>
	</header>
""" % (
    # Reproduit xc_fallback_menu() : Accueil + toutes les rubriques, sous-rubriques en déroulant.
    '<li class="current-menu-item"><a href="index.html">Accueil</a></li>'
    + '<li class="menu-item-has-children"><a href="#">Actualité RDC</a>'
      '<ul class="sub-menu"><li><a href="#">Kinshasa</a></li>'
      '<li><a href="#">Éducation</a></li><li><a href="#">Santé</a></li></ul></li>'
    + "".join('<li><a href="article.html">%s</a></li>' % e(m) for m in MENU[2:])
)


def hero():
    side = "".join("""
					<article class="xc-side-card">
						%s
						<div>
							%s
							<h2 class="xc-side-card__title"><a href="#">%s</a></h2>
							<div class="xc-meta"><span>%s</span></div>
						</div>
					</article>""" % (placeholder("1x1", s["cat"]), kicker("À la une", s["slug"]), e(s["t"]),
                                    ("%02d:%02d" % (7, 40 - i * 7)))
                    for i, s in enumerate(SIDE))
    return """
	<main id="xc-content" class="xc-main">
		<div class="xc-container">
			<div class="xc-front-hero">
				<article class="xc-lead">
					<a class="xc-lead__figure" href="#" tabindex="-1" aria-hidden="true">
						%s
					</a>
					<div class="xc-lead__body">
						%s
						<h1 class="xc-lead__title"><a href="article.html">%s</a></h1>
						<p class="xc-lead__excerpt">%s</p>
						<div class="xc-meta"><time class="xc-entry-date" datetime="2025-12-15">%s</time><span class="xc-meta__sep">·</span><span>%s</span></div>
					</div>
				</article>
				<div class="xc-side-stack">%s
				</div>
			</div>
""" % (placeholder("16x9", LEAD["cat"], mono=False), kicker(LEAD["cat"], LEAD["slug"]), e(LEAD["t"]),
       e(LEAD["dek"]), LEAD["time"], LEAD["rt"], side + "\n\t\t\t\t\t" + ad("hero"))


def body():
    out = [hero()]

    out.append('<div class="xc-front-secondary">%s\n\t\t\t</div>'
               % "".join(card(a, words=16) for a in SECONDARY))

    # RDC : layout "split" (deux cartes + liste + module éditorial « Les plus lus »)
    popular = ('<aside class="xc-widget"><h3 class="xc-widget__title">Les plus lus</h3>'
               '<ol class="xc-numbered">'
               + "".join('<li><a href="#">%s</a></li>' % t for t in RDC_LIST[:4])
               + '</ol></aside>')
    rdc_list = "".join(
        '<li><h4 class="xc-list__title"><a href="#">%s</a></h4>'
        '<time datetime="2025-12-14">%s</time></li>' % (e(t), "14 décembre 2025")
        for t in RDC_LIST)
    rdc_body = ('<div class="xc-split"><div class="xc-grid-2">%s'
                '<ul class="xc-list">%s</ul></div>'
                '<aside class="xc-side-bar">%s</aside></div>'
                % ("".join(card(a) for a in RDC), rdc_list, popular))
    out.append(section("Actualité RDC", "rdc", rdc_body))
    out.append(section("Afrique", "afrique", grid(AFRIQUE, ad_after=2)))
    out.append(section("International", "international", grid(INTER)))

    out.append("""
		<section class="xc-newsletter" id="newsletter">
			<div class="xc-newsletter__grid">
				<div>
					<span class="xc-badge">Newsletter</span>
					<h2 style="margin-top:12px;">L'essentiel de l'actualité, chaque matin</h2>
					<p>Recevez la sélection de la rédaction : ce qui est confirmé, ce qui est en cours de vérification, et ce qu'il faut retenir.</p>
				</div>
				<div>
					<form class="xc-newsletter__form" action="#newsletter" method="post">
						<label class="xc-sr-only" for="xc-nl-email">Adresse e-mail</label>
						<input id="xc-nl-email" type="email" name="email" placeholder="votre@email.com" required>
						<button type="submit" class="xc-btn xc-btn--primary">S'inscrire</button>
					</form>
					<small>Gratuit. Désinscription en un clic. Nous ne partageons jamais votre adresse.</small>
				</div>
			</div>
		</section>""")

    out.append("".join(section(t, s, grid(items)) for t, s, items in [
        ("Économie", "economie", [dict(a, cat="Économie", slug="economie") for a in SECONDARY[:3]]),
        ("Sport", "sport", [dict(a, cat="Sport", slug="sport") for a in SECONDARY[:3]]),
        ("Technologie & innovation", "technologie", [dict(a, cat="Technologie", slug="technologie") for a in SECONDARY[:3]]),
    ]))
    out.append("\t\t</div>\n\t</main>")
    return "\n".join(out)


FOOTER = """
	<footer class="xc-footer">
		<div class="xc-container">
			<div class="xc-footer__top">
				<div class="xc-footer__brand">
					<a class="xc-brand__text" href="#">
						<span class="xc-brand__words">
							<span class="xc-brand__name">Xpress <span>Congo</span></span>
							<span class="xc-brand__tagline">L'information avec clarté. La confiance dans la durée.</span>
						</span>
					</a>
					<p>Média numérique né à Kinshasa. Nous couvrons la RDC, l'Afrique et le monde avec une exigence : vérifier avant de publier.</p>
					<div class="xc-social">
						<a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.7-3.9 1.1 0 2.2.2 2.2.2v2.4h-1.2c-1.2 0-1.6.8-1.6 1.6V12h2.7l-.4 2.9h-2.3v7A10 10 0 0 0 22 12Z"/></svg></a>
						<a href="#" aria-label="X"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M17.5 3h3.2l-7 8 8.3 10h-6.5l-5-6.2-5.8 6.2H1.5l7.5-8.6L1 3h6.7l4.6 5.8L17.5 3Zm-1.1 16h1.8L7.7 4.9H5.8L16.4 19Z"/></svg></a>
						<a href="#" aria-label="Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.2c3.2 0 3.6 0 4.9.1 1.2.1 2 .3 2.5.5.6.2 1 .5 1.5 1 .5.5.8.9 1 1.5.2.5.4 1.3.5 2.5.1 1.3.1 1.7.1 4.9s0 3.6-.1 4.9c-.1 1.2-.3 2-.5 2.5-.2.6-.5 1-1 1.5-.5.5-.9.8-1.5 1-.5.2-1.3.4-2.5.5-1.3.1-1.7.1-4.9.1s-3.6 0-4.9-.1c-1.2-.1-2-.3-2.5-.5-.6-.2-1-.5-1.5-1-.5-.5-.8-.9-1-1.5-.2-.5-.4-1.3-.5-2.5C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.9c.1-1.2.3-2 .5-2.5.2-.6.5-1 1-1.5.5-.5.9-.8 1.5-1 .5-.2 1.3-.4 2.5-.5C8.4 2.2 8.8 2.2 12 2.2Zm0 3.2a6.6 6.6 0 1 0 0 13.2 6.6 6.6 0 0 0 0-13.2Zm0 10.9a4.3 4.3 0 1 1 0-8.6 4.3 4.3 0 0 1 0 8.6Zm6.9-11.1a1.6 1.6 0 1 1-3.1 0 1.6 1.6 0 0 1 3.1 0Z"/></svg></a>
					</div>
				</div>
				<div>
					<h2 class="xc-footer__title">Rubriques</h2>
					<ul class="xc-footer__list">
						<li><a href="#">Actualité RDC</a></li><li><a href="#">Affaires</a></li><li><a href="#">Afrique</a></li>
						<li><a href="#">International</a></li><li><a href="#">Sport</a></li><li><a href="#">Culture</a></li>
					</ul>
				</div>
				<div>
					<h2 class="xc-footer__title">Le média</h2>
					<ul class="xc-footer__list">
						<li><a href="#">Qui sommes-nous</a></li><li><a href="#">La rédaction</a></li><li><a href="#">Charte déontologique</a></li>
						<li><a href="#">Publicité</a></li><li><a href="mailto:contact@xpresscongo.com">contact@xpresscongo.com</a></li>
					</ul>
				</div>
				<div>
					<h2 class="xc-footer__title">Recevoir l'essentiel</h2>
					<p style="font-size:.86rem;color:#a6b6cf;margin-top:0;">Un e-mail le matin : les faits confirmés, le contexte, et ce qu'il faut suivre.</p>
					<form class="xc-footer__newsletter" action="#newsletter" method="post">
						<label class="xc-sr-only" for="xc-footer-email">Adresse e-mail</label>
						<input id="xc-footer-email" type="email" name="email" placeholder="votre@email.com" required style="width:100%;height:44px;border:0;border-radius:8px;padding:0 14px;font:inherit;font-size:.9rem;margin-bottom:8px;color:#11161d;">
						<button type="submit" class="xc-btn xc-btn--primary" style="width:100%;height:44px;">Je m'inscris</button>
					</form>
				</div>
			</div>
			<div class="xc-footer__bottom">
				<span>© 2025 XPRESS CONGO — Tous droits réservés.</span>
				<div class="xc-footer__legal"><ul class="xc-footer__legal-list">
					<li><a href="#">Mentions légales</a></li><li><a href="#">Confidentialité</a></li><li><a href="#">Cookies</a></li>
				</ul></div>
			</div>
		</div>
	</footer>
</div>

<button type="button" class="xc-to-top" aria-label="Revenir en haut de la page">
	<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
	<span class="xc-sr-only">Haut de page</span>
</button>

<script src="theme/main.js"></script>
</body>
</html>
"""


TODAY = fr_date(weekday=False)
YESTERDAY = fr_date(NOW - 86400, weekday=False)
TODAY_ISO = time.strftime("%Y-%m-%d", time.localtime(NOW))
YEST_ISO = time.strftime("%Y-%m-%d", time.localtime(NOW - 86400))
YEAR = str(time.localtime(NOW).tm_year)


PARAGRAPHS = [
	"À Kinshasa, comme dans plusieurs chefs-lieux de province, le transport urbain repose "
	"aujourd'hui sur une mosaïque d'acteurs informels : taxis collectifs, mototaxis et minibus "
	"qui fixent leurs tarifs selon l'heure, l'état de la chaussée et la disponibilité du carburant. "
	"Aucun de ces paramètres n'est publié, et c'est précisément ce manque de lisibilité que le nouveau "
	"cadre réglementaire cherche à corriger.",

	"Le texte adopté prévoit d'abord une obligation d'affichage des grilles tarifaires, commune par "
	"commune, avec une révision trimestrielle indexée sur un panier de référence. Les conducteurs "
	"conservent la main sur leur activité, mais doivent s'enregistrer auprès d'un guichet unique qui "
	"délivre une plaque professionnelle et une attestation d'assurance.",

	"Deuxième pilier : la donnée. Les exploitants de parkings et les coopératives devront transmettre "
	"chaque mois un comptage de véhicules et de trajets. Ces éléments permettront d'arbitrer les "
	"investissements — couloirs bus, pistes cyclables, feux intelligents — sans repartir de zéro à "
	"chaque plan directeur.",

	"Reste la question du financement. Les recettes attendues de l'immatriculation nouvelle couvrent "
	"environ un tiers du dispositif ; le solde repose sur un fonds d'appui dont les premiers "
	"décaissements ne sont pas attendus avant le second trimestre. D'ici là, la charge opérationnelle "
	"reviendra aux communes, dont plusieurs disposent d'un service de transport déjà saturé.",

	"Les organisations de conducteurs, consultées en amont, saluent la méthode mais s'inquiètent des "
	"délais. « Nous n'avons rien contre la régulation, résume l'un d'entre eux ; nous voulons savoir "
	"qui contrôle, et avec quels moyens ». Le gouvernement dispose de six mois pour publier les "
	"textes d'application — un calendrier que la majorité juge tenable, l'opposition ambitieux.",
]

CAPTION = "Un taxi collectif sur l'avenue du Révérend Père Kimbangu, à Kinshasa. — Photo : Xpress Congo"


def article():
    corps = "".join("<p>%s</p>" % e(p) for p in PARAGRAPHS[:2])
    corps += "\n\t\t\t\t\t" + ad("in_article").strip() + "\n\t\t\t\t\t"
    corps += "".join("<p>%s</p>" % e(p) for p in PARAGRAPHS[2:])

    side = """
				<aside class="xc-sidebar" aria-label="Colonne latérale">
					<section class="xc-widget">
						<form role="search" class="wp-block-search">
							<label class="wp-block-search__label" for="preview-search">Rechercher</label>
							<div class="wp-block-search__inside-wrapper">
								<input class="wp-block-search__input" id="preview-search" type="search" placeholder="Rechercher…">
								<button class="wp-block-search__button" type="submit">Rechercher</button>
							</div>
						</form>
					</section>
					<section class="xc-widget">
						<h2 class="wp-block-heading">Articles récents</h2>
						<ul class="wp-block-latest-posts__list">%s</ul>
					</section>
					<section class="xc-widget">
						<h2 class="wp-block-heading">Commentaires récents</h2>
						<ul class="wp-block-latest-comments">
							<li><a href="#">La Rédaction</a> dans « RDC : recensement général »</li>
							<li><a href="#">Trésor Kabongo</a> dans « Actualité à Kinshasa »</li>
						</ul>
					</section>
					%s
				</aside>""" % (
        "".join("<li><a href=\"#\">%s</a></li>" % e(s["t"]) for s in SIDE[:4]),
        ad("sidebar").strip())

    return """<!DOCTYPE html>
<html lang="fr-FR" class="no-js">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Transport urbain : ce que change la nouvelle grille — XPRESS CONGO</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;700;800;900&family=Inter:wght@400;500;600;700;800&family=Newsreader:ital,opsz,wght@0,6..72,400;1,6..72,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="theme/style.css">
<script>document.documentElement.className = document.documentElement.className.replace('no-js', 'js');</script>
</head>
<body class="post-template-default single single-post postid-42 single-format-standard">
<a class="skip-link" href="#xc-content">Aller au contenu</a>
<div id="page" class="xc-site">
""" + TOPBAR + HEADER + ticker() + ad("below_header") + """
	<main id="xc-content" class="xc-main">
		<div class="xc-container">
			<article class="post-42 type-post status-publish format-standard has-post-thumbnail">
				<header class="xc-article-hero">
					<div class="xc-article-hero__top">
						""" + kicker("Actualité RDC", "rdc") + """
					</div>
					<h1>Transport urbain : ce que change vraiment la nouvelle grille tarifaire</h1>
					<p class="xc-dek">Affichage obligatoire des prix, immatriculation professionnelle et
					données de trafic : le cadre adopté par l'Assemblée provinciale redéfinit les règles
					du transport cinétique, sans trancher la question du financement.</p>
					<div class="xc-article-meta">
						<span class="xc-article-meta__author"><span>Trésor Kabongo</span></span>
						<span class="xc-meta__sep">·</span><span>Publié aujourd'hui à 07:33</span>
						<span class="xc-meta__sep">·</span><span>6 min de lecture</span>
						<span class="xc-article-meta__spacer"></span>
						<span class="xc-share"><a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.7-3.9 1.1 0 2.2.2 2.2.2v2.4h-1.2c-1.2 0-1.6.8-1.6 1.6V12h2.7l-.4 2.9h-2.3v7A10 10 0 0 0 22 12Z"/></svg></a><a href="#" aria-label="WhatsApp"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.5 15.3L2 22l4.8-1.4A10 10 0 1 0 12 2Z"/></svg></a></span>
					</div>
				</header>
				<figure class="xc-article-figure">
					""" + placeholder("16x9", "Actualité RDC", mono=False) + """
					<figcaption class="xc-caption">""" + e(CAPTION) + """</figcaption>
				</figure>
				<div class="xc-split xc-article-layout">
					<div>
						<div class="xc-entry">
							""" + corps + """
						</div>
						<div class="xc-tags"><a href="#">Transport</a><a href="#">Kinshasa</a><a href="#">Politique urbaine</a></div>
						<div class="xc-author-box">
							<div><h3>Trésor Kabongo</h3><p>Journaliste à la rédaction de Xpress Congo, en charge des questions urbaines.</p></div>
						</div>
					</div>
					""" + side + """
				</div>
			</article>
		</div>
	</main>
""" + FOOTER


def build():
    # Aperçu : tous les emplacements sont montrés en « maquette » (cadre réservé,
    # format et dimensions). Le snippet réel est produit par xc_ad() dès qu'un
    # identifiant de bloc est renseigné dans le Customizer.
    doc = (HEAD + TOPBAR + HEADER + ticker()
           + ad("below_header")
           + body()
           + ad("before_footer")
           + FOOTER)
    # Dates cohérentes avec l'horloge de la machine (démo fidèle au thème).
    doc = (doc.replace("Mardi 15 d" + chr(233) + "cembre 2025", fr_date())
              .replace("15 d" + chr(233) + "cembre 2025", TODAY)
              .replace("14 d" + chr(233) + "cembre 2025", YESTERDAY)
              .replace("13 d" + chr(233) + "cembre 2025", fr_date(NOW - 2 * 86400, weekday=False))
              .replace("12 d" + chr(233) + "cembre 2025", fr_date(NOW - 3 * 86400, weekday=False))
              .replace("11 d" + chr(233) + "cembre 2025", fr_date(NOW - 4 * 86400, weekday=False))
              .replace("datetime=\"2025-12-15\"", "datetime=\"" + TODAY_ISO + "\"")
              .replace("datetime=\"2025-12-14\"", "datetime=\"" + YEST_ISO + "\"")
              .replace("\u00a9 2025 XPRESS", "\u00a9 " + YEAR + " XPRESS"))
    here = os.path.dirname(os.path.abspath(__file__))
    vendor = os.path.join(here, "theme")
    os.makedirs(vendor, exist_ok=True)

    dest = os.path.join(here, "index.html")
    with open(dest, "w", encoding="utf-8") as f:
        f.write(doc)

    # Page article : couvre les emplacements « dans le texte » et « demi-page ».
    art = article()
    art_path = os.path.join(here, "article.html")
    with open(art_path, "w", encoding="utf-8") as f:
        f.write(art)
    print("écrit :", art_path, len(art), "octets")

    # Copie des fichiers du thème : l'aperçu reste autonome (servi depuis preview/).
    for src, dst in [("../xpress-congo/style.css", "style.css"),
                     ("../xpress-congo/assets/js/main.js", "main.js")]:
        with open(os.path.join(here, src), encoding="utf-8") as fi, \
             open(os.path.join(vendor, dst), "w", encoding="utf-8") as fo:
            fo.write(fi.read())

    print("écrit :", dest, len(doc), "octets")


if __name__ == "__main__":
    build()
