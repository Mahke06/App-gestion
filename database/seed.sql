-- Catalogue de démonstration : 115 jeux réels (15 fiches initiales + 100 ajouts).
-- Import manuel après schema.sql, sur une base vide ; ce seed ne doit être exécuté qu’une fois.
-- Les descriptions sont des textes originaux rédigés pour la démonstration.
-- Prix fictifs en ariary (MGA), strictement positifs et arrondis au millier.
-- Configurations et espaces disque FICTIFS : exemples à modifier manuellement, non exigences officielles.
-- Les titres peuvent inclure des jeux anciens, retirés de la vente ou dont les services en ligne ont fermé.
-- Le catalogue ne représente pas un état actuel de commercialisation ni une offre de licences.
-- img reste NULL : ajouter les images disponibles ultérieurement.
-- HTML simple : p, h2, h3, ul, li, strong. Aucun script, style ou h1 dans les descriptions.

INSERT INTO roles(libelle) VALUES ('Utilisateur'),('Gestionnaire'),('Admin');

INSERT INTO category(nom_category) VALUES ('Action'),('FPS'),('Arcade'),('Sport'),('Aventure'),('Simulation'),('Course'),('RPG'),('Stratégie');

INSERT INTO platforme(nom_platforme) VALUES ('PC'),('Mobile'),('PlayStation'),('Xbox'),('Nintendo Switch');


-- 001. The Legend of Zelda: Breath of the Wild
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'The Legend of Zelda: Breath of the Wild', 5, 277000, NULL,
  '<h2>Présentation</h2>
<p>Explorez les plaines, montagnes et villages du royaume d’Hyrule aux commandes de Link. Retrouvez vos souvenirs et préparez-vous à affronter la menace qui pèse sur le château.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Exploration libre et escalade</li>
  <li>Sanctuaires et énigmes</li>
  <li>Cuisine et gestion de l’équipement</li>
  <li>Combats à l’arc et au corps à corps</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> The Legend of Zelda: Breath of the Wild</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> Nintendo Switch</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Matériel et installation </h3>
<ul>
  <li><strong>Support :</strong> Nintendo Switch</li>
  <li><strong>Stockage libre indicatif :</strong> 15 Go</li>
  <li><strong>Commandes :</strong> Manette compatible</li>
  <li><strong>Installation :</strong> Prévoir les mises à jour et de l’espace libre supplémentaire</li>
</ul>
<h3>Conditions à vérifier</h3>
<ul>
  <li>Compatibilité de la console et de l’édition vendue</li>
  <li>Mode de distribution : support physique ou téléchargement</li>
  <li>Compte ou abonnement éventuel pour les fonctions en ligne</li>
</ul>',
  5
);


-- 002. Call of Duty: Modern Warfare
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Call of Duty: Modern Warfare', 2, 324000, NULL,
  '<h2>Présentation</h2>
<p>Une campagne militaire contemporaine alterne infiltrations, interventions urbaines et affrontements intenses. Le multijoueur permet de varier les approches grâce à des équipements personnalisables et plusieurs types de cartes.</p>
<p>Le placement, la visibilité et la gestion des ressources structurent les affrontements. Repérez les accès, utilisez les obstacles et changez de position lorsque la situation l’exige. La découverte des armes et des outils disponibles permet de construire une approche adaptée aux espaces traversés plutôt que de conserver les mêmes habitudes partout.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Campagne scénarisée</li>
  <li>Personnalisation des armes</li>
  <li>Affrontements en équipe</li>
  <li>Objectifs tactiques</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Call of Duty: Modern Warfare</li>
  <li><strong>Catégorie :</strong> FPS</li>
  <li><strong>Plateforme proposée :</strong> PlayStation</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Matériel et installation </h3>
<ul>
  <li><strong>Support :</strong> Console PlayStation compatible avec l’édition choisie</li>
  <li><strong>Stockage libre indicatif :</strong> 60 Go</li>
  <li><strong>Commandes :</strong> Manette compatible</li>
  <li><strong>Installation :</strong> Prévoir les mises à jour et de l’espace libre supplémentaire</li>
</ul>
<h3>Conditions à vérifier</h3>
<ul>
  <li>Compatibilité de la console et de l’édition vendue</li>
  <li>Mode de distribution : support physique ou téléchargement</li>
  <li>Compte ou abonnement éventuel pour les fonctions en ligne</li>
</ul>',
  3
);


-- 003. FIFA 23
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'FIFA 23', 4, 231000, NULL,
  '<h2>Présentation</h2>
<p>Retrouvez le football sur le terrain et dans les coulisses avec des rencontres rapides, des compétitions et une carrière à construire. Adaptez votre formation et le rythme de vos passes à chaque adversaire.</p>
<p>La pratique permet de mieux comprendre les commandes, les déplacements et les choix qui influencent une rencontre. Commencez par les situations les plus simples, puis adaptez vos décisions au rythme du jeu. La lecture de l’action et la régularité sont utiles pour progresser sans dépendre uniquement d’initiatives individuelles.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Matchs et tournois</li>
  <li>Gestion de l’effectif</li>
  <li>Carrière de joueur ou de manager</li>
  <li>Personnalisation des tactiques</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> FIFA 23</li>
  <li><strong>Catégorie :</strong> Sport</li>
  <li><strong>Plateforme proposée :</strong> PlayStation</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Matériel et installation </h3>
<ul>
  <li><strong>Support :</strong> Console PlayStation compatible avec l’édition choisie</li>
  <li><strong>Stockage libre indicatif :</strong> 60 Go</li>
  <li><strong>Commandes :</strong> Manette compatible</li>
  <li><strong>Installation :</strong> Prévoir les mises à jour et de l’espace libre supplémentaire</li>
</ul>
<h3>Conditions à vérifier</h3>
<ul>
  <li>Compatibilité de la console et de l’édition vendue</li>
  <li>Mode de distribution : support physique ou téléchargement</li>
  <li>Compte ou abonnement éventuel pour les fonctions en ligne</li>
</ul>',
  3
);


-- 004. Forza Horizon 5
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Forza Horizon 5', 7, 277000, NULL,
  '<h2>Présentation</h2>
<p>Parcourez les routes, les déserts et les forêts d’un Mexique ouvert dédié à l’automobile. Choisissez votre voiture, découvrez de nouvelles épreuves et adaptez votre conduite aux surfaces rencontrées.</p>
<p>La connaissance des trajectoires et des réactions du véhicule se construit au fil des essais. Préparez les virages, adaptez votre vitesse aux surfaces et cherchez d’abord la régularité. L’amélioration des chronos ou des résultats vient ensuite d’une meilleure anticipation plutôt que d’une prise de risque permanente.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Exploration automobile</li>
  <li>Courses sur route et hors piste</li>
  <li>Collection de véhicules</li>
  <li>Réglages et personnalisation</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Forza Horizon 5</li>
  <li><strong>Catégorie :</strong> Course</li>
  <li><strong>Plateforme proposée :</strong> Xbox</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Matériel et installation </h3>
<ul>
  <li><strong>Support :</strong> Console Xbox compatible avec l’édition choisie</li>
  <li><strong>Stockage libre indicatif :</strong> 60 Go</li>
  <li><strong>Commandes :</strong> Manette compatible</li>
  <li><strong>Installation :</strong> Prévoir les mises à jour et de l’espace libre supplémentaire</li>
</ul>
<h3>Conditions à vérifier</h3>
<ul>
  <li>Compatibilité de la console et de l’édition vendue</li>
  <li>Mode de distribution : support physique ou téléchargement</li>
  <li>Compte ou abonnement éventuel pour les fonctions en ligne</li>
</ul>',
  4
);


-- 005. Stardew Valley
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Stardew Valley', 6, 69000, NULL,
  '<h2>Présentation</h2>
<p>Transformez une ferme abandonnée en un lieu de vie prospère. Cultivez vos parcelles, élevez des animaux et faites connaissance avec les habitants d’une vallée dont les activités évoluent au fil des saisons.</p>
<p>L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Culture et élevage</li>
  <li>Pêche et artisanat</li>
  <li>Exploration des mines</li>
  <li>Vie de village et relations</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Stardew Valley</li>
  <li><strong>Catégorie :</strong> Simulation</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i3-6100 ou AMD FX-6300</li>
  <li><strong>Mémoire vive :</strong> 4 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 750 Ti ou AMD Radeon R7 260X</li>
  <li><strong>Mémoire vidéo :</strong> 2 Go</li>
  <li><strong>Stockage libre :</strong> 10 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 2600</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1060 ou AMD Radeon RX 580</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 15 Go sur SSD</li>
</ul>',
  1
);


-- 006. Final Fantasy VII Remake
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Final Fantasy VII Remake', 8, 324000, NULL,
  '<h2>Présentation</h2>
<p>Suivez Cloud et ses compagnons dans la ville industrielle de Midgar. Les combats mêlent actions immédiates et décisions tactiques pour exploiter les compétences des personnages et les faiblesses des ennemis.</p>
<p>Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Aventure scénarisée</li>
  <li>Combats avec pause tactique</li>
  <li>Personnalisation avec les matérias</li>
  <li>Progression des personnages</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Final Fantasy VII Remake</li>
  <li><strong>Catégorie :</strong> RPG</li>
  <li><strong>Plateforme proposée :</strong> PlayStation</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Matériel et installation </h3>
<ul>
  <li><strong>Support :</strong> Console PlayStation compatible avec l’édition choisie</li>
  <li><strong>Stockage libre indicatif :</strong> 60 Go</li>
  <li><strong>Commandes :</strong> Manette compatible</li>
  <li><strong>Installation :</strong> Prévoir les mises à jour et de l’espace libre supplémentaire</li>
</ul>
<h3>Conditions à vérifier</h3>
<ul>
  <li>Compatibilité de la console et de l’édition vendue</li>
  <li>Mode de distribution : support physique ou téléchargement</li>
  <li>Compte ou abonnement éventuel pour les fonctions en ligne</li>
</ul>',
  3
);


-- 007. Age of Empires IV
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Age of Empires IV', 9, 231000, NULL,
  '<h2>Présentation</h2>
<p>Développez une civilisation médiévale depuis ses premières installations jusqu’à la constitution d’une armée. Répartissez vos villageois, fortifiez vos positions et adaptez votre économie aux besoins de la guerre.</p>
<p>Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Récolte de ressources</li>
  <li>Construction de villes</li>
  <li>Batailles en temps réel</li>
  <li>Civilisations aux styles différents</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Age of Empires IV</li>
  <li><strong>Catégorie :</strong> Stratégie</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 008. Super Mario Odyssey
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Super Mario Odyssey', 5, 277000, NULL,
  '<h2>Présentation</h2>
<p>Accompagnez Mario dans un voyage entre des royaumes aux ambiances très différentes. Son compagnon Cappy permet de prendre le contrôle de créatures et d’objets pour atteindre de nouveaux endroits.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Plateforme en trois dimensions</li>
  <li>Collecte de lunes</li>
  <li>Exploration de royaumes</li>
  <li>Capacités de capture de Cappy</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Super Mario Odyssey</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> Nintendo Switch</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Matériel et installation </h3>
<ul>
  <li><strong>Support :</strong> Nintendo Switch</li>
  <li><strong>Stockage libre indicatif :</strong> 15 Go</li>
  <li><strong>Commandes :</strong> Manette compatible</li>
  <li><strong>Installation :</strong> Prévoir les mises à jour et de l’espace libre supplémentaire</li>
</ul>
<h3>Conditions à vérifier</h3>
<ul>
  <li>Compatibilité de la console et de l’édition vendue</li>
  <li>Mode de distribution : support physique ou téléchargement</li>
  <li>Compte ou abonnement éventuel pour les fonctions en ligne</li>
</ul>',
  5
);


-- 009. Resident Evil Village
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Resident Evil Village', 5, 277000, NULL,
  '<h2>Présentation</h2>
