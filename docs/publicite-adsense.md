# Publicité Google AdSense — Xpress Congo

Le thème livre **six emplacements pré-calibrés** et le code d'intégration conforme aux
exigences d'AdSense. Rien ne s'affiche tant que vous n'avez pas renseigné un identifiant
de bloc : aucun visiteur ne voit de cadre « emplacement publicitaire ».

---

## 1. Brancher AdSense en 5 étapes

1. **AdSense → Annonces → Mes annonces → Créer un bloc d'annonce.**
   Choisissez *Annonce par ligne* (bannière, rectangle, demi-page) ou *Annonce dans le fil* /
   *dans l'article* pour les formats natifs. Copiez l'**identifiant du bloc** (10 chiffres).
2. **WordPress → Personnaliser → Xpress Congo → publicité Google AdSense.**
   Cochez *Activer Google AdSense* et collez votre **identifiant éditeur** `ca-pub-XXXXXXXXXXXXXXXX`.
3. Renseignez l'identifiant de chaque emplacement que vous voulez voir apparaître (tableau ci-dessous).
4. **Réglages → Lecture → Ads.txt** : collez la ligne fournie par AdSense, par exemple
   `google.com, pub-XXXXXXXXXXXXXXXX, DIRECT, f08c47fec0942fa0`.
   Sans `ads.txt`, AdSense refuse d'afficher des annonces.
5. Désactivez le **mode test** et videz le cache quand tout est validé.

## 2. Emplacements disponibles

| Emplacement | Clé `xc_ad()` | Formats réservés | Chargement |
|---|---|---|---|
| Sous l'en-tête | `below_header` | 320×100 · 728×90 · 970×250 | immédiat (snippet officiel inline) |
| Accueil — colonne de droite | `hero` | 320×100 · 300×250 | différé à l'approche du viewport |
| Accueil — insérée dans une rubrique | `feed` | native fluide | différé (1 seule par page) |
| Article — dans le corps du texte | `in_article` | fluide · 336×280 | différé |
| Article — colonne latérale | `sidebar` | 300×250 · 300×600 | différé |
| Avant le pied de page | `before_footer` | 320×100 · 300×250 | différé · jamais sur un article |

Chaque bloc est enveloppé dans :

```html
<aside class="xc-ad xc-ad--hero xc-ad--responsive is-wide" data-xc-ad="hero" data-xc-ad-ready="1">
  <span class="xc-ad__label">Publicité</span>
  <div class="xc-ad__box">
    <ins class="adsbygoogle" style="display:block"
         data-ad-client="ca-pub-XXXXXXXXXXXXXXXX" data-ad-slot="XXXXXXXXXX"
         data-ad-format="auto" data-full-width-responsive="true" data-xc-ad-lazy></ins>
  </div>
</aside>
```

## 3. Choix techniques alignés sur la politique Google

- **Un seul tag** `adsbygoogle.js`, en `async` + `crossorigin="anonymous"`, imprimé dans le
  `<head>` (`xc_ad_script()`). Aucune duplication, même en cas de blocs multiples.
- **Réserve d'espace par breakpoint** (`min-height` sur `.xc-ad__box`) : l'annonce qui se
  charge après le texte ne décale plus la page → CLS maîtrisé, Core Web Vitals préservés.
- **Chargement différé** : une `IntersectionObserver` pousse chaque unité 250 px avant son
  entrée à l'écran, **une fois et une seule** (`data-xc-ad-pushed`). Repli immédiat si
  l'API est absente, et filet de sécurité à 5 s pour ne jamais perdre d'impression.
- **Densité maîtrisée** : 3 annonces de contenu maximum à l'écran — l'annonce du fil est
  plafonnée à une par page et `before_footer` se coupe automatiquement sur les articles,
  où `in_article` + `sidebar` prennent le relais.
- **Libellé « Publicité »** au-dessus de chaque bloc (obligatoire pour les formats natifs),
  désactivable pour les bannières classiques via le Customizer.
- **Pages exclues** (`xc_ads_allowed()`) : 404, recherche sans résultat, flux, et articles de
  moins de 200 mots (`apply_filters( 'xc_ads_min_words', 200 )`) — AdSense interdit la publicité
  sur les pages pauvres en contenu.
- **Annonce jamais masquée** : si la régie est appelée mais ne remplit pas le bloc (bloqueur,
  absence de fill), le thème retire **sa propre** réservation après 9 s. Un bloc contenant
  réellement une iframe d'annonce n'est jamais touché.
- **Preconnect** vers `pagead2.googlesyndication.com`, `googleads.g.doubleclick.net` et
  `adservice.google.com`, ajoutés uniquement quand AdSense est actif.

## 4. Formats natifs (fil / article) : soigner l'intégration visuelle

Pour les blocs *Annonce dans le fil* et *dans l'article*, AdSense attend une **clé de mise en
page** (`data-ad-layout-key`) : copiez celle affichée dans votre tableau de bord et collez-la
dans le Customizer (défaut : `-fb+5w+4e-db+86`). Les couleurs du bloc sont alignées sur la
charte via le sélecteur `.xc-ad--fluid ins.adsbygoogle` dans `style.css`.

## 5. Consentement (UE / DMA)

Activez le **Message de consentement Google** (AdSense → Paramètres → Confidentialité et
traitement des données) ou un CMP certifié IAB. Le thème n'injecte aucun script tiers :
la gestion du consentement reste du côté d'AdSense, ce qui évite tout conflit de balises.

## 6. Personnaliser / désactiver un emplacement

```php
// N'afficher aucune annonce sur les pages d'auteur.
add_filter( 'xc_ads_allowed', function ( $allowed ) {
    return is_author() ? false : $allowed;
} );

// Autoriser deux annonces « dans le fil » sur la page d'accueil.
add_filter( 'xc_ad_max_per_page', function ( $max, $slot ) {
	return 'feed' === $slot ? 2 : $max;
}, 10, 2 );

// Paramètres supplémentaires du tag (expérimentations Google).
add_filter( 'xc_adsense_script_params', function () { return '&correlator=' . microtime( true ); } );
```

Pour retirer un bloc du gabarit : supprimez l'appel `xc_ad( 'cle' );` correspondant
(`header.php`, `footer.php`, `front-page.php`, `sidebar.php` — l'annonce in-article passe
par le filtre `the_content`, section 12 de `functions.php`).

## 7. Vérifier soi-même

- `preview/build.py` génère une **page d'accueil** et une **page article** de démonstration,
  avec les six emplacements en mode maquette : `./preview/serve.sh` puis `/` et `/article.html`.
- Les tailles réservées se contrôlent en désactivant JavaScript (les cadres restent, aux
  bonnes dimensions) et en réduisant la fenêtre : 320 → 600 → 1000 px.
- Une fois AdSense activé, consultez le **Diagnostic** du tableau de bord
  (Annonces → Maîtrise de la diffusion) : il signale les blocs non couverts, l'absence
  d'`ads.txt` et les annonces servies hors consentement.
- Le module JS est testé hors ligne sur quatre scénarios : observation d'intersection,
  absence d'`IntersectionObserver`, régie absente, annonces effectivement servies
  (aucune ne doit être masquée).
