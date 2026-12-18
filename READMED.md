# Taroudant Discovery — dossier descriptif pour le rapport CMS

> Document de transmission technique et fonctionnelle. Il décrit le thème et le site local observés, sans constituer le rapport universitaire final. Les affirmations liées au code sont distinguées des constats faits dans le navigateur.

## 1. Identification et périmètre de l’analyse

- **Projet :** Taroudant Discovery
- **Thème WordPress :** `taroudant-discovery`, version 1.4.1 déclarée dans `style.css` et `functions.php`.
- **Sujet :** guide touristique éditorial consacré à la province de Taroudant, dans la région Souss-Massa au Maroc.
- **Module et filière :** CMS, Génie Informatique (indiqués par les étudiants).
- **Dossier effectivement analysé :** `C:\xampp\htdocs\monprjt\wp-content\themes\taroudant-discovery\`.
- **URL locale effectivement ouverte :** `http://localhost/monprjt/`.
- **Écart de chemin :** le brief indique `C:\xampp\htdocs\monprojet\...` et `http://localhost/monprojet/`, mais le dossier fourni et le site qui répond utilisent `monprjt`. Les adresses exactes de ce document suivent l’installation réellement accessible. À confirmer avec les étudiants avant le rapport final.
- **Méthode :** lecture des fichiers PHP, CSS, JavaScript, GeoJSON et JSON du thème ; navigation de lecture dans le navigateur sur le site local. Aucun fichier du site, contenu, réglage WordPress ou formulaire n’a été modifié ou soumis.

## 2. Résumé du projet et besoins

Taroudant Discovery est conçu comme un guide touristique régional qui rassemble dans un même site les lieux à visiter, des renseignements pratiques, des hébergements, des activités, des photographies créditées et une carte interactive. Le problème ciblé est la dispersion des informations touristiques locales : le visiteur doit pouvoir explorer les lieux par catégorie, commune ou zone et consulter des fiches organisées avec des références, une localisation et, selon les données disponibles, un itinéraire.

Les objectifs visibles dans le produit sont de faire découvrir la diversité de la province (médina et patrimoine, villages, montagnes, oasis, nature, traditions et produits locaux), de faciliter la préparation d’une visite, de mettre en relation les destinations et les services locaux, et de donner une place aux sources et crédits photographiques. Le site s’adresse aux visiteurs marocains et étrangers, aux personnes préparant un séjour, aux habitants susceptibles de proposer une correction ou un lieu, et aux éditeurs qui gèrent les contenus depuis WordPress. La langue effectivement observée dans l’interface est le français ; des champs de noms en arabe et en anglais existent dans les métadonnées, mais cela ne prouve pas que des interfaces complètes dans ces langues soient disponibles.

WordPress apporte une administration de contenus, des pages, des menus, des types de contenus et des taxonomies, ainsi que des gabarits réutilisables. Le thème transforme ces capacités en annuaires thématiques et en fiches structurées. Il se distingue d’un simple blog par son modèle de contenu (destinations, hébergements, activités, photos), ses taxonomies géographiques, ses champs métier, son API REST cartographique, ses filtres, ses formulaires de contribution et les relations de proximité entre fiches. Le contenu reste éditorialisé : les textes et données ne sont pas générés automatiquement à partir d’une carte.

## 3. Pages, URL et gabarits réellement observés ou déclarés

Les URL ci-dessous correspondent à l’installation testée sous `/monprjt/`. Les pages peuvent dépendre des contenus et permaliens WordPress. Les routes d’archives sont fournies par les types de contenus enregistrés dans le thème.

