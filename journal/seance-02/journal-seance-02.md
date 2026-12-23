# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU002581 |
| **Nom et prénom** | RANDRIANARISOA Ravotiana |
| **Date** | 23/12/2026 |
| **Durée réelle** | 4h |
| **Dépôt public** | https://github.com/ravotina/m1-pret-materiel |
| **Chemin de ce journal** | journal/seance-02/journal-seance-02.md |
| **Dernier commit* | docs(seance-02):Bilan |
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



**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

Avec la redirection (`header('Location: liste.php')`), dirigé vers `liste.php`. Si on appuie sur F5, le navigateur recharge donc `liste.php` (requête GET) : 


---

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

*(À adapter avec ton propre comptage)* : avant la factorisation, l'en-tête (navbar), le pied de page et le doctype/head étaient **dupliqués sur toutes les pages** (environ 80 à 120 lignes identiques par page).

- **`include` vs `require`** :  Avec `require`, si le fichier est absent ou illisible, PHP arrête le script avec une **erreur fatale** ; avec `include`, il émet seulement un **warning** et continue. 
- **Fragilité du partage de variables** : 

---

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

- **Non**, une requête préparée ne protège que contre l'**injection SQL** (les valeurs sont séparées du code SQL). Elle ne protège pas contre les **XSS** (injection de HTML/JS dans les pages), ni contre les erreurs métier (validation des champs, disponibilité de l'équipement, contrôle d'accès…).
- **Non, ils ne sont pas interchangeables** : ils protègent deux contextes différents.
  - La **requête préparée** protège les données quand elles sont envoyées à la base de donnée
  - L'**échappement HTML** (`htmlspecialchars` via `e()`) protège les données quand elles sont **affichées dans une page HTML**.
  Il faut **les deux** : préparée pour la base, échappement pour l'affichage.




### 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Message d'alerte listant les erreurs : nom obligatoire, e-mail invalide, dates obligatoires | ☒ Oui |
| E-mail invalide (`abc`) | Message « L'adresse e-mail n'est pas valide » | ☒ Oui |
| Retour antérieur à la sortie | Message « La date de retour ne peut pas être antérieure à la date de sortie » | ☒ Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Redirection vers `liste.php`, l'équipement passe à l'état « Prêté » (pastille orange) | ☒ Oui |
| Actualisation (F5) après enregistrement | Pas de doublon : le navigateur recharge `liste.php` en GET | ☒ Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Message « Cet équipement n'est pas disponible », aucun enregistrement | ☒ Oui |






### Partie 7 — Défi A : Retour de prêt

- **Défi choisi** : A — Retour de prêt
- **Démarche** :
  1. `detail.php` : dans l'historique, un bouton « Enregistrer le retour » n'apparaît que pour les prêts dont `date_retour_effective` est NULL (prêts en cours). Le formulaire poste `pret_id` vers `retour.php`.
  2. `retour.php` : refuse les méthodes autres que POST (`http_response_code(405)` + `header('Allow: POST')`).
  3. Récupère le prêt via requête préparée, vérifie qu'il existe et qu'il est en cours.
  4. Transaction : `UPDATE prets SET date_retour_effective = today` + `UPDATE equipements SET etat = 'Disponible'`.
  5. Redirection PRG vers `detail.php?id=<equipement_id>`.
- **Tests effectués** :
  - Bouton visible uniquement pour les prêts en cours (Hery sur PC-014, id=2).
  - Clic sur « Enregistrer le retour » → redirection vers `detail.php?id=2`, date de retour effective = date du jour, badge « Prêté » → « Disponible », bouton « Emprunter » réapparu.
  - GET sur `retour.php` → HTTP 405 « Méthode non autorisée ».
  - POST avec `pret_id=999` → HTTP 404 « Prêt introuvable ».
  - POST avec un prêt déjà rendu → redirection sans modification (idempotent).


## 5. Journal IA

### 

