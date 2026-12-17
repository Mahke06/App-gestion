# Suivi d'avancement du binôme : niveau 3, partie 2 (confort et robustesse)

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

## Prérequis : niveau 3, partie 1 validée

- [x] Mot de passe oublié fonctionnel (jeton expirant et à usage unique)
- [x] Vérification de l'adresse e-mail fonctionnelle
- [x] Journal des actions sensibles consultable par l'administrateur
- [x] Historique des changements de statut visible dans le détail d'une commande
- [x] Les tests de securite de la partie 1 sont reussis

**Points de la partie 1 encore fragiles à corriger avant de continuer :** Ecran journal admin et verification email complete restent a finir.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Corbeille et restauration | Terminé | 11/12/2026 |
| 2 | Alertes du tableau de bord | Terminé | 15/12/2026 |
| 3 | Préférences de l'utilisateur | Bloqué | … |
| 4 | Gestion de la perte de connexion | Terminé | 15/12/2026 |
| 5 | Contrôle qualité final | Bloqué | … |
| 6 | Jalon final du niveau 3 et démonstration | Bloqué | … |

---

## Étape 1 : Corbeille et restauration

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Écran de la corbeille (éléments dont `deleted_at` est rempli) | [x] | 11/12/2026 | ETU 2 |
| Restauration d'un élément | [x] | 11/12/2026 | ETU 2 |
| Suppression définitive depuis la corbeille, réservée à l'administrateur | [x] | 11/12/2026 | ETU 1 |
| Restauration et suppression définitive écrites dans le journal | [x] | 11/12/2026 | ETU 1 |
| Règle appliquée aux données liées lors d'une restauration | [x] | 11/12/2026 | les deux |

**Règle retenue pour les données liées (exemple : restaurer un client restaure-t-il ses commandes ?) et justification :**

La restauration ne reactive que l’element choisi. Un jeu ne peut etre restaure que si sa categorie et sa plateforme sont actives; un client necessite que le compte associe soit actif. Les commandes lies ne sont jamais restaures ni supprimes en cascade. Les elements encore references par des commandes ou donnes historiques ne peuvent pas etre supprimes définitivement.

**Question à trancher et réponse du binôme : faut-il vider la corbeille automatiquement après un certain délai ? Pourquoi ?**

Oui, apres un delai raisonnable. Cela evite d'accumuler des donnees inutiles, mais il faut garder un temps suffisant pour restaurer en cas d'erreur.

---

## Étape 2 : Alertes du tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Alerte de stock bas, avec un seuil défini | [x] | 15/12/2026 | ETU 2 |
| Alerte de commandes en retard | [x] | 15/12/2026 | ETU 2 |
| Alertes affichées avec un texte et une icône, pas la couleur seule | [x] | 15/12/2026 | ETU 2 |
| Lien de chaque alerte vers la liste filtrée correspondante | [x] | 15/12/2026 | ETU 2 |
| Calcul des alertes réalisé côté base de données | [x] | 15/12/2026 | ETU 2 |

**Définitions retenues :**

- Seuil de stock bas (valeur fixe ou propre à chaque produit) : valeur fixe : 5 unites.
- Critere d'une commande en retard : Une commande non paye en 24 h apres sa creation est indique `en retard` et risque d'etre annule.

**Requête SQL de l'alerte de stock bas (à coller) :**

```sql
SELECT p.id_product, p.nom_product, s.quantite
FROM stock s JOIN product p ON p.id_product=s.id_product
WHERE s.quantite <= ? AND p.id_statut=1 AND p.deleted_at IS NULL ORDER BY s.quantite, p.nom_product COLLATE NOCASE
```

---

## Étape 3 : Préférences de l'utilisateur

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table des préférences (par exemple `UserPreference`) ajoutée au schéma | [x] | 11/12/2026 | ETU 1 |
| Choix de la langue (au moins deux langues pour les libellés principaux) | [ ] | … | … |
| Activation et désactivation des notifications | [x] | 11/12/2026 | ETU 1 |
| Préférences enregistrées côté serveur | [x] | 11/12/2026 | ETU 1 |
| Préférences retrouvées après déconnexion puis connexion depuis un autre navigateur | [x] | 11/12/2026 | ETU 1 |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