| Page ou famille | URL locale observée ou déduite du code | But, contenu et actions | Implémentation principale | Statut |
|---|---|---|---|---|
| Accueil | `http://localhost/monprjt/` | Présentation éditoriale, recherche, liens vers les lieux phares, statistiques affichées, zones, cartes d’aperçu des destinations, hébergements et activités, carte intégrée, photothèque, safran et patrimoine, proposition de lieu. Liens vers fiches, annuaires et carte. | `front-page.php`, `header.php`, `footer.php`, `style.css`, `assets/css/editorial.css`, scripts et helpers dans `inc/`. | **Vérifiée dans le navigateur.** Le contenu affichait 38 destinations, 33 hébergements, 24 activités et « 95 lieux géolocalisés » dans un module de présentation. |
| Archive des destinations | `/destinations/` | Annuaire paginé avec cartes de lieux, catégories, recherche, filtres de zone et de commune, tri prévu, liens vers chaque fiche et carte. Les filtres catégorie/zone/commune et le tri sont aussi traités côté serveur. | `archive-destination.php`, `functions.php`, `inc/helpers.php`. | Archive et filtre patrimoine vérifiés ; le test `?category=patrimoine` renvoie 4 destinations. Recherche et tri n’ont pas été testés séparément. |
| Fiche d’une destination | `/destinations/{slug}/` | Récit, catégorie et zone, commune, source et niveau de vérification, coordonnées, distance/temps indicatifs, accès, saison, activités, culture et histoire, carte/itinéraire, informations pratiques, photos créditées, hébergements et activités proches, lieux voisins et partage. | `single-destination.php`, `assets/js/map.js`, `inc/meta-fields.php`, `inc/helpers.php`. | **Vérifiée** sur `/destinations/taroudant-medina/`. Le navigateur a montré une carte, liens Google Maps, sources, crédits et sections structurées. |
| Carte touristique complète | `/tourism-map/` | Carte des destinations, hébergements et activités ; filtres type/catégorie/commune/zone et recherche ; liste et carrousel ; fonds plan, satellite et relief ; zoom, plein écran, géolocalisation et réinitialisation. Les fiches sans coordonnées ne sont pas cartographiées. | `page-tourism-map.php`, `assets/js/map.js`, `inc/rest-api.php`, GeoJSON `assets/data/taroudant-province.geojson`. | **Vérifiée.** La carte s’est chargée avec 81 résultats affichés, des marqueurs regroupés et les contrôles Leaflet. Un filtre interactif précis n’a pas été manipulé. |
| Zones géographiques | `/zone-geographique/{slug}/` | Archives thématiques de zones telles que Taroudant et plaine du Souss, Haut Atlas et Toubkal, vallée de l’Aoulouz et Taliouine, Anti-Atlas et Igiliz. Reliées depuis les cartes de l’accueil et les fiches. | Taxonomie `destination_zone`, templates WordPress génériques/personnalisés selon hiérarchie, `inc/communes.php`, helpers. | Les liens et zones apparaissent dans l’interface ; une page de zone n’a pas été ouverte directement. |
| Communes et villages | `/communes-et-villages/` | Page d’annuaire des communes annoncée comme fondée sur le registre HCP RGPH 2024 ; shortcode de répertoire et lien vers la source HCP. | Page créée par `inc/starter-content.php`, shortcode/traitement dans `inc/communes.php`. | Lien visible ; page non testée dans le navigateur. Le contenu initial prévoit 89 communes (8 urbaines, 81 rurales) et le mentionne comme référence HCP. |
| Annuaire des hébergements | `/accommodation/` | Répertoire paginé, catégories (riad, maison d’hôtes, hôtel, gîte, auberge, camping, refuge), recherche et filtres catégorie/zone, carte d’aperçu et fiches. | `archive-td_stay.php`, `single-td_stay.php`, `inc/directory.php`, taxonomies `stay_*`. | **Vérifié.** Affiche 33 hébergements et pagination en trois pages ; niveaux de vérification variés (« Vérifié », « À recouper », « À confirmer »). |
| Fiche d’hébergement | `/accommodation/{slug}/` | Adresse, contact public, services, note tarifaire (sans prix inventé selon le code), accès, localisation, carte et lieux proches selon les champs renseignés. | `single-td_stay.php`, `inc/meta-fields.php`, `inc/directory.php`. | Gabarit présent ; détail non testé. |
| Annuaire des activités | `/activities/` | Répertoire paginé avec recherche, catégorie et zone ; activités en autonomie ou proposées par un prestataire identifié ; durée indicative et niveau de vérification. | `archive-td_activity.php`, `single-td_activity.php`, `inc/directory.php`, taxonomies `activity_*`. | **Vérifié.** Affiche 24 activités et pagination. Filtres interactifs non manipulés. |
| Fiche d’activité | `/activities/{slug}/` | Description, durée, mode, prestataire si identifié, conditions, accès et destinations liées selon les données. | `single-td_activity.php`, métadonnées et helpers. | Gabarit présent ; détail non testé. |
| Photothèque | `/photo-archive/` | Archives d’images contemporaines et historiques, avec auteur, source, licence, période et légende ; ouverture/agrandissement prévu. | `archive-td_photo.php`, `single-td_photo.php`, `assets/js/gallery.js`, métadonnées. | Accès et cartes photos visibles depuis l’accueil ; archive et interaction galerie non testées. |
| Fiche photo | `/photo-archive/{slug}/` | Présentation d’une image et de ses crédits/source/licence. | `single-td_photo.php`. | Présence dans le code, non testée isolément. |
| Contact | `/contact/` | Formulaire avec coordonnées expéditeur, objet et message ; le code valide les données, protège par nonce, applique une limite de fréquence, stocke un message privé et tente l’envoi par `wp_mail`. | Page starter, `inc/contact.php`, type privé `td_message`. | Formulaire et soumission non testés ; aucune donnée n’a été envoyée. Le succès d’envoi dépend de la configuration du courrier WordPress. |
| Proposer un lieu | `/proposer-un-lieu/` | Formulaire avec nom, description, commune, zone, coordonnées, catégorie et URL de sources/photo. Le formulaire avertit que la publication n’est pas automatique : l’admin doit relire. | Page starter, `inc/suggestions.php`, type privé `td_suggestion`. | **Formulaire affiché dans le navigateur**, sans soumission. La validation réelle et le cycle administratif n’ont donc pas été vérifiés. |
| À propos | `/a-propos/` | Présente le projet comme guide éditorial géré dans WordPress et donne des liens vers des références. | Page starter dans `inc/starter-content.php`, template `page.php`. | Page référencée par le footer, non ouverte. |
| Histoire et patrimoine | `/patrimoine/` | Page éditoriale initiale prévue pour des notices documentées, sources bibliographiques et témoignages attribués. | Page starter et `page.php`. | Contenu de départ repéré dans le code ; page non testée. |
| Nature et oasis | `/nature-et-oasis/` | Page d’introduction sur les paysages, montagnes, vallées et oasis ; le texte demande de vérifier l’accès et la sécurité. | Page starter et `page.php`. | Contenu de départ repéré dans le code ; page non testée. |
| Recherche WordPress | `/?s={terme}` | Résultats de recherche générale avec champ partagé. | `search.php`, `searchform.php`, UI. | Le champ est visible sur l’accueil ; aucune requête de recherche n’a été exécutée. |
| Articles / pages génériques | Selon permalien | Modèle de repli pour pages et articles standards. | `page.php`, `single.php`, `archive.php`, `index.php`. | Code présent ; routes de blog non investiguées. |
| 404 | URL inconnue | Message de page introuvable et retour à la navigation. | `404.php`, titre documentaire dans `functions.php`. | Template présent ; erreur 404 non testée. |