<p>Ethan Winters recherche sa fille dans un village isolé et ses environs. L’exploration d’intérieurs inquiétants alterne avec des énigmes, des poursuites et des affrontements où les ressources doivent être économisées.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Survie et exploration</li>
  <li>Énigmes environnementales</li>
  <li>Gestion des munitions</li>
  <li>Progression de l’équipement</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Resident Evil Village</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> PlayStation</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Matériel et installation </h3>
<ul>
  <li><strong>Support :</strong> Console PlayStation compatible avec l’édition choisie</li>
  <li><strong>Stockage libre indicatif :</strong> 60 Go</li>
  <li><strong>Commandes :</strong> Manette compatible</li>
  <li><strong>Installation :</strong> Prévoir les mises à jour et de l’espace libre supplémentaire</li>
</ul>
<h3>Conditions à vérifier</h3>
<ul>
  <li>Compatibilité de la console et de l’édition vendue</li>
  <li>Mode de distribution : support physique ou téléchargement</li>
  <li>Compte ou abonnement éventuel pour les fonctions en ligne</li>
</ul>',
  3
);


-- 010. The Witcher 3: Wild Hunt
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'The Witcher 3: Wild Hunt', 8, 185000, NULL,
  '<h2>Présentation</h2>
<p>Incarnez Geralt de Riv, un chasseur de monstres qui recherche Ciri dans des régions marquées par la guerre. Les enquêtes, contrats et rencontres conduisent à des décisions dont les effets se prolongent dans l’aventure.</p>
<p>Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Quêtes à embranchements</li>
  <li>Contrats de monstres</li>
  <li>Alchimie et artisanat</li>
  <li>Combats à l’épée et signes</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> The Witcher 3: Wild Hunt</li>
  <li><strong>Catégorie :</strong> RPG</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 011. Minecraft
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Minecraft', 6, 125000, NULL,
  '<h2>Présentation</h2>
<p>Construisez un abri, explorez des paysages composés de blocs et transformez les ressources récoltées en outils. Le mode créatif privilégie la construction libre tandis que la survie demande de préparer ses expéditions.</p>
<p>L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Construction libre</li>
  <li>Survie et exploration</li>
  <li>Artisanat et enchantements</li>
  <li>Mondes générés procéduralement</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Minecraft</li>
  <li><strong>Catégorie :</strong> Simulation</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 012. Grand Theft Auto V
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Grand Theft Auto V', 5, 139000, NULL,
  '<h2>Présentation</h2>
<p>Découvrez Los Santos à travers les parcours de Michael, Franklin et Trevor. Les missions scénarisées côtoient une ville ouverte dans laquelle les déplacements, activités et véhicules occupent une place centrale.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Trois protagonistes</li>
  <li>Missions de braquage</li>
  <li>Exploration urbaine</li>
  <li>Conduite et activités annexes</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Grand Theft Auto V</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 013. Overwatch
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Overwatch', 2, 185000, NULL,
  '<h2>Présentation</h2>
<p>Des équipes de héros s’affrontent autour d’objectifs à défendre ou à capturer. Chaque personnage dispose de capacités qui encouragent la coopération et la complémentarité entre protection, soutien et attaque.</p>
<p>Le placement, la visibilité et la gestion des ressources structurent les affrontements. Repérez les accès, utilisez les obstacles et changez de position lorsque la situation l’exige. La découverte des armes et des outils disponibles permet de construire une approche adaptée aux espaces traversés plutôt que de conserver les mêmes habitudes partout.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Héros aux compétences distinctes</li>
  <li>Objectifs collectifs</li>
  <li>Combinaisons de capacités</li>
  <li>Cartes et positions tactiques</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Overwatch</li>
  <li><strong>Catégorie :</strong> FPS</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 014. Animal Crossing: New Horizons
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Animal Crossing: New Horizons', 5, 277000, NULL,
  '<h2>Présentation</h2>
<p>Installez-vous sur une île et aménagez progressivement un village à votre image. Récoltez des matériaux, décorez votre maison et découvrez les visiteurs, activités et objets qui rythment la vie insulaire.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Aménagement de l’île</li>
  <li>Décoration intérieure</li>
  <li>Pêche et capture d’insectes</li>
  <li>Collection d’objets et artisanat</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Animal Crossing: New Horizons</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> Nintendo Switch</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Matériel et installation </h3>
<ul>
  <li><strong>Support :</strong> Nintendo Switch</li>
  <li><strong>Stockage libre indicatif :</strong> 15 Go</li>
  <li><strong>Commandes :</strong> Manette compatible</li>
  <li><strong>Installation :</strong> Prévoir les mises à jour et de l’espace libre supplémentaire</li>
</ul>
<h3>Conditions à vérifier</h3>
<ul>
  <li>Compatibilité de la console et de l’édition vendue</li>
  <li>Mode de distribution : support physique ou téléchargement</li>
  <li>Compte ou abonnement éventuel pour les fonctions en ligne</li>
</ul>',
  5
);


-- 015. Cyberpunk 2077
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Cyberpunk 2077', 8, 277000, NULL,
  '<h2>Présentation</h2>
<p>Incarnez V dans Night City, une métropole où les implants et les intérêts des grandes entreprises façonnent la vie quotidienne. Développez un style de combat et choisissez votre manière d’aborder missions et rencontres.</p>
<p>Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Exploration de Night City</li>
  <li>Implants et compétences</li>
  <li>Approches furtives ou offensives</li>
  <li>Dialogues et choix de personnage</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Cyberpunk 2077</li>
  <li><strong>Catégorie :</strong> RPG</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10 ou Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 1600</li>
  <li><strong>Mémoire vive :</strong> 12 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1660 ou AMD Radeon RX 5500 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 80 Go sur SSD</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-12700 ou AMD Ryzen 7 5800X</li>
  <li><strong>Mémoire vive :</strong> 32 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 3070 ou AMD Radeon RX 6800</li>
  <li><strong>Mémoire vidéo :</strong> 8 Go ou plus</li>
  <li><strong>Stockage libre :</strong> 100 Go sur SSD</li>
</ul>',
  1
);


-- 016. Elden Ring
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Elden Ring', 8, 87000, NULL,
  '<h2>Présentation</h2>
<p>Traversez l’Entre-terre pour découvrir des forteresses, des catacombes et les vestiges d’un royaume brisé. Construisez votre personnage autour d’armes, de sorts ou d’invocations adaptés aux adversaires rencontrés.</p>
<p>Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Monde ouvert</li>
  <li>Combats exigeants</li>
  <li>Création de personnage</li>
  <li>Exploration de donjons</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Elden Ring</li>
  <li><strong>Catégorie :</strong> RPG</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10 ou Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 1600</li>
  <li><strong>Mémoire vive :</strong> 12 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1660 ou AMD Radeon RX 5500 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 80 Go sur SSD</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-12700 ou AMD Ryzen 7 5800X</li>
  <li><strong>Mémoire vive :</strong> 32 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 3070 ou AMD Radeon RX 6800</li>
  <li><strong>Mémoire vidéo :</strong> 8 Go ou plus</li>
  <li><strong>Stockage libre :</strong> 100 Go sur SSD</li>
</ul>',
  1
);


-- 017. Baldur’s Gate 3
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Baldur’s Gate 3', 8, 124000, NULL,
  '<h2>Présentation</h2>
<p>Réunissez un groupe d’aventuriers et cherchez un remède à un parasite qui bouleverse votre destinée. Les conversations, l’exploration et les combats offrent plusieurs solutions selon les capacités de votre équipe.</p>
<p>Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Combats au tour par tour</li>
  <li>Dialogues à choix</li>
  <li>Compagnons et relations</li>
  <li>Interactions avec l’environnement</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Baldur’s Gate 3</li>
  <li><strong>Catégorie :</strong> RPG</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10 ou Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 1600</li>
  <li><strong>Mémoire vive :</strong> 12 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1660 ou AMD Radeon RX 5500 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 80 Go sur SSD</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-12700 ou AMD Ryzen 7 5800X</li>
  <li><strong>Mémoire vive :</strong> 32 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 3070 ou AMD Radeon RX 6800</li>
  <li><strong>Mémoire vidéo :</strong> 8 Go ou plus</li>
  <li><strong>Stockage libre :</strong> 100 Go sur SSD</li>
</ul>',
  1
);


-- 018. Hades
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Hades', 1, 161000, NULL,
  '<h2>Présentation</h2>
<p>Zagreus tente de quitter les Enfers à travers des salles peuplées d’adversaires et de rencontres mythologiques. Chaque tentative permet de découvrir des armes, des pouvoirs divins et de nouveaux échanges avec les personnages.</p>
<p>L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Combats rapides</li>
  <li>Tentatives renouvelées</li>
  <li>Dons des divinités</li>
  <li>Progression entre les parcours</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Hades</li>
  <li><strong>Catégorie :</strong> Action</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 019. Hollow Knight
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Hollow Knight', 5, 198000, NULL,
  '<h2>Présentation</h2>
<p>Explorez les ruines d’Hallownest avec un petit chevalier armé d’un aiguillon. Les capacités découvertes ouvrent des passages jusque-là inaccessibles et relient les zones d’un royaume souterrain.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Exploration interconnectée</li>
  <li>Plateforme en deux dimensions</li>
  <li>Combats de boss</li>
  <li>Charmes et nouvelles capacités</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Hollow Knight</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i3-6100 ou AMD FX-6300</li>
  <li><strong>Mémoire vive :</strong> 4 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 750 Ti ou AMD Radeon R7 260X</li>
  <li><strong>Mémoire vidéo :</strong> 2 Go</li>
  <li><strong>Stockage libre :</strong> 10 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 2600</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1060 ou AMD Radeon RX 580</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 15 Go sur SSD</li>
</ul>',
  1
);


-- 020. Celeste
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Celeste', 3, 235000, NULL,
  '<h2>Présentation</h2>
<p>Aidez Madeline à gravir une montagne à travers des niveaux de plateforme précis. Les sauts, les accélérations aériennes et les murs servent à franchir des salles où chaque mouvement compte.</p>
<p>Les premières parties servent à découvrir les commandes et à comprendre les enchaînements. La répétition permet ensuite de gagner en régularité, d’améliorer la précision et d’identifier les passages où une autre approche serait plus efficace. Chaque tentative est une occasion d’affiner ses repères et de mieux maîtriser les possibilités du jeu.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Plateforme de précision</li>
  <li>Défis par salle</li>
  <li>Collectibles facultatifs</li>
  <li>Modes d’assistance</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Celeste</li>
  <li><strong>Catégorie :</strong> Arcade</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i3-6100 ou AMD FX-6300</li>
  <li><strong>Mémoire vive :</strong> 4 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 750 Ti ou AMD Radeon R7 260X</li>
  <li><strong>Mémoire vidéo :</strong> 2 Go</li>
  <li><strong>Stockage libre :</strong> 10 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 2600</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1060 ou AMD Radeon RX 580</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 15 Go sur SSD</li>
</ul>',
  1
);


-- 021. Valheim
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Valheim', 6, 272000, NULL,
  '<h2>Présentation</h2>
<p>Un guerrier viking doit survivre dans un monde qui mêle forêts, montagnes et mers. L’installation d’une base, la fabrication d’outils et les expéditions préparent les affrontements contre les gardiens des différents biomes.</p>
<p>L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Survie nordique</li>
  <li>Construction de bâtiments</li>
  <li>Navigation et exploration</li>
  <li>Artisanat et progression</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Valheim</li>
  <li><strong>Catégorie :</strong> Simulation</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 022. Ori and the Blind Forest
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Ori and the Blind Forest', 5, 39000, NULL,
  '<h2>Présentation</h2>
<p>Parcourez la forêt de Nibel dans une aventure de plateforme centrée sur les déplacements et la découverte. De nouvelles capacités permettent d’atteindre des zones cachées et de surmonter des séquences plus techniques.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Plateforme fluide</li>
  <li>Exploration de la forêt</li>
  <li>Capacités de déplacement</li>
  <li>Secrets à découvrir</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Ori and the Blind Forest</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 023. Cuphead
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Cuphead', 3, 76000, NULL,
  '<h2>Présentation</h2>
