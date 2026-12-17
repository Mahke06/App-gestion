# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | Mahke06 |
| ETU 1 (numéro étudiant du membre 1) | ETU004013 |
| Membre 2 (user git) | sae-x3d |
| ETU 2 (numéro étudiant du membre 2) | ETU003894  |
| Contexte choisi (gargote, papeterie, autre) | Vente de produit numerique (jeux) |
| Nom du projet | Game Store |
| Adresse du dépôt Git | https://github.com/Mahke06/App-gestion |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 2 validé

- [x] Produits, commandes et lignes de commande fonctionnent, avec le total recalculé
- [x] Tri, recherche et filtres fonctionnent côté serveur
- [x] La suppression logique (`deleted_at`) fonctionne
- [x] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [x] Le `README` et les scripts `schema.sql` et `seed.sql` sont a jour 

**Points du niveau 2 encore fragiles à corriger avant de continuer :** Quelques points du README et des tests de securite restent a verifier.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | Terminé | 11/12/2026 |
| 2 | Vérification de l'adresse e-mail | Terminé | 11/12/2026 |
| 3 | Journal des actions sensibles | Terminé | 15/12/2026 |
| 4 | Historique des changements de statut des commandes | Terminé | 15/12/2026 |
| 5 | Tests de securite de la partie 1 | Termine | 17/12/2026 |
| 6 | Jalon de la partie 1 | Bloqué | … |

---

## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation | [x] | 11/12/2026 | ETU 2 |
| Jeton aléatoire stocké avec une date d'expiration | [x] | 11/12/2026 | ETU 2  |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [x] | 11/12/2026 | les deux |
| Page de saisie du nouveau mot de passe | [x] | 11/12/2026 | ETU 1 |
| Jeton à usage unique, invalidé après emploi | [x] | 11/12/2026 | ETU 2 |
| Message identique que le compte existe ou non | [x] | 11/12/2026 | ETU 1 |
| Limite du nombre de demandes par adresse ou par période | [x] | 11/12/2026 | ETU 2 |

**Choix à justifier :**

- Duree de validite du jeton et raison de ce choix : 30 secondes, pour limiter le risque si le lien est expose.
- Jeton stocke en clair ou hache, avec la raison : hache (SHA-256), pour ne pas garder le vrai jeton en base.
- Envoi reel d e-mail ou envoi simule (fichier de log, outil de test) : envoi simule, le lien est affiche en local pour les tests.

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

- Le jeton donne acces au changement de mot de passe. 
-  S'il dure trop longtemps ou s'il est reutilisable, quelqu un peut en abuser. 
-  L expiration et l usage unique limitent ce risque.

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [x] | 11/12/2026 | ETU 2 |
| Lien de vérification envoyé à l'inscription | [x] | 11/12/2026 | ETU 2 |
| Renvoi possible du lien | [x] | 11/12/2026 | ETU 2 |
| Accès limité tant que l'adresse n'est pas vérifiée | [ ] | … | … |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [x] | 11/12/2026 | ETU 2 |
| Ancienne adresse conservée jusqu'à la confirmation | [ ] | … | … |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

Le compte est cree apres confirmation du lien. Tant que l'email n'est pas confirme, la creation du compte n'est pas finalisee. Cela evite les comptes avec une mauvaise adresse.

---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `AuditLog` ajoutée au schéma | [x] | 11/12/2026 | les deux |
| Connexions échouées enregistrées | [x] | 17/12/2026 | ETU 1 |
| Suppressions (logiques et définitives) enregistrées | [x] | 11/12/2026 | les deux |
| Changements de rôle enregistrés | [x] | 11/12/2026 | les deux |
| Écran `/admin/journal` réservé à l'administrateur | [x] | 15/12/2026 | ETU 2 |
| Liste paginée avec filtre par action, utilisateur et date | [x] | 15/12/2026 | les deux |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [x] | 11/12/2026 | les deux |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| Connexion echouee | Voir les tentatives suspectes |
| Suppression / restauration / suppression definitive | Garder une trace des actions importantes |
| Changement de role | Controler les changements de droits |
| Reinitialisation de mot de passe | Suivre une action sensible sur le compte |

---

## Étape 4 : Historique des changements de statut des commandes

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique (commande, ancien statut, nouveau statut, utilisateur, date) | [x] | 11/12/2026 |  ETU 2 |
| Enregistrement automatique à chaque changement de statut | [x] | 11/12/2026 | ETU 2 |
| Affichage chronologique dans le détail d'une commande | [x] | 11/12/2026 | ETU 2 |
| Transitions de statut autorisées définies et contrôlées côté serveur | [x] | 11/12/2026 | les deux |

**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| En attente | Payee, Annulee | Utilisateur (sa commande) / Gestionnaire / Admin selon le cas |
| Payee | Aucun | Aucun |
| Annulee | Aucun | Aucun |

---

## Étape 5 : Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | Reussi : un jeton expire est refuse avec un message clair. |
| Jeton de réinitialisation déjà utilisé | Refusé | Reussi : un jeton deja utilise est refuse. |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | Reussi : les deux demandes affichent le meme message. En local, seul le compte connu voit le lien de test. |
| Plusieurs demandes rapprochées | Limite appliquée | Reussi : une deuxieme demande immediate ne cree pas de nouveau jeton. |
| Accès au journal avec un compte non administrateur | Refus (403) | Reussi : un compte Utilisateur recoit HTTP 403 et un message d'acces refuse sur `/admin/journal`. |
| Changement de statut non autorisé par un utilisateur | Refus | Reussi : un utilisateur ne peut pas annuler la commande d'un autre. |

**Autres tests réalisés :** Les six cas passent avec `php tests/security-part1.php`. Le jeton expire affiche aussi un message clair sur la page de reinitialisation.

---

## Étape 6 : Jalon de la partie 1

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` a jour (installation, lancement, aucun compte de demo fourni et envoi d'e-mail simule)
- [x] `schema.sql` et `seed.sql` à jour
- [ ] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit : A completer**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Suivi du projet | IA (assistant) | Comparer les fichiers d avancement et le code | Verifier les routes, le schema et les vues | Cocher seulement les fonctions reellement presentes |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

L'IA a propose de stocker le jeton de reinitialisation en clair dans la base. En relisant PasswordResetRepository, on a vu que le code garde un hash SHA-256, donc on n a pas suivi cette proposition.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 11/12/2026 | 3 heures | Mot de passe oublie et historique des statuts | Journal admin et verification email | Manque de temps |
| 12/12/2026 | 2 heures | Mise a jour du suivi et verification du code | Tests de securite et alertes | Aucun |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Mot de passe oublie, historique des statuts et verification du code. |
| Membre 2 (ETU 2) | Verification de l'email, journal des actions et suivi des fichiers. |

---

## Bilan de la partie 1

**Points réussis :** Les fonctions principales de securite sont en place dans le code.

**Difficultés principales :** Manque de temps et quelques points encore a tester.

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** Il faut verifier les actions cote serveur et ne pas faire confiance aux donnees envoyees par l utilisateur.

**Points à reprendre avec l'enseignant :** La verification email complete et les tests de securite.