**À propos des contenus et du statut éditorial :** les cartes et pages testées affichent des données préchargées par les fonctions seed (`inc/destinations-seed.php`, `inc/directory-seed*.php`, `inc/starter-content.php`). Le fait qu’un enregistrement porte le libellé « Vérifié » est une donnée éditoriale déclarée dans WordPress, pas une vérification indépendante effectuée pendant cette analyse. Plusieurs enregistrements sont explicitement « À confirmer » ou « À recouper ».

## 4. Fonctionnalités et intérêt pour le visiteur

| Fonctionnalité | Utilisation et intérêt | Réalisation technique | État constaté |
|---|---|---|---|
| Navigation et liens transversaux | Menu principal, fil d’Ariane, footer et appels à l’action relient accueil, annuaires, carte, communes, photothèque et pages éditoriales. | Menus WordPress `primary`/`footer`, gabarits `header.php` et `footer.php`, helpers de liens. Menu mobile piloté par `navigation.js`. | Liens visibles et navigation de plusieurs pages vérifiée. Comportement du menu sur petit écran non testé. |
| Recherche | Le visiteur peut saisir un terme pour repérer un lieu ou une information. La carte et les annuaires ont leurs propres champs de recherche. | Recherche WordPress dans `search.php`; recherche côté client dans annuaires/carte (JavaScript); paramètres GET filtrés côté serveur dans `td_archive_query`. | Champs présents. Une recherche soumise n’a pas été testée. |
| Catégories, zones, communes et filtres | Réduisent les résultats à un type de lieu ou une partie de la province. | Taxonomies WordPress hiérarchiques et liens GET, requêtes `pre_get_posts`; contrôles JS de la carte. | Filtre serveur `patrimoine` testé avec quatre résultats. Contrôles de carte présents, mais filtres carte non exercés. |
| Fiches documentées | Le visiteur voit une synthèse, des indications, des références, coordonnées et crédits, puis peut poursuivre vers des lieux proches. | Types personnalisés et champs méta; gabarits `single-*`; `inc/helpers.php` calcule/présente distances et itinéraires selon les métadonnées. | Fiche de la médina observée en détail. Exactitude factuelle des sources non auditée. |
| Carte et marqueurs | Permet une exploration visuelle de 3 types d’objets, recherche, filtres, regroupement et navigation de la liste vers les fiches. | Leaflet 1.9.4, MarkerCluster 1.5.3, REST `taroudant/v1/map-items`, GeoJSON de limite indicative. Tuiles OSM, Esri et OpenTopoMap ; géolocalisation du navigateur disponible. | Carte chargée, résultats et contrôles visibles ; 81 entrées/listées à l’instant du test. Le consentement à la géolocalisation n’a pas été sollicité. |
| Itinéraires | Depuis la fiche, le visiteur peut ouvrir Google Maps ; distance/temps routiers sont présentés comme estimatifs et reliés à OSRM/OpenStreetMap. | URL Google Maps générée côté PHP; métadonnées route issues d’OSRM selon les commentaires du code; cartes Leaflet de fiche. | Lien et texte itinéraire visibles sur la fiche testée. Le service externe n’a pas été ouvert et l’itinéraire non recalculé. |
| Hébergements et activités | Aide à composer un séjour, consulter services et découvrir expériences avec ou sans prestataire. | Types `td_stay`, `td_activity`; archives détaillées, taxonomies séparées, champs structurés; requêtes de proximité dans `inc/directory.php`. | Annuaires testés et contenus affichés. Détail hébergement non testé. |
| Photothèque et droits d’image | Donne du contexte visuel tout en affichant auteur, licence, période et source. | `td_photo`, champs méta image, liens Wikimedia Commons, rendu galerie et `gallery.js`. | Crédits visibles sur accueil et fiche ; fonctionnalité d’agrandissement non testée. |
| Contribution communautaire | Un visiteur peut proposer un lieu ou correction ; modération évite l’auto-publication. | `td_suggestion` privé, gestionnaire `admin-post`, nonce, nettoyage des champs et métadonnées de proposition dans `inc/suggestions.php`. | Formulaire visible ; traitement serveur et notification admin non soumis/testés. |
| Contact | Permet de contacter la rédaction et conserver une copie du message dans l’administration. | `td_message` privé, nonce, validation, assainissement, limite de fréquence et `wp_mail` dans `inc/contact.php`. | Code inspecté, mais formulaire non soumis et livraison d’e-mail non vérifiée. |
| Installation du contenu initial | Administrateur peut déclencher l’ajout des pages, zones, communes, destinations et annuaires depuis les outils dédiés. | `inc/starter-content.php`, fonctions d’import/seed, actions `admin-post`, nonces. | Fonctionnalité dans le code ; non déclenchée durant l’analyse afin de ne modifier aucune donnée. |

