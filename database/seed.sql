-- Catalogue de démonstration : 115 jeux réels (15 fiches initiales + 100 ajouts).
-- Import manuel après schema.sql, sur une base vide ; ce seed ne doit être exécuté qu’une fois.
-- Les descriptions sont des textes originaux rédigés pour la démonstration.
-- Prix fictifs en ariary (MGA), strictement positifs et arrondis au millier.
-- Les titres peuvent inclure des jeux anciens, retirés de la vente ou dont les services en ligne ont fermé.
-- Le catalogue ne représente pas un état actuel de commercialisation ni une offre de licences.
-- Couvertures locales : public/images/cover/ ; chemins enregistrés dans img.
-- Provenance des images : public/images/cover/sources.json (Wikipédia, Steam et éditeurs).
-- Descriptions en texte brut : uniquement les paragraphes de présentation.
-- Le titre Présentation et les balises de mise en page sont définis dans la vue produit.

INSERT INTO roles(libelle) VALUES ('Utilisateur'),('Gestionnaire'),('Admin');

INSERT INTO category(nom_category,img) VALUES 
  ('Action', '/images/categories/action.jpg'),
  ('FPS', '/images/categories/fps.jpg'),
  ('Arcade', '/images/categories/arcade.jpg'),
  ('Sport', '/images/categories/sport.jpg'),
  ('Aventure', '/images/categories/aventure.jpg'),
  ('Simulation', '/images/categories/simulation.jpg'),
  ('Course', '/images/categories/course.jpg'),
  ('RPG', '/images/categories/rpg.jpg'),
  ('Stratégie', '/images/categories/strategie.jpg');

INSERT INTO platforme(nom_platforme, img) VALUES ('PC', '/images/platformes/pc.png'),('Mobile', '/images/platformes/mobile.jpg'),('PlayStation', '/images/platformes/playstation.jpg'),('Xbox', '/images/platformes/xbox.jpg'),('Nintendo Switch', '/images/platformes/nintendo-switch.jpg');


-- 001. The Legend of Zelda: Breath of the Wild
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'The Legend of Zelda: Breath of the Wild', 5, 277000, '/images/cover/001-the-legend-of-zelda-breath-of-the-wild.jpg',
  'Explorez les plaines, montagnes et villages du royaume d’Hyrule aux commandes de Link. Retrouvez vos souvenirs et préparez-vous à affronter la menace qui pèse sur le château.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  5
);


-- 002. Call of Duty: Modern Warfare
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Call of Duty: Modern Warfare', 2, 324000, '/images/cover/002-call-of-duty-modern-warfare.jpg',
  'Une campagne militaire contemporaine alterne infiltrations, interventions urbaines et affrontements intenses. Le multijoueur permet de varier les approches grâce à des équipements personnalisables et plusieurs types de cartes.

Le placement, la visibilité et la gestion des ressources structurent les affrontements. Repérez les accès, utilisez les obstacles et changez de position lorsque la situation l’exige. La découverte des armes et des outils disponibles permet de construire une approche adaptée aux espaces traversés plutôt que de conserver les mêmes habitudes partout.',
  3
);


-- 003. FIFA 23
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'FIFA 23', 4, 231000, '/images/cover/003-fifa-23.jpg',
  'Retrouvez le football sur le terrain et dans les coulisses avec des rencontres rapides, des compétitions et une carrière à construire. Adaptez votre formation et le rythme de vos passes à chaque adversaire.

La pratique permet de mieux comprendre les commandes, les déplacements et les choix qui influencent une rencontre. Commencez par les situations les plus simples, puis adaptez vos décisions au rythme du jeu. La lecture de l’action et la régularité sont utiles pour progresser sans dépendre uniquement d’initiatives individuelles.',
  3
);


-- 004. Forza Horizon 5
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Forza Horizon 5', 7, 277000, '/images/cover/004-forza-horizon-5.jpg',
  'Parcourez les routes, les déserts et les forêts d’un Mexique ouvert dédié à l’automobile. Choisissez votre voiture, découvrez de nouvelles épreuves et adaptez votre conduite aux surfaces rencontrées.

La connaissance des trajectoires et des réactions du véhicule se construit au fil des essais. Préparez les virages, adaptez votre vitesse aux surfaces et cherchez d’abord la régularité. L’amélioration des chronos ou des résultats vient ensuite d’une meilleure anticipation plutôt que d’une prise de risque permanente.',
  4
);


-- 005. Stardew Valley
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Stardew Valley', 6, 69000, '/images/cover/005-stardew-valley.png',
  'Transformez une ferme abandonnée en un lieu de vie prospère. Cultivez vos parcelles, élevez des animaux et faites connaissance avec les habitants d’une vallée dont les activités évoluent au fil des saisons.

L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.',
  1
);


-- 006. Final Fantasy VII Remake
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Final Fantasy VII Remake', 8, 324000, '/images/cover/006-final-fantasy-vii-remake.png',
  'Suivez Cloud et ses compagnons dans la ville industrielle de Midgar. Les combats mêlent actions immédiates et décisions tactiques pour exploiter les compétences des personnages et les faiblesses des ennemis.

Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.',
  3
);


-- 007. Age of Empires IV
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Age of Empires IV', 9, 231000, '/images/cover/007-age-of-empires-iv.png',
  'Développez une civilisation médiévale depuis ses premières installations jusqu’à la constitution d’une armée. Répartissez vos villageois, fortifiez vos positions et adaptez votre économie aux besoins de la guerre.

Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.',
  1
);


-- 008. Super Mario Odyssey
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Super Mario Odyssey', 5, 277000, '/images/cover/008-super-mario-odyssey.jpg',
  'Accompagnez Mario dans un voyage entre des royaumes aux ambiances très différentes. Son compagnon Cappy permet de prendre le contrôle de créatures et d’objets pour atteindre de nouveaux endroits.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  5
);


-- 009. Resident Evil Village
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Resident Evil Village', 5, 277000, '/images/cover/009-resident-evil-village.png',
  'Ethan Winters recherche sa fille dans un village isolé et ses environs. L’exploration d’intérieurs inquiétants alterne avec des énigmes, des poursuites et des affrontements où les ressources doivent être économisées.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  3
);


-- 010. The Witcher 3: Wild Hunt
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'The Witcher 3: Wild Hunt', 8, 185000, '/images/cover/010-the-witcher-3-wild-hunt.jpg',
  'Incarnez Geralt de Riv, un chasseur de monstres qui recherche Ciri dans des régions marquées par la guerre. Les enquêtes, contrats et rencontres conduisent à des décisions dont les effets se prolongent dans l’aventure.

Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.',
  1
);