### Échange n° 1
- **Partie / niveau** : Partie 3 (formulaire.php), niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 15 min. J'ai codé l'affichage GET et le `<select>` dynamique. Pour le POST, j'hésitais entre afficher les erreurs et rediriger.
- **Prompt envoyé** : « En PHP, comment gérer un formulaire qui affiche le formulaire en GET et traite l'envoi en POST dans le même fichier ? Explique le motif PRG. »
- **Réponse retenue (résumé)** : tester `$_SERVER['REQUEST_METHOD'] === 'POST'` en haut du fichier, valider, et si tout est bon, faire `header('Location: ...'); exit;` pour rediriger (PRG). Sinon, réafficher le formulaire avec les erreurs et les valeurs saisies.
- **Réponse rejetée ou modifiée, avec la raison** : l'IA proposait de séparer en deux fichiers (`form.php` + `traitement.php`). Rejeté : le sujet demande explicitement que **la même page** affiche le formulaire (GET) et traite l'envoi (POST).
- **Vérification effectuée (documentation PHP, test dans le navigateur, relecture du code)** : test des 5 scénarios (vide, email invalide, dates incohérentes, prêt valide, F5 après redirection). Le PRG fonctionne : F5 ne crée pas de doublon.
- **Apprentissage (une phrase, avec vos mots)** : le motif **PRG** (Post-Redirect-Get) évite le double-envoi à l'actualisation ; c'est indispensable dès qu'un POST modifie la base.

### Échange n° 2
- **Partie / niveau** : Partie 5 (factorisation include), niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 10 min. J'ai créé `inc/header.php` et `inc/footer.php`, mais je ne savais pas comment gérer le lien actif dans la navbar sans dupliquer le HTML.
- **Prompt envoyé** : « Comment passer une variable à un fichier inclus en PHP pour changer la classe `active` d'un lien de navigation, sans dupliquer la navbar ? »
- **Réponse retenue (résumé)** : définir `$pageActive = 'liste';` avant l'`include`, puis dans `header.php` tester `<?= $pageActive === 'liste' ? 'active' : '' ?>` sur chaque lien. Prévoir une valeur par défaut avec `??` pour éviter les warnings.
- **Réponse rejetée ou modifiée, avec la raison** : l'IA proposait une fonction `afficherNavbar($pageActive)` avec echo de tout le HTML. Rejeté : plus complexe et mélange fonction et HTML ; l'include avec variable est plus proche de ce que le cours demande.
- **Vérification effectuée (documentation PHP, test dans le navigateur, relecture du code)** : les 3 pages affichent la même navbar et le bon lien actif ; `<title>` correct sur chaque page.
- **Apprentissage (une phrase, avec vos mots)** : un fichier inclus partage la **portée** de la page appelante ; il faut documenter en commentaire les variables attendues (`$titrePage`, `$pageActive`) et prévoir des valeurs par défaut.

### Échange n° 3
- **Partie / niveau** : Partie 6 (failles SQL / XSS), niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 5 min. J'ai reproduit l'injection SQL et la XSS, mais je n'étais pas sûr de la formulation exacte de la correction.
- **Prompt envoyé** : « Explique pourquoi une requête préparée ne protège pas contre les XSS, et pourquoi htmlspecialchars ne protège pas contre l'injection SQL. »
- **Réponse retenue (résumé)** : les deux protections opèrent dans des **contextes différents** : la requête préparée sépare le SQL des données (côté base), `htmlspecialchars` transforme les caractères spéciaux en entités (côté HTML). Il faut les deux : préparée pour la base, échappement pour l'affichage.
- **Réponse rejetée ou modifiée, avec la raison** : l'IA proposait aussi de filtrer les entrées (`filter_input`). Rejeté : ce n'est pas une protection contre l'injection SQL ni contre la XSS ; c'est de la validation métier, pas une barrière de sécurité.
- **Vérification effectuée (documentation PHP, test dans le navigateur, relecture du code)** : avec la requête préparée, `q=' OR '1'='1` retourne 0 résultat ; avec `e()` remis, `<script>alert('XSS')</script>` s'affiche en clair sans popup.
- **Apprentissage (une phrase, avec vos mots)** : **une protection = un contexte**. La requête préparée protège l'accès à la base, l'échappement HTML protège l'affichage ; aucune des deux ne remplace l'autre.