<p>Cuphead et Mugman affrontent une succession de personnages extravagants dans un univers inspiré des dessins animés anciens. L’observation des attaques et le choix des armes sont essentiels pour progresser.</p>
<p>Les premières parties servent à découvrir les commandes et à comprendre les enchaînements. La répétition permet ensuite de gagner en régularité, d’améliorer la précision et d’identifier les passages où une autre approche serait plus efficace. Chaque tentative est une occasion d’affiner ses repères et de mieux maîtriser les possibilités du jeu.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Combats de boss</li>
  <li>Niveaux de course et de tir</li>
  <li>Parades et esquives</li>
  <li>Coopération locale</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Cuphead</li>
  <li><strong>Catégorie :</strong> Arcade</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i3-6100 ou AMD FX-6300</li>
  <li><strong>Mémoire vive :</strong> 4 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 750 Ti ou AMD Radeon R7 260X</li>
  <li><strong>Mémoire vidéo :</strong> 2 Go</li>
  <li><strong>Stockage libre :</strong> 10 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 2600</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1060 ou AMD Radeon RX 580</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 15 Go sur SSD</li>
</ul>',
  1
);


-- 024. Dead Cells
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Dead Cells', 1, 113000, NULL,
  '<h2>Présentation</h2>
<p>Traversez les couloirs d’une île hostile en combinant armes de mêlée, tirs et compétences. Les parcours changent entre les tentatives et les améliorations débloquent de nouvelles possibilités d’exploration.</p>
<p>L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Action rapide</li>
  <li>Parcours renouvelés</li>
  <li>Armes et compétences</li>
  <li>Déblocages permanents</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Dead Cells</li>
  <li><strong>Catégorie :</strong> Action</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i3-6100 ou AMD FX-6300</li>
  <li><strong>Mémoire vive :</strong> 4 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 750 Ti ou AMD Radeon R7 260X</li>
  <li><strong>Mémoire vidéo :</strong> 2 Go</li>
  <li><strong>Stockage libre :</strong> 10 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 2600</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1060 ou AMD Radeon RX 580</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 15 Go sur SSD</li>
</ul>',
  1
);


-- 025. The Binding of Isaac: Rebirth
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'The Binding of Isaac: Rebirth', 3, 150000, NULL,
  '<h2>Présentation</h2>
<p>Explorez des salles générées à chaque partie en récupérant des objets qui modifient vos attaques et vos possibilités de survie. Les combinaisons obtenues peuvent transformer complètement la manière de jouer.</p>
<p>Les premières parties servent à découvrir les commandes et à comprendre les enchaînements. La répétition permet ensuite de gagner en régularité, d’améliorer la précision et d’identifier les passages où une autre approche serait plus efficace. Chaque tentative est une occasion d’affiner ses repères et de mieux maîtriser les possibilités du jeu.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Donjons aléatoires</li>
  <li>Synergies d’objets</li>
  <li>Boss et personnages</li>
  <li>Secrets et parcours alternatifs</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> The Binding of Isaac: Rebirth</li>
  <li><strong>Catégorie :</strong> Arcade</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i3-6100 ou AMD FX-6300</li>
  <li><strong>Mémoire vive :</strong> 4 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 750 Ti ou AMD Radeon R7 260X</li>
  <li><strong>Mémoire vidéo :</strong> 2 Go</li>
  <li><strong>Stockage libre :</strong> 10 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 2600</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1060 ou AMD Radeon RX 580</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 15 Go sur SSD</li>
</ul>',
  1
);


-- 026. Balatro
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Balatro', 9, 187000, NULL,
  '<h2>Présentation</h2>
<p>Formez des mains de poker pour atteindre des objectifs de score, puis modifiez les règles grâce à des jokers et des cartes spéciales. Chaque parcours demande d’organiser ses multiplicateurs et ses ressources.</p>
<p>Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Combinaisons de cartes</li>
  <li>Jokers et multiplicateurs</li>
  <li>Gestion des mises</li>
  <li>Défis de score</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Balatro</li>
  <li><strong>Catégorie :</strong> Stratégie</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i3-6100 ou AMD FX-6300</li>
  <li><strong>Mémoire vive :</strong> 4 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 750 Ti ou AMD Radeon R7 260X</li>
  <li><strong>Mémoire vidéo :</strong> 2 Go</li>
  <li><strong>Stockage libre :</strong> 10 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 2600</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1060 ou AMD Radeon RX 580</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 15 Go sur SSD</li>
</ul>',
  1
);


-- 027. Risk of Rain 2
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Risk of Rain 2', 1, 224000, NULL,
  '<h2>Présentation</h2>
<p>Survivez sur une planète inconnue en affrontant des vagues d’ennemis de plus en plus puissantes. Les objets récupérés se combinent avec les capacités de votre survivant pour créer des stratégies très différentes.</p>
<p>L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Action en trois dimensions</li>
  <li>Accumulation d’objets</li>
  <li>Survivants spécialisés</li>
  <li>Difficulté progressive</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Risk of Rain 2</li>
  <li><strong>Catégorie :</strong> Action</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 028. Deep Rock Galactic
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Deep Rock Galactic', 2, 261000, NULL,
  '<h2>Présentation</h2>
<p>Une équipe de nains mineurs explore des cavernes extraterrestres pour accomplir des contrats. Le forage, la collecte et la défense des positions demandent de coordonner les outils et les compétences de chaque classe.</p>
<p>Le placement, la visibilité et la gestion des ressources structurent les affrontements. Repérez les accès, utilisez les obstacles et changez de position lorsque la situation l’exige. La découverte des armes et des outils disponibles permet de construire une approche adaptée aux espaces traversés plutôt que de conserver les mêmes habitudes partout.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Exploration de cavernes</li>
  <li>Classes complémentaires</li>
  <li>Objectifs de collecte</li>
  <li>Coopération et extraction</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Deep Rock Galactic</li>
  <li><strong>Catégorie :</strong> FPS</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 029. Satisfactory
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Satisfactory', 6, 298000, NULL,
  '<h2>Présentation</h2>
<p>Construisez une usine en trois dimensions sur une planète à explorer. Reliez les gisements aux lignes de production et adaptez vos installations pour fabriquer des composants de plus en plus complexes.</p>
<p>L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Construction à la première personne</li>
  <li>Production automatisée</li>
  <li>Transport de ressources</li>
  <li>Exploration industrielle</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Satisfactory</li>
  <li><strong>Catégorie :</strong> Simulation</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 030. RimWorld
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'RimWorld', 6, 65000, NULL,
  '<h2>Présentation</h2>
<p>Gérez une colonie dont les habitants possèdent leurs propres compétences, besoins et relations. La construction, les réserves et les événements imprévus créent des histoires de survie différentes d’une partie à l’autre.</p>
<p>L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Gestion de colonie</li>
  <li>Personnages individualisés</li>
  <li>Construction et ressources</li>
  <li>Événements narratifs</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> RimWorld</li>
  <li><strong>Catégorie :</strong> Simulation</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i3-6100 ou AMD FX-6300</li>
  <li><strong>Mémoire vive :</strong> 4 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 750 Ti ou AMD Radeon R7 260X</li>
  <li><strong>Mémoire vidéo :</strong> 2 Go</li>
  <li><strong>Stockage libre :</strong> 10 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 2600</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1060 ou AMD Radeon RX 580</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 15 Go sur SSD</li>
</ul>',
  1
);


-- 031. Cities: Skylines
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Cities: Skylines', 6, 102000, NULL,
  '<h2>Présentation</h2>
<p>Dessinez les quartiers, les routes et les services d’une ville qui se développe selon vos choix. La circulation, les finances et les besoins des habitants doivent être conciliés pour maintenir son fonctionnement.</p>
<p>L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Urbanisme</li>
  <li>Gestion des transports</li>
  <li>Services publics</li>
  <li>Budget municipal</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Cities: Skylines</li>
  <li><strong>Catégorie :</strong> Simulation</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 032. Planet Coaster
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Planet Coaster', 6, 139000, NULL,
  '<h2>Présentation</h2>
<p>Imaginez un parc d’attractions en construisant des montagnes russes, des décors et des espaces de service. L’équilibre entre créativité, fréquentation et coûts de fonctionnement guide les décisions de gestion.</p>
<p>L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Construction d’attractions</li>
  <li>Éditeur de parcours</li>
  <li>Décoration des espaces</li>
  <li>Gestion du parc</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Planet Coaster</li>
  <li><strong>Catégorie :</strong> Simulation</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 033. Euro Truck Simulator 2
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Euro Truck Simulator 2', 6, 176000, NULL,
  '<h2>Présentation</h2>
<p>Transportez des marchandises entre des villes européennes au volant de votre camion. Les missions permettent de développer une entreprise, d’acquérir des véhicules et de choisir de nouveaux itinéraires.</p>
<p>L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Conduite de poids lourds</li>
  <li>Livraisons routières</li>
  <li>Gestion d’entreprise</li>
  <li>Personnalisation du camion</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Euro Truck Simulator 2</li>
  <li><strong>Catégorie :</strong> Simulation</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 034. Farming Simulator 22
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Farming Simulator 22', 6, 213000, NULL,
  '<h2>Présentation</h2>
<p>Développez une exploitation agricole en cultivant des champs et en organisant les travaux saisonniers. Les machines, l’élevage et les chaînes de production permettent de diversifier progressivement les revenus.</p>
<p>L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Travaux agricoles</li>
  <li>Élevage</li>
  <li>Machines spécialisées</li>
  <li>Chaînes de production</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Farming Simulator 22</li>
  <li><strong>Catégorie :</strong> Simulation</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 035. Raft
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Raft', 6, 250000, NULL,
  '<h2>Présentation</h2>
<p>Survivez sur un radeau à agrandir en récupérant les ressources transportées par l’océan. L’exploration d’îles et d’installations abandonnées apporte de nouveaux matériaux et des indices sur le monde environnant.</p>
<p>L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Construction du radeau</li>
  <li>Gestion de la faim et de la soif</li>
  <li>Exploration maritime</li>
  <li>Fabrication d’équipement</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Raft</li>
  <li><strong>Catégorie :</strong> Simulation</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 036. Subnautica
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Subnautica', 5, 287000, NULL,
  '<h2>Présentation</h2>
<p>Après un accident, explorez les profondeurs d’une planète océanique pour comprendre ce qui vous est arrivé. La fabrication de matériel et de véhicules permet de descendre vers des environnements plus exigeants.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Exploration sous-marine</li>
  <li>Gestion de l’oxygène</li>
  <li>Construction de bases</li>
  <li>Véhicules et recherche</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Subnautica</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 037. Don’t Starve
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Don’t Starve', 6, 54000, NULL,
  '<h2>Présentation</h2>
<p>Survivez dans un monde étrange en préparant nourriture, outils et abri avant la nuit. Les changements de saison et les créatures rencontrées obligent à anticiper les dangers et à utiliser les ressources avec soin.</p>
<p>L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Survie saisonnière</li>
  <li>Artisanat</li>
  <li>Gestion de la lumière</li>
  <li>Exploration et collecte</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Don’t Starve</li>
  <li><strong>Catégorie :</strong> Simulation</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i3-6100 ou AMD FX-6300</li>
  <li><strong>Mémoire vive :</strong> 4 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 750 Ti ou AMD Radeon R7 260X</li>
  <li><strong>Mémoire vidéo :</strong> 2 Go</li>
  <li><strong>Stockage libre :</strong> 10 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 2600</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1060 ou AMD Radeon RX 580</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 15 Go sur SSD</li>
</ul>',
  1
);


-- 038. Don’t Starve Together
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Don’t Starve Together', 6, 91000, NULL,
  '<h2>Présentation</h2>