-- 011. Minecraft
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Minecraft', 6, 125000, '/images/cover/011-minecraft.jpg',
  'Construisez un abri, explorez des paysages composés de blocs et transformez les ressources récoltées en outils. Le mode créatif privilégie la construction libre tandis que la survie demande de préparer ses expéditions.

L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.',
  1
);


-- 012. Grand Theft Auto V
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Grand Theft Auto V', 5, 139000, '/images/cover/012-grand-theft-auto-v.png',
  'Découvrez Los Santos à travers les parcours de Michael, Franklin et Trevor. Les missions scénarisées côtoient une ville ouverte dans laquelle les déplacements, activités et véhicules occupent une place centrale.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  1
);


-- 013. Overwatch
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Overwatch', 2, 185000, '/images/cover/013-overwatch.jpg',
  'Des équipes de héros s’affrontent autour d’objectifs à défendre ou à capturer. Chaque personnage dispose de capacités qui encouragent la coopération et la complémentarité entre protection, soutien et attaque.

Le placement, la visibilité et la gestion des ressources structurent les affrontements. Repérez les accès, utilisez les obstacles et changez de position lorsque la situation l’exige. La découverte des armes et des outils disponibles permet de construire une approche adaptée aux espaces traversés plutôt que de conserver les mêmes habitudes partout.',
  1
);


-- 014. Animal Crossing: New Horizons
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Animal Crossing: New Horizons', 5, 277000, '/images/cover/014-animal-crossing-new-horizons.jpg',
  'Installez-vous sur une île et aménagez progressivement un village à votre image. Récoltez des matériaux, décorez votre maison et découvrez les visiteurs, activités et objets qui rythment la vie insulaire.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  5
);


-- 015. Cyberpunk 2077
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Cyberpunk 2077', 8, 277000, '/images/cover/015-cyberpunk-2077.jpg',
  'Incarnez V dans Night City, une métropole où les implants et les intérêts des grandes entreprises façonnent la vie quotidienne. Développez un style de combat et choisissez votre manière d’aborder missions et rencontres.

Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.',
  1
);


-- 016. Elden Ring
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Elden Ring', 8, 87000, '/images/cover/016-elden-ring.jpg',
  'Traversez l’Entre-terre pour découvrir des forteresses, des catacombes et les vestiges d’un royaume brisé. Construisez votre personnage autour d’armes, de sorts ou d’invocations adaptés aux adversaires rencontrés.

Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.',
  1
);


-- 017. Baldur’s Gate 3
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Baldur’s Gate 3', 8, 124000, '/images/cover/017-baldurs-gate-3.jpg',
  'Réunissez un groupe d’aventuriers et cherchez un remède à un parasite qui bouleverse votre destinée. Les conversations, l’exploration et les combats offrent plusieurs solutions selon les capacités de votre équipe.

Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.',
  1
);


-- 018. Hades
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Hades', 1, 161000, '/images/cover/018-hades.jpg',
  'Zagreus tente de quitter les Enfers à travers des salles peuplées d’adversaires et de rencontres mythologiques. Chaque tentative permet de découvrir des armes, des pouvoirs divins et de nouveaux échanges avec les personnages.

L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.',
  1
);


-- 019. Hollow Knight
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Hollow Knight', 5, 198000, '/images/cover/019-hollow-knight.jpg',
  'Explorez les ruines d’Hallownest avec un petit chevalier armé d’un aiguillon. Les capacités découvertes ouvrent des passages jusque-là inaccessibles et relient les zones d’un royaume souterrain.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  1
);


-- 020. Celeste
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Celeste', 3, 235000, '/images/cover/020-celeste.png',
  'Aidez Madeline à gravir une montagne à travers des niveaux de plateforme précis. Les sauts, les accélérations aériennes et les murs servent à franchir des salles où chaque mouvement compte.

Les premières parties servent à découvrir les commandes et à comprendre les enchaînements. La répétition permet ensuite de gagner en régularité, d’améliorer la précision et d’identifier les passages où une autre approche serait plus efficace. Chaque tentative est une occasion d’affiner ses repères et de mieux maîtriser les possibilités du jeu.',
  1
);


-- 021. Valheim
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Valheim', 6, 272000, '/images/cover/021-valheim.jpg',
  'Un guerrier viking doit survivre dans un monde qui mêle forêts, montagnes et mers. L’installation d’une base, la fabrication d’outils et les expéditions préparent les affrontements contre les gardiens des différents biomes.

L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.',
  1
);


-- 022. Ori and the Blind Forest
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Ori and the Blind Forest', 5, 39000, '/images/cover/022-ori-and-the-blind-forest.jpg',
  'Parcourez la forêt de Nibel dans une aventure de plateforme centrée sur les déplacements et la découverte. De nouvelles capacités permettent d’atteindre des zones cachées et de surmonter des séquences plus techniques.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  1
);


-- 023. Cuphead
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Cuphead', 3, 76000, '/images/cover/023-cuphead.png',
  'Cuphead et Mugman affrontent une succession de personnages extravagants dans un univers inspiré des dessins animés anciens. L’observation des attaques et le choix des armes sont essentiels pour progresser.

Les premières parties servent à découvrir les commandes et à comprendre les enchaînements. La répétition permet ensuite de gagner en régularité, d’améliorer la précision et d’identifier les passages où une autre approche serait plus efficace. Chaque tentative est une occasion d’affiner ses repères et de mieux maîtriser les possibilités du jeu.',
  1
);


-- 024. Dead Cells
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Dead Cells', 1, 113000, '/images/cover/024-dead-cells.png',
  'Traversez les couloirs d’une île hostile en combinant armes de mêlée, tirs et compétences. Les parcours changent entre les tentatives et les améliorations débloquent de nouvelles possibilités d’exploration.

L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.',
  1
);


-- 025. The Binding of Isaac: Rebirth
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'The Binding of Isaac: Rebirth', 3, 150000, '/images/cover/025-the-binding-of-isaac-rebirth.jpg',
  'Explorez des salles générées à chaque partie en récupérant des objets qui modifient vos attaques et vos possibilités de survie. Les combinaisons obtenues peuvent transformer complètement la manière de jouer.

Les premières parties servent à découvrir les commandes et à comprendre les enchaînements. La répétition permet ensuite de gagner en régularité, d’améliorer la précision et d’identifier les passages où une autre approche serait plus efficace. Chaque tentative est une occasion d’affiner ses repères et de mieux maîtriser les possibilités du jeu.',
  1
);


