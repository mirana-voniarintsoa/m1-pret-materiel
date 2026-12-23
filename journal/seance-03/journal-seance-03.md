# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003234 |
| **Nom et prénom** | VONIARINTSOA Mirana Anjara |
| **Date** | 23/12/2026 |
| **Durée réelle** | 4 Heures 30 minutes |
| **Dépôt public** | https://github.com/mirana-voniarintsoa/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | ca9ac23 |
| **Système et version de PHP** | Windows avec WSL avec PHP 8.5.4 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | X | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | X | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | X | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | X | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | X | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
1. la structure de mes dossiers selon les types de fichier ne suivaient pas le standard car ils étaient tous mélangés par exemple les pages, la base,... étaient tous mélangés à la racine du projet.

2. au lieu d'avoir un fichier unique `layout.php` avec dedans le header et le footer, j'ai créer deux fichiers distincts pour chacun et donc chaque page devait inclure les deux fichiers à chaque fois. 

3. `index.php` contenait directement la page d'accueil du projet (la page par défaut ouvert quand on ouvre le projet dans le navigateur) or que `index.php` devrait servir surtout de point d'entrée unique du projet.


## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 9:00 | 1 | Un seul point d'entrée : Les chemins sont isolés dans le fichier `public/index.php` et qui est controlé par `rtrim`,et la connexion n'est ouverte qu'une seule fois au début et il est réutilisé par chaque requête | - | - |
| 9:30 | 2 | Le routeur | - | - |
| 9:55 | 3 | Migration de l'application | Compréhension du système de route -> action -> gabarit | Aide par IA pour comprendre chaque bloc avec leur utilité et utilisation |
| 15:30 | 4 | Test du routeur | - | - |
| 15:45 | 5 | Utilité du dossier public | - | - |
| 16:00 | 6 | Défis D : Redirection des anciennes adresses | - | - |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : la différence entre le comportement de `/equipements` et `/equipements/` avant et après `rtrim` est que avant sans `rtrim` le routeur compare le chemin tel quel et donc pour lui ce sont deux chemins différent alors `/equipements/` retourne une erreur 404 alors que avec `rtrim` la barre finale est retirée automatiquement et les deux urls sont alors pareilles et mènent à la mêmes page. `public/` est passé en racine du serveur car au moment du lancement du projet on mit directement `php -S localhost:8000 -t public` ce qui met `public` en racine et seul ce qui est dans `public/` peut être atteint par une URL.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : l'opérateur `...` dans `$action(...)` décompose le tableau des valeurs capturées et passe chaque valeur comme un argument séparé à l'action comme au lieu de mettre `action_detail([3])` le `...` fait en sorte que ce soit `action_detail(3)` . On distingue 404 et 405 car 404 indique que l'adresse n'existe pas alors que 405 lui indique que l'adresse existe mais pas avec la bonne méthode.L'intérêt de convertir les paramètres en entiers à cet endroit est que les valeurs dans l'URL sont des chaînes de caractères et donc les convertir directement dans le routeur évite de répéter la conversion à chaque action.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Il n'y a qu'un seul fichier PHP accessible directement depuis le navigateur est c'est `public/index.php`. Avant les `require` pour le header et footer devait être appelé dans chaque page, et même les couleurs des badges selon les états de prêt , la connexion à la base se répétait aussi, ainsi que le `<main>` dans les structures HTML

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : les fichiers de configuration, les mots de passe et les bases de données ne doivent jamais se trouver dans le dossier racine du serveur (`public/`). Tout fichier placé dans `public/` peut être téléchargé directement par n'importe qui avec son adresse, sans passer par `index.php` ni par le routeur. Seuls le point d'entrée `index.php` et les fichiers statiques (CSS, images, JavaScript) vont dans `public/`. Le reste (`src/`, `templates/`, `data/`) reste en dehors et n'est accessible qu'au code PHP.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, tableau de bord affiché | Oui |
| `GET /equipements/` | 200, liste des équipements : la barre finale est retirée par `rtrim` | Oui |
| `GET /equipements/3?q=x` | 200, fiche de l'équipement 3 : `?q=x` est ignoré par `chemin_courant()` | Oui |
| `GET /equipements/999` | 404, page « Erreur 404 » dans la mise en page | Oui |
| `GET /equipements/abc` | 404 : `abc` ne correspond pas à `[0-9]+`, aucune route trouvée | Oui |
| `POST /equipements` | 405 : l'adresse existe, mais seulement en GET | Oui |
| `GET /prets/3/retour` | 405 : l'adresse existe, mais seulement en POST | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 302 vers `/equipements/2`, la date de retour d'origine n'est pas modifiée | Oui |
| `GET /index.php` | 404 : `/index.php` n'est pas une route déclarée | Oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `http://localhost:8000/pret.sqlite` → **200**. Le navigateur télécharge le fichier entier. Dedans on trouve les tables avec les noms et les e-mails de tous les emprunteurs.
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : **404** pour les trois, avec la page d'erreur de l'application. `/pret.sqlite` renvoie aussi 404 une fois la base remise dans `data/`.
- **Explication du risque** : quand un fichier existe dans `public/`, le serveur PHP l'envoie tel quel, sans exécuter `index.php`. Aucun contrôle n'est possible : chaque personne qui a le lien aura accès à tous les données. Les fichiers situés hors de `public/` n'ont pas d'adresse : le serveur passe la main à `index.php`, et le routeur répond 404 car aucune route ne correspond.
- **Règle d'architecture retenue** : seuls le point d'entrée et les fichiers statiques vont dans `public/`. Configuration, mots de passe, bases de données et code PHP restent en dehors de la racine web.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Parties 2 et 3, Niveau 1 et 2 comprendre la nouvelle architecture
- **Essai seul avant le prompt (durée, résultat)** : j'ai lu les consignes des parties 2.3 et 3 mais je ne comprenais pas trop le but ni ce qu'on devait mettre dans `actions.php`, `helpers.php`, `layout.php` et les gabarits
- **Prompt envoyé** : « j'ai du mal à comprendre exactement le but », puis « expliquez-moi d'abord comment je peux faire la page de liste avec les routes, le layout, les traitements pour que je comprenne bien le système »
- **Réponse retenue (résumé)** : le circuit d'une requête `index.php` → `chemin_courant()` → `repartir()` → action → `vue()` → gabarit → `layout.php`. Chaque ancienne page est coupée en deux : le haut (requêtes, `$_GET`) va dans l'action, le bas (HTML) va dans le gabarit
- **Réponse rejetée ou modifiée, avec la raison** : l'IA proposait que `classe_etat()` renvoie une classe Bootstrap, j'ai préféré garder une couleur utilisée dans `style="background-color: ..."` comme en séance 2
- **Vérification effectuée (documentation, test, relecture du code)** : j'ai migré la liste puis testé chaque page dans le navigateur avant de passer à la suivante
- **Apprentissage (une phrase, avec vos mots)** : l'action prépare les données et le gabarit ne fait que les afficher, sans accès à la base ni à `$_GET`