<p>Affrontez à plusieurs les contraintes d’un monde de survie où la nourriture, la chaleur et la lumière ne sont jamais acquises. Les personnages et leurs particularités permettent de répartir les tâches au sein du groupe.</p>
<p>L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Survie collective</li>
  <li>Personnages spécialisés</li>
  <li>Construction du camp</li>
  <li>Événements saisonniers</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Don’t Starve Together</li>
  <li><strong>Catégorie :</strong> Simulation</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i3-6100 ou AMD FX-6300</li>
  <li><strong>Mémoire vive :</strong> 4 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 750 Ti ou AMD Radeon R7 260X</li>
  <li><strong>Mémoire vidéo :</strong> 2 Go</li>
  <li><strong>Stockage libre :</strong> 10 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 2600</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1060 ou AMD Radeon RX 580</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 15 Go sur SSD</li>
</ul>',
  1
);


-- 039. Project Zomboid
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Project Zomboid', 6, 128000, NULL,
  '<h2>Présentation</h2>
<p>Tentez de survivre dans une région envahie de zombies en gérant vos besoins et vos déplacements. Les fouilles, les blessures, la discrétion et l’organisation d’un refuge composent une simulation de survie détaillée.</p>
<p>L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Gestion des besoins</li>
  <li>Exploration de bâtiments</li>
  <li>Compétences de survie</li>
  <li>Construction et sécurisation</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Project Zomboid</li>
  <li><strong>Catégorie :</strong> Simulation</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 040. Sons of the Forest
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Sons of the Forest', 6, 165000, NULL,
  '<h2>Présentation</h2>
<p>Explorez une île isolée en réunissant les ressources nécessaires à votre survie. Le campement, les compagnons et les expéditions souterraines permettent d’organiser la recherche et de préparer les dangers à venir.</p>
<p>L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Survie insulaire</li>
  <li>Construction de bases</li>
  <li>Compagnons</li>
  <li>Exploration souterraine</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Sons of the Forest</li>
  <li><strong>Catégorie :</strong> Simulation</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10 ou Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 1600</li>
  <li><strong>Mémoire vive :</strong> 12 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1660 ou AMD Radeon RX 5500 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 80 Go sur SSD</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-12700 ou AMD Ryzen 7 5800X</li>
  <li><strong>Mémoire vive :</strong> 32 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 3070 ou AMD Radeon RX 6800</li>
  <li><strong>Mémoire vidéo :</strong> 8 Go ou plus</li>
  <li><strong>Stockage libre :</strong> 100 Go sur SSD</li>
</ul>',
  1
);


-- 041. Lethal Company
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Lethal Company', 5, 202000, NULL,
  '<h2>Présentation</h2>
<p>Récupérez des objets dans des installations abandonnées pour remplir les objectifs d’une entreprise. La coordination de l’équipe et l’évaluation des risques deviennent essentielles lorsque les expéditions se prolongent.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Exploration en équipe</li>
  <li>Récupération d’objets</li>
  <li>Objectifs de collecte</li>
  <li>Gestion du risque</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Lethal Company</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 042. Phasmophobia
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Phasmophobia', 5, 239000, NULL,
  '<h2>Présentation</h2>
<p>Enquêtez dans des lieux hantés en utilisant des instruments pour identifier les manifestations présentes. Les observations doivent être croisées avec les indices recueillis avant de tirer une conclusion.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Enquêtes paranormales</li>
  <li>Collecte d’indices</li>
  <li>Équipement spécialisé</li>
  <li>Coordination de l’équipe</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Phasmophobia</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 043. Dying Light 2 Stay Human
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Dying Light 2 Stay Human', 1, 276000, NULL,
  '<h2>Présentation</h2>
<p>Traversez une ville où les factions se disputent les ressources et les quartiers. Le parkour, les combats et les décisions de mission déterminent votre manière de progresser dans les différents secteurs.</p>
<p>L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Déplacements acrobatiques</li>
  <li>Décisions de mission</li>
  <li>Exploration verticale</li>
  <li>Amélioration des compétences</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Dying Light 2 Stay Human</li>
  <li><strong>Catégorie :</strong> Action</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10 ou Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 1600</li>
  <li><strong>Mémoire vive :</strong> 12 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1660 ou AMD Radeon RX 5500 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 80 Go sur SSD</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-12700 ou AMD Ryzen 7 5800X</li>
  <li><strong>Mémoire vive :</strong> 32 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 3070 ou AMD Radeon RX 6800</li>
  <li><strong>Mémoire vidéo :</strong> 8 Go ou plus</li>
  <li><strong>Stockage libre :</strong> 100 Go sur SSD</li>
</ul>',
  1
);


-- 044. Left 4 Dead 2
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Left 4 Dead 2', 2, 43000, NULL,
  '<h2>Présentation</h2>
<p>Un groupe de survivants doit traverser des campagnes remplies d’infectés pour atteindre des zones d’évacuation. Les armes, les soins et les positions défensives se gèrent en équipe pour conserver une chance de sortir.</p>
<p>Le placement, la visibilité et la gestion des ressources structurent les affrontements. Repérez les accès, utilisez les obstacles et changez de position lorsque la situation l’exige. La découverte des armes et des outils disponibles permet de construire une approche adaptée aux espaces traversés plutôt que de conserver les mêmes habitudes partout.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Campagnes coopératives</li>
  <li>Objectifs de progression</li>
  <li>Gestion des soins</li>
  <li>Ennemis aux rôles distincts</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Left 4 Dead 2</li>
  <li><strong>Catégorie :</strong> FPS</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 045. Portal 2
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Portal 2', 5, 80000, NULL,
  '<h2>Présentation</h2>
<p>Retournez dans les installations d’Aperture Science pour résoudre des énigmes enrichies de nouveaux mécanismes. Les surfaces, les gels et les déplacements doivent être combinés pour franchir des salles toujours plus complexes.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Énigmes physiques</li>
  <li>Gels et mécanismes</li>
  <li>Campagne solo</li>
  <li>Parcours coopératif distinct</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Portal 2</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i3-6100 ou AMD FX-6300</li>
  <li><strong>Mémoire vive :</strong> 4 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 750 Ti ou AMD Radeon R7 260X</li>
  <li><strong>Mémoire vidéo :</strong> 2 Go</li>
  <li><strong>Stockage libre :</strong> 10 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 2600</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1060 ou AMD Radeon RX 580</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 15 Go sur SSD</li>
</ul>',
  1
);


-- 046. Half-Life
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Half-Life', 2, 117000, NULL,
  '<h2>Présentation</h2>
<p>Gordon Freeman doit quitter un centre de recherche après une expérience désastreuse. L’observation des lieux, la résolution de situations environnementales et les combats permettent de progresser à travers le complexe.</p>
<p>Le placement, la visibilité et la gestion des ressources structurent les affrontements. Repérez les accès, utilisez les obstacles et changez de position lorsque la situation l’exige. La découverte des armes et des outils disponibles permet de construire une approche adaptée aux espaces traversés plutôt que de conserver les mêmes habitudes partout.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Aventure à la première personne</li>
  <li>Exploration de laboratoires</li>
  <li>Énigmes environnementales</li>
  <li>Armes et ressources</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Half-Life</li>
  <li><strong>Catégorie :</strong> FPS</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i3-6100 ou AMD FX-6300</li>
  <li><strong>Mémoire vive :</strong> 4 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 750 Ti ou AMD Radeon R7 260X</li>
  <li><strong>Mémoire vidéo :</strong> 2 Go</li>
  <li><strong>Stockage libre :</strong> 10 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 2600</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1060 ou AMD Radeon RX 580</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 15 Go sur SSD</li>
</ul>',
  1
);


-- 047. Half-Life 2
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Half-Life 2', 2, 154000, NULL,
  '<h2>Présentation</h2>
<p>Rejoignez la résistance dans un monde dominé par le Cartel. Les déplacements, les affrontements et la manipulation d’objets grâce au pistolet antigravité rythment la traversée des villes et des zones industrielles.</p>
<p>Le placement, la visibilité et la gestion des ressources structurent les affrontements. Repérez les accès, utilisez les obstacles et changez de position lorsque la situation l’exige. La découverte des armes et des outils disponibles permet de construire une approche adaptée aux espaces traversés plutôt que de conserver les mêmes habitudes partout.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Campagne scénarisée</li>
  <li>Interactions physiques</li>
  <li>Véhicules</li>
  <li>Pistolet antigravité</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Half-Life 2</li>
  <li><strong>Catégorie :</strong> FPS</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i3-6100 ou AMD FX-6300</li>
  <li><strong>Mémoire vive :</strong> 4 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 750 Ti ou AMD Radeon R7 260X</li>
  <li><strong>Mémoire vidéo :</strong> 2 Go</li>
  <li><strong>Stockage libre :</strong> 10 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 2600</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1060 ou AMD Radeon RX 580</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 15 Go sur SSD</li>
</ul>',
  1
);


-- 048. DOOM Eternal
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'DOOM Eternal', 2, 191000, NULL,
  '<h2>Présentation</h2>
<p>Enchaînez déplacements, changements d’armes et récupération de ressources dans des arènes exigeantes. Chaque adversaire demande de reconnaître ses attaques et de choisir les outils les plus efficaces pour garder l’avantage.</p>
<p>Le placement, la visibilité et la gestion des ressources structurent les affrontements. Repérez les accès, utilisez les obstacles et changez de position lorsque la situation l’exige. La découverte des armes et des outils disponibles permet de construire une approche adaptée aux espaces traversés plutôt que de conserver les mêmes habitudes partout.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Gestion des ressources</li>
  <li>Mobilité avancée</li>
  <li>Faiblesses des ennemis</li>
  <li>Défis d’arène</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> DOOM Eternal</li>
  <li><strong>Catégorie :</strong> FPS</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 049. Titanfall 2
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Titanfall 2', 2, 228000, NULL,
  '<h2>Présentation</h2>
<p>Un pilote et son Titan apprennent à coopérer au cours d’une campagne de science-fiction. Les déplacements sur les murs et les affrontements à bord d’un robot géant créent deux rythmes de jeu complémentaires.</p>
<p>Le placement, la visibilité et la gestion des ressources structurent les affrontements. Repérez les accès, utilisez les obstacles et changez de position lorsque la situation l’exige. La découverte des armes et des outils disponibles permet de construire une approche adaptée aux espaces traversés plutôt que de conserver les mêmes habitudes partout.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Campagne solo</li>
  <li>Course sur les murs</li>
  <li>Combats de Titans</li>
  <li>Mobilité et verticalité</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Titanfall 2</li>
  <li><strong>Catégorie :</strong> FPS</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 050. Ready or Not
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Ready or Not', 2, 265000, NULL,
  '<h2>Présentation</h2>
<p>Dirigez une unité d’intervention dans des environnements qui demandent une progression prudente. Les ordres, l’observation et les outils spécialisés servent à sécuriser des zones tout en limitant les risques.</p>
<p>Le placement, la visibilité et la gestion des ressources structurent les affrontements. Repérez les accès, utilisez les obstacles et changez de position lorsque la situation l’exige. La découverte des armes et des outils disponibles permet de construire une approche adaptée aux espaces traversés plutôt que de conserver les mêmes habitudes partout.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Interventions tactiques</li>
  <li>Progression en équipe</li>
  <li>Équipement spécialisé</li>
  <li>Planification des entrées</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Ready or Not</li>
  <li><strong>Catégorie :</strong> FPS</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10 ou Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 1600</li>
  <li><strong>Mémoire vive :</strong> 12 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1660 ou AMD Radeon RX 5500 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 80 Go sur SSD</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-12700 ou AMD Ryzen 7 5800X</li>
  <li><strong>Mémoire vive :</strong> 32 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 3070 ou AMD Radeon RX 6800</li>
  <li><strong>Mémoire vidéo :</strong> 8 Go ou plus</li>
  <li><strong>Stockage libre :</strong> 100 Go sur SSD</li>
</ul>',
  1
);


-- 051. BioShock
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'BioShock', 2, 302000, NULL,
  '<h2>Présentation</h2>
