# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | Mahke06 |
| ETU 1 (numéro étudiant du membre 1) | ETU004013 |
| Membre 2 (nom, prénom) | sae-x3d |
| ETU 2 (numéro étudiant du membre 2) | ETU003894 |
| Contexte choisi (gargote, papeterie, autre) | Vente de produit numerique (jeux) |
| Nom du projet | Game Store |
| Adresse du dépôt Git | https://github.com/Mahke06/App-gestion |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 1 validé

- [x] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [x] Les rôles et la protection des routes fonctionnent
- [x] Les clients : liste, détail, création, modification et suppression avec confirmation
- [x] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [x] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** Quelques controles et messages restent a verifier sur les cas limites.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories | Terminé | 08/12/2026 |
| 2 | Commandes et lignes de commande | Terminé | 09/12/2026 |
| 3 | Tri, recherche et filtres | Terminé | 08/12/2026 |
| 4 | Formulaires complets | Terminé | 09/12/2026 |
| 5 | Suppression logique et suppression définitive | Terminé | 11/12/2026 |
| 6 | Tableau de bord | Terminé | 10/12/2026 |
| 7 | Profil et paramètres | Terminé | 09/12/2026 |
| 8 | Navigation et retours à l'utilisateur | Terminé | 11/12/2026 |
| 9 | Design finalisé | Terminé | 09/12/2026 |
| 10 | Jalon final et démonstration | En cours | A faire |

---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Category` et `Product` ajoutées au schéma | [x] | 08/12/2026 | ETU 1 |
| Liste des produits avec leur catégorie | [x] | 08/12/2026 | ETU 2 |
| Détail d'un produit | [x] | 08/12/2026 | ETU 2 |
| Création et modification d'un produit (prix, stock, catégorie) | [x] | 09/12/2026 | les deux |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [x] | 09/12/2026 | ETU 1 |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

On a relie les produits aux categories et aux plateformes avec des cles etrangeres. Le prix doit etre positif. Le stock est controle pour eviter les valeurs incoherentes.

---

## Étape 2 : Commandes et lignes de commande

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Order` et `OrderLine` ajoutées au schéma | [x] | 08/12/2026 | ETU 1 |
| Création d'une commande avec plusieurs lignes | [x] | 08/12/2026 | ETU 2 |
| Prix unitaire copié dans la ligne (`unit_price`) | [x] | 08/12/2026 | ETU 2 |
| Total de la commande recalculé à chaque modification des lignes | [x] | 09/12/2026 | ETU 2 |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [x] | 11/12/2026 | ETU 2 |
| Liste et détail d'une commande avec le client et les lignes | [x] | 09/12/2026 | ETU 1 |
| Un utilisateur ne modifie que ses propres commandes | [x] | 11/12/2026 | ETU 2 |
| Annulation d'une commande par le gestionnaire | [x] | 09/12/2026 | ETU 1 |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

-   On effectue les calculs ligne par ligne, on prend le prix unitaire multiplie par la quantite pour obtenir le subtotal
-   chaque subtotal est alors additionne au total initial =0 pour avoir le total final
-   le prix unitaire est copie pour garder le prix unitaire du produit a l achat et empecher que le total des anciennes commandes soient fausses grace au prix stocke dans `orderline`
  
**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

On modifie l'id directement sur /orders/id/edit -> Modification impossible si cette id n'appartient pas a l'user connecte et si le statut n'est pas `en attente`.

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [x] | 09/12/2026 | ETU 2 |
| Recherche textuelle avec délai de déclenchement | [x] | 11/12/2026 | ETU 2 |
| Filtres (statut, date, catégorie) | [x] | 11/12/2026  | les deux |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x] | 11/12/2026 | ETU 2 |
| Message clair quand aucun résultat ne correspond | [x] | 08/12/2026 | ETU 2 |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

L utilisateur choisit un filtre sur la page.
Les parametres sont envoyes dans l adresse puis lus par le controleur.
Le controleur ajoute ces conditions a la requete SQL pour afficher la bonne liste.

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** A refaire et a noter.

---

## Étape 4 : Formulaires complets

- [x] Message d'erreur affiché près du champ concerné
- [x] Saisie conservée après une erreur
- [x] Protection contre le double envoi (bouton désactivé ou jeton)
- [ ] Validation côté serveur au moins aussi stricte que côté client
- [ ] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| Inscription / connexion | Champs obligatoires, format de l email et mot de passe valide | Message pres du champ ou message global clair |
| Client / produit / categorie | Champs obligatoires et valeurs valides, controle cote serveur | Message pres du champ concerne |
| Commande / panier | Quantite valide, statut autorise et protection CSRF | Message clair apres refus de l action |

---

## Étape 5 : Suppression logique et suppression définitive