-- 026. Balatro
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Balatro', 9, 187000, '/images/cover/026-balatro.jpg',
  'Formez des mains de poker pour atteindre des objectifs de score, puis modifiez les règles grâce à des jokers et des cartes spéciales. Chaque parcours demande d’organiser ses multiplicateurs et ses ressources.

Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.',
  1
);


-- 027. Risk of Rain 2
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Risk of Rain 2', 1, 224000, '/images/cover/027-risk-of-rain-2.jpg',
  'Survivez sur une planète inconnue en affrontant des vagues d’ennemis de plus en plus puissantes. Les objets récupérés se combinent avec les capacités de votre survivant pour créer des stratégies très différentes.

L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.',
  1
);


-- 028. Deep Rock Galactic
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Deep Rock Galactic', 2, 261000, '/images/cover/028-deep-rock-galactic.jpg',
  'Une équipe de nains mineurs explore des cavernes extraterrestres pour accomplir des contrats. Le forage, la collecte et la défense des positions demandent de coordonner les outils et les compétences de chaque classe.

Le placement, la visibilité et la gestion des ressources structurent les affrontements. Repérez les accès, utilisez les obstacles et changez de position lorsque la situation l’exige. La découverte des armes et des outils disponibles permet de construire une approche adaptée aux espaces traversés plutôt que de conserver les mêmes habitudes partout.',
  1
);


-- 029. Satisfactory
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Satisfactory', 6, 298000, '/images/cover/029-satisfactory.jpg',
  'Construisez une usine en trois dimensions sur une planète à explorer. Reliez les gisements aux lignes de production et adaptez vos installations pour fabriquer des composants de plus en plus complexes.

L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.',
  1
);


-- 030. RimWorld
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'RimWorld', 6, 65000, '/images/cover/030-rimworld.jpg',
  'Gérez une colonie dont les habitants possèdent leurs propres compétences, besoins et relations. La construction, les réserves et les événements imprévus créent des histoires de survie différentes d’une partie à l’autre.

L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.',
  1
);


-- 031. Cities: Skylines
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Cities: Skylines', 6, 102000, '/images/cover/031-cities-skylines.jpg',
  'Dessinez les quartiers, les routes et les services d’une ville qui se développe selon vos choix. La circulation, les finances et les besoins des habitants doivent être conciliés pour maintenir son fonctionnement.

L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.',
  1
);


-- 032. Planet Coaster
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Planet Coaster', 6, 139000, '/images/cover/032-planet-coaster.png',
  'Imaginez un parc d’attractions en construisant des montagnes russes, des décors et des espaces de service. L’équilibre entre créativité, fréquentation et coûts de fonctionnement guide les décisions de gestion.

L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.',
  1
);


-- 033. Euro Truck Simulator 2
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Euro Truck Simulator 2', 6, 176000, '/images/cover/033-euro-truck-simulator-2.jpg',
  'Transportez des marchandises entre des villes européennes au volant de votre camion. Les missions permettent de développer une entreprise, d’acquérir des véhicules et de choisir de nouveaux itinéraires.

L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.',
  1
);


-- 034. Farming Simulator 22
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Farming Simulator 22', 6, 213000, '/images/cover/034-farming-simulator-22.jpg',
  'Développez une exploitation agricole en cultivant des champs et en organisant les travaux saisonniers. Les machines, l’élevage et les chaînes de production permettent de diversifier progressivement les revenus.

L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.',
  1
);


-- 035. Raft
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Raft', 6, 250000, '/images/cover/035-raft.jpg',
  'Survivez sur un radeau à agrandir en récupérant les ressources transportées par l’océan. L’exploration d’îles et d’installations abandonnées apporte de nouveaux matériaux et des indices sur le monde environnant.

L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.',
  1
);


-- 036. Subnautica
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Subnautica', 5, 287000, '/images/cover/036-subnautica.png',
  'Après un accident, explorez les profondeurs d’une planète océanique pour comprendre ce qui vous est arrivé. La fabrication de matériel et de véhicules permet de descendre vers des environnements plus exigeants.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  1
);


-- 037. Don’t Starve
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Don’t Starve', 6, 54000, '/images/cover/037-dont-starve.jpg',
  'Survivez dans un monde étrange en préparant nourriture, outils et abri avant la nuit. Les changements de saison et les créatures rencontrées obligent à anticiper les dangers et à utiliser les ressources avec soin.

L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.',
  1
);


-- 038. Don’t Starve Together
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Don’t Starve Together', 6, 91000, '/images/cover/038-dont-starve-together.jpg',
  'Affrontez à plusieurs les contraintes d’un monde de survie où la nourriture, la chaleur et la lumière ne sont jamais acquises. Les personnages et leurs particularités permettent de répartir les tâches au sein du groupe.

L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.',
  1
);


-- 039. Project Zomboid
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Project Zomboid', 6, 128000, '/images/cover/039-project-zomboid.jpg',
  'Tentez de survivre dans une région envahie de zombies en gérant vos besoins et vos déplacements. Les fouilles, les blessures, la discrétion et l’organisation d’un refuge composent une simulation de survie détaillée.

L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.',
  1
);


-- 040. Sons of the Forest
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Sons of the Forest', 6, 165000, '/images/cover/040-sons-of-the-forest.jpg',
  'Explorez une île isolée en réunissant les ressources nécessaires à votre survie. Le campement, les compagnons et les expéditions souterraines permettent d’organiser la recherche et de préparer les dangers à venir.

L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.',
  1
);


-- 041. Lethal Company
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Lethal Company', 5, 202000, '/images/cover/041-lethal-company.jpg',
  'Récupérez des objets dans des installations abandonnées pour remplir les objectifs d’une entreprise. La coordination de l’équipe et l’évaluation des risques deviennent essentielles lorsque les expéditions se prolongent.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  1
);


-- 042. Phasmophobia
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Phasmophobia', 5, 239000, '/images/cover/042-phasmophobia.jpg',
  'Enquêtez dans des lieux hantés en utilisant des instruments pour identifier les manifestations présentes. Les observations doivent être croisées avec les indices recueillis avant de tirer une conclusion.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  1
);


-- 043. Dying Light 2 Stay Human
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Dying Light 2 Stay Human', 1, 276000, '/images/cover/043-dying-light-2-stay-human.jpg',
  'Traversez une ville où les factions se disputent les ressources et les quartiers. Le parkour, les combats et les décisions de mission déterminent votre manière de progresser dans les différents secteurs.

L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.',
  1
);


