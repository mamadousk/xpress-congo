# Menu et rubriques — comment ça marche

> Version 1.1.1 du thème. À lire si la barre de navigation affiche peu ou pas de rubriques.

## Ce que le thème fait tout seul

Le thème ne connaît **aucun** nom de rubrique à l'avance. Il lit les catégories
présentes dans votre WordPress, à chaque affichage.

1. **`xc_site_categories()`** renvoie toutes vos rubriques de premier niveau
   (celles qui ont des articles). Les rubriques que le thème « reconnaît »
   (par slug **ou** par nom, accents ignorés) passent en premier, dans l'ordre
   éditorial ; les autres suivent par ordre alphabétique. La catégorie par
   défaut (« Non classé ») est exclue.
2. **`xc_primary_menu()`** affiche le menu que vous avez créé dans
   *Apparence → Menus* **s'il contient des éléments**. Sinon, il affiche le menu
   automatique.
3. **`xc_fallback_menu()`** (le menu automatique) construit *Accueil* + toutes
   les rubriques, avec les sous-rubriques en menu déroulant.
4. **`xc_setup_default_menu()`** s'exécute à l'activation du thème : il crée un
   menu complet et l'affecte à l'emplacement *Navigation principale*. Il ne fait
   rien si un menu est déjà affecté — il n'écrase jamais votre travail.

Filtres disponibles : `xc_preferred_categories` (ordre et synonymes de slugs),
`xc_site_categories` (liste finale des rubriques).

## Le menu affecté est incomplet ? Le thème le complète

Cas rencontré sur xpresscongo.com : le menu affecté à *Navigation principale* ne
contenait que deux pages (« Charte éditoriale », « Publicité et partenariats »).
WordPress affiche ce menu tel quel — il n'y a donc **aucune rubrique** dans la
barre, et changer de version du thème n'y change rien : ce n'est pas le thème qui
décide du contenu, c'est l'affectation de l'emplacement.

Depuis la 1.1.2, deux sécurités :

- **Complément automatique** (case *Ajouter les rubriques oubliées du menu*,
  réglée sur **oui** par défaut — Customizer → *Xpress Congo — menu et
  rubriques*) : les rubriques du site qui ne sont pas dans le menu sont ajoutées
  **à la suite**, avec leurs sous-rubriques en déroulant. Les entrées déjà
  présentes gardent votre ordre, aucun doublon n'est créé.
- **Repli sur le nom du menu** : si aucun menu n'est affecté à l'emplacement, le
  thème cherche un menu nommé « Menu principal » / « Navigation principale » /
  « Main menu » qui contient des éléments et l'utilise. Réglez l'option ci-dessus
  sur non pour revenir au comportement strict de WordPress.

Le thème rend lui-même la liste (`xc_render_primary_menu()`), volontairement : le
cœur n'appelle jamais `Walker::end()` (seuls `start_lvl()`/`end_lvl()` le sont) et
les items injectés via `wp_nav_menu_objects` ne reçoivent pas les classes
`current-menu-*`. La classe `xc-menu-auto` identifie les entrées ajoutées par le
thème. Filtres : `xc_use_theme_menu_renderer` (false = `wp_nav_menu()`),
`xc_menu_missing_categories`.

**Note** : une rubrique déjà présente dans le menu conserve la structure voulue —
le thème n'ajoute pas ses sous-rubriques. Si vous voulez la hiérarchie complète,
ajoutez-les vous-même dans *Apparence → Menus* (glissez l'enfant sous le parent).

## Vous voyez un menu incomplet ?

Dans l'ordre, du plus simple au plus radical :

1. **Vérifiez que vos rubriques existent** : *Articles → Catégories*. Une
   rubrique sans article n'apparaît pas dans le menu automatique ni dans les
   sections de l'accueil (c'est voulu : une rubrique vide mènerait à une page
   vide). Créez-leur au moins un article, ou passez au point 2.
2. **Créez vous-même le menu** (recommandé si vous voulez un ordre précis) :
   - *Apparence → Menus* → « Créer un nouveau menu », nom : `Menu principal` → **Créer le menu**.
   - Colonne de gauche **Catégories** → *Afficher tout* → cochez vos rubriques → **Ajouter au menu**.
   - Faites glisser une rubrique sous une autre pour la transformer en **sous-menu**.
   - En bas, **Emplacements** → cochez *Navigation principale* → **Enregistrer le menu**.
3. **Réactivez le thème** pour relancer la création automatique :
   *Apparence → Thèmes* → activez *Twenty Twenty-Five* (ou n'importe quel autre),
   puis réactivez *Xpress Congo*. Le menu est créé seulement si aucun menu n'est
   déjà affecté à l'emplacement.

## Les rubriques de la page d'accueil

Elles suivent la même logique : `xc_site_categories( true )` (rubriques avec des
articles), **limitées aux 7 premières**. La première est mise en avant en deux
colonnes, les suivantes en grilles de 3 articles. Rien n'est codé en dur : si
vous renommez « Économie » en « Business », l'accueil affiche « Business ».

## Couleur des rubriques

Chaque rubrique reçoit la classe `xc-cat--<slug>`. Les couleurs connues sont
listées dans `style.css` ; une rubrique au slug inconnu hérite de la couleur
orange par défaut (`--xc-cat` défini sur `:root`), donc rien ne se casse.

## Les points de rupture connus (corrigés en 1.1.1)

- Avant 1.1.1, `xc_fallback_menu()` listait des slugs imposés
  (`rdc`, `afrique`, `economie`…) : sur un site qui n'a pas exactement ces
  slugs, la barre se retrouvait réduite à « Accueil ».
- Avant 1.1.1, `wp_nav_menu()` n'appelait le repli que lorsqu'**aucun** menu
  n'était affecté : un menu affecté mais vide imprimait une barre sans lien.
- La barre principale était en `overflow-x: auto`, ce qui **rogne les menus
  déroulants** ; remplacé par `flex-wrap: wrap` (la barre passe sur deux
  lignes si besoin).