## 5. Architecture et technologies

### Technologies confirmées dans les fichiers et/ou le navigateur

- **WordPress** : thème PHP avec API native de thèmes, `WP_Query`, types de contenus, taxonomies, options, menus, méta, hooks, shortcodes, API REST et points d’action `admin-post`.
- **PHP** : logique de rendu et d’intégration WordPress, inscription des contenus, champs et requêtes. En-tête de thème : PHP minimal requis 7.4 ; WordPress minimal 6.2 déclaré.
- **HTML** : structure des gabarits, formulaires, cartes, tableaux/listes sémantiques, navigation et métadonnées d’accessibilité.
- **CSS** : `style.css` (tokens/design, base, mise en page, responsive) et `assets/css/editorial.css` (composants éditoriaux et composants spécifiques). Les breakpoints sont présents dans le code.
- **JavaScript** : scripts sans framework déclaré dans les fichiers : `map.js`, `navigation.js`, `ui.js`, `gallery.js`.
- **Cartographie** : Leaflet 1.9.4 et Leaflet.markercluster 1.5.3 chargés depuis un CDN Unpkg; couches OpenStreetMap, Esri World Imagery et OpenTopoMap. L’API REST WordPress expose les enregistrements cartographiques.
- **Données spatiales** : `assets/data/taroudant-province.geojson` définit une limite indicative. `inc/data/routes.json` contient des données de route. Le thème mentionne OSRM/OpenStreetMap pour les distances et itinéraires ; Google Maps est utilisé pour le lien externe de navigation.
- **Images et polices externes** : exemples d’images hébergées sur Wikimedia Commons et Google Fonts (« Fraunces », « Plus Jakarta Sans »). Le chargement effectif de toutes les ressources externes n’a pas été audité.
- **XAMPP** : le dossier est sous `C:\xampp\htdocs` et le site répond en localhost ; le panneau XAMPP était visible parmi les applications ouvertes. Ceci établit un environnement de développement local XAMPP plausible, mais la configuration MySQL, la base WordPress, ses tables et la version réellement installée n’ont pas été consultées.
- **Extensions WordPress** : des dossiers `akismet` et `astra-sites` sont présents sous `wp-content/plugins`. Leur activation, version et rôle actif ne peuvent pas être confirmés sans consulter l’administration WordPress. Le thème n’importe pas d’API de plugin dans les fichiers examinés ; il s’appuie principalement sur le cœur WordPress et des bibliothèques front-end externes.