- [x] Champ `deleted_at` présent sur les entités concernées
- [x] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [x] Les listes et les recherches ignorent les lignes supprimées
- [x] Suppression définitive réservée à l'administrateur
- [x] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

On garde la suppression logique pour conserver l historique. Les donnees liees aux commandes ne sont pas supprimees en cascade. Une suppression definitive est bloquee si l element est encore utilise.

---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Commandes du jour | [x] | 11/12/2026 | les deux |
| Chiffre d'affaires | [x] | 09/12/2026 | ETU 1 |
| Commandes en attente | [x] | 11/12/2026 | ETU 2 |
| Choix de la période | [x] | 11/12/2026 | les deux |
| Graphique d'évolution adapté à la donnée | [x] | 09/12/2026 | ETU 1 |
| Totaux identiques à ceux des listes | [x] | 09/12/2026 | ETU 1 |

**Type de graphique choisi et justification :** Un graphique en ligne pour voir simplement l evolution du chiffre d affaires sur la periode.

**Requête SQL principale du tableau de bord (à coller) :**

```sql
SELECT date(o.created_at) AS jour, SUM(ol.qte * ol.prix_unitaire) AS chiffre_affaires
FROM orders o
JOIN orderline ol ON ol.id_order = o.id_order
WHERE o.id_statut = 2
GROUP BY date(o.created_at)
ORDER BY jour;
```

---

## Étape 7 : Profil et paramètres

- [x] Modification du nom et de l'e-mail
- [x] Changement de mot de passe avec saisie de l'ancien
- [x] Aucun champ « rôle » accepté dans une requête de profil
- [ ] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** Le formulaire profil ne modifie que le nom et l email. Le role n est pas accepte ni change par cette requete.

---

## Étape 8 : Navigation et retours à l'utilisateur

- [x] Fil d'Ariane sur les écrans de détail et de formulaire
- [x] Retour arrière et rafraîchissement sans perte de contexte
- [x] Message de succès et d'erreur après chaque action
- [x] Indicateur de chargement ou retour visuel après une action
- [x] État « liste vide » avec consigne
- [x] Aucune trace technique affichée à l'utilisateur
- [x] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** Liste commandes, detail commande, formulaire client, profil et panier.

---

## Étape 9 : Design finalisé

- [x] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [x] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [ ] Contraste du texte vérifié avec un outil (valeur mesurée : a verifier)
- [x] Affichage correct sur téléphone
- [x] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

Pas de retour note pour le moment.

---

## Étape 10 : Jalon final et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Maquettes et charte ajoutées au dépôt
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [ ] S'inscrire, puis se connecter
- [ ] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [ ] Créer une commande de deux lignes pour ce client
- [ ] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [ ] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [ ] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [ ] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [ ] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit : A completer**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Produits et categories | IA (assistant) | Aider a la structure des tables et des liens entre product, category et platforme | Relire le schema et verifier les cles etrangeres | Garder les contraintes sur le prix et le stock |
| Commandes | IA (assistant) | Expliquer le calcul du total et la copie du prix unitaire | Verifier le calcul sur une commande de deux lignes | Ajouter l explication dans le fichier |
| Tableau de bord | IA (assistant) | Proposer une requete pour le chiffre d affaires par jour | Comparer les totaux avec la liste des commandes | Adapter la requete aux tables du projet |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

L IA a propose une requete avec une colonne de date absente de la table orders. En regardant database/schema.sql, on a vu le bon champ et on a corrige la requete.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

Le prix unitaire doit etre copie dans la ligne de commande, sinon le total des anciennes commandes change quand le prix du produit change.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 09/12/2026 | 3 heures | les fonctionnalites et la page de l'admin et gestionnaire et la suite des maquettes | les fonctionnalites pas encore fait, information sur profil | Pas vrament le temps de tout faire par rapport aux autres matieres. |
| 10/12/2026 | 3 heures | Ajouter les precisions des pages profil et du gestion du produit et categorie | Les fonctionnalites niveaux 3 | Trouver les choses a ajoute. | 

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | La realisation du schema,Les fonctionnalites du gestionnaire, suite des maquettes, ajout information profil.  |
| Membre 2 (ETU 2) | les fonctionnalites de l' utilisateur et de base.   |

---

## Bilan du binôme

**Points réussis :** Les fonctions principales du niveau 2 sont en place et le code est organise en routes, controleurs, repositories et vues.

**Difficultés principales du projet :** Manque de temps et quelques validations ou tests encore a documenter.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** Lien entre les routes, les donnees recues, la base de donnees et l affichage, avec la verification cote serveur.

**Points à reprendre avec l'enseignant :** Contraintes sur les prix, regles de suppression et coherence des totaux du tableau de bord.
