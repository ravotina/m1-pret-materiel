# Journal de la séance 3 

| | |
|---|---|
| **Numéro ETU** | ETU002581 |
| **Nom et prénom** | RANDRIANARISOA Ravotiana |
| **Date** | *(à compléter, ex. 28/12/2026)* |
| **Durée réelle** | *(à compléter)* |
| **Dépôt public** | https://github.com/ravotina/m1-pret-materiel |
| **Chemin de ce journal** | journal/seance-03/journal-seance-03.md |
| **Dernier commit** | docs(seance-03): journal complété (auto-évaluation, journal IA, erreurs, bilan) |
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




## 5. Journal IA

### Échange n° 1
- **Partie / niveau** : Partie 1 (point d'entrée unique), niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 10 min. J'ai créé `public/index.php` et lancé le serveur avec `-t public`. Je voyais bien la requête, mais je ne comprenais pas pourquoi `/equipements/` et `/equipements` donnaient deux chemins différents.
- **Prompt envoyé** : « En PHP, pourquoi `/equipements` et `/equipements/` produisent deux chemins différents avec `parse_url`, et comment `rtrim` corrige-t-il ça ? »
- **Réponse retenue (résumé)** : `parse_url` conserve la barre finale. `rtrim($chemin, '/')` retire toutes les barres finales, sauf qu'il faut traiter le cas `/` à part pour éviter une chaîne vide.
- **Réponse rejetée ou modifiée, avec la raison** : l'IA proposait une regex pour normaliser. Rejetée : `rtrim` est plus simple et demandé par le sujet.
- **Vérification effectuée (documentation, test dans le navigateur, relecture du code)** : test dans le navigateur sur `/`, `/equipements`, `/equipements/`, `/equipements/3?q=cam`.
- **Apprentissage (une phrase, avec vos mots)** : il faut toujours normaliser le chemin (barre finale, query string) avant de le comparer aux routes.

### Échange n° 2
- **Partie / niveau** : Partie 2 (routeur), niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 15 min. Le routeur fonctionnait pour `/equipements/3`, mais `/equipements/abc` renvoyait 200 au lieu de 404.
- **Prompt envoyé** : « Pourquoi `#^/equipements/(\d+)$#` ne matche pas `/equipements/abc` ? Et à quoi sert `intval` dans `array_map` ? »
- **Réponse retenue (résumé)** : `\d+` ne matche que des chiffres, donc `abc` ne correspond pas → pas de route → 404. `intval` convertit la capture (chaîne) en entier pour l'action.
- **Réponse rejetée ou modifiée, avec la raison** : l'IA proposait d'utiliser `ctype_digit` à la place de la regex. Rejeté : le sujet demande explicitement une regex.
- **Vérification effectuée (documentation, test dans le navigateur, relecture du code)** : test des URL `/equipements/3`, `/equipements/abc`, POST `/equipements` (405).
- **Apprentissage (une phrase, avec vos mots)** : le motif regex et le transtypage `intval` garantissent que seuls des identifiants numériques valides arrivent aux actions.

### 

### Échange n° 3
- **Partie / niveau** : Partie 6 (défi C journal d'accès), niveau 3
- **Essai seul avant le prompt (durée, résultat)** : 10 min. Mon `acces.log` n'avait pas le code HTTP (200/404/405) car `erreur()` et `rediriger()` appellent `exit` avant la journalisation.
- **Prompt envoyé** : « Comment exécuter du code PHP à la fin d'un script même après un `exit` ? »
- **Réponse retenue (résumé)** : utiliser `register_shutdown_function()` : la fonction callback est appelée automatiquement à la fin du script, même après `exit`. On peut y lire `http_response_code()`.
- **Réponse rejetée ou modifiée, avec la raison** : l'IA proposait d'ajouter des appels manuels à un `log()` dans `erreur()` et `rediriger()`. Rejeté : moins centralisé, et on peut oublier des cas.
- **Vérification effectuée (documentation, test dans le navigateur, relecture du code)** : test avec `/` (200), `/equipements/999` (404), POST `/equipements` (405), lecture de `data/acces.log`.
- **Apprentissage (une phrase, avec vos mots)** : `register_shutdown_function()` est le bon outil pour journaliser une requête à la fin, même en cas d'arrêt brutal du script.




## 6. Erreurs et corrections

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Warning: require(D:\M1\m1-pret-materiel\seance-03./src/db.php): Failed to open stream: Permission denied` puis `Fatal error: Failed opening required` | Chemin mal écrit : `__DIR__ . './src/db.php'` produit `seance-03./src/db.php` | Remplacer par `__DIR__ . '/src/db.php'` (un seul slash) | Toujours utiliser un seul `/` avec `__DIR__` |
| `Fatal error: Call to undefined function action_accueil()` | Le fichier `src/actions.php` n'était pas encore créé ou pas inclus dans `public/index.php` | Créer `src/actions.php` et l'inclure dans `public/index.php` avec `require __DIR__ . '/../src/actions.php';` | Vérifier l'ordre et la présence des `require` dans `public/index.php` |
| `Fatal error: Cannot redeclare e() (previously declared in src/db.php:14) in src/helpers.php:2` | La fonction `e()` était déclarée à la fois dans `db.php` et dans `helpers.php` | Supprimer `e()` de `src/db.php` (la garder uniquement dans `helpers.php`) | Une seule fonction = un seul endroit (ici `helpers.php`) |
| Page `bool(true)` au milieu du layout | Il restait un `var_dump(isset($contenu));` dans `templates/layout.php` | Supprimer le `var_dump` | Ne pas laisser de code de débogage dans les templates |
| Le terminal PowerShell refuse `curl -X POST` (`Impossible de trouver un paramètre correspondant au nom « X »`) | Sous PowerShell, `curl` est un alias de `Invoke-WebRequest` qui n'accepte pas `-X` | Utiliser `curl.exe -X POST ...` (le vrai binaire) ou `Invoke-WebRequest -Method POST` | Sous Windows, écrire `curl.exe` |
| La page 404 n'affiche pas le layout / `Call to undefined function erreur()` | `erreur()` n'était pas encore branchée sur `templates/erreur.php` ou `helpers.php` incomplet | Compléter `erreur()` dans `helpers.php` pour appeler `vue('erreur', ...)` | Vérifier que `erreur()` existe dans `helpers.php` et que `templates/erreur.php` existe |
| `404` sur `/equipements/` alors que `/equipements` fonctionne | `rtrim` mal appliqué ou `chemin_courant()` incomplet | `return $chemin === '/' ? '/' : rtrim($chemin, '/');` | Tester `/equipements/` et `/equipements` systématiquement |
| Le log `acces.log` n'a pas le code HTTP | La journalisation était faite avant `repartir()` et `exit` empêchait la suite | Utiliser `register_shutdown_function()` pour journaliser à la fin, avec `http_response_code()` | Journaliser après l'exécution du routeur |
| `::1` dans `acces.log` au lieu d'une IP | Normal en local : `::1` est l'IPv6 de localhost | Aucune correction (c'est attendu) | Savoir que `::1` = `127.0.0.1` en IPv6 |






## 4. Auto-évaluation finale (sans IA, de mémoire)

1. Définissez le point d'entrée unique, et indiquez le problème de la séance 2 qu'il résout.
   Le point d'entrée unique (front controller) est un seul fichier PHP (`public/index.php`) qui reçoit toutes les requêtes HTTP et décide. En séance 2, chaque page (`liste.php`, `detail.php`, `formulaire.php`) est appelée directement par le navigateur et devait répéter la connexion PDO, l'inclusion du header/footer et les contrôles.

2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?
   Pour des raisons de sécurité. Le serveur est lancé avec `php -S localhost:8000 -t public`, donc sa racine web est `public/`. Seul son contenu est accessible via HTTP. Les fichiers sensibles (`data/pret.sqlite`, `src/config.php`, `src/db.php`, `templates/`, etc.) sont en dehors de `public/`, donc inaccessibles par URL : ils ne peuvent être lus/ exécutés que par le code PHP côté serveur.

3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?
   `$_SERVER['REQUEST_URI']` contient l'URI complète de la requête, y compris le chemin et la query string (ex. `/equipements/3?q=cam`). Pour isoler le chemin, on utilise `parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)` qui retire la query string, puis `rtrim($chemin, '/')` pour retirer une éventuelle barre finale.

4. **Quelle différence entre une erreur 404 et une erreur 405 ?**
   - 404 Not Found : l'URL n'existe pas dans l'application)
   - 405 Method Not Allowed : le chemin existe dans la table des routes, mais pas avec la méthode HTTP utilisée 

5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?
   - `ob_start()` démarre la mise en tampon de sortie : tout le HTML produit par le gabarit (`require $fichier`) n'est pas envoyé au navigateur mais stocké en mémoire.
   - `ob_get_clean()` récupère ce HTML dans une variable $contenu et vide le tampon. 

6. **Citez deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...).**
   - **Fonctions globales** : toutes les actions (`action_*`) et helpers (`e()`, `vue()`, etc.) sont des fonctions globales, sans espace de noms ni classes. Risque de collision de noms, difficile à tester unitairement.
   - **SQL dans les actions** : les requêtes SQL sont écrites directement dans `src/actions.php` (mélangées à la logique métier et à la validation).







## 9. Bilan

- **Une notion maintenant claire :** le fonctionnement complet du point d'entrée unique et du routeur : une requête arrive sur `public/index.php`, le chemin est normalisé par `chemin_courant()`, comparé aux expressions régulières de `routes.php` par `repartir()`, puis l'action correspondante appelle `vue()` qui capture le gabarit avec `ob_start()`/`ob_get_clean()` et l'insère dans `layout.php`.
- **Une notion encore floue :** la gestion fine des erreurs HTTP et des redirections (différences entre `header('Location: ...')` avec 302, `http_response_code()`, et le comportement de `register_shutdown_function()` selon les cas d'arrêt du script).
- **Une ligne de code que je ne saurais pas expliquer (fichier, ligne) :** dans `src/router.php`, la ligne `$action(...array_map('intval', $trouve));` — je comprends l'idée globale (déballer les paramètres convertis en entiers vers l'action), mais je ne maîtrise pas encore parfaitement la syntaxe `...` (spread operator) combinée à `array_map` sur une fonction dynamique.
- **Part du travail assistée par l'IA (estimation en %) :** environ **35 %**. L'IA a servi à clarifier des messages d'erreur (comme le chemin `./src` ou `Cannot redeclare e()`), à expliquer le rôle de `ob_start()` et `register_shutdown_function()`, et à vérifier la logique du routeur. Le code a été écrit et testé par moi-même.
- **Trois limites de mon code actuel (pour la séance 4) :**
  1. **Fonctions globales** : toutes les actions (`action_liste`, `action_detail`, etc.) et helpers (`e`, `vue`, `url`, `rediriger`) sont des fonctions globales sans classes ni espaces de noms. Difficile à organiser et à tester quand le projet grandit.
  2. **SQL directement dans les actions** : les requêtes PDO (`prepare`, `execute`, `fetchAll`) sont écrites au milieu de `src/actions.php`, mélangées à la validation et à la logique métier. Une séparation modèle / contrôleur serait plus propre.
  3. **Validation et préparation des données mélangées** : dans `action_enregistrer()`, la lecture de `$_POST`, le `trim`, la validation, la requête SQL et l'affichage en cas d'erreur sont dans la même fonction (longue et peu réutilisable).
- **Question à poser en début de séance 4 :** comment organiser le code avec des classes (modèles / contrôleurs) et/ou une couche d'accès aux données pour éviter les fonctions globales et le SQL mélangé aux actions ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (ob_start) | ☐ | ☐ | ☒ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |
