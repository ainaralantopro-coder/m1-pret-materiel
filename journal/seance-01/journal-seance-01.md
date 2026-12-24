# Journal de la séance 1 : HTML, CSS et Bootstrap

|                                |                                                                                                                     |
| ------------------------------ | ------------------------------------------------------------------------------------------------------------------- |
| **Numéro ETU**          | ETU002527                                                                                                           |
| **Nom et prénom**       | RALANTOHARIVELO Aina                                                                                                |
| **Date**                 | 24/12/2026                                                                                                          |
| **Durée réelle**       | 1 heure 30 minutes                                                                                                  |
| **Dépôt public**       | [github.com/ainaralantopro-coder/m1-pret-materiel.git](https://github.com/ainaralantopro-coder/m1-pret-materiel.git) |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md`                                                                          |
| **Dernier commit**       | Séance 1                                                                                                           |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                          | 1  | 2  | 3   | 4  |
| ------------------------------------ | -- | -- | --- | -- |
| Structure d'une page HTML            | ☐ | ☐ | ☐  | ☒ |
| Formulaire HTML                      | ☐ | ☐ | ☐  | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒  | ☐ |
| Grille Bootstrap                     | ☐ | ☐ | ☒  | ☐ |
| Tests responsive                     | ☐ | ☐ | ☒  | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure  | Partie | Actions réalisées                        | Difficulté rencontrée                      | Solution trouvée                        |
| ------ | ------ | ------------------------------------------ | -------------------------------------------- | ---------------------------------------- |
| 10 min | 1      | Creation page liste.html                   |                                              |                                          |
| 10 min | 2      | Creation page de formulaire                |                                              |                                          |
| 25 min | 3      | Ajout de Bootstrap                         |                                              |                                          |
| 10 min | 4      | Tests des pages differentes tailles ecrans | Le tableau dépassait de l'écran sur mobile | J'ai utilisé la classe table-responsive |
| 20 min | 5      | Creation page detail.html                  |                                              |                                          |
| 15 min | 6      | Ajout css/style.css pour la charte ITU     |                                              |                                          |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport permet à la page de bien s'afficher sur tous les écrans

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : id permet d'identifier un élément HTML, alors que name permet de donner un nom à un champ de formulaire. PHP utilise principalement name pour récupérer les valeurs saisies par l'utilisateur

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : Avec la classe navbar-expand-lg, la navigation se replie lorsque la largeur de l'écran est inférieure à 992 pixels. C'est cette classe qui définit le seuil

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** :
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :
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

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| -------------------- | -------------- | ---------- | ----------------- |
|                      |                |            |                   |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : Ajout du fichier css/style.css pour opter la charte ITu
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère                                    | Bootstrap | Tailwind |
| ------------------------------------------- | --------- | -------- |
| Nombre de classes sur la page liste         |           |          |
| Lisibilité du HTML                         |           |          |
| Rapidité pour obtenir un premier résultat |           |          |
| Liberté de personnalisation                |           |          |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

- header : représente l'en-tête de la page
- nav : contient les liens de navigation
- main : contient le contenu principal
- footer : représente le pied de page

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Cela permet de relier le texte au champ correspondant. Quand on clique sur le label, le curseur se place directement dans le champ. Cela facilite aussi l'utilisation du formulaire

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> A 500 px, la colonne prend toute la largeur disponible (100 %). À 900 px, elle prend la moitié de la largeur (50 %)

**4. Différence entre `container` et `container-fluid`**

> container affiche le contenu dans une largeur maximale adaptée à l'écran, tandis que container-fluid utilise toute la largeur disponible

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> Si les deux fichiers définissent la même propriété avec la même priorité, c'est généralement style.css qui l'emporte, car il est chargé après Bootstrap

**6. Intérêt et coût d'un framework CSS**

> Un framework CSS comme Bootstrap permet de créer rapidement des pages avec un design cohérent et responsive. Son inconvénient est qu'il ajoute du poids au projet et qu'il faut apprendre ses classes

---

## 7. Bilan

- **Une notion maintenant claire** : Utilisation des classes Bootstrap pour rendre une page responsive
- **Une notion encore floue** : La personnalisation des variables CSS de Bootstrap
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : 
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence                          | 1  | 2  | 3  | 4   |
| ------------------------------------ | -- | -- | -- | --- |
| Structure d'une page HTML            | ☐ | ☐ | ☐ | ☒  |
| Formulaire HTML                      | ☐ | ☐ | ☐ | ☒  |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐  |
| Grille Bootstrap                     | ☐ | ☐ | ☒ | ☐  |
| Tests responsive                     | ☐ | ☐ | ☐ | ☒  |

---

## 8. Liste de contrôle avant rendu

- [X] Pages validées sans erreur
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-01/` du dépôt public
- [X] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [X] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