-- 044. Left 4 Dead 2
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Left 4 Dead 2', 2, 43000, '/images/cover/044-left-4-dead-2.jpg',
  'Un groupe de survivants doit traverser des campagnes remplies d’infectés pour atteindre des zones d’évacuation. Les armes, les soins et les positions défensives se gèrent en équipe pour conserver une chance de sortir.

Le placement, la visibilité et la gestion des ressources structurent les affrontements. Repérez les accès, utilisez les obstacles et changez de position lorsque la situation l’exige. La découverte des armes et des outils disponibles permet de construire une approche adaptée aux espaces traversés plutôt que de conserver les mêmes habitudes partout.',
  1
);


-- 045. Portal 2
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Portal 2', 5, 80000, '/images/cover/045-portal-2.jpg',
  'Retournez dans les installations d’Aperture Science pour résoudre des énigmes enrichies de nouveaux mécanismes. Les surfaces, les gels et les déplacements doivent être combinés pour franchir des salles toujours plus complexes.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  1
);


-- 046. Half-Life
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Half-Life', 2, 117000, '/images/cover/046-half-life.jpg',
  'Gordon Freeman doit quitter un centre de recherche après une expérience désastreuse. L’observation des lieux, la résolution de situations environnementales et les combats permettent de progresser à travers le complexe.

Le placement, la visibilité et la gestion des ressources structurent les affrontements. Repérez les accès, utilisez les obstacles et changez de position lorsque la situation l’exige. La découverte des armes et des outils disponibles permet de construire une approche adaptée aux espaces traversés plutôt que de conserver les mêmes habitudes partout.',
  1
);


-- 047. Half-Life 2
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Half-Life 2', 2, 154000, '/images/cover/047-half-life-2.jpg',
  'Rejoignez la résistance dans un monde dominé par le Cartel. Les déplacements, les affrontements et la manipulation d’objets grâce au pistolet antigravité rythment la traversée des villes et des zones industrielles.

Le placement, la visibilité et la gestion des ressources structurent les affrontements. Repérez les accès, utilisez les obstacles et changez de position lorsque la situation l’exige. La découverte des armes et des outils disponibles permet de construire une approche adaptée aux espaces traversés plutôt que de conserver les mêmes habitudes partout.',
  1
);


-- 048. DOOM Eternal
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'DOOM Eternal', 2, 191000, '/images/cover/048-doom-eternal.jpg',
  'Enchaînez déplacements, changements d’armes et récupération de ressources dans des arènes exigeantes. Chaque adversaire demande de reconnaître ses attaques et de choisir les outils les plus efficaces pour garder l’avantage.

Le placement, la visibilité et la gestion des ressources structurent les affrontements. Repérez les accès, utilisez les obstacles et changez de position lorsque la situation l’exige. La découverte des armes et des outils disponibles permet de construire une approche adaptée aux espaces traversés plutôt que de conserver les mêmes habitudes partout.',
  1
);


-- 049. Titanfall 2
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Titanfall 2', 2, 228000, '/images/cover/049-titanfall-2.jpg',
  'Un pilote et son Titan apprennent à coopérer au cours d’une campagne de science-fiction. Les déplacements sur les murs et les affrontements à bord d’un robot géant créent deux rythmes de jeu complémentaires.

Le placement, la visibilité et la gestion des ressources structurent les affrontements. Repérez les accès, utilisez les obstacles et changez de position lorsque la situation l’exige. La découverte des armes et des outils disponibles permet de construire une approche adaptée aux espaces traversés plutôt que de conserver les mêmes habitudes partout.',
  1
);


-- 050. Ready or Not
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Ready or Not', 2, 265000, '/images/cover/050-ready-or-not.jpg',
  'Dirigez une unité d’intervention dans des environnements qui demandent une progression prudente. Les ordres, l’observation et les outils spécialisés servent à sécuriser des zones tout en limitant les risques.

Le placement, la visibilité et la gestion des ressources structurent les affrontements. Repérez les accès, utilisez les obstacles et changez de position lorsque la situation l’exige. La découverte des armes et des outils disponibles permet de construire une approche adaptée aux espaces traversés plutôt que de conserver les mêmes habitudes partout.',
  1
);


-- 051. BioShock
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'BioShock', 2, 302000, '/images/cover/051-bioshock.jpg',
  'Découvrez Rapture, une cité sous-marine dont les ambitions ont tourné au désastre. Les armes et les pouvoirs génétiques se combinent pour explorer des espaces où chaque rencontre apporte des éléments sur l’histoire du lieu.

Le placement, la visibilité et la gestion des ressources structurent les affrontements. Repérez les accès, utilisez les obstacles et changez de position lorsque la situation l’exige. La découverte des armes et des outils disponibles permet de construire une approche adaptée aux espaces traversés plutôt que de conserver les mêmes habitudes partout.',
  1
);


-- 052. BioShock Infinite
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'BioShock Infinite', 2, 69000, '/images/cover/052-bioshock-infinite.jpg',
  'Booker DeWitt recherche Elizabeth dans Columbia, une cité suspendue dans les airs. Les déplacements entre les quartiers et les combats mêlent armes, pouvoirs et interactions avec une alliée centrale dans le récit.

Le placement, la visibilité et la gestion des ressources structurent les affrontements. Repérez les accès, utilisez les obstacles et changez de position lorsque la situation l’exige. La découverte des armes et des outils disponibles permet de construire une approche adaptée aux espaces traversés plutôt que de conserver les mêmes habitudes partout.',
  1
);


-- 053. Resident Evil 2
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Resident Evil 2', 5, 106000, '/images/cover/053-resident-evil-2.jpg',
  'Explorez un commissariat et ses alentours alors que Raccoon City sombre dans le chaos. Les itinéraires, les énigmes et les ressources limitées doivent être gérés pour avancer sans se retrouver bloqué.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  1
);


-- 054. Resident Evil 4
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Resident Evil 4', 1, 143000, '/images/cover/054-resident-evil-4.jpg',
  'Leon Kennedy recherche une jeune femme disparue dans une région isolée. Les affrontements et les phases d’exploration demandent d’organiser l’inventaire et d’améliorer les armes en fonction des menaces.

L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.',
  1
);


-- 055. Resident Evil 7 biohazard
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Resident Evil 7 biohazard', 5, 180000, '/images/cover/055-resident-evil-7-biohazard.jpg',
  'Ethan Winters explore une propriété inquiétante à la recherche de sa femme. Les lieux fermés, les objets à examiner et les munitions rares construisent une aventure centrée sur la survie et l’observation.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  1
);