### Modèle de contenu

Les types personnalisés définis dans `inc/post-types.php` comprennent `destination`, `td_stay`, `td_activity`, `td_photo`, `td_restaurant`, `td_event`, ainsi que les types privés `td_suggestion` et `td_message`. Les types publics disposent de leurs capacités d’archive et de l’éditeur REST selon leur déclaration. Le thème inscrit des taxonomies géographiques et thématiques pour destinations, hébergements et activités (zones, catégories, communes). Les métadonnées de `inc/meta-fields.php` couvrent notamment latitude/longitude, altitude, variantes de nom, URLs source, date de vérification, accès, saisons, histoire/culture, galerie JSON, routes, services, téléphone, site web, prestataire, niveau de vérification, mise en avant et sélection « hors des sentiers battus ».

Les fiches sont gérées dans l’administration WordPress via des champs dédiés et peuvent être représentées par la REST API. Les validations inscrites comprennent assainissement de texte, URL, e-mail, coordonnées, JSON, nonce et capacité d’édition. Les images peuvent être des miniatures WordPress ou des URLs distantes avec source, auteur et licence ; cela implique une dépendance réseau et n’équivaut pas à une copie locale dans la médiathèque.

### Organisation des fichiers importants

```text
taroudant-discovery/
├── style.css                         # En-tête du thème, tokens et styles de base/responsive
├── functions.php                     # Bootstrap, chargement des ressources, hooks, requêtes et templates
├── header.php / footer.php           # En-tête, navigation, pied de page et crédits
├── front-page.php                    # Accueil éditorial et modules de découverte
├── archive-destination.php           # Liste et filtres de destinations
├── single-destination.php            # Fiche complète d’une destination
├── archive-td_stay.php               # Annuaire d’hébergements
├── single-td_stay.php                # Fiche d’hébergement
├── archive-td_activity.php           # Annuaire d’activités
├── single-td_activity.php            # Fiche d’activité
├── archive-td_photo.php              # Archives photographiques
├── single-td_photo.php               # Fiche photo
├── page-tourism-map.php              # Page à modèle « Tourism Map »
├── page.php, single.php, archive.php, search.php, 404.php, index.php
├── taxonomy-destination_commune.php  # Archive spécialisée d’une commune
├── assets/
│   ├── css/editorial.css              # Styles éditoriaux et composants
│   ├── js/{map,navigation,ui,gallery}.js
│   └── data/taroudant-province.geojson
└── inc/
    ├── post-types.php, meta-fields.php, rest-api.php
    ├── helpers.php, directory.php, communes.php
    ├── contact.php, suggestions.php, starter-content.php
    ├── destinations-seed.php, directory-seed*.php, directory-images.php
    └── data/routes.json
```

Les ressources CSS/JS sont enregistrées dans `td_assets()` dans `functions.php`. Les scripts communs sont chargés sur le site ; les ressources Leaflet ne sont chargées que dans les contextes de carte/destination/annuaires indiqués, et `gallery.js` pour l’archive ou la fiche photo. La configuration cartographique est injectée côté PHP dans `tdMapConfig` avec endpoint REST, chemin GeoJSON, origine et libellés traduits.

