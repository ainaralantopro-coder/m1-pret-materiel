# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU002527 |
| **Nom et prénom** | RALANTOHARIVELO Aina |
| **Date** | 25/12/2026 |
| **Durée réelle** | 2 heures |
| **Dépôt public** | [github.com/ainaralantopro-coder/m1-pret-materiel](https://github.com/ainaralantopro-coder/m1-pret-materiel) |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | Seance 2 |
| **Système et version de PHP** | Windows 11 Pro et PHP 8.4.29 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☒ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☒ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

1. SQL mélangé au HTML dans chaque page → maintenant le SQL est dans src/actions.php et les gabarits ne contiennent que du HTML et des affichages (mais le SQL reste mélangé à la logique des actions).
2. Mêmes lignes répétées au début de chaque page (connexion, titre, en-tête, 404) → maintenant écrites une seule fois dans public/index.php, vue(), layout.php et erreur().
3. Adresses en .php et tous les fichiers accessibles directement → maintenant des adresses lisibles (/equipements/3) et un seul fichier exposé, public/index.php.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 30 min | 1 | Ajout des nouveaux fichiers : layout.php, actions.php, etc | | |
| 45 min | 2 | Migration et adaptation des fichiers existants : liste.php, formulaire.php, etc. | Routes non accessible | des fichiers required ne sont pas encore crees |
| 20 min | 3 | Tests du routeur| | |
| 10 min | 4 | Expériences | | |
| 15 min | 5 | Défi B | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Avant rtrim, /equipements/ ne correspond pas à /equipements, ce qui provoque une erreur 404. Après normalisation, les deux adresses fonctionnent. La racine du serveur est public/ pour protéger les fichiers internes (base de données, scripts PHP et fichiers SQL) et ne rendre accessibles que les fichiers nécessaires à l'application.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : L'opérateur ... transforme un tableau en arguments séparés : $action(...[3]) équivaut à $action(3) et $action(...[]) à $action(). Cela permet d'appeler des fonctions avec différents nombres de paramètres. 404 signifie que l'adresse n'existe pas, tandis que 405 signifie que la méthode HTTP utilisée n'est pas autorisée.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Un seul : public/index.php. 
> Chaque ancienne page répétait la connexion à la base de données, la définition du titre et de la page active, ainsi que l'inclusion de header.php et footer.php.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Le dossier public ne contient que le point d'entrée et les fichiers statiques ; la configuration, les mots de passe, les bases de données et le code source restent en dehors, et ne sont lus que par PHP

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, page d'accueil | Oui |
| `GET /equipements/` | 200, liste des équipements | Oui |
| `GET /equipements/3?q=x` | 200, fiche de RP-003 | Oui |
| `GET /equipements/999` | 404, « Équipement introuvable. » | Oui |
| `GET /equipements/abc` | 404, « Page introuvable. »| Oui |
| `POST /equipements` | 405 | Oui |
| `GET /prets/3/retour` | Non trouvee | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | Non trouvee  | Oui |
| `GET /index.php` | Non trouvee | Oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : Le navigateur télécharge le fichier entier
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : Erreur 404 car ces fichiers ne sont pas dans /public
- **Explication du risque** : le serveur envoie tel quel tout fichier qui se trouve sous sa racine
- **Règle d'architecture retenue** : seul le dossier public est exposé ; il ne contient que index.php et les fichiers statiques. Configuration, secrets, bases de données et code source restent hors de ce dossier.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : session_start() dans public/index.php. Après un prêt réussi, l'action appelle flash('...'), qui stocke le message dans $_SESSION['flash'], puis redirige. vue() appelle lire_flash(), qui récupère le message et le supprime de la session, puis le transmet à layout.php pour l'afficher dans une alerte verte.
- **Résultat** (captures dans `journal/seance-03/captures/`) : flash.png
- **Limites constatées** : un seul message à la fois (un deuxième `flash()` remplace le premier)

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> C'est le fichier public/index.php qui reçoit toutes les requêtes. Il évite la répétition du code de connexion, des en-têtes et de la gestion des pages dans chaque fichier.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Pour protéger les fichiers internes comme la base de données, les scripts PHP et les fichiers SQL contre les accès directs depuis le navigateur.

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> Il contient l'URL demandée

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 signifie que la page demandée n'existe pas. 405 signifie que la page existe, mais n'accepte pas la méthode HTTP utilisée.

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> ob_start() démarre la mise en mémoire tampon du contenu HTML. ob_get_clean() récupère ce contenu et vide le tampon pour pouvoir l'intégrer dans le gabarit.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> - Les fonctions globales peuvent provoquer des conflits de noms et rendre le code difficile à organiser.
> - Le SQL reste mélangé à la logique des actions, ce qui complique la maintenance et les modifications.

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Toutes les actions et fonctions d'aide sont des fonctions globales : aucun regroupement, risque de conflit de noms.
  2. Les requêtes SQL sont écrites au milieu de la logique des actions (`actions.php`) : pas de couche dédiée à l'accès aux données.
  3. La validation du prêt est une fonction isolée qui manipule des tableaux: pas d'objet qui porterait ses propres règles.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☒ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☒ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☒ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☒ |

---

## 10. Liste de contrôle avant rendu

- [X] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [X] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-03/` du dépôt public
- [X] Captures dans `journal/seance-03/captures/`
- [X] Sources placées dans `seance-03/`, commits poussés
- [X] Tag `seance-03` créé et poussé
