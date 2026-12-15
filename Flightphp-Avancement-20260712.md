# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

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

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Terminé | 07/12/2026 |
| 2 | Environnement installé | Terminé | 07/12/2026 |
| 3 | Premier « Hello » avec Flight | Terminé | 07/12/2026 |
| 4 | Cahier des charges lu et note de recherche commencée | Terminé | 07/12/2026 |
| 5 | Modèle de données et base SQLite | Terminé | 07/12/2026 |
| 6 | Première entité de bout en bout (clients) | Terminé | 08/12/2026 |
| 7 | Authentification et rôles | Terminé | 08/12/2026 |
| 8 | Maquettes et retours visuels | Terminé | 08/12/2026 |
| 9 | Jalon de fin de séance | Terminé | 09/12/2026 |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] .gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** Le M1 fait les taches cote git pour debuter et M2 fait des recherches sur  les contextes qu'on a en tete.

**Difficultés rencontrées :** Trouver le contexte du projet a faire.

---

## Étape 2 : Environnement

- [x] PHP installé (version : 8.5.8)
- [x] Composer installé (version : 2.10.2)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** Probleme wifi pour les installations.

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : minimal / squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

Le navigateur envoie la requete HTTP vers le chemin, qui démarre
FlightPHP et charge routes.php. 
Comparaisom de l'adresse a la route,
appelle le controleur correspondant, qui interroge la base de donnee. 
La vue est rendue dans le layout, puis la reponse HTML est donne au navigateur.

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Consulter le catalogue, les jeux, les catégories et les plateformes | Oui | Oui | Oui | Oui |
| Rechercher, filtrer et trier les jeux | Oui | Oui | Oui | Oui |
| Créer un compte (le nouveau compte reçoit le rôle Utilisateur) | Oui | Non | Non | Non |
| Se connecter | Oui | Non | Non | Non |
| Consulter et modifier son profil, ses préférences et son mot de passe | Non | Oui | Oui | Oui |
| Se déconnecter avec confirmation | Non | Oui | Oui | Oui |
| Utiliser le panier : ajouter, retirer et changer les quantités | Non | Oui | Non | Non |
| Confirmer une commande en attente de paiement | Non | Oui | Non | Non |
| Payer ou annuler une commande en attente | Non | Oui, les siennes | Non | Non |
| Consulter les commandes | Non | Oui, les siennes | Oui, toutes | Oui, toutes |
| Consulter le détail d'une commande | Non | Oui, les siennes | Oui, toutes | Oui, toutes |
| Modifier une commande en attente | Non | Oui, les siennes | Oui, toutes | Oui, toutes |
| Modifier, payer ou annuler une commande payée, en retard ou annulée | Non | Non | Non | Non |
| Supprimer une commande | Non | Non | Non | Non |
| Consulter la bibliothèque de son compte | Non | Oui | Oui | Oui |
| Accéder au tableau de bord | Non | Non | Oui | Oui |
| Consulter les alertes de stock bas et de commandes en retard | Non | Non | Oui | Oui |
| Consulter les commandes récentes et les activités récentes du profil | Non | Non | Oui | Oui |
| Accéder à la gestion des ressources | Non | Non | Oui | Oui |
| Consulter, créer et modifier des clients | Non | Non | Oui | Oui |
| Supprimer logiquement un client | Non | Non | Oui | Oui |
| Ajouter ou modifier un jeu et ajouter du stock | Non | Non | Oui | Oui |
| Supprimer logiquement un jeu | Non | Non | Oui | Oui |
| Ajouter ou modifier une catégorie | Non | Non | Oui | Oui |
| Supprimer logiquement une catégorie sans jeu actif associé | Non | Non | Oui | Oui |
| Ajouter ou modifier une plateforme | Non | Non | Oui | Oui |
| Supprimer logiquement une plateforme sans jeu actif associé | Non | Non | Oui | Oui |
| Gérer les comptes et attribuer les rôles d'autres comptes | Non | Non | Non | Oui |
| Supprimer logiquement un autre compte | Non | Non | Non | Oui |
| Modifier son propre rôle | Non | Non | Non | Non |
| Consulter le journal des actions | Non | Non | Non | Oui |
| Consulter la corbeille et restaurer un jeu, une catégorie, une plateforme ou un client | Non | Non | Oui | Oui |
| Restaurer un compte supprimé | Non | Non | Non | Oui |
| Supprimer définitivement un élément de la corbeille | Non | Non | Non | Oui |

