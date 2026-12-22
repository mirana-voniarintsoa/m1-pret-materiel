# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003234 |
| **Nom et prénom** | VONIARINTSOA Mirana Anjara |
| **Date** | 21/12/2026 |
| **Durée réelle** | 3 Heures 20 minutes |
| **Dépôt public** | https://github.com/mirana-voniarintsoa/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | c5d0587 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | X |
| Formulaire HTML | ☐ | ☐ | ☐ | X |
| CSS (sélecteurs, boîte, priorité) | ☐ | X | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | X | ☐ |
| Tests responsive | ☐ | ☐ | X | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 15:00 | 1 | liste.html : remplissage des 8 trous, ajout des 3 nouveaux équipements | validator.w3.org en panne (erreur 503) | Validation avec `html-validate` dans le terminal |
| 15:30 | 2 | formulaire.html : ajout du formulaire de prêt, remplissage des trous et test de la validation native | Confusion entre `id` et `name` pour PHP | Explication demandée à l'IA : PHP reçoit le `name` |
| 16:00 | 3 | Mise en forme des pages avec Bootstrap | Noms des classes oubliés, footer qui ne restait pas en bas | Classes demandées à l'IA, `mt-auto` sur le footer |
| 09:00 | 4 | Test responsive à 360, 768 et 1280 px | - | - |
| 09:15 | 5 | Création de la page de détails | Pas de cadre autour de l'équipement, deux `span` non fermés | Ajout de `card` et `card-body`, balises fermées |
| 13:00 | 6 | Redéfinition de la couleur primaire de Bootstrap | Le bouton restait bleu malgré `--bs-primary` | Variables modifiées dans `.btn-primary` |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : - `meta viewport` sert à ce qu'un navigateur mobile affiche la page à la largeur réelle de l'écran sinon sans elle un téléphone essaiera d'avoir la taille d'un écran d'un PC et il réduira donc la page pour qu'elle tienne dans l'écran 
>           -`thead` et `tbody` servent à bien séparer l'entête ainsi que le contenu d'un tableau

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : la différence entre `id` et `name` est que `id` c'est l'identifiant d'un champ donc il est unique or que `name` désigne le nom du champ donc il peut être partagé par plusieurs champs. C'est le `name` qui servira à PHP puisque c'est grâce au name qu'il récupèrera les valeurs provenant du formulaire alors que le `id` sert uniquement dans le navigateur.
>

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : la navigation se replie à partir de 992 px, et c'est la classe `navbar-expand-lg` qui commande ce seuil

---

## 3. Journal IA

### Échange n° 1 : navigation

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : Je ne me rappelai plus des noms des classes à ajouter au bout des 3 minutes alors j'ai fini par demander à unE IA les classes à ajouter.
- **Prompts envoyés** :
  1. « donnez moi les éléments à ajouter un à un en m'expliquant exactement à quoi il sert pour faire de la navigation une : Navigation Barre responsive avec marque, 2 liens, bouton de repli sur mobile, lien de la page courante visible »
  2. « gardez uniquement ce que le sujet demande et ne faites rien d'autres comme les fonds gris, faites uniquement ce qu'on demande et on améliorera au fur et à mesure »
- **Réponse retenue** (résumé) : `navbar navbar-expand-lg` pour la barre, `navbar-brand` pour la marque, `navbar-toggler` et `collapse` pour le bouton de repli, `active` et `aria-current="page"` pour la page courante.
- **Réponse rejetée ou modifiée**, avec la raison : l'IA ajoutait un fond gris (`bg-body-tertiary`) et un `container` dans la barre. Rejetés : non demandés par le sujet.
- **Vérification effectuée** : `html-validate` sans erreur sur `liste.html` et `formulaire.html` (validator.w3.org en panne, erreur 503). Test dans le navigateur par taille d'écran et changement du menu en bouton pour les petites écrans.
- **Apprentissage** : `navbar-expand-lg` affiche le menu en entier pour les grand écran et sinon il est caché derrière le bouton.

### Échange n° 2 : pied de page

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** : Je ne me suis pas vraiment rappelée de comment on fait avec les footer au bout de 3 minutes alors j'ai redemandé à un IA de comment le faire
- **Prompt envoyé** : 
  1. « quels sont les classes à ajouter si on veut faire d'un footer un :  Pied de page Texte discret, centré, séparé du contenu »
  2. « quel commande on ajoute pour garder le footer en bas de la page »
- **Réponse retenue** : 
  1. `text-body-secondary` (discret), `text-center` (centré), `border-top mt-4 pt-3` (séparé du contenu)
  2. `mt-4` remplacé par `mt-auto`, avec `d-flex flex-column min-vh-100` sur le `body`, car le footer ne restait pas en bas quand la page était courte.

