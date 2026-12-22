# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003234 |
| **Nom et prénom** | VONIARINTSOA Mirana Anjara |
| **Date** | 22/12/2026 |
| **Durée réelle** | 3 Heures 30 minutes |
| **Dépôt public** | https://github.com/mirana-voniarintsoa/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | 20beed0 |
| **Système et version de PHP** | Windows avec WSL avec PHP 8.5.4 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | X |
| Connexion et requêtes avec PDO | ☐ | ☐ | X | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | X |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | X |
| Échappement et failles XSS | ☐ | ☐ | X | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 16:15 | 1 | Initilisation de la base de données | - | - |
| 19:00 | 2 | Page de liste | mise en place des pastilles de couleur selon l'état | création d'une liste des couleurs selon les états et récupèrer le couleur selon l'état |
| 19:20 | 3 | insertion d'un nouveau prêt selon les cahiers de charges| l'insertion ne marchait pas : fonction `insererPret` non incluse, `db.php` inclus deux fois, mauvais noms de colonnes | `require_once`, colonnes `equipement_id` et `date_retour_prevue`, conversion de la référence en id |
| 20:20 | 4 | Page détail : infos de l'équipement, historique des prêts, erreur 404, bouton « Emprunter », redirection vers le détail après un prêt | la présélection de l'équipement dans le formulaire ne marchait pas | ajout de `selected` sur la bonne option et `value=""` sur l'option par défaut |
| 20:40 | 5 | Factorisation de l'en-tête et du pied de page dans `inc/header.php` et `inc/footer.php` | le titre et le lien actif changent selon la page | variables `$titre` et `$page_active` définies avant le `require` |
| 21:00 | 6 | Recherche dans la liste, test d'injection SQL et de faille XSS, puis corrections | comprendre pourquoi la requête préparée n'empêche pas la faille XSS | requête préparée pour la base, `htmlspecialchars` pour l'affichage |
| 21:40 | 7 | Défi D : tableau de bord sur `index.php` avec le nombre d'équipements par état | l'état « Disponible » n'apparaît pas quand il vaut 0 | normal avec `GROUP BY` : seuls les états présents dans la table sont comptés |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : La différence de comportement entre le lancement de `init.php` la première et la deuxième fois est que la première il crée la base et la deuxième il supprime tout avant de recréer , et `PDO::ERRMODE_EXCEPTION` est activer les exceptions au cas où il y a des erreurs dans les requêtes, `.sqlite` n'est pas versionné car à chaque fois qu'on lance `init.php` il le recrée à nouveau

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : il n'y a aucune différence entre `<?= ... ?>` et `<?php echo ... ?>` car ils sont faits pour afficher les données de php sur html mais juste que les deux syntaxes sont différents, et si on met `(int)` devant `$eq['id']` c'est pour obliger le cast de l'`id` en entier pour s'assurer que le lien contient un nombre.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : après un enregistrement, `traitement.php` redirige vers la page de détail, que le navigateur charge en GET. Si on actualise avec F5, seule cette page GET est rechargée et aucun nouveau prêt n'est créé. Sans redirection, la dernière requête serait le POST d'insertion du prêt : F5 proposerait de renvoyer le formulaire, ce qui créerait un prêt en double.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : Avant la factorisation, environ 32 lignes étaient identiques dans chaque page pour l'en-tête et le pied de page, répétées dans 3 pages. Si le fichier est introuvable, `include` affiche un avertissement et le script continue, alors que `require` provoque une erreur fatale qui arrête le script. Ce qui est fragile, c'est que `header.php` utilise $titre et $page_active sans que cela soit visible. Si une page oublie de les définir, on obtient une erreur « Undefined variable »

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non, une requête préparée ne suffit pas. Elle protège la base de données contre l'injection SQL, mais elle enregistre le texte tel quel. L'échappement HTML avec `htmlspecialchars` protège l'affichage dans la page contre la faille XSS. Les deux ne sont pas interchangeables, car chacun protège un endroit différent : la requête préparée pour les données qui entrent dans la base, l'échappement pour les données qui sortent vers le HTML.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Le navigateur empêche l'envoi et indique les champs obligtoires | Oui |
| E-mail invalide | Le navigateur refuse aussi si le format de l'adresse est incorrect | Oui |
| Retour antérieur à la sortie | Le traitement refuse avec message d'erreur | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Prêt enregistré et le statut passe à 'Prêté' et puis la page est redirigé vers la page de détails | Oui |
| Actualisation (F5) après enregistrement | La page de détails se réactualise sans enregistrer un deuxième prêt | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Le traitement détecte si l'équipement est déjà prêté et renvoie une erreur | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** : `$sql = "SELECT * FROM equipements WHERE designation = '" . $q . "' ORDER BY reference";`
- **Recherche normale** : `Vidéoprojecteur` → une seule ligne affichée, l'équipement VP-001.
- **Recherche `' OR '1'='1`** : la requête devient `SELECT * FROM equipements WHERE designation = '' OR '1'='1' ORDER BY reference`. Tous les équipements s'affichent. La suite (`OR '1'='1`) est lue comme une condition à part et comme `'1'='1'` est toujours vrai, le `WHERE` laisse passer toutes les lignes.
- **Correction appliquée** : `$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation = ? ORDER BY reference'); $stmt->execute([$q]);`
- **Résultat après correction** : « Aucun équipement. » La valeur est envoyée séparément de la requête, comme une simple chaîne. SQLite cherche une désignation qui vaut littéralement `' OR '1'='1`, et il n'y en a aucune.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>`
- **Valeur enregistrée** : `<script>alert('XSS')</script>` comme nom d'emprunteur.
- **Comportement observé dans la page** : une boîte d'alerte « XSS » s'ouvre à chaque ouverture de la page de l'équipement, et le nom n'apparaît pas dans l'historique.
- **Explication** : la requête préparée a enregistré le texte tel quel dans la base. À l'affichage, PHP l'écrit sans transformation dans le HTML, donc le navigateur voit une balise `<script>` et l'exécute. C'est une faille XSS stockée : le script est conservé en base et s'exécute pour chaque visiteur.
- **Correction appliquée et résultat** : `<?= htmlspecialchars($pret['emprunteur']) ?>`. Après rechargement, le texte `<script>alert('XSS')</script>` s'affiche comme du texte, sans alerte. Dans le code source, on voit `&lt;script&gt;` : les caractères `<` et `>` ont été convertis en entités HTML.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1 : questions de la partie 1

