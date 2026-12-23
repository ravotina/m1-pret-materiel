# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU002581 |
| **Nom et prénom** | RANDRIANARISOA Ravotiana |
| **Date** | 23/12/2026 |
| **Durée réelle** | 2 h |
| **Dépôt public** | https://github.com/ravotina/m1-pret-materiel |
| **Chemin de ce journal** | docs(seance-01):  finalisation du journale et capture |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 14:00 | 1 | Squelette `liste.html` complété (`lang="fr"`, `charset="UTF-8"`, `header`, `nav`, `main`, `footer`, lien `detail.html`). 4 équipements ajoutés (dont "Prêté" et "En panne"). | Validateur W3C hors ligne (incident sécurité 19-20/12/2026), validator.nu en 502 | Validation locale avec HTMLHint (VS Code) + checklist manuelle |
| 14:20 | 2 | `formulaire.html` complété : attributs `name`, types `email`/`date`/`submit`, 4 équipements dans le `<select>`. Validation native testée (champ vide, e-mail incorrect, focus sur label). | — | — |
| 14:35 | 3 | Bootstrap 5.3 intégré via CDN dans `liste.html` et `formulaire.html` : navbar responsive (`navbar-expand-md`), `container`, `table-striped`/`table-hover`, badges de couleur, bouton Voir `btn-outline-primary`, `form-control`/`form-select`/`form-label`, `row` + `col-md-6` pour les dates, footer Bootstrap. `style.css` laissé vide. | Le bouton `.btn-primary` ne changeait pas de couleur avec `--bs-primary` seul | Surcharge des variables `--bs-btn-bg` et `--bs-btn-border-color` sur `.btn-primary` |
| 15:00 | 4 | Captures responsive à 360 px, 768 px et 1280 px pour les 3 pages dans `journal/seance-01/captures/`. Vérification de l'absence de débordement du tableau (grâce à `table-responsive`). | — | — |
| 15:20 | 5 | `detail.html` créée : lien retour, `card` Bootstrap (titre VP-001 + badge Disponible, Salle B12, bouton Emprunter → `formulaire.html`), historique des prêts (Rakoto, Rasoa). Même navbar/footer que les autres pages. | — | — |
| 15:45 | 6 | Défi B (Charte ITU) : variables CSS `--bs-primary` (#222E76) et `--bs-success` (#76B729) redéfinies dans `style.css`. Ajout d'un bloc `.btn-primary` et `.btn-outline-primary` car Bootstrap 5.3 utilise `--bs-btn-bg` et non `--bs-primary` pour les boutons. | Le bouton ne changeait pas de couleur avec seulement `--bs-primary` | Ajout des variables `--bs-btn-bg`, `--bs-btn-border-color`, `--bs-btn-hover-bg` sur `.btn-primary` et `.btn-outline-primary` |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**
- `meta viewport` indique au navigateur mobile d'utiliser la largeur réelle de l'écran (`width=device-width`, `initial-scale=1`). Sans elle, le téléphone affiche la page comme sur un ordinateur puis la réduit : tout devient minuscule.
- `thead` / `tbody` séparent l'en-tête du tableau (titres de colonnes) des données. Utile pour le style CSS ciblé, l'accessibilité (lecteurs d'écran annoncent les en-têtes) et le tri/scroll futur.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**
- `id` : identifiant unique dans la page. Sert côté navigateur à associer un `<label for="...">`, au CSS (`#id`) et au JS (`getElementById`). N'est pas envoyé au serveur.
- `name` : nom de la donnée envoyée au serveur dans la requête HTTP (POST/GET). C'est la clé côté serveur.
- **C'est `name` qui servira à PHP** en séance 2 : `$_POST['email']`, `$_POST['emprunteur']`, etc.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**
- La navbar se replie à **767 px** (juste avant le breakpoint `md` = 768 px). En dessous de 768 px, le menu est caché derrière le bouton hamburger.
- La classe qui commande ce seuil est **`navbar-expand-md`** (le suffixe `-md` fixe le breakpoint à 768 px).

---

## 3. Journal IA

### Échange n° 1
- **Partie / niveau** : parties 1, 2, 3 — niveaux 1 et 2
- **Essai seul avant le prompt (durée, résultat)** : 10 min. J'ai d'abord complété le squelette `liste.html` et `formulaire.html` seul, puis intégré Bootstrap en lisant la doc.
- **Prompt envoyé** : Explique la différence entre `col-6` et `col-md-6` avec un exemple pour deux champs de formulaire. Ne génère pas toute la page.
- **Réponse retenue (résumé)** : `col-6` prend 50 % de la largeur à toutes les tailles. `col-md-6` prend 100 % sous 768 px et 50 % au-dessus.
- **Réponse rejetée ou modifiée, avec la raison** : l'IA proposait aussi 4 niveaux de breakpoints (`col-sm`, `col-md`, `col-lg`, `col-xl`)
- **Vérification effectuée (documentation, test dans le navigateur, validateur)** : page "Grid system" de la doc Bootstrap 5.3, puis test à 500 px et 900 px dans les DevTools.
- **Apprentissage** : sans préfixe, une colonne ne change jamais de comportement. Le préfixe `md` dit « à partir de cette largeur.

### Échange n° 2
- **Partie / niveau** : partie 6, niveau 3 (défi B)
- **Essai seul avant le prompt (durée, résultat)** : 5 min. J'ai d'abord mis `--bs-primary: #222E76` dans `:root`, mais les boutons restaient bleus Bootstrap.
- **Prompt envoyé** : En Bootstrap 5.3, pourquoi redéfinir `--bs-primary` dans `:root` ne change pas la couleur de `.btn-primary` ? Quelle variable faut-il surcharger ? »
- **Réponse retenue (résumé)** : `.btn-primary` utilise `--bs-btn-bg` et `--bs-btn-border-color`, pas `--bs-primary`. Il faut surcharger ces variables sur `.btn-primary`.
- **Réponse rejetée ou modifiée, avec la raison** : l'IA proposait de modifier le CSS source de Bootstrap (rejeté : on ne modifie pas la librairie, on surcharge).
- **Vérification effectuée (documentation, test dans le navigateur, validateur)** : doc Bootstrap 5.3 section Buttons > CSS variables + test navigateur (`Ctrl + F5`).
- **Apprentissage** : les variables CSS de Bootstrap sont hiérarchisées ; `--bs-primary` ne se propage pas automatiquement aux composants qui ont leurs propres variables dérivées.

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Validateur W3C hors ligne (incident sécurité 19-20/12/2026) | Service W3C indisponible | Validation locale avec HTMLHint (VS Code) + checklist manuelle | Retenter validator.w3.org avant le tag |
| `sh: warning: setlocale: LC_ALL: cannot change locale (en_MG)` | Locale `en_MG` absente sous Windows | Ignoré (bénin, n'affecte pas le push) | `export LC_ALL=C` si nécessaire |
| Balise `</span>` orpheline (Caméra HD) | `<span class="badge bg-danger"></span>En panne</span>` | `<span class="badge bg-danger">En panne</span>` | Relire les balises ouvrantes/fermantes |
| `<script>` Bootstrap placé entre `</head>` et `<body>` | Mauvais emplacement | Déplacé avant `</body>` | Toujours mettre `<script>` avant `</body>` |
| `active` sur le mauvais lien dans `formulaire.html` | Copier-coller depuis `liste.html` | `active` déplacé sur "Nouveau prêt" | Vérifier le `active` sur chaque page |
| Bouton `.btn-primary` restait bleu Bootstrap | Bootstrap utilise `--bs-btn-bg`, pas `--bs-primary` | Surcharge de `--bs-btn-bg` et `--bs-btn-border-color` sur `.btn-primary` | Lire la doc des variables CSS Bootstrap |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi (A, B, C ou D)** : B — Charte ITU
- **Démarche suivie** :
  1. Lecture de la doc Bootstrap 5.3 sur les variables CSS (Customize > CSS variables).
  2. Ajout dans `style.css` de `--bs-primary: #222E76` et `--bs-success: #76B729` dans `:root`.
  3. Test dans le navigateur : les badges passent au vert ITU, mais les boutons `.btn-primary` restent bleus Bootstrap.
  4. Recherche dans la doc : les boutons utilisent `--bs-btn-bg`, pas `--bs-primary`.
  5. Ajout d'un bloc `.btn-primary` avec `--bs-btn-bg`, `--bs-btn-border-color`, `--bs-btn-hover-bg` pour appliquer le bleu ITU.
- **Résultat (captures dans `journal/seance-01/captures/`)** : boutons et badges aux couleurs ITU sur `liste.html`, `formulaire.html`, `detail.html`.
- **Limites constatées** : la redéfinition de `--bs-primary` seule ne suffit pas pour les composants Bootstrap 5.3 (boutons, alertes, etc.) qui utilisent des variables dérivées (`--bs-btn-bg`, etc.). Il faut surcharger ces variables au cas par cas.

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

1. **Quatre balises sémantiques de structure et leur rôle**
   - `header` : en-tête de la page ou d'une section (titre, navigation).
   - `nav` : zone de navigation (liens de menu).
   - `main` : contenu principal de la page (unique par page).
   - `footer` : pied de page (mentions, copyright).

2. **Pourquoi associer `label` et champ avec `for` et `id` ?**
   - Pour que cliquer sur le label donne le focus au champ associé (confort + accessibilité). Les lecteurs d'écran annoncent le label quand le champ reçoit le focus. C'est obligatoire pour l'accessibilité.

3. **Effet de `col-md-6` à 500 px, puis à 900 px**
   - À **500 px** (mobile) : 100 % de largeur (les colonnes s'empilent).
   - À **900 px** (≥ `md` = 768 px) : 50 % de largeur (côte à côte).

4. **Différence entre `container` et `container-fluid`**
   - `container` : largeur maximale fixée par breakpoint, marges latérales automatiques (contenu centré).
   - `container-fluid` : pleine largeur de l'écran (100 %), pas de largeur max.

5. **Priorité entre `style.css` et Bootstrap pour une même propriété**
   - `style.css` l'emporte **s'il est chargé après** Bootstrap (cascade CSS : à spécificité égale, la dernière règle lue gagne). C'est pourquoi on met `<link href="css/style.css">` **après** le lien Bootstrap dans `<head>`.

6. **Intérêt et coût d'un framework CSS**
   - **Intérêt** : gain de temps, composants prêts (navbar, cards, forms), responsive intégré, cohérence visuelle, documentation riche.
   - **Coût** : poids du fichier CSS (Bootstrap ~200 Ko), courbe d'apprentissage des classes, dépendance à la librairie, difficulté à personnaliser en profondeur sans surcharger.

---

## 7. Bilan

- **Une notion maintenant claire** : la logique des breakpoints de la grille (`col-md-6` signifie « à partir de 768 px ») et la hiérarchie des variables CSS Bootstrap (`--bs-primary` vs `--bs-btn-bg`).
- **Une notion encore floue** : la gestion fine des thèmes Bootstrap (data-bs-theme) et le cycle de vie des composants JS (collapse, modals).
- **Une ligne de code que je ne saurais pas expliquer (fichier, ligne)** : `data-bs-toggle="collapse" data-bs-target="#navPrincipale"` — je comprends le rôle global (ouvrir/fermer le menu) mais pas le détail du mécanisme JS interne.
- **Part du travail assistée par l'IA (estimation en %)** : ~20 % (explications de classes Bootstrap et de variables CSS, jamais de génération de page complète).
- **Question à poser en début de séance 2** : comment PHP récupère-t-il les données `POST` d'un formulaire, et comment éviter les injections (htmlspecialchars) ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 8. Liste de contrôle avant rendu

- ☒ Pages validées sans erreur (validation locale HTMLHint, W3C hors ligne)
- ☒ Numéro ETU renseigné en tête de journal
- ☒ Journal placé dans `journal/seance-01/` du dépôt public
- ☒ Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- ☒ Sources placées dans `seance-01/`, commits poussés