- **Réponse rejetée ou modifiée** : aucun
- **Vérification effectuée** : `html-validate` sans erreur.
- **Apprentissage** : `mt` est une marge à l'extérieur du bloc, elle l'éloigne du contenu ; `pt` est un espace à l'intérieur, entre la ligne et le texte.

### Échange n° 3 : page de détails

- **Partie / niveau** : partie 5, niveau 2
- **Essai seul avant le prompt** : 10 minutes. J'ai créé toute la page, puis j'ai demandé à l'IA de la relire avec la capture d'écran du sujet.
- **Prompts envoyés** : « pouvez-vous vérifier cette page que j'ai créer par rapport à cette image ? »
- **Réponse retenue** : erreurs trouvées dans ma page et corrections proposées :
  1. Pas de cadre autour de l'équipement : ajout de `card` et `card-body`.
  2. Badge placé dans une colonne au lieu d'être à droite : `d-flex justify-content-between`.
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : `html-validate` sans erreur sur `detail.html`.
- **Apprentissage** : le `main` est déjà un `container`, donc pas besoin d'en remettre un dedans. Si je veux y créer un compartiment avec un cadre, j'utilise une `card`.

### Échange n° 5 : défi B, charte ITU

- **Partie / niveau** : partie 6, niveau 3
- **Essai seul avant le prompt** : `--bs-primary` changé dans `:root`, sans effet sur le bouton.
- **Prompt envoyé** : « pourquoi ça ne marche pas ? » (avec mon CSS et ma page)
- **Réponse retenue** : le bouton utilise `--bs-btn-bg`, il faut donc modifier les variables dans `.btn-primary`.
- **Réponse rejetée ou modifiée** : `!important` retiré, car inutile. 
- **Vérification effectuée** : [couleur du bouton vue dans le navigateur]
- **Apprentissage** : il faut modifier directement les variables de la classe concernée (`.btn-primary`), car elle n'utilise pas `--bs-primary`.
  

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Le bouton restait bleu malgré `--bs-primary` | `.btn-primary` utilise sa propre variable `--bs-btn-bg` | Modifié les variables dans `.btn-primary` | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : dans `style.css` j'ai rajouté le paramètre --bs-primary : #222E76 mais ça n'a pas marché alors j'ai dû modifier directement le `btn-primary` en #222E76
- **Résultat** (captures dans `journal/seance-01/captures/`) : charte-itu.png
- **Limites constatées** : changer `--bs-primary` ne suffit pas, il faut modifier les variables de chaque composant. Par exemple, le contour des champs du formulaire est resté en bleu Bootstrap quand on clique dedans.

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**
> `header` : c'est celui qui contient l'en-tête de la page
> 
> -`nav` : c'est ici qu'on place les menus de navigation de la page
> 
> -`main` : c'est ici qu'on met le contenu principal de la page
> 
> -`footer` : c'est le pied de page où on y met les informations utiles comme les contacts , ...
> 

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Cette association améliore l'accessibilité pour les lecteurs d'écran et permet d'activer le champ en cliquant directement sur le texte du label.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> À 500 px l'élément prend 100 % de la largeur (12 colonnes), tandis qu'à 900 px il passe à 50 % (6 colonnes) car le 768 px est dépassé.

**4. Différence entre `container` et `container-fluid`**

> `container` a une largeur maximale centrée qui s'adapte par paliers avec des marges sur les côtés, alors que `container-fluid` occupe toujours 100 % de la largeur de l'écran.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> `style.css` est prioritaire sur Bootstrap à condition d'être chargé après lui dans le `<head>`

**6. Intérêt et coût d'un framework CSS**

> il fait gagner du temps grâce à ses styles et composants prêts à l'emploi, mais en contrepartie il alourdit la page et impose d'apprendre ses conventions.

---

## 7. Bilan

- **Une notion maintenant claire** : utilisation de `card` au lieu d'un `container` car `main` en est déjà un pour les compartiments dans la page
- **Une notion encore floue** : les variables css de bootstrap
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 45%
- **Question à poser en début de séance 2** : Pourquoi changer --bs-primary ne change pas la couleur des boutons, et comment changer la couleur partout en une seule fois ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | X |
| Formulaire HTML | ☐ | ☐ | ☐ | X |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | X | ☐ |
| Grille Bootstrap | ☐ | ☐ | X | ☐ |
| Tests responsive | ☐ | ☐ | X | ☐ |

---

## 8. Liste de contrôle avant rendu

- [X] Pages validées sans erreur
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-01/` du dépôt public
- [X] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