<p>Découvrez Rapture, une cité sous-marine dont les ambitions ont tourné au désastre. Les armes et les pouvoirs génétiques se combinent pour explorer des espaces où chaque rencontre apporte des éléments sur l’histoire du lieu.</p>
<p>Le placement, la visibilité et la gestion des ressources structurent les affrontements. Repérez les accès, utilisez les obstacles et changez de position lorsque la situation l’exige. La découverte des armes et des outils disponibles permet de construire une approche adaptée aux espaces traversés plutôt que de conserver les mêmes habitudes partout.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Exploration de Rapture</li>
  <li>Pouvoirs génétiques</li>
  <li>Gestion des ressources</li>
  <li>Narration environnementale</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> BioShock</li>
  <li><strong>Catégorie :</strong> FPS</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 052. BioShock Infinite
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'BioShock Infinite', 2, 69000, NULL,
  '<h2>Présentation</h2>
<p>Booker DeWitt recherche Elizabeth dans Columbia, une cité suspendue dans les airs. Les déplacements entre les quartiers et les combats mêlent armes, pouvoirs et interactions avec une alliée centrale dans le récit.</p>
<p>Le placement, la visibilité et la gestion des ressources structurent les affrontements. Repérez les accès, utilisez les obstacles et changez de position lorsque la situation l’exige. La découverte des armes et des outils disponibles permet de construire une approche adaptée aux espaces traversés plutôt que de conserver les mêmes habitudes partout.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Ville aérienne</li>
  <li>Compétences spéciales</li>
  <li>Déplacements sur rails</li>
  <li>Aventure scénarisée</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> BioShock Infinite</li>
  <li><strong>Catégorie :</strong> FPS</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 053. Resident Evil 2
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Resident Evil 2', 5, 106000, NULL,
  '<h2>Présentation</h2>
<p>Explorez un commissariat et ses alentours alors que Raccoon City sombre dans le chaos. Les itinéraires, les énigmes et les ressources limitées doivent être gérés pour avancer sans se retrouver bloqué.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Exploration de bâtiments</li>
  <li>Énigmes</li>
  <li>Gestion de l’inventaire</li>
  <li>Parcours de personnages</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Resident Evil 2</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 054. Resident Evil 4
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Resident Evil 4', 1, 143000, NULL,
  '<h2>Présentation</h2>
<p>Leon Kennedy recherche une jeune femme disparue dans une région isolée. Les affrontements et les phases d’exploration demandent d’organiser l’inventaire et d’améliorer les armes en fonction des menaces.</p>
<p>L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Combats à la troisième personne</li>
  <li>Gestion de l’inventaire</li>
  <li>Amélioration des armes</li>
  <li>Exploration et énigmes</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Resident Evil 4</li>
  <li><strong>Catégorie :</strong> Action</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 055. Resident Evil 7 biohazard
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Resident Evil 7 biohazard', 5, 180000, NULL,
  '<h2>Présentation</h2>
<p>Ethan Winters explore une propriété inquiétante à la recherche de sa femme. Les lieux fermés, les objets à examiner et les munitions rares construisent une aventure centrée sur la survie et l’observation.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Exploration à la première personne</li>
  <li>Énigmes</li>
  <li>Inventaire limité</li>
  <li>Gestion des munitions</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Resident Evil 7 biohazard</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 056. Dark Souls III
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Dark Souls III', 8, 217000, NULL,
  '<h2>Présentation</h2>
<p>Traversez des royaumes en ruine pour retrouver les Seigneurs des Cendres. Le choix de l’équipement, la gestion de l’endurance et l’observation des attaques déterminent la progression dans les zones et les combats.</p>
<p>Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Création de personnage</li>
  <li>Combats exigeants</li>
  <li>Armes et magie</li>
  <li>Exploration de zones reliées</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Dark Souls III</li>
  <li><strong>Catégorie :</strong> RPG</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 057. Dark Souls: Remastered
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Dark Souls: Remastered', 8, 254000, NULL,
  '<h2>Présentation</h2>
<p>Découvrez Lordran et ses chemins entrelacés en progressant depuis un refuge fragile vers des territoires hostiles. Les raccourcis, les améliorations d’équipement et les rencontres donnent du sens à chaque détour.</p>
<p>Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Monde interconnecté</li>
  <li>Raccourcis à découvrir</li>
  <li>Gestion de l’endurance</li>
  <li>Progression de personnage</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Dark Souls: Remastered</li>
  <li><strong>Catégorie :</strong> RPG</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 058. The Elder Scrolls V: Skyrim Special Edition
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'The Elder Scrolls V: Skyrim Special Edition', 8, 291000, NULL,
  '<h2>Présentation</h2>
<p>Créez un personnage et parcourez les provinces de Bordeciel à travers quêtes, donjons et villes. Les compétences progressent selon vos pratiques et permettent de développer un aventurier spécialisé ou polyvalent.</p>
<p>Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Exploration de Bordeciel</li>
  <li>Quêtes de guildes</li>
  <li>Magie et artisanat</li>
  <li>Développement des compétences</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> The Elder Scrolls V: Skyrim Special Edition</li>
  <li><strong>Catégorie :</strong> RPG</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 059. Fallout: New Vegas
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Fallout: New Vegas', 8, 58000, NULL,
  '<h2>Présentation</h2>
<p>Un coursier se retrouve au centre de rivalités autour de New Vegas et du désert du Mojave. Les compétences sociales et les décisions de faction offrent plusieurs façons d’aborder les missions.</p>
<p>Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Dialogues à choix</li>
  <li>Réputation des factions</li>
  <li>Exploration du Mojave</li>
  <li>Compétences et spécialisations</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Fallout: New Vegas</li>
  <li><strong>Catégorie :</strong> RPG</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 060. Mass Effect Legendary Edition
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Mass Effect Legendary Edition', 8, 95000, NULL,
  '<h2>Présentation</h2>
<p>Retrouvez le commandant Shepard dans une aventure spatiale réunissant les trois premiers Mass Effect. Les missions, les dialogues et les liens avec l’équipage accompagnent une menace à l’échelle de la galaxie.</p>
<p>Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Trilogie remastérisée</li>
  <li>Choix de dialogue</li>
  <li>Compagnons</li>
  <li>Exploration et missions</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Mass Effect Legendary Edition</li>
  <li><strong>Catégorie :</strong> RPG</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 061. Dragon Age: Inquisition
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Dragon Age: Inquisition', 8, 132000, NULL,
  '<h2>Présentation</h2>
<p>Constituez l’Inquisition pour répondre à une crise qui bouleverse les royaumes de Thédas. Les compagnons, les expéditions et les décisions politiques soutiennent la progression d’un groupe aux compétences complémentaires.</p>
<p>Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Création de personnage</li>
  <li>Équipe de compagnons</li>
  <li>Décisions de récit</li>
  <li>Exploration de régions</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Dragon Age: Inquisition</li>
  <li><strong>Catégorie :</strong> RPG</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 062. Disco Elysium
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Disco Elysium', 8, 169000, NULL,
  '<h2>Présentation</h2>
<p>Un détective tente de résoudre une affaire tout en reconstituant sa propre identité. Les compétences prennent la forme de voix intérieures et influencent les dialogues, les observations et les conclusions possibles.</p>
<p>Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Enquête narrative</li>
  <li>Dialogues approfondis</li>
  <li>Compétences de personnalité</li>
  <li>Choix et conséquences</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Disco Elysium</li>
  <li><strong>Catégorie :</strong> RPG</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 063. Undertale
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Undertale', 8, 206000, NULL,
  '<h2>Présentation</h2>
<p>Traversez un monde souterrain habité par des monstres dont les rencontres ne se résolvent pas toujours par le combat. Les dialogues et les décisions du joueur influencent le déroulement de l’aventure.</p>
<p>Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Rencontres à choix</li>
  <li>Esquives en combat</li>
  <li>Personnages marquants</li>
  <li>Conséquences des décisions</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Undertale</li>
  <li><strong>Catégorie :</strong> RPG</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i3-6100 ou AMD FX-6300</li>
  <li><strong>Mémoire vive :</strong> 4 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 750 Ti ou AMD Radeon R7 260X</li>
  <li><strong>Mémoire vidéo :</strong> 2 Go</li>
  <li><strong>Stockage libre :</strong> 10 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 2600</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1060 ou AMD Radeon RX 580</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 15 Go sur SSD</li>
</ul>',
  1
);


-- 064. NieR:Automata
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'NieR:Automata', 8, 243000, NULL,
  '<h2>Présentation</h2>
<p>Des androïdes parcourent une Terre abandonnée par l’humanité et occupée par des machines. L’action, l’exploration et les changements de point de vue accompagnent une histoire qui se découvre progressivement.</p>
<p>Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Combats d’action</li>
  <li>Exploration de zones</li>
  <li>Personnalisation par puces</li>
  <li>Récit à plusieurs perspectives</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> NieR:Automata</li>
  <li><strong>Catégorie :</strong> RPG</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 065. Monster Hunter Rise
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Monster Hunter Rise', 8, 280000, NULL,
  '<h2>Présentation</h2>
<p>Défendez le village de Kamura en partant chasser des monstres dans des environnements variés. Le Filoptère apporte de nouvelles possibilités de déplacement et permet de relier les actions pendant les combats.</p>
<p>Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Chasses et quêtes</li>
  <li>Mobilité au Filoptère</li>
  <li>Compagnons</li>
  <li>Amélioration des armes</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Monster Hunter Rise</li>
  <li><strong>Catégorie :</strong> RPG</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 066. God of War
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'God of War', 1, 47000, NULL,
  '<h2>Présentation</h2>
<p>Kratos et Atreus traversent les territoires de la mythologie nordique au cours d’un voyage familial. Les combats rapprochés, les énigmes et l’exploration développent les compétences des deux personnages.</p>
<p>L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Aventure scénarisée</li>
  <li>Combats à la hache</li>
  <li>Énigmes environnementales</li>
  <li>Progression d’équipement</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> God of War</li>
  <li><strong>Catégorie :</strong> Action</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10 ou Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 1600</li>
  <li><strong>Mémoire vive :</strong> 12 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1660 ou AMD Radeon RX 5500 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 80 Go sur SSD</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-12700 ou AMD Ryzen 7 5800X</li>
  <li><strong>Mémoire vive :</strong> 32 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 3070 ou AMD Radeon RX 6800</li>
  <li><strong>Mémoire vidéo :</strong> 8 Go ou plus</li>
  <li><strong>Stockage libre :</strong> 100 Go sur SSD</li>
</ul>',
  1
);


-- 067. Horizon Forbidden West
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Horizon Forbidden West', 1, 84000, NULL,
  '<h2>Présentation</h2>
<p>Aloy voyage vers de nouvelles régions pour comprendre une menace qui affecte les écosystèmes. L’exploration verticale et sous-marine complète des combats contre des machines dont il faut analyser les composants.</p>
<p>L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Exploration de l’Ouest</li>
  <li>Machines et points faibles</li>
  <li>Déplacements variés</li>
  <li>Progression de compétences</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Horizon Forbidden West</li>
  <li><strong>Catégorie :</strong> Action</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10 ou Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 1600</li>
  <li><strong>Mémoire vive :</strong> 12 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1660 ou AMD Radeon RX 5500 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 80 Go sur SSD</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-12700 ou AMD Ryzen 7 5800X</li>
  <li><strong>Mémoire vive :</strong> 32 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 3070 ou AMD Radeon RX 6800</li>
  <li><strong>Mémoire vidéo :</strong> 8 Go ou plus</li>
  <li><strong>Stockage libre :</strong> 100 Go sur SSD</li>
</ul>',
  1
);


-- 068. Marvel’s Spider-Man Remastered
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Marvel’s Spider-Man Remastered', 1, 121000, NULL,
  '<h2>Présentation</h2>
