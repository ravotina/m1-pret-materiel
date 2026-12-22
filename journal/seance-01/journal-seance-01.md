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


## Ce que j'ai fait (Partie 3)
- Bootstrap 5.3 ajouté via CDN dans liste.html et formulaire.html
- Navbar responsive (navbar-expand-md) sur les deux pages
- Tableau : table-striped, table-hover, align-middle, table-responsive
- Badges : bg-success (Disponible), bg-warning text-dark (Prêté), bg-danger (En panne)
- Bouton Voir : btn btn-sm btn-outline-primary
- Formulaire : form-label, form-control, form-select, mb-3, row + col-md-6 pour les dates
- Bouton submit : btn btn-primary
- Footer : text-center text-muted py-3 border-top
- style.css : aucune règle (Bootstrap suffit)

## Ce que j'ai compris (Partie 3)
- navbar-expand-md : seuil de repli = 768 px (breakpoint md)
- container : centré avec largeur max ; container-fluid : pleine largeur
- col-md-6 : 100 % à 500 px, 50 % à 900 px
- table-responsive : scroll horizontal sur mobile