### Échange n° 4
- **Partie / niveau** : Partie 7 (défi A — retour de prêt), niveau 3
- **Essai seul avant le prompt (durée, résultat)** : 10 min. J'ai créé `retour.php`, mais je ne savais pas comment refuser les requêtes GET proprement, ni comment structurer la transaction.
- **Prompt envoyé** : « En PHP, comment refuser une requête GET sur un script qui doit accepter uniquement POST ? Quel code HTTP renvoyer ? »
- **Réponse retenue (résumé)** : vérifier `$_SERVER['REQUEST_METHOD'] !== 'POST'`, appeler `http_response_code(405)` et `header('Allow: POST')`, puis `exit`. 405 = Method Not Allowed.
- **Réponse rejetée ou modifiée, avec la raison** : l'IA proposait de rediriger vers la page précédente en GET. Rejeté : le sujet dit « n'accepte que POST », donc 405 est plus correct qu'une redirection silencieuse.
- **Vérification effectuée (documentation PHP, test dans le navigateur, relecture du code)** : GET sur `retour.php` → 405 + message « Méthode non autorisée » ; POST depuis le bouton → redirection vers `detail.php?id=2`, date de retour effective = aujourd'hui, équipement remis « Disponible ».
- **Apprentissage (une phrase, avec vos mots)** : un code HTTP correct (405, 404) fait partie de la sémantique de l'API ; ce n'est pas qu'un détail, les outils (DevTools, Lighthouse) le lisent.



## 6. Erreurs et corrections

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Warning: file_get_contents(D:\M1\m1-pret-materiel\seance-02/schema.sql): Failed to open stream: No such file or directory in D:\M1\m1-pret-materiel\seance-02\init.php on line 9` puis `PHP Fatal error: Uncaught ValueError: PDO::exec(): Argument #1 ($statement) cannot be empty` | Le fichier s'appelait `shema.sql` (faute de frappe, il manquait le `c`) alors que `init.php` cherchait `schema.sql` → `file_get_contents` renvoyait une chaîne vide → `PDO::exec('')` plantait. | Renommer `shema.sql` en `schema.sql`. | Vérifier l'orthographe des noms de fichiers ; utiliser `file_exists()` ou `require` pour échouer clairement si le fichier manque. |
| `sqlite> quit` → `...>` bloqué | Dans SQLite, les commandes internes commencent par un point. | Taper `.quit` (avec le point). | Utiliser `.help` dans le shell SQLite pour voir la liste. |
| `PDOException` ou message d'erreur sur requête SQL | `PDO::ERRMODE_EXCEPTION` non défini → erreur silencieuse (ou inversement) | Ajouter `$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);` dans `connecter()`. | Toujours définir `ERRMODE_EXCEPTION` dès la connexion. |
| `Base créée : 4 équipements` absent / base vide | `init.php` lancé depuis le mauvais dossier, ou `DB_FILE` pointait vers un mauvais chemin | Vérifier `DB_FILE = __DIR__ . '/../data/pret.sqlite'` dans `inc/db.php` et lancer `php seance-02\init.php` depuis la racine. | Centraliser le chemin dans `db.php` et tester `php -v` + `dir data`. |
| Le bouton « Emprunter » ou le tableau affiche des valeurs brutes / erreurs de type | Valeur issue de `$_GET` non transtypée | Utiliser `(int) $_GET['id']` et `(int) $eq['id']`. | Transtyper systématiquement les identifiants venant de l'URL. |
| `L'adresse e-mail n'est pas valide` alors que l'e-mail est correct | Validation avec `filter_var` mal utilisée ou valeur non trimée | `trim($_POST['email'] ?? '')` puis `filter_var($v, FILTER_VALIDATE_EMAIL)`. | Toujours `trim` les champs texte avant validation. |
| `Erreur lors de l'enregistrement` dans l'alerte | Exception dans la transaction (contrainte, table manquante, etc.) | Vérifier `schema.sql` (tables créées), lancer `php init.php`, lire le message d'exception affiché. | Tester `php init.php` avant chaque séance ; laisser `ERRMODE_EXCEPTION` actif. |
| Double prêt créé après F5 | Pas de redirection après POST (le POST est rejoué) | Ajouter `header('Location: detail.php?id=' . (int) $valeurs['equipement']); exit;` après `$pdo->commit();`. | Appliquer systématiquement le motif PRG (Post-Redirect-Get). |
| `Méthode non autorisée` sur `retour.php` | Requête GET au lieu de POST | Utiliser le bouton « Enregistrer le retour » (formulaire POST) ; en test, vérifier le code 405 attendu. | Vérifier `$_SERVER['REQUEST_METHOD'] === 'POST'` en début de script pour les actions. |
| Le nom `<script>alert('XSS')</script>` déclenche une popup | `htmlspecialchars` retiré temporairement pour l'expérience B | Remettre `e($pret['emprunteur'])`. | Toujours utiliser `e()` pour tout affichage de texte venant de l'utilisateur ou de la base. |
| Recherche `' OR '1'='1` retourne tous les équipements | Requête construite par concaténation (expérience A volontaire) | Remplacer par `$pdo->prepare("... LIKE ? ...")` + `execute(['%' . $q . '%'])`. | Ne jamais concaténer une valeur utilisateur dans une requête SQL. |



  ## 6. Auto-évaluation finale 