- **Partie / niveau** : partie 1, niveau 1
- **Essai seul avant le prompt** (durée, résultat) : 5 minutes. J'avais écrit une première réponse : « aucune différence » entre les deux lancements, et `ERRMODE_EXCEPTION` « pour vérifier les exceptions ».
- **Prompt envoyé** : « Pouvez-vous vérifier ma réponse par rapport à la question : "..." ,et voici ma réponse aux trois questions : "...", puis le contenu de `schema.sql` et `init.php`.
- **Réponse retenue** : `ERRMODE_EXCEPTION` déclenche une exception quand une requête échoue, il ne la vérifie pas.
- **Réponse rejetée ou modifiée**, avec la raison : aucun
- **Vérification effectuée** : relecture de `schema.sql` et `init.php`. [Test : `php init.php` lancé deux fois, résultat]
- **Apprentissage** : le `ERRMODE_EXCEPTION` ne vérifie pas l'exception mais la déclenche lorsque la requête échoue.

### Échange n° 2 : insertion d'un prêt

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** : 30 minutes environ, j'avais écrit `traitement.php` et `insererPret()`, mais l'insertion ne fonctionnait pas.
- **Prompt envoyé** : « Pourquoi l'insertion ne marche pas ? »
- **Réponse retenue** : il y avait trois causes. La fonction `insererPret` n'était pas incluse, `db.php` était inclus deux fois (`Cannot redeclare connecter()`), et les colonnes de la requête ne correspondaient pas au schéma (`equipement_id`, `date_retour_prevue`). Il fallait aussi convertir la référence en id.
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : j'ai fait les corrections moi-même (`require_once`, noms des colonnes, recherche de l'id), puis enregistré un prêt.
- **Apprentissage** : toujours comparer la requête avec le schéma réel. `require_once` évite les doubles inclusions.

### Échange n° 3 : page détail