Un visiteur est une personne non connectée. L'inscription crée toujours un compte Utilisateur. Les pages d'inscription et de connexion redirigent les comptes déjà connectés.
Les gestionnaires et administrateurs peuvent consulter la page de bibliothèque, mais seuls les utilisateurs peuvent acheter des jeux dans l'application.
Les commandes sont accessibles aux trois rôles connectés : l'utilisateur voit les siennes, le gestionnaire et l'administrateur voient toutes les commandes. Les modifications, paiements et annulations manuels sont possibles seulement quand la commande est en attente; les statuts en retard et annulée sont gérés automatiquement.
Une suppression logique garde la ligne en base avec un statut Supprimé et une date `deleted_at`. Les gestionnaires et administrateurs peuvent restaurer un élément; seul l'administrateur peut le supprimer définitivement.

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Comment afficher les jeux ? | Les jeux sont présentés avec une image, un nom et un prix.<br>On reprend cette idée pour les cartes de notre catalogue.<br>Un clic ouvre la page du jeu. | [G2A](https://www.g2a.com/) |
| Comment aider à trouver un jeu ? | Le site propose une recherche et des choix de plateformes.<br>On peut aller vers les jeux PC, PlayStation, Xbox ou Nintendo.<br>Notre site propose aussi une recherche et des filtres par catégorie et plateforme. | [Instant Gaming](https://www.instant-gaming.com/fr/) |
| Que mettre dans le panier ? | Le panier montre les jeux ajoutés, les quantités et le total.<br>On peut continuer ses achats ou passer au paiement.<br>Dans notre projet, le panier s’ouvre à droite et les quantités changent sans recharger la page. | [Instant Gaming](https://www.instant-gaming.com/fr/) |
| Que proposer dans le compte ? | Le site propose de se connecter ou de créer un compte.<br>On garde ces deux choix pour les visiteurs de notre site.<br>Après connexion, notre profil donne accès aux commandes et aux jeux achetés. | [G2A](https://www.g2a.com/) |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [x] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**
    - Entites retenues : `role`, `user`, `customer`, `category`, `product`, `orders`, `orderline`, `auditlog`
    - Choix importants : 
      - coupe de PK dans `orderline` pour ne pas dupliquer le meme produits sur la meme commande
      - mettre `prix` > 0 dans `product` pour ne pas autoriser des prix negatifs
      - mettre `qte` > 0 dans `orderline` afin de ne pas avoir de ligne vide dans une commande

**Difficultés rencontrées :** Le choix de comment utiliser la table `auditlog`

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 08/12/2026 | ETU 1 |
| Pagination | [x] | 08/12/2026 | ETU 1 |
| Détail | [x] | 08/12/2026 | ETU 2 |
| Page 404 pour un identifiant inexistant | [x] | 08/12/2026 | ETU 2 |
| Formulaire de création avec validation côté serveur | [x] | 08/12/2026 | ETU 2 |
| Modification | [x] | 08/12/2026 | ETU 2 |
| Suppression avec confirmation | [x] | 08/12/2026 | ETU 2 |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :** 
On a separe les routes, la logique, le SQL et l'affichage pour garder un code lisible et facile à corriger. 
Les erreurs sont centralises pour renvoyer le bon statut (404, 403, 409, 503). 
La validation est cote serveur car la HTML se contourne, le CSRF bloque les actions forges, et la transaction garde les donnees coherentes. 
La pagination limite à 25 lignes pour ne pas surcharger le select.
Ces choix sont verifies en relisant le code et en testant les cas d erreur.

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [x] | 08/12/2026 | ETU 2 |
| Connexion avec mot de passe haché | [x] | 08/12/2026 | ETU 2 |
| Déconnexion | [x] | 08/12/2026 | ETU 2 |
| Protection des pages selon le rôle | [x] | 09/12/2026 | ETU 2 |
| Contrôle des droits sur chaque route | [x] | 09/12/2026 | ETU 2 |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**
  - aller dans /customers en etant connecte en tant qu'utilisateur

---

## Étape 8 : Maquettes et retours visuels

- [x] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [x] Messages de succès et d'erreur présents
- [x] État « liste vide » présent
- [x] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :**

- Fond sombre, texte clair et boutons bleus.
- Police de base de Bootstrap.
- Jeux affichés dans des cartes avec les coins arrondis.
- Listes affichées dans des tableaux.
- Petites fenêtres pour voir les détails ou confirmer une suppression.
- Menu et barre du haut fixes. Le panier s’ouvre à droite.
- Messages pour dire si une action a marché ou s’il y a une erreur.
- Un chargement puis une coche après le paiement.

---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` expliquant comment installer et lancer le projet
- [x] Base SQLite créée par script
- [x] Liste des clients affichée depuis la base

**Adresse du dernier commit :** A completer

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 07/12/2026 | 2 heures | Organisation du binome, creation du depot Git, installation de l'environnement, premier test avec FlightPHP, choix du contexte et debut des recherches et conception | commencer les fonctionnalites. | Probleme de connexion Wi-Fi lors des installations et des push et pull. |
| 08/12/2026 | 5 heures | realisation du CRUD des clients, mise en place de l'inscription, de la connexion et des premieres maquettes,les pages listes, Les fonctionnalites de base. | la suite des fonctionnalites et ajout des autres pages | Les maquettes et toujours les problemes Wi-Fi pour les push et pull. |


---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | Organisation du depot Git, configuration de l'environnement, realisation de la liste et de la pagination des clients |
| Membre 2 | Recherche du contexte du projet,gestion des erreurs 404, authentification, deconnexion et protection des routes selon les roles |

---

## Bilan du binôme

**Points réussis :** Une bonne structuration en flight, gestion des pages.

**Difficultés principales du projet :** L'organisation entre binome pour les taches qui se suivent et trouver des taches independantes a cela.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** middleware, cart. 

**Points à reprendre avec l'enseignant :** Syntaxe du Flight, quelques ecritures javascript (action), les recherches textuelles qui se declenche directement.  