1. **Différence entre GET et POST ? Usage de chacun dans l'application.**
   - GET : transmet les données dans l'URL
   - **POST** : transmet les données dans le corps de la requête (invisibles dans l'URL, pas de limite pratique de taille, non rechargeable sans avertissement). Usage : dans insert , modif 

2. **Pourquoi utiliser une requête préparée plutôt qu'une concaténation ?**
   - Parce que la requête préparée **sépare le code SQL des données**. La valeur saisie par l'utilisateur est traitée comme une simple donnée .

3. **Rôle de `htmlspecialchars` ? Quelle faille évite-t-il ?**
   - `htmlspecialchars` échappe les caractères spéciaux HTML
   - Il évite les failles XSS

4. **Pourquoi rediriger après un POST réussi ?**
   - le navigateur recharge la page en GET au lieu de **rejouer le POST** → pas de double enregistrement (doublon).

5. **Différence entre `include` et `require` ?**
   - Les deux insèrent un fichier PHP dans le script courant.
   - `include` : en cas d'échec (fichier introuvable),  continue l'exécution. Utile pour du contenu optionnel.
   - `require` : en cas d'échec, PHP émet une **erreur fatale** et arrête le script. Obligatoire pour un fichier dont la page dépend 

6. **Deux défauts de l'organisation actuelle (une page, un fichier).**
   - **Duplication de code** : sans factorisation, l'en-tête, la navigation et le pied de page sont répétés dans chaque page. Chaque modification doit être reportée partout → risque d'incohérence.
   - **Mélange des responsabilités** : 




## 9. Bilan

- **Une notion maintenant claire :** la séparation des responsabilités entre la **requête préparée** (protection de l'accès à la base contre l'injection SQL) et l'**échappement HTML** avec `htmlspecialchars` / `e()` (protection de l'affichage contre les XSS). Les deux ne sont pas interchangeables, il faut les deux.
- **Une notion encore floue :
- **Une ligne de code que je ne saurais pas expliquer (fichier, ligne) :** dans `inc/db.php`, la ligne `$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);` — je comprends l'idée générale (afficher les erreurs), mais je ne sais pas encore détailler les différences exactes entre les modes `ERRMODE_SILENT`, `ERRMODE_WARNING` et `ERRMODE_EXCEPTION`.
- **Part du travail assistée par l'IA (estimation en %) :** environ ** 30 %**. L'IA a servi à expliquer des messages d'erreur, à clarifier la différence GET/POST, le motif PRG, la différence `include`/`require`, et le rôle des requêtes préparées. Le code a été écrit et testé par moi-même, sans génération de page complète.
- **Trois répétitions ou défauts repérés dans mon code actuel (pour la séance 3) :**
  1. **Duplication du bloc `if/elseif` pour la couleur des badges d'état** dans `liste.php` et `detail.php` — on pourrait factoriser cela dans une petite fonction `couleurEtat($etat)` dans `inc/db.php` ou un helper.
  2. **Duplication de la logique de validation** du formulaire (nom, email, dates) entre `formulaire.php` et d'éventuels autres futurs formulaires — à extraire dans une fonction `validerPret($donnees, $pdo)`.
  3. **Mélange HTML et PHP** dans les pages (`liste.php`, `formulaire.php`, `detail.php`) : le traitement PHP est encore au début du fichier, mais la logique métier (validation, transaction) pourrait être déplacée dans des fonctions séparées (ex. `inc/pret.php`) pour préparer la séance 3 (organisation type MVC ou séparation contrôleur/vue).
- **Question à poser en début de séance 3 :** comment organiser le code PHP en séparant proprement la logique métier (contrôleurs) de l'affichage (vues), et comment gérer les sessions / authentification d'un utilisateur dans une application PHP « à l'ancienne » ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☒ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒  | ☐ | ☐ |