### Échange n° 2

- **Partie / niveau** : Partie 3, débogage de la page d'accueil et de la fiche
- **Essai seul avant le prompt (durée, résultat)** : j'ai écrit seule `action_accueil()` et son gabarit, mais la page ne s'affichait pas.
- **Prompt envoyé** : « j'ai essayé avec la page d'accueil, mais ça ne marche pas » et « pourquoi le bouton rendre ne s'affiche pas ? »
- **Réponse retenue (résumé)** : plusieurs erreurs à corriger (`e()` déclarée deux fois, mauvais nom de base dans `DB_FILE`, ancienne `vue()`, `url()` absente, `text/plain` dans `index.php`).
- **Réponse rejetée ou modifiée, avec la raison** : -
- **Vérification effectuée (documentation, test, relecture du code)** : comparaison avec les valeurs du `CHECK` dans `schema.sql`, puis rechargement des pages après chaque correction
- **Apprentissage (une phrase, avec vos mots)** : une valeur mal écrite dans une condition ne donne aucun message d'erreur, il faut toujours vérifier les valeurs exactes en base

### Échange n° 3

- **Partie / niveau** : Partie 3,Niveau 2 formulaire de prêt
- **Essai seul avant le prompt (durée, résultat)** : le formulaire s'affichait mais je ne savais pas comment gérer les erreurs sans la session comme en séance 2
- **Prompt envoyé** : « comment on fait la gestion des erreurs ? »
- **Réponse retenue (résumé)** : en cas d'erreur, `action_enregistrer()` réaffiche directement le formulaire avec `vue()` en lui passant `$valeurs` et `$erreurs`, sinon `INSERT` puis redirection.
- **Réponse rejetée ou modifiée, avec la raison** : -
- **Vérification effectuée (documentation, test, relecture du code)** : envoi du formulaire avec des erreurs, enregistrement d'un prêt, puis test du bouton « Rendre » sur `/equipements/2`
- **Apprentissage (une phrase, avec vos mots)** : on redirige seulement quand tout a réussi, en cas d'erreur on réaffiche la page