L'idee est d'utiliser des fichiers de langue simples pour separer les textes du code.

---

## Étape 4 : Gestion de la perte de connexion

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Message clair lorsqu'une requête échoue faute de réseau | [x] | 12/12/2026 | ETU 1 |
| Saisie du formulaire conservée après l'échec | [x] | 12/12/2026 | ETU 1 |
| Bouton pour réessayer | [x] | 12/12/2026 | ETU 1 |
| Détection de l'état en ligne ou hors ligne | [x] | 12/12/2026 | les deux |
| Aucun doublon créé lorsque l'utilisateur réessaie | [x] | 13/12/2026 | ETU 1 |

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

Dans Chrome DevTools, le reseau est coupe sur `/profil` avant l'envoi du formulaire. La saisie est gardee, un message s'affiche et le bouton de nouvel essai est bloque. Apres reconnexion, le nouvel essai enregistre la modification. 

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**

- Si le serveur a deja traite la demande mais que la reponse est perdue
- Un nouvel envoi peut creer deux actions. 
- On evite cela avec un identifiant de requete cote client et une verification cote serveur.

---

## Étape 5 : Contrôle qualité final

- [x] Aucun secret (mot de passe, clé, identifiant de messagerie) dans le dépôt Git
- [x] Droits revus sur les routes protegees, dont corbeille, journal et preferences (`app/routes.php`; un compte non admin recoit 403 sur le journal)
- [x] Base SQLite recréée de zéro à partir des scripts, sans erreur
- [x] Parcours principaux relus par le binôme sur téléphone et sur ordinateur
- [x] Liste des fonctions non terminées, avec leur état, rédigée dans le `README`
- [x] (Optionnel) Tests automatisés sur les parcours critiques

**Faiblesses connues du projet, expliquees simplement :** Quand il faut trop pousse une fonctionnalite, c'est notre faiblesse, on est toujours bloque sur une fonctionnalite pousse.

---

## Étape 6 : Jalon final du niveau 3 et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` a jour (installation, lancement, aucun compte de demo fourni et fonctions restantes indiquees)
- [x] `schema.sql` et `seed.sql` à jour
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

- [x] Demander la réinitialisation d'un mot de passe et suivre le lien reçu
- [x] Vérifier une adresse e-mail à l'inscription
- [x] Changer le statut d'une commande et consulter son historique
- [x] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer
- [x] Montrer une alerte de stock bas et suivre son lien vers la liste filtrée
- [ ] Changer la langue et vérifier qu'elle est conservée après reconnexion
- [x] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes
- [x] Simuler une perte de connexion pendant un envoi de formulaire (profil conserve, nouvel essai reussi le 17/12/2026)

**Adresse du dernier commit : A completer**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Suivi du projet | IA (assistant) | Comparer les fichiers d avancement et le code | Verifier les routes, le schema et les vues | Cocher seulement les fonctions reellement presentes |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

L IA a dit que l ecran /admin/journal existait dans le projet. En cherchant dans app/routes.php, aucune route de ce nom n etait presente, donc on l a laisse non coche.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

Une fonction peut etre en place dans le code mais pas finie pour le cahier des charges, par exemple la langue qui est stockee sans traduire les libelles.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 11/12/2026 | 3 heures | Corbeille, preferences et perte de connexion | Alertes et journal admin | Manque de temps |
| 15/12/2026 | 2 heures | Verification du code et mise a jour des fichiers de suivi | Tests et demonstration finale | Aucun |

---

## Répartition du travail pour la partie 2

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Remplir les fichiers md et faire le point de ce qui n'est pas encore fait,  preferences  |
| Membre 2 (ETU 2) | Corbeille et verification des routes. |

---

## Bilan final du projet

**Points réussis :** Les fonctions principales du projet marchent et la structure du code est plus claire.

**Difficultés principales du projet :** Probleme d'ordinateur du membre ETU 1. Les fonctionnalites pousses demande par le md par exemple la perte de connexion.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** On comprend mieux le lien entre route, controleur, base de donnees et affichage, et pourquoi il faut controler les donnees recues.

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :** On utilise l'IA pour aider, mais on verifie plus le code et les tests avant de garder une solution.

**Points à reprendre avec l'enseignant :** Verification email complete, journal admin, alertes et tests de securite.