-- 056. Dark Souls III
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Dark Souls III', 8, 217000, '/images/cover/056-dark-souls-iii.jpg',
  'Traversez des royaumes en ruine pour retrouver les Seigneurs des Cendres. Le choix de l’équipement, la gestion de l’endurance et l’observation des attaques déterminent la progression dans les zones et les combats.

Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.',
  1
);


-- 057. Dark Souls: Remastered
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Dark Souls: Remastered', 8, 254000, '/images/cover/057-dark-souls-remastered.jpg',
  'Découvrez Lordran et ses chemins entrelacés en progressant depuis un refuge fragile vers des territoires hostiles. Les raccourcis, les améliorations d’équipement et les rencontres donnent du sens à chaque détour.

Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.',
  1
);


-- 058. The Elder Scrolls V: Skyrim Special Edition
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'The Elder Scrolls V: Skyrim Special Edition', 8, 291000, '/images/cover/058-the-elder-scrolls-v-skyrim-special-edition.png',
  'Créez un personnage et parcourez les provinces de Bordeciel à travers quêtes, donjons et villes. Les compétences progressent selon vos pratiques et permettent de développer un aventurier spécialisé ou polyvalent.

Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.',
  1
);


-- 059. Fallout: New Vegas
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Fallout: New Vegas', 8, 58000, '/images/cover/059-fallout-new-vegas.jpg',
  'Un coursier se retrouve au centre de rivalités autour de New Vegas et du désert du Mojave. Les compétences sociales et les décisions de faction offrent plusieurs façons d’aborder les missions.

Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.',
  1
);


-- 060. Mass Effect Legendary Edition
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Mass Effect Legendary Edition', 8, 95000, '/images/cover/060-mass-effect-legendary-edition.jpg',
  'Retrouvez le commandant Shepard dans une aventure spatiale réunissant les trois premiers Mass Effect. Les missions, les dialogues et les liens avec l’équipage accompagnent une menace à l’échelle de la galaxie.

Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.',
  1
);


-- 061. Dragon Age: Inquisition
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Dragon Age: Inquisition', 8, 132000, '/images/cover/061-dragon-age-inquisition.jpg',
  'Constituez l’Inquisition pour répondre à une crise qui bouleverse les royaumes de Thédas. Les compagnons, les expéditions et les décisions politiques soutiennent la progression d’un groupe aux compétences complémentaires.

Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.',
  1
);


-- 062. Disco Elysium
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Disco Elysium', 8, 169000, '/images/cover/062-disco-elysium.jpg',
  'Un détective tente de résoudre une affaire tout en reconstituant sa propre identité. Les compétences prennent la forme de voix intérieures et influencent les dialogues, les observations et les conclusions possibles.

Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.',
  1
);


-- 063. Undertale
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Undertale', 8, 206000, '/images/cover/063-undertale.jpg',
  'Traversez un monde souterrain habité par des monstres dont les rencontres ne se résolvent pas toujours par le combat. Les dialogues et les décisions du joueur influencent le déroulement de l’aventure.

Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.',
  1
);


-- 064. NieR:Automata
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'NieR:Automata', 8, 243000, '/images/cover/064-nier-automata.jpg',
  'Des androïdes parcourent une Terre abandonnée par l’humanité et occupée par des machines. L’action, l’exploration et les changements de point de vue accompagnent une histoire qui se découvre progressivement.

Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.',
  1
);


-- 065. Monster Hunter Rise
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Monster Hunter Rise', 8, 280000, '/images/cover/065-monster-hunter-rise.jpg',
  'Défendez le village de Kamura en partant chasser des monstres dans des environnements variés. Le Filoptère apporte de nouvelles possibilités de déplacement et permet de relier les actions pendant les combats.

Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.',
  1
);


-- 066. God of War
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'God of War', 1, 47000, '/images/cover/066-god-of-war.jpg',
  'Kratos et Atreus traversent les territoires de la mythologie nordique au cours d’un voyage familial. Les combats rapprochés, les énigmes et l’exploration développent les compétences des deux personnages.

L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.',
  1
);


-- 067. Horizon Forbidden West
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Horizon Forbidden West', 1, 84000, '/images/cover/067-horizon-forbidden-west.jpg',
  'Aloy voyage vers de nouvelles régions pour comprendre une menace qui affecte les écosystèmes. L’exploration verticale et sous-marine complète des combats contre des machines dont il faut analyser les composants.

L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.',
  1
);


-- 068. Marvel’s Spider-Man Remastered
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Marvel’s Spider-Man Remastered', 1, 121000, '/images/cover/068-marvels-spider-man-remastered.jpg',
  'Parcourez Manhattan en vous balançant entre les immeubles aux commandes de Peter Parker. Les missions et les activités urbaines alternent avec des combats où la mobilité et les gadgets occupent une place centrale.

L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.',
  1
);


-- 069. Marvel’s Spider-Man: Miles Morales
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Marvel’s Spider-Man: Miles Morales', 1, 158000, '/images/cover/069-marvels-spider-man-miles-morales.jpg',
  'Miles Morales apprend à défendre sa ville tout en développant ses propres capacités. Les déplacements et les combats associent les techniques de Spider-Man à de nouveaux pouvoirs et à une approche plus discrète.

L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.',
  1
);


-- 070. Batman: Arkham City
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Batman: Arkham City', 1, 195000, '/images/cover/070-batman-arkham-city.jpg',
  'Explorez un quartier transformé en prison à ciel ouvert au cœur de Gotham. Les déplacements en planant et les gadgets permettent d’alterner enquêtes, combats et infiltration au fil des missions.

L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.',
  1
);


-- 071. Batman: Arkham Knight
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Batman: Arkham Knight', 1, 232000, '/images/cover/071-batman-arkham-knight.jpg',
  'Batman affronte une crise majeure dans les rues de Gotham. Les déplacements, les enquêtes et les affrontements sont complétés par l’utilisation de la Batmobile dans plusieurs situations de l’aventure.

L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.',
  1
);


-- 072. Assassin’s Creed Origins
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Assassin’s Creed Origins', 1, 269000, '/images/cover/072-assassins-creed-origins.jpg',
  'Bayek traverse l’Égypte ancienne pour mener une enquête personnelle au milieu de tensions politiques. L’exploration, les approches discrètes et le développement de l’équipement soutiennent les missions principales et secondaires.

L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.',
  1
);


-- 073. Assassin’s Creed Valhalla
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Assassin’s Creed Valhalla', 8, 36000, '/images/cover/073-assassins-creed-valhalla.jpg',
  'Eivor conduit un clan viking vers de nouvelles terres et cherche des alliances pour installer sa communauté. Les expéditions, l’exploration et le développement de la colonie accompagnent la progression du récit.