- **Partie / niveau** : partie 4, niveau 2
- **Essai seul avant le prompt** : 20 minutes environ, la page `detail.php` existait en HTML statique et je l'ai dynamisé et puis j'ai demandé à l'IA de vérifier.
- **Prompt envoyé** : « Pouvez-vous vérifier s'il y a des problèmes dans ce page et surtout aussi au niveau du préselection qui ne marche pas ? », avec le cahier des charges.
- **Réponse retenue** : l'IA a proposé d'ajouter `selected` sur la bonne option et `value=""` sur l'option par défaut
- **Réponse rejetée ou modifiée** : aucune
- **Vérification effectuée** : [test de `detail.php?id=1`, `?id=99` et `?id=abc`, code 404 dans l'onglet Réseau]
- **Apprentissage** : `filter_var` rejette les identifiants invalides. L'attribut `value` ne fonctionne pas sur un `<select>` : il faut `selected` sur l'option.

### Échange n° 4 : failles de sécurité

- **Partie / niveau** : partie 6, niveau 2
- **Essai seul avant le prompt** : Pendant environ 15 minutes j'ai essayé de comprendre ce que l'on veut vraiment prouvé et ce qu'il y a à faire puis j'ai demandé confirmation auprès d'une IA
- **Prompt envoyé** : « Expliquez-moi ce que l'on essaye de faire ici puis donnez-moi les corrections à ajouter »
- **Réponse retenue** : explication de l'injection `' OR '1'='1` et de la XSS stockée. Le code vulnérable m'a été donné à tester, puis la correction a été appliquée (requête préparée, `htmlspecialchars` dans `liste.php`).
- **Réponse rejetée ou modifiée** : j'ai refusé que l'IA modifie directement le code pour la version vulnérable, et j'ai préféré une explication avec les extraits de code.
- **Vérification effectuée** : [recherche `' OR '1'='1` avant et après la correction, test du nom `<script>`]
- **Apprentissage** : la requête préparée protège la base, l'échappement protège l'affichage. Les deux ne sont pas interchangeables.

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `PHP Fatal error: Uncaught Error: Call to undefined function insererPret() in seance-02/inc/pret/traitement.php:36` | `traitement.php` n'incluait que `inc/equipement/fonction.php`, pas `inc/pret/fonction.php` | Ajout de `require_once __DIR__ . '/fonction.php';` dans `traitement.php` | Vérifier que chaque fonction utilisée vient d'un fichier inclus |
| `PHP Fatal error: Cannot redeclare function connecter() (previously declared in seance-02/inc/db.php:4) in seance-02/inc/db.php on line 4` | Les deux fichiers `fonction.php` faisaient `include` de `db.php` : il était chargé deux fois | Remplacement de `include` par `require_once` dans les deux fichiers | Utiliser `require_once` pour les fichiers qui déclarent des fonctions ou des constantes |
| `PHP Fatal error: Uncaught PDOException: SQLSTATE[HY000]: General error: 1 table prets has no column named equipement in seance-02/inc/pret/fonction.php:6` | La requête `INSERT` utilisait `equipement` et `date_retour` au lieu de `equipement_id` et `date_retour_prevue` | Correction des noms de colonnes et recherche de l'id de l'équipement à partir de sa référence | Relire `schema.sql` avant d'écrire une requête |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D
- **Démarche suivie** : ajout de la fonction `getNombreParEtat()` dans `inc/equipement/fonction.php`, qui fait une seule requête de regroupement : `SELECT etat, COUNT(*) AS nb FROM equipements GROUP BY etat ORDER BY etat`. `index.php` appelle cette fonction et affiche le résultat dans un tableau avec un `foreach`. L'état est affiché avec `htmlspecialchars` et le nombre avec `(int)`.
- **Résultat** (captures dans `journal/seance-02/captures/`) : tableau-de-bord.png
- **Limites constatées** : `GROUP BY` ne renvoie que les états présents dans la table. Un état à 0 n'apparaît donc pas dans le tableau.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> La différence entre `GET` et `POST` est que `GET` envoie les données dans l'URL (visibles) et sert à lire ou récupérer des données, comme dans `detail.php?id=3`. `POST` envoie les données de manière cachée dans le corps de la requête et sert à créer ou modifier des données, comme lors de l'envoi du formulaire `formulaire.php` vers `traitement.php` pour enregistrer un prêt.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Une requête préparée sépare le code SQL des données envoyées par l'utilisateur. Cela empêche les **injections SQL** (un utilisateur ne peut pas casser ou détourner la requête) et évite les erreurs liées aux caractères spéciaux comme les apostrophes.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> `htmlspecialchars` transforme les caractères spéciaux HTML (`<`, `>`, `"`, etc.) en texte simple pour que le navigateur ne les exécute pas. Cela évite les failles **XSS** (injection de code HTML ou JavaScript malveillant dans la page).

**4. Pourquoi rediriger après un POST réussi ?**

> Pour éviter qu'un rafraîchissement de la page (F5) ne renvoie le formulaire une deuxième fois et ne crée des doublons.

**5. Différence entre `include` et `require`**

> Si le fichier à inclure est introuvable, `include` affiche un simple avertissement et le script continue, alors que `require` provoque une erreur fatale et arrête immédiatement le script.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

>Tout est mélangé dans le même fichier (requêtes SQL, logique PHP et affichage HTML), ce qui rend le code difficile à lire et à maintenir.

---
## 9. Bilan

- **Une notion maintenant claire** : différence entre `include` et `require`, 
- **Une notion encore floue** : notion de faille XSS et d'injection SQL
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : 
- **Part du travail assistée par l'IA** (estimation en %) : 50 %
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Le tableau `$couleurs` (couleur de la pastille selon l'état) est copié à l'identique dans `liste.php` et `detail.php`.
  2. `liste.php` fait ses requêtes SQL directement dans la page, alors que la fonction `getListeEquipements()` existe déjà dans `inc/equipement/fonction.php`.
  3. Chaque fonction de `fonction.php` appelle `connecter()` : une nouvelle connexion à la base est ouverte à chaque appel (deux connexions rien que pour afficher `detail.php`).
- **Question à poser en début de séance 3** : comment organiser le code pour ne plus mélanger les requêtes SQL et le HTML dans la même page ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | X |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | X |
| Requêtes préparées | ☐ | ☐ | X | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | X |
| Échappement et failles XSS | ☐ | ☐ | X | ☐ |

---

## 10. Liste de contrôle avant rendu

- [X] `php init.php` recrée la base sans erreur
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-02/` du dépôt public
- [X] Captures dans `journal/seance-02/captures/`
- [X] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [X] Tag `seance-02` créé et poussé