## 6. Design, navigation et accessibilité

L’identité visuelle utilise une palette crème/papier, vert forêt, ocre/rouille et or, avec des accents par catégorie. Le CSS déclare Fraunces pour les titres et Plus Jakarta Sans pour le texte courant. L’accueil combine une grande photo de couverture, des accroches éditoriales, cartes de destination, statistiques, listes, carte et photothèque. Les fiches utilisent fil d’Ariane, sections, cartes et blocs d’information. Les cartes affichent des couleurs et pictogrammes selon les catégories.

La navigation inclut un bouton de menu mobile, un lien d’évitement vers le contenu, des titres structurés, des noms accessibles pour les contrôles cartographiques et des indications d’état. Le CSS prévoit des contours de focus visibles, plusieurs breakpoints et une règle `prefers-reduced-motion`. Ce sont des indices d’attention à l’accessibilité dans le code ; aucun audit complet WCAG, lecteur d’écran, clavier ou rendu mobile par viewport adapté n’a été mené. Une page responsive standardise le meta viewport, mais l’affichage mobile réel reste à tester.

Les polices, les bibliothèques cartographiques, les fonds de carte et plusieurs images dépendent de services externes. Aucune mesure de performance (Core Web Vitals, poids réseau, temps de chargement) n’a été réalisée ; il ne faut donc pas revendiquer un score ou une performance mesurée.

## 7. Vérifications effectuées et résultats

Tests de lecture via navigateur connecté à `http://localhost/monprjt/` :

1. **Accueil : réussi.** Chargement du titre et du contenu principal. Les liens de destinations, carte, filtres par catégories, sections hébergements/activités, module carte et photothèque sont présents. Les compteurs de page indiquent 38 destinations, 33 hébergements et 24 activités. Le module d’accueil affiche aussi « 95 lieux géolocalisés ».
2. **Carte touristique : réussi, chargement asynchrone terminé.** La carte Leaflet, couches et contrôles sont visibles ; la liste finit par afficher **81 résultats**. En conséquence le compteur d’accueil « 95 lieux géolocalisés » ne correspond pas au résultat listé dans cette page au moment du test. Le code et l’interface indiquent que seuls les contenus avec coordonnées admissibles sont renvoyés, mais l’origine exacte de l’écart n’a pas été diagnostiquée.
3. **Filtre destinations patrimoine : réussi.** URL `http://localhost/monprjt/destinations/?category=patrimoine`; l’archive affiche quatre résultats : Kasbah de Tiout, Kasbah du Glaoui, médina de Taroudant, remparts/portes de Taroudant.
4. **Fiche destination : réussie.** URL `http://localhost/monprjt/destinations/taroudant-medina/`; contenu, coordonnées, cartes, source d’information, source de coordonnées, crédits photo, liens d’itinéraire Google Maps, sections pratiques, lieux voisins et activités/hébergements proches sont rendus.
5. **Annuaire hébergements : réussi.** `/accommodation/` affiche 33 entrées avec catégories, filtres, états de vérification et pagination (trois pages annoncées).
6. **Annuaire activités : réussi.** `/activities/` affiche 24 entrées avec catégories, filtres, durée indicative, mode d’activité/mention prestataire, états de vérification et pagination.
7. **Formulaire de proposition : rendu réussi, traitement non testé.** `/proposer-un-lieu/` affiche les champs de proposition et l’avertissement de modération. Le formulaire n’a pas été envoyé.
8. **Recherche, contact, archive photo, archives/fiche de zone, fiches détaillées hébergement et activité, navigation mobile, état d’erreurs PHP/console JavaScript : non testés.** Aucun message n’a été envoyé. Aucune capture d’écran n’a été enregistrée comme fichier livrable.

Cette liste reflète une inspection fonctionnelle manuelle, pas une suite de tests automatisés. Les tests ont observé le rendu du navigateur ; ils ne valident ni la justesse des faits touristiques, ni la bonne réception des e-mails, ni le fonctionnement dans tous les navigateurs.

## 8. Difficultés, limites et améliorations à discuter

Aucune documentation d’incident, journal de développement, historique Git exploité ou rapport de tests automatisés n’a été fourni dans ce périmètre. Il est donc impossible d’affirmer quelles difficultés les étudiants ont rencontrées ou comment elles ont été résolues. Les solutions techniques visibles dans les fichiers sont décrites comme des choix d’implémentation, pas comme des correctifs d’incidents.