<p>Parcourez Manhattan en vous balançant entre les immeubles aux commandes de Peter Parker. Les missions et les activités urbaines alternent avec des combats où la mobilité et les gadgets occupent une place centrale.</p>
<p>L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Déplacements à la toile</li>
  <li>Combats acrobatiques</li>
  <li>Gadgets</li>
  <li>Exploration de Manhattan</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Marvel’s Spider-Man Remastered</li>
  <li><strong>Catégorie :</strong> Action</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10 ou Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 1600</li>
  <li><strong>Mémoire vive :</strong> 12 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1660 ou AMD Radeon RX 5500 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 80 Go sur SSD</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-12700 ou AMD Ryzen 7 5800X</li>
  <li><strong>Mémoire vive :</strong> 32 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 3070 ou AMD Radeon RX 6800</li>
  <li><strong>Mémoire vidéo :</strong> 8 Go ou plus</li>
  <li><strong>Stockage libre :</strong> 100 Go sur SSD</li>
</ul>',
  1
);


-- 069. Marvel’s Spider-Man: Miles Morales
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Marvel’s Spider-Man: Miles Morales', 1, 158000, NULL,
  '<h2>Présentation</h2>
<p>Miles Morales apprend à défendre sa ville tout en développant ses propres capacités. Les déplacements et les combats associent les techniques de Spider-Man à de nouveaux pouvoirs et à une approche plus discrète.</p>
<p>L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Pouvoirs bioélectriques</li>
  <li>Camouflage</li>
  <li>Déplacements urbains</li>
  <li>Missions scénarisées</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Marvel’s Spider-Man: Miles Morales</li>
  <li><strong>Catégorie :</strong> Action</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10 ou Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 1600</li>
  <li><strong>Mémoire vive :</strong> 12 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1660 ou AMD Radeon RX 5500 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 80 Go sur SSD</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-12700 ou AMD Ryzen 7 5800X</li>
  <li><strong>Mémoire vive :</strong> 32 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 3070 ou AMD Radeon RX 6800</li>
  <li><strong>Mémoire vidéo :</strong> 8 Go ou plus</li>
  <li><strong>Stockage libre :</strong> 100 Go sur SSD</li>
</ul>',
  1
);


-- 070. Batman: Arkham City
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Batman: Arkham City', 1, 195000, NULL,
  '<h2>Présentation</h2>
<p>Explorez un quartier transformé en prison à ciel ouvert au cœur de Gotham. Les déplacements en planant et les gadgets permettent d’alterner enquêtes, combats et infiltration au fil des missions.</p>
<p>L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Exploration urbaine</li>
  <li>Déplacements en planant</li>
  <li>Enquêtes</li>
  <li>Combats et infiltration</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Batman: Arkham City</li>
  <li><strong>Catégorie :</strong> Action</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 071. Batman: Arkham Knight
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Batman: Arkham Knight', 1, 232000, NULL,
  '<h2>Présentation</h2>
<p>Batman affronte une crise majeure dans les rues de Gotham. Les déplacements, les enquêtes et les affrontements sont complétés par l’utilisation de la Batmobile dans plusieurs situations de l’aventure.</p>
<p>L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Gotham en monde ouvert</li>
  <li>Batmobile</li>
  <li>Combats et gadgets</li>
  <li>Enquêtes et missions</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Batman: Arkham Knight</li>
  <li><strong>Catégorie :</strong> Action</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 072. Assassin’s Creed Origins
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Assassin’s Creed Origins', 1, 269000, NULL,
  '<h2>Présentation</h2>
<p>Bayek traverse l’Égypte ancienne pour mener une enquête personnelle au milieu de tensions politiques. L’exploration, les approches discrètes et le développement de l’équipement soutiennent les missions principales et secondaires.</p>
<p>L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Égypte ancienne</li>
  <li>Infiltration</li>
  <li>Équipement et niveaux</li>
  <li>Exploration de tombeaux</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Assassin’s Creed Origins</li>
  <li><strong>Catégorie :</strong> Action</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 073. Assassin’s Creed Valhalla
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Assassin’s Creed Valhalla', 8, 36000, NULL,
  '<h2>Présentation</h2>
<p>Eivor conduit un clan viking vers de nouvelles terres et cherche des alliances pour installer sa communauté. Les expéditions, l’exploration et le développement de la colonie accompagnent la progression du récit.</p>
<p>Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Alliances de régions</li>
  <li>Développement de colonie</li>
  <li>Exploration</li>
  <li>Combats et équipement</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Assassin’s Creed Valhalla</li>
  <li><strong>Catégorie :</strong> RPG</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 074. Tomb Raider
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Tomb Raider', 5, 73000, NULL,
  '<h2>Présentation</h2>
<p>Lara Croft doit survivre après un naufrage sur une île isolée. Les déplacements, les fouilles et l’amélioration du matériel accompagnent la découverte de lieux dont les dangers dépassent le simple accident.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Survie et exploration</li>
  <li>Déplacements acrobatiques</li>
  <li>Amélioration de l’équipement</li>
  <li>Énigmes de tombeaux</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Tomb Raider</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 075. Rise of the Tomb Raider
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Rise of the Tomb Raider', 5, 110000, NULL,
  '<h2>Présentation</h2>
<p>Lara poursuit les traces d’une cité perdue dans des environnements où la préparation est essentielle. Les expéditions associent collecte, exploration de ruines, affrontements et résolution d’énigmes.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Exploration de ruines</li>
  <li>Tombeaux facultatifs</li>
  <li>Artisanat</li>
  <li>Progression des outils</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Rise of the Tomb Raider</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 076. Uncharted: Legacy of Thieves Collection
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Uncharted: Legacy of Thieves Collection', 5, 147000, NULL,
  '<h2>Présentation</h2>
<p>Retrouvez Nathan Drake et Chloe Frazer dans deux aventures de chasse au trésor. L’exploration des ruines, les séquences d’escalade et les poursuites alternent avec des rencontres et des énigmes.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Deux aventures</li>
  <li>Exploration de ruines</li>
  <li>Escalade et déplacements</li>
  <li>Énigmes et action</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Uncharted: Legacy of Thieves Collection</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10 ou Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 1600</li>
  <li><strong>Mémoire vive :</strong> 12 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1660 ou AMD Radeon RX 5500 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 80 Go sur SSD</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-12700 ou AMD Ryzen 7 5800X</li>
  <li><strong>Mémoire vive :</strong> 32 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 3070 ou AMD Radeon RX 6800</li>
  <li><strong>Mémoire vidéo :</strong> 8 Go ou plus</li>
  <li><strong>Stockage libre :</strong> 100 Go sur SSD</li>
</ul>',
  1
);


-- 077. A Plague Tale: Innocence
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'A Plague Tale: Innocence', 5, 184000, NULL,
  '<h2>Présentation</h2>
<p>Amicia protège son frère Hugo à travers des villages et des campagnes traversés par une épidémie. La lumière, la discrétion et les objets disponibles servent à ouvrir des passages sans affronter directement chaque danger.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Aventure narrative</li>
  <li>Infiltration</li>
  <li>Énigmes de lumière</li>
  <li>Coopération entre personnages</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> A Plague Tale: Innocence</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 078. Hellblade: Senua’s Sacrifice
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Hellblade: Senua’s Sacrifice', 5, 221000, NULL,
  '<h2>Présentation</h2>
<p>Senua entreprend un voyage inspiré des mythes nordiques et de son expérience personnelle. Les combats, les perceptions et les énigmes visuelles composent une aventure centrée sur son point de vue.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Aventure narrative</li>
  <li>Combats à l’épée</li>
  <li>Énigmes visuelles</li>
  <li>Ambiance sonore</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Hellblade: Senua’s Sacrifice</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 079. Control
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Control', 1, 258000, NULL,
  '<h2>Présentation</h2>
<p>Jesse Faden explore le siège d’une agence dont les espaces échappent aux lois ordinaires. Les pouvoirs et l’arme de service se développent au fil d’enquêtes dans des bureaux et des secteurs transformés.</p>
<p>L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Pouvoirs surnaturels</li>
  <li>Exploration de l’agence</li>
  <li>Documents et enquêtes</li>
  <li>Amélioration des compétences</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Control</li>
  <li><strong>Catégorie :</strong> Action</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 080. Alan Wake
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Alan Wake', 5, 295000, NULL,
  '<h2>Présentation</h2>
<p>Un écrivain cherche sa femme dans une petite ville entourée de forêts. La lumière devient un outil central pour se défendre et comprendre les événements qui semblent suivre un récit qu’il ne maîtrise plus.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Aventure scénarisée</li>
  <li>Utilisation de la lumière</li>
  <li>Exploration de lieux</li>
  <li>Collecte de pages</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Alan Wake</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 081. Detroit: Become Human
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Detroit: Become Human', 5, 62000, NULL,
  '<h2>Présentation</h2>
<p>Suivez plusieurs androïdes dans une ville où leur place dans la société devient un sujet de conflit. Les observations et les choix de dialogue orientent des scènes dont les issues peuvent fortement varier.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Récits croisés</li>
  <li>Choix à conséquences</li>
  <li>Enquêtes de scène</li>
  <li>Parcours alternatifs</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Detroit: Become Human</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 082. Heavy Rain
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Heavy Rain', 5, 99000, NULL,
  '<h2>Présentation</h2>
<p>Plusieurs personnages cherchent à résoudre une affaire de disparition dans une ville pluvieuse. Les actions choisies dans chaque scène peuvent modifier les relations, les indices disponibles et les conclusions du récit.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Thriller interactif</li>
  <li>Plusieurs protagonistes</li>
  <li>Choix de scène</li>
  <li>Issues alternatives</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Heavy Rain</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 083. Life is Strange
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Life is Strange', 5, 136000, NULL,
  '<h2>Présentation</h2>
<p>Max retrouve son amie Chloe et découvre un pouvoir qui permet de revenir sur certains événements. Les dialogues et l’exploration d’un environnement scolaire conduisent à des décisions qui engagent les personnages.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Aventure narrative</li>
  <li>Choix de dialogue</li>
  <li>Manipulation du temps</li>
  <li>Exploration de lieux</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Life is Strange</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 084. Outer Wilds
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Outer Wilds', 5, 173000, NULL,
  '<h2>Présentation</h2>
<p>Explorez un petit système solaire pris dans une boucle temporelle. Les ruines et les phénomènes observés servent à comprendre les liens entre les planètes plutôt qu’à accumuler de l’équipement.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Exploration spatiale</li>
  <li>Enquête par indices</li>
  <li>Boucle temporelle</li>
  <li>Navigation entre planètes</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Outer Wilds</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 085. No Man’s Sky
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'No Man’s Sky', 5, 210000, NULL,
  '<h2>Présentation</h2>
<p>Voyagez entre des systèmes stellaires pour explorer des planètes, découvrir des ressources et améliorer votre équipement. La construction de bases et l’acquisition de vaisseaux permettent de développer votre manière de parcourir la galaxie.</p>
<p>La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Exploration de planètes</li>
  <li>Vaisseaux et équipement</li>
  <li>Construction de bases</li>
  <li>Commerce et ressources</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> No Man’s Sky</li>
  <li><strong>Catégorie :</strong> Aventure</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 086. Astroneer
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Astroneer', 6, 247000, NULL,
  '<h2>Présentation</h2>
<p>Explorez des planètes en modelant le terrain et en installant des équipements de recherche. Les ressources et les réseaux d’énergie permettent de développer des bases puis de préparer de nouvelles expéditions.</p>
<p>L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Déformation du terrain</li>
  <li>Construction de bases</li>
  <li>Réseaux d’énergie</li>
  <li>Exploration planétaire</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Astroneer</li>
  <li><strong>Catégorie :</strong> Simulation</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 087. Sid Meier’s Civilization VI
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Sid Meier’s Civilization VI', 9, 284000, NULL,
  '<h2>Présentation</h2>
<p>Faites évoluer une civilisation à travers les époques en choisissant ses villes, ses recherches et ses relations diplomatiques. Les décisions économiques, culturelles et militaires préparent différentes voies vers la victoire.</p>
<p>Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Stratégie au tour par tour</li>
  <li>Développement des villes</li>
  <li>Diplomatie</li>
  <li>Recherche et culture</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Sid Meier’s Civilization VI</li>
  <li><strong>Catégorie :</strong> Stratégie</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 088. Sid Meier’s Civilization V
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Sid Meier’s Civilization V', 9, 51000, NULL,
  '<h2>Présentation</h2>