Prenez le temps de découvrir les compétences et les possibilités de personnalisation avant de vous spécialiser. Les rencontres et les missions permettent de comprendre les enjeux du monde traversé. Une progression réfléchie facilite l’adaptation aux nouveaux adversaires et donne davantage de cohérence aux choix d’équipement ou de personnage.',
  1
);


-- 074. Tomb Raider
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Tomb Raider', 5, 73000, '/images/cover/074-tomb-raider.jpg',
  'Lara Croft doit survivre après un naufrage sur une île isolée. Les déplacements, les fouilles et l’amélioration du matériel accompagnent la découverte de lieux dont les dangers dépassent le simple accident.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  1
);


-- 075. Rise of the Tomb Raider
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Rise of the Tomb Raider', 5, 110000, '/images/cover/075-rise-of-the-tomb-raider.jpg',
  'Lara poursuit les traces d’une cité perdue dans des environnements où la préparation est essentielle. Les expéditions associent collecte, exploration de ruines, affrontements et résolution d’énigmes.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  1
);


-- 076. Uncharted: Legacy of Thieves Collection
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Uncharted: Legacy of Thieves Collection', 5, 147000, '/images/cover/076-uncharted-legacy-of-thieves-collection.jpg',
  'Retrouvez Nathan Drake et Chloe Frazer dans deux aventures de chasse au trésor. L’exploration des ruines, les séquences d’escalade et les poursuites alternent avec des rencontres et des énigmes.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  1
);


-- 077. A Plague Tale: Innocence
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'A Plague Tale: Innocence', 5, 184000, '/images/cover/077-a-plague-tale-innocence.jpg',
  'Amicia protège son frère Hugo à travers des villages et des campagnes traversés par une épidémie. La lumière, la discrétion et les objets disponibles servent à ouvrir des passages sans affronter directement chaque danger.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  1
);


-- 078. Hellblade: Senua’s Sacrifice
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Hellblade: Senua’s Sacrifice', 5, 221000, '/images/cover/078-hellblade-senuas-sacrifice.jpg',
  'Senua entreprend un voyage inspiré des mythes nordiques et de son expérience personnelle. Les combats, les perceptions et les énigmes visuelles composent une aventure centrée sur son point de vue.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  1
);


-- 079. Control
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Control', 1, 258000, '/images/cover/079-control.jpg',
  'Jesse Faden explore le siège d’une agence dont les espaces échappent aux lois ordinaires. Les pouvoirs et l’arme de service se développent au fil d’enquêtes dans des bureaux et des secteurs transformés.

L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.',
  1
);


-- 080. Alan Wake
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Alan Wake', 5, 295000, '/images/cover/080-alan-wake.jpg',
  'Un écrivain cherche sa femme dans une petite ville entourée de forêts. La lumière devient un outil central pour se défendre et comprendre les événements qui semblent suivre un récit qu’il ne maîtrise plus.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  1
);


-- 081. Detroit: Become Human
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Detroit: Become Human', 5, 62000, '/images/cover/081-detroit-become-human.jpg',
  'Suivez plusieurs androïdes dans une ville où leur place dans la société devient un sujet de conflit. Les observations et les choix de dialogue orientent des scènes dont les issues peuvent fortement varier.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  1
);


-- 082. Heavy Rain
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Heavy Rain', 5, 99000, '/images/cover/082-heavy-rain.jpg',
  'Plusieurs personnages cherchent à résoudre une affaire de disparition dans une ville pluvieuse. Les actions choisies dans chaque scène peuvent modifier les relations, les indices disponibles et les conclusions du récit.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  1
);


-- 083. Life is Strange
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Life is Strange', 5, 136000, '/images/cover/083-life-is-strange.jpg',
  'Max retrouve son amie Chloe et découvre un pouvoir qui permet de revenir sur certains événements. Les dialogues et l’exploration d’un environnement scolaire conduisent à des décisions qui engagent les personnages.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  1
);


-- 084. Outer Wilds
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Outer Wilds', 5, 173000, '/images/cover/084-outer-wilds.jpg',
  'Explorez un petit système solaire pris dans une boucle temporelle. Les ruines et les phénomènes observés servent à comprendre les liens entre les planètes plutôt qu’à accumuler de l’équipement.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  1
);


-- 085. No Man’s Sky
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'No Man’s Sky', 5, 210000, '/images/cover/085-no-mans-sky.jpg',
  'Voyagez entre des systèmes stellaires pour explorer des planètes, découvrir des ressources et améliorer votre équipement. La construction de bases et l’acquisition de vaisseaux permettent de développer votre manière de parcourir la galaxie.

La découverte des lieux occupe une place importante dans cette aventure. Observez les détails, examinez les chemins secondaires et prenez le temps de relier les indices rencontrés. Une progression attentive permet de mieux comprendre le contexte des événements et de repérer les possibilités que l’environnement met à votre disposition.',
  1
);


-- 086. Astroneer
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Astroneer', 6, 247000, '/images/cover/086-astroneer.jpg',
  'Explorez des planètes en modelant le terrain et en installant des équipements de recherche. Les ressources et les réseaux d’énergie permettent de développer des bases puis de préparer de nouvelles expéditions.

L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.',
  1
);


-- 087. Sid Meier’s Civilization VI
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Sid Meier’s Civilization VI', 9, 284000, '/images/cover/087-sid-meiers-civilization-vi.jpg',
  'Faites évoluer une civilisation à travers les époques en choisissant ses villes, ses recherches et ses relations diplomatiques. Les décisions économiques, culturelles et militaires préparent différentes voies vers la victoire.

Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.',
  1
);


-- 088. Sid Meier’s Civilization V
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Sid Meier’s Civilization V', 9, 51000, '/images/cover/088-sid-meiers-civilization-v.jpg',
  'Conduisez une civilisation depuis ses premières villes jusqu’à une puissance mondiale. L’exploration de la carte, les recherches et les relations avec les voisins imposent de construire une stratégie sur le long terme.

Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.',
  1
);


-- 089. StarCraft II
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'StarCraft II', 9, 88000, '/images/cover/089-starcraft-ii.jpg',
  'Choisissez une faction et organisez rapidement la récolte, la production et les déplacements de vos unités. Les informations recueillies sur l’adversaire déterminent les réponses tactiques et les priorités de votre base.

Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.',
  1
);


-- 090. Warcraft III: Reforged
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Warcraft III: Reforged', 9, 125000, '/images/cover/090-warcraft-iii-reforged.jpg',
  'Suivez plusieurs peuples d’Azeroth dans des campagnes où les héros accompagnent des armées en temps réel. L’expérience des unités principales et la composition des troupes ajoutent une dimension de progression aux affrontements.

Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.',
  1
);


