# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** |ETU003134 |
| **Nom et prénom** | RAHARIMANANA Manda Niavo|
| **Date** | 22/12/2026 et 30/12/2026 |
| **Durée réelle** |3h20|
| **Dépôt public** |https://github.com/Daftboys1/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** |30/12/2026 13:43|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☒ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 22/12, 18:15 | 1 | Trous de `liste.html` remplis, 3 équipements ajoutés | Je ne comprenais pas où ajouter les lignes ni quoi mettre dans les trous | Copié le bloc `<tr>` et utilisé la liste des balises avec leur sens |
| 22/12, 18:45 | 2 | `formulaire.html` complété, équipements ajoutés dans la liste | Trouver les 4 attributs manquants | [ton test] |
| 30/12, 11:30 | 3 | Bootstrap ajouté : menu, tableau, pastilles, formulaire | `<div>` fermé trop tôt et bouton vide | Relu les balises et corrigé |
| 30/12, 12:00 | 4 | [nombre] captures à 360, 768 et 1280 px | Comprendre les 2 nombres de la taille d'écran | Le premier est la largeur, seule utile ici |
| 30/12, 12:25 | 5 | `detail.html` construit avec une carte Bootstrap | Passer du dessin au code | `<main>`  [ton test] |
### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse :dit au téléphone d'utiliser la vraie largeur de son écran thead contient les titres des colonnes, tbody les données

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse :name est le nom de la donnée envoyée avec le formulaire,id identifie un champ de façon unique PHP utilisera name
**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse :Le menu se replie en dessous de 992 px : les liens disparaissent et le bouton ☰ apparaît. C'est la classe navbar-expand-lg qui règle ça, parce que lg correspond à 992 px.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :partie 4, niveau 2
- **Essai seul avant le prompt** (durée, résultat) :environ 5 min. J'avais ouvert le mode mobile (F12), mais je ne comprenais pas les deux nombres affichés.
- **Prompt envoyé** :  Ceci veut-il dire 360 fois 1494 ?
- **Réponse retenue** (résumé) :le premier nombre est la largeur, le second la hauteur. Pour le TP, seule la largeur compte.
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :largeur réglée à 360 px dans les outils de développement.
- **Apprentissage** (une phrase, avec vos mots) :pour tester le responsive, on change la largeur

### Échange n° 2

- **Partie / niveau** :partie 3, niveau 2
- **Essai seul avant le prompt** : (environ 4 min) j'ai fait le test moi-même ensuite : script retiré, puis clic sur ☰ à 360 px.
- **Prompt envoyé** :pourquoi le bouton ☰ a-t-il besoin du script Bootstrap ?
- **Réponse retenue** :le CSS gère l'apparence, le JavaScript gère le clic. `data-bs-target="#menu"` indique le bloc à ouvrir.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : script retiré puis remis, à 360 px. Sans le script
- **Apprentissage** :le CSS donne l'apparence du menu, mais c'est le JavaScript qui le fait s'ouvrir quand on clique.


### Échange n° 3

- **Partie / niveau** :partie 4, niveau 2
- **Essai seul avant le prompt** : environ 10 min dans `liste.html` ouverte dans le navigateur, F12, mode mobile, largeur 360 px, clic droit sur ☰ puis « Inspecter » pour lire les attributs du bouton.
- **Prompt envoyé** :comment un lecteur d'écran comprend-il le bouton ☰ ?
- **Réponse retenue** :`aria-label` donne un nom au bouton, `aria-expanded` indique si le menu est ouvert.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :à 360 px, menu fermé : `aria-expanded="false"`. Après un clic sur ☰, le menu s'ouvre et l'attribut passe à `aria-expanded="true"`. Après un deuxième clic, il revient à `false`. Dans l'onglet « Accessibilité », le nom du bouton est « Ouvrir le menu ». À 992 px, le bouton ☰ disparaît et les liens s'affichent.
- **Apprentissage** :un bouton sans texte doit avoir un nom pour les lecteurs d'écran.

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)
non réalisé
- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> `<header>` : l'en-tête de la page  (logo, titre, introduction).
> - `<nav>` : un bloc de liens de navigation.
> - `<main>` : le contenu principal de la page (un seul visible par page).
> - `<footer>` : le pied de page  (contact, mentions légales, copyright).

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> La valeur de `for` doit être identique à l'`id` du champ. Les lecteurs d'écran annoncent alors le bon intitulé quand le champ reçoit le focus. De plus, un clic sur le label active le champ, ce qui agrandit la zone cliquable, surtout pour les cases à cocher et sur mobile.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> `md` veut dire « à partir de 768 px ».
> - À 500 px : l'écran est plus petit que 768 px, donc `col-md-6` ne marche pas encore. La colonne prend toute la largeur et les blocs se mettent l'un sous l'autre.
> - À 900 px : l'écran est plus grand que 768 px, donc `col-md-6` marche. La colonne prend 6 parts sur 12, c'est-à-dire la moitié de la ligne. On peut donc mettre deux blocs côte à côte.

**4. Différence entre `container` et `container-fluid`**

> `container` est centré, avec une largeur maximale qui change à chaque point de rupture (par exemple 720 px à partir de 768 px). `container-fluid` occupe 100 % de la largeur disponible à toutes les tailles d'écran.


**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> À spécificité égale, la dernière règle chargée l'emporte : il faut donc placer `style.css` après Bootstrap dans le `<head>`. En revanche, un sélecteur plus spécifique gagne quel que soit l'ordre, et une déclaration `!important` passe avant les déclarations normales. C'est le cas de nombreuses classes utilitaires de Bootstrap, comme `mt-3` ou `text-center`.

**6. Intérêt et coût d'un framework CSS**

> Intérêt : développement plus rapide, grille responsive et composants prêts à l'emploi, rendu cohérent entre navigateurs.
> - Coût : fichiers plus lourds dont une partie reste inutilisée, HTML chargé en classes, apprentissage nécessaire, apparence standard si on ne personnalise pas, dépendance à un outil externe.

---

## 7. Bilan

- **Une notion maintenant claire** :la structure d'un tableau HTML (`<tr>` pour une ligne, `<td>` pour une case) et l'importance de bien fermer les balises.
- **Une notion encore floue** :les classes Bootstrap, je ne sais pas encore les choisir seule.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :`liste.html`, ligne [n°15], le bouton `navbar-toggler` avec tous ses attributs.
- **Part du travail assistée par l'IA** (estimation en %) :environ 45 %
- **Question à poser en début de séance 2** :comment PHP récupère-t-il les données de mon formulaire grâce à `name` ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x ] Pages validées sans erreur
- [ x] Numéro ETU renseigné en tête de journal
- [x ] Journal placé dans `journal/seance-01/` du dépôt public
- [x ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ x] Sources placées dans `seance-01/`, commits poussés
- [ x] Tag `seance-01` créé et poussé
