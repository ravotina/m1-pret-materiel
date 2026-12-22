# Journal — Séance 01
ETU : ETU002581

## Ce que j'ai fait
- Mise en place du dépôt et de l'arborescence

## Ce que j'ai compris
- création et iniciation de git 

## Difficultés rencontrées
- 

## Journal IA
| Prompt | Réponse retenue/rejetée | Vérification | Apprentissage |
|---|---|---|---|
| | | | |



## Ce que j'ai compris

### Partie 1 — liste.html
- **`meta viewport`** : indique au navigateur mobile comment adapter l'échelle de la page. Sans elle, le mobile affiche la page comme sur desktop 
- **`thead` / `tbody`** : séparent l'en-tête du tableau (titres de colonnes) des données. 


### Différence entre `id` et `name`
- **`id`** : identifiant unique dans la page. Sert côté navigateur à associer un `<label for="...">`

- **`name`** : nom de la donnée envoyée au serveur dans la requête HTTP (POST ou GET)

### Laquelle servira à PHP en séance 2 ?
C'est name. En PHP, on récupérera les valeurs avec $_POST['name'] ou $_GET['name'].