---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `PHP Fatal error: Uncaught Error: Failed opening required 'seance-03/src/../templates/accueil' in seance-03/src/helpers.php:19` | L'ancienne `vue()` n'ajoutait pas `.php` au nom du gabarit, et n'utilisait ni le tampon ni le layout | Nouvelle `vue()` : `extract`, `ob_start`, `require ... . '.php'`, `ob_get_clean`, puis `layout.php` | Relire le cahier des charges de chaque fonction avant de la réutiliser |
| `PHP Fatal error: Uncaught Error: Call to undefined function url() in seance-03/templates/layout.php:22` | Le layout appelait `url()`, qui n'était encore déclarée nulle part | Ajout de `url()` dans `helpers.php` | Vérifier que les 7 fonctions demandées dans `helpers.php` existent avant de tester |
| `PHP Fatal error: Uncaught Error: Undefined constant "DB_FILE" in seance-03/init.php:5` | `DB_FILE` a été déplacée de `db.php` vers `config.php`, mais `init.php` ne chargeait que `db.php` | Ajout de `require __DIR__ . '/src/config.php';` avant `db.php` dans `init.php` | Quand on déplace une constante, chercher tous les fichiers qui l'utilisent |
| `PHP Warning: Undefined variable $couleurs in seance-03/templates/detail.php on line 12` | Le gabarit gardait le tableau `$couleurs` de la séance 2, que plus personne ne définit | Remplacement par `classe_etat($equipement['etat'])` | Un gabarit n'utilise que les variables passées par `vue()` |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D, redirection des anciennes adresses
- **Démarche suivie** :
  1. Déclaration des anciennes adresses comme des routes dans `src/routes.php`.
  2. Ajout d'un paramètre `$code` (302 par défaut) à `rediriger()`, transmis à `header('Location: ...', true, $code)`.
  3. Deux actions dans `src/actions.php` :
     - `action_ancienne_liste()` redirige vers `/equipements`;
     - `action_ancien_detail()` lit `$_GET['id']` (dans l'ancienne adresse, l'id est après le `?`, le routeur ne le capture donc pas), le valide avec `FILTER_VALIDATE_INT`, puis redirige vers `/equipements/{id}`, ou répond 404 si l'id n'est pas un entier.
- **Résultat** (captures dans `journal/seance-03/captures/`) : redirection-anciennes-adresses.png
- **Limites constatées** : Seules `liste.php` et `detail.php` sont redirigées. `formulaire.php` (vers `/prets/nouveau`) et `index.php` (vers `/`) répondent encore 404.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> C'est un fichier unique `public/index.php` qui reçoit toutes les requêtes afin d'éviter de répéter la configuration (connexion BDD, sessions) dans chaque page.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> `public/` : C'est le seul dossier accessible depuis le navigateur pour empêcher l'accès direct aux fichiers sensibles (code PHP, configuration, ...).

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> elle contient le chemin de l'URL avec ses paramètres

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> la différence entre une erreur 404 et une erreur 405 est que 404 indique que l'adresse n'existe pas or que 405 indique que l'adresse existe mais avec la mauvaise méthode

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> `ob_start()` et `ob_get_clean()` capturent le HTML de la vue dans une variable au lieu de l'afficher immédiatement, pour pouvoir l'injecter ensuite dans le gabarit `layout.php`

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

  1. le SQL est mélangé à la logique dans actions.php 
  2. les fonctions globales compliquent la maintenance en risquant de créer des conflits de noms.

---

## 9. Bilan

- **Une notion maintenant claire** : Système de route -> actions -> page avec les layout
- **Une notion encore floue** : sécurité d'un serveur web
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `router.php` ligne 7 : preg_match($motif, $chemin, $trouve)
- **Part du travail assistée par l'IA** (estimation en %) : 50 %
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Les requêtes SQL sont mélangées à la logique, dans `actions.php`.
  2. Les données ne sont pas protégés car n'importe qui peut modifier les données
  3. Les routes s'écrivent en regex à la main (#^/equipements/([0-9]+)$#), ce qui est peu lisible.

- **Question à poser en début de séance 4** :
1.  « Où doit-on placer les requêtes SQL pour ne pas les répéter dans chaque action ? »
2. « Comment protéger les formulaires POST contre les requêtes venues d'un autre site ? »

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | X | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | X | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | X |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | X | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | X | ☐ |

---

## 10. Liste de contrôle avant rendu

- [X] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [X] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-03/` du dépôt public
- [X] Captures dans `journal/seance-03/captures/`
- [X] Sources placées dans `seance-03/`, commits poussés
- [X] Tag `seance-03` créé et poussé
