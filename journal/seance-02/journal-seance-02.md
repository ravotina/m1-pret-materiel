# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU002581 |
| **Nom et prénom** | RANDRIANARISOA Ravotiana |
| **Date** | 23/12/2026 |
| **Durée réelle** |  |
| **Dépôt public** | https://github.com/ravotina/m1-pret-materiel |
| **Chemin de ce journal** | journal/seance-02/journal-seance-02.md |
| **Dernier commit* |  |
| **Système et version de PHP** | Windows 11 — PHP 8.2.4 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ |☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☒ | ☐ | ☐ |
| Échappement et failles XSS | ☒ | ☐ | ☐ | ☐ |




### Questions posées par le TP

**Partie 1 :**

- **Différence entre `php init.php` lancé une 1re fois et une 2e fois :**
  - **1re fois** : le fichier `.sqlite` n'existe pas encore → PDO le crée, puis `schema.sql` crée les tables `equipements` et `prets` et insère les 4 équipements + 3 prêts. Message : « Base créée : 4 équipements ».
  - **2e fois** : le fichier `.sqlite` existe déjà. Les lignes `DROP TABLE IF EXISTS` de `schema.sql` suppriment les tables existantes, puis `CREATE TABLE` les recrée et les `INSERT` réinjectent les mêmes données. La base revient à son état initial (les données ajoutées entre-temps seraient perdues). Le script est donc **idempotent** : on peut le relancer sans erreur et on obtient toujours le même résultat.

- **Rôle de `PDO::ERRMODE_EXCEPTION` :**
  Sans cette option (mode `ERRMODE_SILENT` par défaut), une requête SQL qui échoue renvoie `false` silencieusement → bug invisible. Avec `PDO::ERRMODE_EXCEPTION`, toute erreur SQL lève une exception `PDOException` avec un message clair (requête fautive, ligne, raison) et interrompt le script. C'est indispensable pour déboguer.

- **Pourquoi le fichier `.sqlite` n'est pas versionné :**
  1. C'est un **fichier binaire** → Git ne peut pas faire de diff lisible, chaque modification crée un nouveau blob complet.
  2. Il est **dérivé** : `schema.sql` + `init.php` suffisent à le régénérer à l'identique (`php init.php`).
  3. Il contient des **données locales de test**, pas destinées au dépôt public.
  4. Il provoquerait des **conflits binaires** impossible à fusionner si plusieurs personnes travaillent sur le projet.

**Partie 2 :**

- **Différence entre `<?= ... ?>` et `<?php echo ... ?>` :**
  Aucune différence de comportement. `<?= $x ?>` est un **raccourci syntaxique** exactement équivalent à `<?php echo $x; ?>`. Il est activé par défaut depuis PHP 5.4 et rend les templates HTML plus lisibles (moins verbeux).

- **Pourquoi `(int)` devant `$eq['id']` :**
  L'identifiant est passé dans l'URL (`detail.php?id=...`). Le transtypage `(int)` **force la valeur en entier** :
  - il empêche qu'une valeur non numérique (texte, injection) soit mise dans le lien,
  - il garantit qu'on envoie bien un entier au serveur,
  - c'est une précaution contre les **injections** et les erreurs de type (XSS / SQL injection).
  Exemple : si `$eq['id']` était `"1; DROP TABLE"` (impossible ici car entier, mais par principe), `(int)` le transformerait en `1`.