<p>Conduisez une civilisation depuis ses premières villes jusqu’à une puissance mondiale. L’exploration de la carte, les recherches et les relations avec les voisins imposent de construire une stratégie sur le long terme.</p>
<p>Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Développement d’empire</li>
  <li>Exploration de carte</li>
  <li>Diplomatie</li>
  <li>Combats sur cases hexagonales</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Sid Meier’s Civilization V</li>
  <li><strong>Catégorie :</strong> Stratégie</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 089. StarCraft II
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'StarCraft II', 9, 88000, NULL,
  '<h2>Présentation</h2>
<p>Choisissez une faction et organisez rapidement la récolte, la production et les déplacements de vos unités. Les informations recueillies sur l’adversaire déterminent les réponses tactiques et les priorités de votre base.</p>
<p>Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Factions asymétriques</li>
  <li>Construction de bases</li>
  <li>Gestion des ressources</li>
  <li>Combats en temps réel</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> StarCraft II</li>
  <li><strong>Catégorie :</strong> Stratégie</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 090. Warcraft III: Reforged
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Warcraft III: Reforged', 9, 125000, NULL,
  '<h2>Présentation</h2>
<p>Suivez plusieurs peuples d’Azeroth dans des campagnes où les héros accompagnent des armées en temps réel. L’expérience des unités principales et la composition des troupes ajoutent une dimension de progression aux affrontements.</p>
<p>Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Héros évolutifs</li>
  <li>Factions distinctes</li>
  <li>Campagnes</li>
  <li>Gestion de base</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Warcraft III: Reforged</li>
  <li><strong>Catégorie :</strong> Stratégie</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 091. Total War: WARHAMMER III
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Total War: WARHAMMER III', 9, 162000, NULL,
  '<h2>Présentation</h2>
<p>Développez un empire sur une carte stratégique avant de diriger ses armées dans de grandes batailles. Les factions et leurs unités imposent des choix différents dans la diplomatie, la conquête et les affrontements.</p>
<p>Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Campagne stratégique</li>
  <li>Batailles en temps réel</li>
  <li>Factions fantastiques</li>
  <li>Gestion de provinces</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Total War: WARHAMMER III</li>
  <li><strong>Catégorie :</strong> Stratégie</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10 ou Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 1600</li>
  <li><strong>Mémoire vive :</strong> 12 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1660 ou AMD Radeon RX 5500 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 80 Go sur SSD</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-12700 ou AMD Ryzen 7 5800X</li>
  <li><strong>Mémoire vive :</strong> 32 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 3070 ou AMD Radeon RX 6800</li>
  <li><strong>Mémoire vidéo :</strong> 8 Go ou plus</li>
  <li><strong>Stockage libre :</strong> 100 Go sur SSD</li>
</ul>',
  1
);


-- 092. Crusader Kings III
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Crusader Kings III', 9, 199000, NULL,
  '<h2>Présentation</h2>
<p>Dirigez une dynastie plutôt qu’un seul royaume et préparez la transmission du pouvoir. Les mariages, les alliances et les ambitions des personnages façonnent une histoire politique qui se poursuit entre générations.</p>
<p>Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Gestion dynastique</li>
  <li>Diplomatie</li>
  <li>Intrigues</li>
  <li>Successions</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Crusader Kings III</li>
  <li><strong>Catégorie :</strong> Stratégie</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 093. Europa Universalis IV
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Europa Universalis IV', 9, 236000, NULL,
  '<h2>Présentation</h2>
<p>Prenez les commandes d’un État et faites évoluer son influence au fil des siècles. Les décisions économiques, diplomatiques et militaires permettent d’organiser le commerce et de répondre aux changements de l’équilibre mondial.</p>
<p>Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Grande stratégie</li>
  <li>Diplomatie internationale</li>
  <li>Commerce</li>
  <li>Gestion de l’État</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Europa Universalis IV</li>
  <li><strong>Catégorie :</strong> Stratégie</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 094. Hearts of Iron IV
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Hearts of Iron IV', 9, 273000, NULL,
  '<h2>Présentation</h2>
<p>Organisez l’industrie, la recherche et les armées d’un pays dans un contexte de guerre mondiale. Les plans d’opération et la logistique relient les décisions prises à l’arrière aux résultats sur le terrain.</p>
<p>Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Production militaire</li>
  <li>Recherche</li>
  <li>Plans de bataille</li>
  <li>Gestion logistique</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Hearts of Iron IV</li>
  <li><strong>Catégorie :</strong> Stratégie</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 095. XCOM 2
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'XCOM 2', 9, 40000, NULL,
  '<h2>Présentation</h2>
<p>Dirigez une résistance qui doit choisir ses missions et développer son équipement avant d’envoyer des escouades sur le terrain. Chaque opération combine placement, compétences et gestion des risques.</p>
<p>Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Combats au tour par tour</li>
  <li>Gestion de base mobile</li>
  <li>Développement des soldats</li>
  <li>Recherche et équipement</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> XCOM 2</li>
  <li><strong>Catégorie :</strong> Stratégie</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 096. Into the Breach
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Into the Breach', 9, 77000, NULL,
  '<h2>Présentation</h2>
<p>Protégez des villes avec une petite équipe de robots face à des attaques annoncées à l’avance. Les déplacements, les obstacles et les effets de vos armes servent à résoudre chaque tour comme une situation tactique.</p>
<p>Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Tactique sur grille</li>
  <li>Attaques anticipables</li>
  <li>Gestion des positions</li>
  <li>Escouades de robots</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Into the Breach</li>
  <li><strong>Catégorie :</strong> Stratégie</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i3-6100 ou AMD FX-6300</li>
  <li><strong>Mémoire vive :</strong> 4 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 750 Ti ou AMD Radeon R7 260X</li>
  <li><strong>Mémoire vidéo :</strong> 2 Go</li>
  <li><strong>Stockage libre :</strong> 10 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 2600</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1060 ou AMD Radeon RX 580</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 15 Go sur SSD</li>
</ul>',
  1
);


-- 097. Frostpunk
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Frostpunk', 9, 114000, NULL,
  '<h2>Présentation</h2>
<p>Gérez une ville isolée autour d’un générateur dans un monde glacé. Les besoins de chaleur, les ressources et les décisions sociales doivent être conciliés pour préserver les chances de survie de la population.</p>
<p>Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Gestion de ville</li>
  <li>Production de chaleur</li>
  <li>Lois et décisions</li>
  <li>Exploration de survie</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Frostpunk</li>
  <li><strong>Catégorie :</strong> Stratégie</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 098. Prison Architect
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Prison Architect', 6, 151000, NULL,
  '<h2>Présentation</h2>
<p>Construisez et organisez un établissement en planifiant ses espaces, ses équipes et ses services. Les flux de déplacement et les besoins quotidiens influencent la sécurité et le fonctionnement du site.</p>
<p>L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Construction de bâtiments</li>
  <li>Gestion du personnel</li>
  <li>Organisation des flux</li>
  <li>Budget et services</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Prison Architect</li>
  <li><strong>Catégorie :</strong> Simulation</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i3-6100 ou AMD FX-6300</li>
  <li><strong>Mémoire vive :</strong> 4 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 750 Ti ou AMD Radeon R7 260X</li>
  <li><strong>Mémoire vidéo :</strong> 2 Go</li>
  <li><strong>Stockage libre :</strong> 10 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 2600</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1060 ou AMD Radeon RX 580</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 15 Go sur SSD</li>
</ul>',
  1
);


-- 099. Two Point Hospital
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Two Point Hospital', 6, 188000, NULL,
  '<h2>Présentation</h2>
<p>Développez des hôpitaux où des maladies fantaisistes demandent des services spécialisés. L’agencement des salles, la formation du personnel et les équipements déterminent la qualité des soins et la rentabilité.</p>
<p>L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Construction de services</li>
  <li>Recrutement</li>
  <li>Formation</li>
  <li>Gestion financière</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Two Point Hospital</li>
  <li><strong>Catégorie :</strong> Simulation</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 100. House Flipper
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'House Flipper', 6, 225000, NULL,
  '<h2>Présentation</h2>
<p>Achetez des logements à rénover puis transformez leurs pièces en réalisant les travaux nécessaires. La peinture, le nettoyage et le choix du mobilier permettent de préparer un bien à la revente.</p>
<p>L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Rénovation</li>
  <li>Décoration</li>
  <li>Travaux de nettoyage</li>
  <li>Gestion des achats et ventes</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> House Flipper</li>
  <li><strong>Catégorie :</strong> Simulation</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 101. PowerWash Simulator
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'PowerWash Simulator', 6, 262000, NULL,
  '<h2>Présentation</h2>
<p>Nettoyez progressivement des lieux et des objets avec un équipement de lavage à haute pression. Les buses, les angles et l’observation des surfaces servent à retrouver les zones qui restent à traiter.</p>
<p>L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Nettoyage méthodique</li>
  <li>Équipement de lavage</li>
  <li>Missions variées</li>
  <li>Progression du matériel</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> PowerWash Simulator</li>
  <li><strong>Catégorie :</strong> Simulation</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 102. SnowRunner
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'SnowRunner', 6, 299000, NULL,
  '<h2>Présentation</h2>
<p>Transportez du matériel sur des routes difficiles où la boue, l’eau et les pentes peuvent immobiliser votre véhicule. Le choix des pneus, des itinéraires et des points d’appui fait partie de chaque mission.</p>
<p>L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Transport tout-terrain</li>
  <li>Conditions difficiles</li>
  <li>Treuil et équipements</li>
  <li>Gestion des itinéraires</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> SnowRunner</li>
  <li><strong>Catégorie :</strong> Simulation</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 103. Assetto Corsa
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Assetto Corsa', 7, 66000, NULL,
  '<h2>Présentation</h2>
<p>Prenez le volant sur circuit avec une conduite qui met l’accent sur le comportement des véhicules. Les réglages et la connaissance des trajectoires servent à améliorer la régularité et les temps au tour.</p>
<p>La connaissance des trajectoires et des réactions du véhicule se construit au fil des essais. Préparez les virages, adaptez votre vitesse aux surfaces et cherchez d’abord la régularité. L’amélioration des chronos ou des résultats vient ensuite d’une meilleure anticipation plutôt que d’une prise de risque permanente.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Conduite sur circuit</li>
  <li>Réglages de véhicule</li>
  <li>Essais et courses</li>
  <li>Recherche du meilleur tour</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Assetto Corsa</li>
  <li><strong>Catégorie :</strong> Course</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 104. Assetto Corsa Competizione
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Assetto Corsa Competizione', 7, 103000, NULL,
  '<h2>Présentation</h2>
<p>Participez à des courses de voitures de grand tourisme où la régularité, le freinage et la gestion de l’adhérence sont déterminants. Les sessions permettent de travailler les réglages et les procédures de course.</p>
<p>La connaissance des trajectoires et des réactions du véhicule se construit au fil des essais. Préparez les virages, adaptez votre vitesse aux surfaces et cherchez d’abord la régularité. L’amélioration des chronos ou des résultats vient ensuite d’une meilleure anticipation plutôt que d’une prise de risque permanente.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Courses de GT</li>
  <li>Réglages</li>
  <li>Gestion des conditions</li>
  <li>Sessions sur circuit</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Assetto Corsa Competizione</li>
  <li><strong>Catégorie :</strong> Course</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 105. DiRT Rally 2.0
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'DiRT Rally 2.0', 7, 140000, NULL,
  '<h2>Présentation</h2>
