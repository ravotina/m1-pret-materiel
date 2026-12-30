# Journal de la séance 3 

| | |
|---|---|
| **Numéro ETU** | ETU002581 |
| **Nom et prénom** | RANDRIANARISOA Ravotiana |
| **Date** | *(à compléter, ex. 28/12/2026)* |
| **Durée réelle** | *(à compléter)* |
| **Dépôt public** | https://github.com/ravotina/m1-pret-materiel |
| **Chemin de ce journal** | journal/seance-03/journal-seance-03.md |
| **Dernier commit** |  |
| **Système et version de PHP** | Windows 11 — PHP 8.2.4 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☒ | ☐ | ☐ |
| Écrire une expression régulière simple | ☒ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☒ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (ob_start) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☒ | ☐ | ☐ |



### Questions posées par le TP — Partie 1

**Quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ?**
- Avant `rtrim` : les deux chemins sont différents (`/equipements` vs `/equipements/`). Un routeur qui compare avec `=== '/equipements'` renverrait 404 pour `/equipements/`.
- Après `rtrim($chemin, '/')` : `/equipements/` devient `/equipements`. Les deux URL donnent le même résultat. Le cas `/` reste `/` grâce au test `$chemin === '/' ? '/' : ...`.

**Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**
- Sécurité : seul le contenu de `public/` est exposé par le serveur web. Le seul fichier PHP accessible est `public/index.php`.
- Les fichiers sensibles (`src/`, `templates/`, `data/pret.sqlite`, `schema.sql`, `init.php`) ne sont **pas** accessibles par URL.
- Si le serveur était lancé depuis `seance-03/`, on pourrait télécharger la base via `http://localhost:8000/data/pret.sqlite` ou lire `src/config.php`.

### Observation de la requête (1.1)

| URL | Méthode | URI | Chemin | Query string |
|---|---|---|---|---|
| `/` | GET | `/` | `/` | *(vide)* |
| `/equipements` | GET | `/equipements` | `/equipements` | *(vide)* |
| `/equipements/3?q=cam` | GET | `/equipements/3?q=cam` | `/equipements/3` | `q=cam` |
| `/n-importe-quoi` | GET | `/n-importe-quoi` | `/n-importe-quoi` | *(vide)* |

Ce qui change : `REQUEST_URI`, `Chemin`, `QUERY_STRING`.
Ce qui reste identique : `REQUEST_METHOD` (toujours `GET`).




### Partie 4 — Tests du routeur

| Requête | Code attendu | Code obtenu | Remarque |
|---|---|---|---|
| `GET /` | 200 | 200 | `action_accueil` |
| `GET /equipements/` | 200 | 200 | slash final retiré par `rtrim` → `action_liste` |
| `GET /equipements/3` | 200 | 200 | `action_detail — id = 3`, le `?q=x` est ignoré par le routeur |
| `GET /equipements/abc` | 404 | 404 | ne correspond pas à `\d+` → page d'erreur 404 |
| `POST /equipements` | 405 | 405 | chemin connu, mauvaise méthode → « Méthode non autorisée » |
| `GET /prets/3/retour` | 405 | 405 | route POST uniquement |
| `POST /prets/3/retour` (prêt déjà rendu) | 200 ou redirection | 200 (action provisoire) | après migration : message ou redirection |
| `GET /index.php` | 404 | 404 | aucune route ne correspond |




### Questions posées par le TP — Partie 3

**Combien de fichiers PHP sont accessibles directement depuis le navigateur ?**
Un seul : `public/index.php`.

**Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**
Chaque ancienne page (`liste.php`, `detail.php`, `formulaire.php`) contenait :
- la connexion PDO + les requêtes SQL,
- le HTML du tableau/fiche/formulaire,
- l'en-tête et le pied de page,
- les validations et la logique métier.
Désormais tout est factorisé :
- connexion PDO → `src/db.php` (`connecter()`)
- mise en page → `templates/layout.php`
- chaque page HTML → un gabarit dédié dans `templates/`
- chaque action → une fonction dans `src/actions.php`
- les helpers → `src/helpers.php` (`e()`, `url()`, `vue()`, `erreur()`, etc.)


### Partie 5 — Un dossier public, pourquoi ?

**Expérience : exposer la base**

- Déplacement temporaire de `data/pret.sqlite` vers `public/pret.sqlite` et adaptation de `DB_FILE` dans `src/config.php`.
- Ouverture de `http://localhost:8000/pret.sqlite` → le navigateur **télécharge le fichier** (ou l'affiche en binaire). La base est accessible directement par URL.
- `http://localhost:8000/src/db.php` → **404** : le serveur web a sa racine dans `public/`, donc tout ce qui est dans `src/` (hors `public/`) n'est pas servi.
- `http://localhost:8000/templates/layout.php` → **404** (idem).
- `http://localhost:8000/data/pret.sqlite` → **404** (le fichier a été déplacé dans `public/`).
- Remise en place : `public/pret.sqlite` → `data/pret.sqlite`, `DB_FILE` rétabli à `RACINE . '/data/pret.sqlite'`.

**Règle d'architecture à retenir :**
Les fichiers sensibles (bases de données, fichiers de configuration, mots de passe, sauvegardes, logs) **ne doivent JAMAIS être placés dans le dossier web exposé** (`public/`). Ils doivent rester **en dehors de la racine web** (`data/`, `config/`, etc.), et n'être accessibles que par le code PHP côté serveur (via des chemins internes).
Le seul dossier exposé doit contenir le point d'entrée (`index.php`) et les ressources statiques (CSS, JS, images). Tout le reste (code source, templates, base, config) doit être au-dessus ou dans un dossier non servi.


### Partie 6 — Défi C : journal d'accès

- **Défi choisi** : C — Journal d'accès
- **Démarche** :
  1. Ajout dans `public/index.php` d'une fonction enregistrée avec `register_shutdown_function()`, qui s'exécute automatiquement à la fin de chaque requête (même après `exit` dans `erreur()` ou `rediriger()`).
  2. Cette fonction lit `http_response_code()` pour récupérer le code HTTP réel (`200`, `404`, `405`…), puis écrit une ligne dans `data/acces.log` avec `file_put_contents(..., FILE_APPEND)`.
  3. Format de ligne : `date | méthode | chemin | query string | IP | code HTTP`.
  4. Ajout de `data/acces.log` dans `seance-03/.gitignore` (fichier de log non versionné).
- **Résultat** : chaque requête produit une ligne dans `data/acces.log`, avec le bon code HTTP. Exemple observé en local :


