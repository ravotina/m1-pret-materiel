# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU002581 |
| **Nom et prénom** | RANDRIANARISOA  Ravotiana |
| **Date** | 23/12/2026 |
| **Durée réelle** | 1h |
| **Dépôt public** | https://github.com/ravotina/m1-pret-materiel |
| **Chemin de ce journal** | journal/seance-01/journal-seance-01.md |
| **Dernier commit** | feat(seance-01): partie 3 - Bootstrap 5.3 (navbar, table, form) |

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
| | 1 | Squelette liste.html complété (trous remplis : lang="fr", charset="UTF-8", header, nav, main, footer, detail.html). 4 équipements ajoutés (dont "Prêté" et "En panne"). | Validateur W3C hors ligne (incident sécurité 19-20/12/2026) | Validation locale avec HTMLHint (VS Code) + checklist manuelle |
| | 2 | formulaire.html complété : attributs name, types email/date/submit, 4 équipements dans le select. Validation native testée (champ vide, e-mail incorrect, focus sur label). | — | — |
| | 3 | Bootstrap 5.3 intégré via CDN dans liste.html et formulaire.html : navbar responsive, container, table-striped/hover, badges de couleur, bouton Voir outline, form-control/form-select/form-label, row + col-md-6 pour les dates, footer Bootstrap. style.css laissé vide. | — | — |
| | 4 | *(à faire)* | | |
| | 5 | *(à faire)* | | |
| | 6 | *(à faire)* | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**
- `meta viewport` indique au navigateur mobile d'utiliser la largeur réelle de l'écran (`width=device-width`, `initial-scale=1`). Sans elle, le téléphone affiche la page comme sur un ordinateur puis la réduit : tout devient minuscule.
- `thead` / `tbody` séparent l'en-tête du tableau (titres de colonnes) des données.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**
- `id` : identifiant unique dans la page. Sert côté navigateur à associer un `<label for="...">`, au CSS (`#id`) et au JS (`getElementById`). N'est pas envoyé au serveur.
- `name` : nom de la donnée envoyée au serveur dans la requête HTTP (POST/GET). C'est la clé côté serveur.
- **C'est `name` qui servira à PHP** en séance 2 : `$_POST['email']`, `$_POST['emprunteur']`, etc.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**
- *(à compléter après la Partie 4)*

---

## 3. Journal IA

### Échange n° 1
- **Partie / niveau** : parties 1 , 2 , 3
- **Essai seul avant le prompt (durée, résultat)** : 
- **Prompt envoyé** :
- **Réponse retenue (résumé)** : 
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test dans le navigateur, validateur)** : 
- **Apprentissage (une phrase, avec vos mots) :**

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Validateur W3C hors ligne (incident sécurité 19-20/12/2026) | Service W3C indisponible |  |  |

---


---