<p>Affrontez des spéciales de rallye où la lecture des notes et l’anticipation des surfaces guident chaque virage. Les véhicules et leurs réglages demandent d’adapter la conduite aux conditions rencontrées.</p>
<p>La connaissance des trajectoires et des réactions du véhicule se construit au fil des essais. Préparez les virages, adaptez votre vitesse aux surfaces et cherchez d’abord la régularité. L’amélioration des chronos ou des résultats vient ensuite d’une meilleure anticipation plutôt que d’une prise de risque permanente.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Spéciales de rallye</li>
  <li>Notes de copilote</li>
  <li>Surfaces variées</li>
  <li>Réglages et réparations</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> DiRT Rally 2.0</li>
  <li><strong>Catégorie :</strong> Course</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 106. Need for Speed Unbound
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Need for Speed Unbound', 7, 177000, NULL,
  '<h2>Présentation</h2>
<p>Développez votre réputation dans des courses de rue où la préparation du véhicule compte autant que la prise de risque. Le style visuel mêle conduite automobile et effets graphiques expressifs.</p>
<p>La connaissance des trajectoires et des réactions du véhicule se construit au fil des essais. Préparez les virages, adaptez votre vitesse aux surfaces et cherchez d’abord la régularité. L’amélioration des chronos ou des résultats vient ensuite d’une meilleure anticipation plutôt que d’une prise de risque permanente.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Courses de rue</li>
  <li>Personnalisation</li>
  <li>Gestion du risque</li>
  <li>Progression de véhicules</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Need for Speed Unbound</li>
  <li><strong>Catégorie :</strong> Course</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10 ou Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-8400 ou AMD Ryzen 5 1600</li>
  <li><strong>Mémoire vive :</strong> 12 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1660 ou AMD Radeon RX 5500 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 80 Go sur SSD</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-12700 ou AMD Ryzen 7 5800X</li>
  <li><strong>Mémoire vive :</strong> 32 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 3070 ou AMD Radeon RX 6800</li>
  <li><strong>Mémoire vidéo :</strong> 8 Go ou plus</li>
  <li><strong>Stockage libre :</strong> 100 Go sur SSD</li>
</ul>',
  1
);


-- 107. Burnout Paradise Remastered
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Burnout Paradise Remastered', 7, 214000, NULL,
  '<h2>Présentation</h2>
<p>Explorez Paradise City en déclenchant des épreuves directement dans ses rues. La vitesse et le choix des itinéraires rythment des courses où les collisions font partie de la compétition.</p>
<p>La connaissance des trajectoires et des réactions du véhicule se construit au fil des essais. Préparez les virages, adaptez votre vitesse aux surfaces et cherchez d’abord la régularité. L’amélioration des chronos ou des résultats vient ensuite d’une meilleure anticipation plutôt que d’une prise de risque permanente.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Ville ouverte</li>
  <li>Courses et défis</li>
  <li>Raccourcis</li>
  <li>Conduite arcade</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Burnout Paradise Remastered</li>
  <li><strong>Catégorie :</strong> Course</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 108. Wreckfest
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Wreckfest', 7, 251000, NULL,
  '<h2>Présentation</h2>
<p>Participez à des courses où les contacts et les dommages mécaniques modifient le comportement des voitures. Le choix du véhicule et des protections aide à trouver un équilibre entre vitesse et résistance.</p>
<p>La connaissance des trajectoires et des réactions du véhicule se construit au fil des essais. Préparez les virages, adaptez votre vitesse aux surfaces et cherchez d’abord la régularité. L’amélioration des chronos ou des résultats vient ensuite d’une meilleure anticipation plutôt que d’une prise de risque permanente.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Courses avec collisions</li>
  <li>Dégâts de véhicules</li>
  <li>Personnalisation</li>
  <li>Épreuves variées</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Wreckfest</li>
  <li><strong>Catégorie :</strong> Course</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 109. Rocket League
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Rocket League', 4, 288000, NULL,
  '<h2>Présentation</h2>
<p>Deux équipes utilisent des voitures pour envoyer un ballon dans le but adverse. La conduite, les sauts et la gestion du turbo donnent naissance à des actions où le placement collectif est essentiel.</p>
<p>La pratique permet de mieux comprendre les commandes, les déplacements et les choix qui influencent une rencontre. Commencez par les situations les plus simples, puis adaptez vos décisions au rythme du jeu. La lecture de l’action et la régularité sont utiles pour progresser sans dépendre uniquement d’initiatives individuelles.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Football automobile</li>
  <li>Sauts et actions aériennes</li>
  <li>Gestion du turbo</li>
  <li>Jeu en équipe</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Rocket League</li>
  <li><strong>Catégorie :</strong> Sport</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 110. Tony Hawk’s Pro Skater 1 + 2
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Tony Hawk’s Pro Skater 1 + 2', 4, 55000, NULL,
  '<h2>Présentation</h2>
<p>Retrouvez des skateparks et des objectifs qui encouragent à combiner figures et déplacements. Les enchaînements, les transferts et la connaissance des lieux permettent de construire des séries de plus en plus longues.</p>
<p>La pratique permet de mieux comprendre les commandes, les déplacements et les choix qui influencent une rencontre. Commencez par les situations les plus simples, puis adaptez vos décisions au rythme du jeu. La lecture de l’action et la régularité sont utiles pour progresser sans dépendre uniquement d’initiatives individuelles.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Figures de skateboard</li>
  <li>Combinaisons</li>
  <li>Objectifs de niveaux</li>
  <li>Personnalisation</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Tony Hawk’s Pro Skater 1 + 2</li>
  <li><strong>Catégorie :</strong> Sport</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 111. NBA 2K23
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'NBA 2K23', 4, 92000, NULL,
  '<h2>Présentation</h2>
<p>Retrouvez le basketball dans des rencontres où le placement et les systèmes de jeu structurent les attaques. Les différents modes permettent d’alterner contrôle d’équipe et développement d’un joueur.</p>
<p>La pratique permet de mieux comprendre les commandes, les déplacements et les choix qui influencent une rencontre. Commencez par les situations les plus simples, puis adaptez vos décisions au rythme du jeu. La lecture de l’action et la régularité sont utiles pour progresser sans dépendre uniquement d’initiatives individuelles.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Matchs de basketball</li>
  <li>Tactiques d’équipe</li>
  <li>Carrière</li>
  <li>Gestion de l’effectif</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> NBA 2K23</li>
  <li><strong>Catégorie :</strong> Sport</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 112. WWE 2K23
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'WWE 2K23', 4, 129000, NULL,
  '<h2>Présentation</h2>
<p>Montez sur le ring dans des combats qui mêlent prises, contres et gestion de l’endurance. Les personnages et les types de rencontre permettent de varier les stratégies et de personnaliser les affrontements.</p>
<p>La pratique permet de mieux comprendre les commandes, les déplacements et les choix qui influencent une rencontre. Commencez par les situations les plus simples, puis adaptez vos décisions au rythme du jeu. La lecture de l’action et la régularité sont utiles pour progresser sans dépendre uniquement d’initiatives individuelles.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Combats de catch</li>
  <li>Prises et contres</li>
  <li>Types de match</li>
  <li>Création de personnages</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> WWE 2K23</li>
  <li><strong>Catégorie :</strong> Sport</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 113. EA SPORTS FC 24
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'EA SPORTS FC 24', 4, 166000, NULL,
  '<h2>Présentation</h2>
<p>Construisez vos actions sur un terrain de football en combinant passes, appels et organisation défensive. Les modes de carrière et les rencontres permettent de gérer un effectif et d’ajuster sa progression.</p>
<p>La pratique permet de mieux comprendre les commandes, les déplacements et les choix qui influencent une rencontre. Commencez par les situations les plus simples, puis adaptez vos décisions au rythme du jeu. La lecture de l’action et la régularité sont utiles pour progresser sans dépendre uniquement d’initiatives individuelles.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Rencontres de football</li>
  <li>Carrière</li>
  <li>Organisation tactique</li>
  <li>Gestion d’effectif</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> EA SPORTS FC 24</li>
  <li><strong>Catégorie :</strong> Sport</li>
  <li><strong>Plateforme proposée :</strong> PC</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Configuration minimale </h3>
<ul>
  <li><strong>Système :</strong> Windows 10, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i5-6400 ou AMD Ryzen 3 1200</li>
  <li><strong>Mémoire vive :</strong> 8 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce GTX 1050 Ti ou AMD Radeon RX 560</li>
  <li><strong>Mémoire vidéo :</strong> 4 Go</li>
  <li><strong>Stockage libre :</strong> 40 Go</li>
</ul>
<h3>Configuration recommandée </h3>
<ul>
  <li><strong>Système :</strong> Windows 11, 64 bits</li>
  <li><strong>Processeur :</strong> Intel Core i7-9700 ou AMD Ryzen 5 3600</li>
  <li><strong>Mémoire vive :</strong> 16 Go</li>
  <li><strong>Carte graphique :</strong> NVIDIA GeForce RTX 2060 ou AMD Radeon RX 5600 XT</li>
  <li><strong>Mémoire vidéo :</strong> 6 Go</li>
  <li><strong>Stockage libre :</strong> 60 Go sur SSD</li>
</ul>',
  1
);


-- 114. Super Smash Bros. Ultimate
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Super Smash Bros. Ultimate', 1, 203000, NULL,
  '<h2>Présentation</h2>
<p>Des personnages issus de plusieurs univers s’affrontent sur des arènes aux configurations variées. Le placement, les esquives et les attaques servent à projeter les adversaires hors de la zone de combat.</p>
<p>L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Combats d’arène</li>
  <li>Personnages variés</li>
  <li>Objets et terrains</li>
  <li>Rencontres locales</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Super Smash Bros. Ultimate</li>
  <li><strong>Catégorie :</strong> Action</li>
  <li><strong>Plateforme proposée :</strong> Nintendo Switch</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Matériel et installation </h3>
<ul>
  <li><strong>Support :</strong> Nintendo Switch</li>
  <li><strong>Stockage libre indicatif :</strong> 15 Go</li>
  <li><strong>Commandes :</strong> Manette compatible</li>
  <li><strong>Installation :</strong> Prévoir les mises à jour et de l’espace libre supplémentaire</li>
</ul>
<h3>Conditions à vérifier</h3>
<ul>
  <li>Compatibilité de la console et de l’édition vendue</li>
  <li>Mode de distribution : support physique ou téléchargement</li>
  <li>Compte ou abonnement éventuel pour les fonctions en ligne</li>
</ul>',
  5
);


-- 115. Splatoon 3
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Splatoon 3', 1, 240000, NULL,
  '<h2>Présentation</h2>
<p>Des équipes s’affrontent avec des armes à encre pour contrôler l’espace et accomplir des objectifs. La forme de déplacement et les capacités de l’équipement permettent de soutenir l’équipe ou de reprendre une zone.</p>
<p>L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.</p>
<h2>Gameplay et points clés</h2>
<ul>
  <li>Combats à l’encre</li>
  <li>Contrôle du terrain</li>
  <li>Équipement</li>
  <li>Déplacements et objectifs</li>
</ul>
<h2>Informations sur cette fiche</h2>
<ul>
  <li><strong>Jeu :</strong> Splatoon 3</li>
  <li><strong>Catégorie :</strong> Action</li>
  <li><strong>Plateforme proposée :</strong> Nintendo Switch</li>
</ul>
<h2>Configuration requise</h2>
<p>Configuration de démonstration : les valeurs ci-dessous sont à vérifier et à adapter avant publication.</p>
<h3>Matériel et installation </h3>
<ul>
  <li><strong>Support :</strong> Nintendo Switch</li>
  <li><strong>Stockage libre indicatif :</strong> 15 Go</li>
  <li><strong>Commandes :</strong> Manette compatible</li>
  <li><strong>Installation :</strong> Prévoir les mises à jour et de l’espace libre supplémentaire</li>
</ul>
<h3>Conditions à vérifier</h3>
<ul>
  <li>Compatibilité de la console et de l’édition vendue</li>
  <li>Mode de distribution : support physique ou téléchargement</li>
  <li>Compte ou abonnement éventuel pour les fonctions en ligne</li>
</ul>',
  5
);
