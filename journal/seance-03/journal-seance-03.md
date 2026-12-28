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