-- 091. Total War: WARHAMMER III
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Total War: WARHAMMER III', 9, 162000, '/images/cover/091-total-war-warhammer-iii.jpg',
  'Développez un empire sur une carte stratégique avant de diriger ses armées dans de grandes batailles. Les factions et leurs unités imposent des choix différents dans la diplomatie, la conquête et les affrontements.

Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.',
  1
);


-- 092. Crusader Kings III
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Crusader Kings III', 9, 199000, '/images/cover/092-crusader-kings-iii.jpg',
  'Dirigez une dynastie plutôt qu’un seul royaume et préparez la transmission du pouvoir. Les mariages, les alliances et les ambitions des personnages façonnent une histoire politique qui se poursuit entre générations.

Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.',
  1
);


-- 093. Europa Universalis IV
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Europa Universalis IV', 9, 236000, '/images/cover/093-europa-universalis-iv.jpg',
  'Prenez les commandes d’un État et faites évoluer son influence au fil des siècles. Les décisions économiques, diplomatiques et militaires permettent d’organiser le commerce et de répondre aux changements de l’équilibre mondial.

Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.',
  1
);


-- 094. Hearts of Iron IV
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Hearts of Iron IV', 9, 273000, '/images/cover/094-hearts-of-iron-iv.jpg',
  'Organisez l’industrie, la recherche et les armées d’un pays dans un contexte de guerre mondiale. Les plans d’opération et la logistique relient les décisions prises à l’arrière aux résultats sur le terrain.

Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.',
  1
);


-- 095. XCOM 2
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'XCOM 2', 9, 40000, '/images/cover/095-xcom-2.jpg',
  'Dirigez une résistance qui doit choisir ses missions et développer son équipement avant d’envoyer des escouades sur le terrain. Chaque opération combine placement, compétences et gestion des risques.

Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.',
  1
);


-- 096. Into the Breach
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Into the Breach', 9, 77000, '/images/cover/096-into-the-breach.jpg',
  'Protégez des villes avec une petite équipe de robots face à des attaques annoncées à l’avance. Les déplacements, les obstacles et les effets de vos armes servent à résoudre chaque tour comme une situation tactique.

Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.',
  1
);


-- 097. Frostpunk
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Frostpunk', 9, 114000, '/images/cover/097-frostpunk.jpg',
  'Gérez une ville isolée autour d’un générateur dans un monde glacé. Les besoins de chaleur, les ressources et les décisions sociales doivent être conciliés pour préserver les chances de survie de la population.

Chaque décision engage une partie des ressources disponibles et prépare les tours ou les affrontements suivants. Observez la situation avant de vous développer et ajustez vos priorités lorsque les conditions changent. La préparation et la recherche d’un équilibre entre plusieurs besoins sont souvent plus utiles qu’une expansion trop rapide.',
  1
);


-- 098. Prison Architect
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Prison Architect', 6, 151000, '/images/cover/098-prison-architect.jpg',
  'Construisez et organisez un établissement en planifiant ses espaces, ses équipes et ses services. Les flux de déplacement et les besoins quotidiens influencent la sécurité et le fonctionnement du site.

L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.',
  1
);


-- 099. Two Point Hospital
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Two Point Hospital', 6, 188000, '/images/cover/099-two-point-hospital.jpg',
  'Développez des hôpitaux où des maladies fantaisistes demandent des services spécialisés. L’agencement des salles, la formation du personnel et les équipements déterminent la qualité des soins et la rentabilité.

L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.',
  1
);


-- 100. House Flipper
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'House Flipper', 6, 225000, '/images/cover/100-house-flipper.jpg',
  'Achetez des logements à rénover puis transformez leurs pièces en réalisant les travaux nécessaires. La peinture, le nettoyage et le choix du mobilier permettent de préparer un bien à la revente.

L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.',
  1
);


-- 101. PowerWash Simulator
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'PowerWash Simulator', 6, 262000, '/images/cover/101-powerwash-simulator.jpg',
  'Nettoyez progressivement des lieux et des objets avec un équipement de lavage à haute pression. Les buses, les angles et l’observation des surfaces servent à retrouver les zones qui restent à traiter.

L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.',
  1
);


-- 102. SnowRunner
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'SnowRunner', 6, 299000, '/images/cover/102-snowrunner.jpg',
  'Transportez du matériel sur des routes difficiles où la boue, l’eau et les pentes peuvent immobiliser votre véhicule. Le choix des pneus, des itinéraires et des points d’appui fait partie de chaque mission.

L’organisation devient progressivement aussi importante que les premières actions de découverte. Observez les besoins, répartissez vos ressources et préparez les prochaines étapes avant d’agrandir vos installations ou de partir plus loin. Une approche méthodique aide à comprendre les systèmes du jeu et à corriger les difficultés avant qu’elles ne s’accumulent.',
  1
);


-- 103. Assetto Corsa
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Assetto Corsa', 7, 66000, '/images/cover/103-assetto-corsa.png',
  'Prenez le volant sur circuit avec une conduite qui met l’accent sur le comportement des véhicules. Les réglages et la connaissance des trajectoires servent à améliorer la régularité et les temps au tour.

La connaissance des trajectoires et des réactions du véhicule se construit au fil des essais. Préparez les virages, adaptez votre vitesse aux surfaces et cherchez d’abord la régularité. L’amélioration des chronos ou des résultats vient ensuite d’une meilleure anticipation plutôt que d’une prise de risque permanente.',
  1
);


-- 104. Assetto Corsa Competizione
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Assetto Corsa Competizione', 7, 103000, '/images/cover/104-assetto-corsa-competizione.jpg',
  'Participez à des courses de voitures de grand tourisme où la régularité, le freinage et la gestion de l’adhérence sont déterminants. Les sessions permettent de travailler les réglages et les procédures de course.

La connaissance des trajectoires et des réactions du véhicule se construit au fil des essais. Préparez les virages, adaptez votre vitesse aux surfaces et cherchez d’abord la régularité. L’amélioration des chronos ou des résultats vient ensuite d’une meilleure anticipation plutôt que d’une prise de risque permanente.',
  1
);


-- 105. DiRT Rally 2.0
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'DiRT Rally 2.0', 7, 140000, '/images/cover/105-dirt-rally-2-0.jpg',
  'Affrontez des spéciales de rallye où la lecture des notes et l’anticipation des surfaces guident chaque virage. Les véhicules et leurs réglages demandent d’adapter la conduite aux conditions rencontrées.