Points factuels à vérifier ou limites possibles pour une conclusion de rapport :

- Le chemin et le nom du dossier WordPress diffèrent du brief (`monprjt` dans l’environnement observé, `monprojet` dans le texte).
- Le compteur « 95 lieux géolocalisés » affiché sur l’accueil diffère des 81 résultats renvoyés par la carte lors du test. À réconcilier avant de présenter un chiffre unique.
- Le site propose des données dont les états éditoriaux sont hétérogènes ; l’existence d’un niveau « vérifié » n’est pas une validation indépendante de toutes les affirmations.
- Les tuiles, polices, photos et liens d’itinéraire dépendent de services externes ; l’accès hors ligne n’est pas établi.
- Des types `td_restaurant` et `td_event` sont enregistrés, mais aucun gabarit d’archive ou de détail spécifique n’apparaît dans les fichiers du thème. Leur usage réel et leur rendu doivent être vérifiés avant de les présenter comme des sections abouties.
- Les dossiers de plugins Akismet et Astra Sites existent, mais leur activation n’a pas été vérifiée. Ne pas attribuer une fonctionnalité du site à ces plugins sans preuve de l’administration.
- Le système local répond, mais la version de WordPress, base de données, versions PHP/Apache/MySQL et paramètres XAMPP n’ont pas été extraits.
- Le traitement et stockage des formulaires, la délivrabilité e-mail, les tests de sécurité approfondis, l’accessibilité, le mobile réel et la performance restent à vérifier.

Améliorations possibles à proposer comme pistes (et non comme tâches déjà réalisées) : harmoniser les compteurs, vérifier périodiquement les sources et coordonnées, documenter les versions du serveur/plugins, tester les parcours mobiles et formulaires en environnement contrôlé, et définir un processus éditorial de validation des fiches.

## 9. Captures d’écran conseillées pour le rapport

Les captures ne sont pas jointes à ce dossier. À réaliser manuellement depuis le navigateur local si les étudiants y ont encore accès, en masquant les éventuelles informations personnelles :

1. **Accueil complet, haut de page** — identité visuelle, menu, titre et recherche.
2. **Accueil, aperçu des annuaires** — catégories de destinations, cartes d’hébergements et d’activités.
3. **Archive destinations filtrée sur Patrimoine** — illustre le filtrage et les quatre résultats.
4. **Fiche Taroudant, la médina ocre** — montre le contenu structuré, les informations pratiques et les sources.
5. **Carte touristique après chargement** — montre filtres, liste, marqueurs et couches ; légender « 81 résultats observés lors du test » et signaler séparément l’écart au compteur d’accueil.
6. **Annuaire Hébergements** — catégories, état de vérification et pagination.
7. **Annuaire Activités** — distinction autonomie/prestataire et durées indicatives.
8. **Photothèque** — crédits photo, licences et périodes.
9. **Proposer un lieu** — champs du formulaire, sans saisir ni envoyer de données.
10. **Vue mobile** — menu ouvert et carte/annuaire à largeur téléphone, après vérification réelle.
11. **Administration WordPress** — menu des types de contenus et écran d’édition des métadonnées, en masquant tout nom de compte ou donnée privée.

## 10. Informations à compléter par les étudiants

- Nom de l’établissement, département, encadrant et membres du groupe.
- Année universitaire, date de soutenance et consignes exactes de mise en forme.
- Version exacte de WordPress, PHP, Apache, MySQL/MariaDB et XAMPP depuis l’environnement de travail.
- Nom et statut (actif/inactif) des plugins dans l’administration WordPress, avec leurs versions et rôle réel.
- Étapes effectivement réalisées par les étudiants (installation, configuration, création des menus/pages, personnalisation, import des données) et répartition des tâches.
- Les difficultés réellement rencontrées, décisions de conception et éventuels problèmes résolus, à partir de leur expérience ou de leur historique.
- Résultats des essais non exécutés ici : recherche, filtres interactifs, liens externes, photos, mobile, formulaires en mode test, console et logs PHP.
- Source et explication de l’écart entre 95 et 81 lieux, et chiffres définitifs à citer.
- Validation éditoriale et état actuel des informations, sources, licences et coordonnées touristiques.
- Captures d’écran de l’installation finale, et toute preuve attendue par l’enseignant (administration, menus, modèle relationnel ou procédure).

