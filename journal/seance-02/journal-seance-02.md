# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU002527  |
| **Nom et prénom** | RALANTOHARIVELO Aina |
| **Date** | 25/12/2026 |
| **Durée réelle** | 2 heures et 15 minutes |
| **Dépôt public** | https://github.com/ainaralantopro-coder/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | Seance 1 |
| **Système et version de PHP** | Windows 11 Pro et PHP 8.4.29 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☒ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☒ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 5 min| 1 | Copie de seance-01 en seance-02 et rennomage en php | | |
| 20 min| 2 | liste.php alimentée par la base | | |
| 30 min| 3 | formulaire.php : affichage en GET, traitement en POST, validation, transaction, redirection | | |
| 15 min| 4 | detail.php | | |
| 15 min| 5 | inc/header.php et inc/footer.php, variables $titre et $page_active| | |
| 30 min| 6 | Experiences de failles et corrections| | |
| 20 min| 7 | Defi B | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : La première exécution de php init.php crée le fichier SQLite et initialise les tables. La deuxième supprime et recrée les tables ; PDO::ERRMODE_EXCEPTION permet de détecter les erreurs SQL en déclenchant des exceptions ; Le fichier .sqlite n'est pas versionné car il contient des données générées et non du code source. Il peut être recréé à partir de schema.sql et peut contenir des informations personnelles.


**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : <?= ... ?> est une écriture courte de <?php echo ... ?>; (int) convertit la valeur en entier

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : F5 recharge donc simplement la fiche : aucun prêt n'est recréé. Sans redirection, la page affichée serait la réponse au POST. F5 proposerait de renvoyer le formulaire, et la confirmation renverrait les mêmes données.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : Une trentaine de ligne (header et footer) ; Si le fichier est introuvable, `include` affiche un avertissement et le script continue, alors que `require` provoque une erreur fatale et arrête le script ; 

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non. La requête préparée protège la base de données. Les deux protections ne sont pas interchangeables, elles agissent à deux moments différents.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Alerte avec 5 messages : nom obligatoire, e-mail invalide, date de sortie obligatoire, date de retour obligatoire, choisir un équipement | Oui |
| E-mail invalide | « L'adresse e-mail n'est pas valide. », les autres valeurs saisies sont conservées | Oui |
| Retour antérieur à la sortie | « La date de retour prévue ne peut pas être antérieure à la date de sortie. », saisie conservée | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Redirection vers la fiche de l'équipement, le prêt apparaît dans l'historique, l'état passe à « Prêté » dans la liste | Oui |
| Actualisation (F5) après enregistrement | La fiche est rechargée en GET, aucun doublon de prêt | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | `equipement_id=2` (PC-014, prêté) envoyé : « L'équipement choisi n'est pas disponible. », rien n'est enregistré | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : $equipements = $pdo->query("SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference")->fetchAll();
- **Recherche normale** (valeur saisie et résultat) :
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`. Les 4 équipements s'affichent. L'apostrophe saisie ferme la chaîne SQL avant la fin : le reste de la saisie n'est plus une valeur mais du code SQL. La condition devient `LIKE '%'`, qui accepte toutes les désignations. Avec `zzz' OR 1=1 --`, la requête devient `... LIKE '%zzz' OR 1=1 --%' ORDER BY reference` : `OR 1=1` est toujours vrai et `--` transforme la fin en commentaire, `ORDER BY` compris (les lignes ne sont plus triées). L'utilisateur peut donc réécrire la requête.
- **Correction appliquée** (copiez la ligne de code) :
  `$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference');`
  `$stmt->execute(['q' => '%' . $q . '%']);`
- **Résultat après correction** : la même recherche `' OR '1'='1` affiche « Aucun équipement » : le texte est cherché tel quel dans les désignations, il ne change plus la requête

### Expérience B : faille XSS

- **Ligne de code sans échappement** : <strong><?= $pret['emprunteur'] ?></strong>
- **Valeur enregistrée** : `<script>alert('XSS')</script>` comme nom de l'emprunteur, pour l'équipement RP-003.
- **Comportement observé dans la page** : le HTML de la fiche contient `<strong><script>alert('XSS')</script></strong>` ; à l'ouverture de la page, le navigateur affiche une boîte d'alerte « XSS »
- **Explication** : le nom est stocké tel quel dans la base (la requête préparée l'a accepté comme un simple texte), puis inséré dans la page sans transformation
- **Correction appliquée et résultat** : <strong><?= e($pret['emprunteur']) ?></strong>. Le HTML devient &lt;script&gt;alert(&#039;XSS&#039;)&lt;/script&gt; : le nom s'affiche comme du texte, aucune alerte

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Personnalisation CSS menu
- **Essai seul avant le prompt** (durée, résultat) : 10 minutes ; tentative de modifier les couleurs, mais le résultat était trop marqué
- **Prompt envoyé** : Propose un style CSS plus léger et harmonieux pour ma navbar en utilisant les couleurs de l'etat success
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison : Le premier style vert était trop voyant. Il a été remplacé par une teinte plus douce
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : Visualisation dans le navigateur
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : Ajout du recherche
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET sert à récupérer des données, par exemple rechercher un équipement avec liste.php?q=ordinateur. POST sert à envoyer des données, par exemple enregistrer un nouveau prêt.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Une requête préparée sépare les données de la commande SQL et protège contre les injections SQL.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> Elle protège notamment contre les attaques XSS

**4. Pourquoi rediriger après un POST réussi ?**

> Pour éviter que le formulaire soit soumis une deuxième fois lors du rechargement de la page

**5. Différence entre `include` et `require`**

> require arrête le script si le fichier est introuvable, tandis que include génère un avertissement et continue

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> - Le code peut devenir difficile à maintenir lorsque les pages deviennent longues. - La logique métier, les requêtes SQL et l'affichage sont mélangés, ce qui complique les modifications et les tests

---

## 9. Bilan

- **Une notion maintenant claire** : COmprendre davantage les failles
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Le SQL est écrit au milieu des pages, mélangé au HTML
  2. Chaque page répète les mêmes lignes au début
  3. Les adresses sont des noms de fichiers
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☒ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☒ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☒ |

---

## 10. Liste de contrôle avant rendu

- [X] `php init.php` recrée la base sans erreur
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-02/` du dépôt public
- [X] Captures dans `journal/seance-02/captures/`
- [X] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [] Tag `seance-02` créé et poussé