La connaissance des trajectoires et des réactions du véhicule se construit au fil des essais. Préparez les virages, adaptez votre vitesse aux surfaces et cherchez d’abord la régularité. L’amélioration des chronos ou des résultats vient ensuite d’une meilleure anticipation plutôt que d’une prise de risque permanente.',
  1
);


-- 106. Need for Speed Unbound
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Need for Speed Unbound', 7, 177000, '/images/cover/106-need-for-speed-unbound.jpg',
  'Développez votre réputation dans des courses de rue où la préparation du véhicule compte autant que la prise de risque. Le style visuel mêle conduite automobile et effets graphiques expressifs.

La connaissance des trajectoires et des réactions du véhicule se construit au fil des essais. Préparez les virages, adaptez votre vitesse aux surfaces et cherchez d’abord la régularité. L’amélioration des chronos ou des résultats vient ensuite d’une meilleure anticipation plutôt que d’une prise de risque permanente.',
  1
);


-- 107. Burnout Paradise Remastered
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Burnout Paradise Remastered', 7, 214000, '/images/cover/107-burnout-paradise-remastered.jpg',
  'Explorez Paradise City en déclenchant des épreuves directement dans ses rues. La vitesse et le choix des itinéraires rythment des courses où les collisions font partie de la compétition.

La connaissance des trajectoires et des réactions du véhicule se construit au fil des essais. Préparez les virages, adaptez votre vitesse aux surfaces et cherchez d’abord la régularité. L’amélioration des chronos ou des résultats vient ensuite d’une meilleure anticipation plutôt que d’une prise de risque permanente.',
  1
);


-- 108. Wreckfest
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Wreckfest', 7, 251000, '/images/cover/108-wreckfest.jpg',
  'Participez à des courses où les contacts et les dommages mécaniques modifient le comportement des voitures. Le choix du véhicule et des protections aide à trouver un équilibre entre vitesse et résistance.

La connaissance des trajectoires et des réactions du véhicule se construit au fil des essais. Préparez les virages, adaptez votre vitesse aux surfaces et cherchez d’abord la régularité. L’amélioration des chronos ou des résultats vient ensuite d’une meilleure anticipation plutôt que d’une prise de risque permanente.',
  1
);


-- 109. Rocket League
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Rocket League', 4, 288000, '/images/cover/109-rocket-league.jpg',
  'Deux équipes utilisent des voitures pour envoyer un ballon dans le but adverse. La conduite, les sauts et la gestion du turbo donnent naissance à des actions où le placement collectif est essentiel.

La pratique permet de mieux comprendre les commandes, les déplacements et les choix qui influencent une rencontre. Commencez par les situations les plus simples, puis adaptez vos décisions au rythme du jeu. La lecture de l’action et la régularité sont utiles pour progresser sans dépendre uniquement d’initiatives individuelles.',
  1
);


-- 110. Tony Hawk’s Pro Skater 1 + 2
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Tony Hawk’s Pro Skater 1 + 2', 4, 55000, '/images/cover/110-tony-hawks-pro-skater-1-2.jpg',
  'Retrouvez des skateparks et des objectifs qui encouragent à combiner figures et déplacements. Les enchaînements, les transferts et la connaissance des lieux permettent de construire des séries de plus en plus longues.

La pratique permet de mieux comprendre les commandes, les déplacements et les choix qui influencent une rencontre. Commencez par les situations les plus simples, puis adaptez vos décisions au rythme du jeu. La lecture de l’action et la régularité sont utiles pour progresser sans dépendre uniquement d’initiatives individuelles.',
  1
);


-- 111. NBA 2K23
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'NBA 2K23', 4, 92000, '/images/cover/111-nba-2k23.jpg',
  'Retrouvez le basketball dans des rencontres où le placement et les systèmes de jeu structurent les attaques. Les différents modes permettent d’alterner contrôle d’équipe et développement d’un joueur.

La pratique permet de mieux comprendre les commandes, les déplacements et les choix qui influencent une rencontre. Commencez par les situations les plus simples, puis adaptez vos décisions au rythme du jeu. La lecture de l’action et la régularité sont utiles pour progresser sans dépendre uniquement d’initiatives individuelles.',
  1
);


-- 112. WWE 2K23
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'WWE 2K23', 4, 129000, '/images/cover/112-wwe-2k23.jpg',
  'Montez sur le ring dans des combats qui mêlent prises, contres et gestion de l’endurance. Les personnages et les types de rencontre permettent de varier les stratégies et de personnaliser les affrontements.

La pratique permet de mieux comprendre les commandes, les déplacements et les choix qui influencent une rencontre. Commencez par les situations les plus simples, puis adaptez vos décisions au rythme du jeu. La lecture de l’action et la régularité sont utiles pour progresser sans dépendre uniquement d’initiatives individuelles.',
  1
);


-- 113. EA SPORTS FC 24
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'EA SPORTS FC 24', 4, 166000, '/images/cover/113-ea-sports-fc-24.jpg',
  'Construisez vos actions sur un terrain de football en combinant passes, appels et organisation défensive. Les modes de carrière et les rencontres permettent de gérer un effectif et d’ajuster sa progression.

La pratique permet de mieux comprendre les commandes, les déplacements et les choix qui influencent une rencontre. Commencez par les situations les plus simples, puis adaptez vos décisions au rythme du jeu. La lecture de l’action et la régularité sont utiles pour progresser sans dépendre uniquement d’initiatives individuelles.',
  1
);


-- 114. Super Smash Bros. Ultimate
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Super Smash Bros. Ultimate', 1, 203000, '/images/cover/114-super-smash-bros-ultimate.jpg',
  'Des personnages issus de plusieurs univers s’affrontent sur des arènes aux configurations variées. Le placement, les esquives et les attaques servent à projeter les adversaires hors de la zone de combat.

L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.',
  5
);


-- 115. Splatoon 3
INSERT INTO product(nom_product, id_category, prix, img, description_product, id_platforme) VALUES (
  'Splatoon 3', 1, 240000, '/images/cover/115-splatoon-3.jpg',
  'Des équipes s’affrontent avec des armes à encre pour contrôler l’espace et accomplir des objectifs. La forme de déplacement et les capacités de l’équipement permettent de soutenir l’équipe ou de reprendre une zone.

L’action demande d’observer le terrain, de reconnaître les ouvertures et de choisir le bon moment pour agir. Prenez le temps de découvrir les commandes et les possibilités de votre équipement : une approche maîtrisée aide à aborder les situations plus complexes sans se limiter à une seule technique.',
  5
);