## Résumé du projet en 10 lignes

1. Taroudant Discovery est un guide touristique numérique consacré à la province de Taroudant, au Maroc.
2. Il est construit comme un thème personnalisé pour WordPress, version 1.4.1 déclarée.
3. Il organise destinations, hébergements, activités et photographies dans des types de contenus distincts.
4. Les destinations sont classées par catégorie, commune et zone géographique.
5. Une carte Leaflet réunit les fiches disposant de coordonnées et offre des filtres et une liste.
6. Les fiches peuvent comporter sources, coordonnées, itinéraires, conseils et crédits photographiques.
7. Les annuaires testés comptent 33 hébergements et 24 activités.
8. Les formulaires de contact et de proposition sont présents dans le code ; leur soumission n’a pas été testée.
9. Le site local est accessible sous `/monprjt/`, malgré le chemin `/monprojet/` donné dans le brief.
10. Le navigateur a montré 81 résultats cartographiques alors que l’accueil affiche 95 lieux géolocalisés ; l’écart reste à expliquer.

## Tableau synthétique des fonctionnalités et de leur statut

| Fonctionnalité | Statut de ce dossier |
|---|---|
| Accueil et navigation principale | Vérifiés dans le navigateur |
| Archive destinations et filtre patrimoine | Vérifiés dans le navigateur |
| Fiche destination et sections éditoriales | Vérifiée dans le navigateur |
| Carte Leaflet et chargement de ses résultats | Vérifiés ; 81 résultats visibles |
| Contrôles fins de filtres/recherche carte | Présents et rendus ; interaction non testée |
| Annuaire hébergements | Vérifié ; 33 entrées, pagination observée |
| Annuaire activités | Vérifié ; 24 entrées, pagination observée |
| Formulaire de proposition | Rendu vérifié ; envoi/modération non testés |
| Formulaire de contact et e-mail | Présent dans le code ; non soumis |
| Archive/photo et lightbox | Gabarits et cartes visibles ; interactions non testées |
| Communes, zones, pages patrimoine/nature | Déclarées/créées par le code ; pages non toutes testées |
| Recherche globale et recherche d’annuaires | Présentes ; requêtes non testées |
| Mobile, accessibilité complète, performance | Non vérifiés en test dédié |
| Plugins actifs, versions serveur et base de données | Non vérifiés |

## Fichiers justificatifs principaux

- Présentation et version : `style.css`, `functions.php`.
- Accueil : `front-page.php`.
- Navigation et pied de page : `header.php`, `footer.php`, `assets/js/navigation.js`.
- Types et taxonomies : `inc/post-types.php`.
- Champs, contrôles et interface d’édition : `inc/meta-fields.php`.
- Carte, endpoint REST et données : `page-tourism-map.php`, `assets/js/map.js`, `inc/rest-api.php`, `assets/data/taroudant-province.geojson`.
- Fiches/archives : `archive-destination.php`, `single-destination.php`, `archive-td_stay.php`, `single-td_stay.php`, `archive-td_activity.php`, `single-td_activity.php`, `archive-td_photo.php`, `single-td_photo.php`.
- Requêtes, assets et règles de rendu : `functions.php`.
- Modèle des annuaires et liens de proximité : `inc/directory.php`, `inc/helpers.php`.
- Contact et proposition : `inc/contact.php`, `inc/suggestions.php`.
- Pages de démarrage, navigation par défaut et import : `inc/starter-content.php`, `inc/communes.php`, `inc/destinations-seed.php`, `inc/directory-seed*.php`.
- Design responsive : `style.css`, `assets/css/editorial.css`.
- Recherche et modèles de repli : `search.php`, `searchform.php`, `page.php`, `single.php`, `archive.php`, `index.php`, `404.php`.

## Limites de vérification

Ce document analyse le thème présent dans le workspace et les pages répondant sur le serveur local au moment du test. Il ne certifie pas la factualité des informations, l’activation des plugins, la configuration de la base, la livraison des e-mails, la sécurité complète, l’affichage mobile, les performances ou la compatibilité avec toutes les versions et navigateurs. Les routes associées aux pages de démarrage dépendent de la présence et de l’état des contenus WordPress. Les étudiants doivent compléter les informations de contexte et les tests/justificatifs listés ci-dessus avant de produire leur rapport académique final.
