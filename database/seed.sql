INSERT INTO roles(libelle) VALUES ('Visiteur'),('Utilisateur'),('Gestionnaire'),('Admin');

INSERT INTO category(nom_category) VALUES ('Action'),('FPS'),('Arcade'),('Sport'),('Aventure'),('Simulation'),('Course'),('RPG'),('Stratégie');

INSERT INTO platforme(nom_platforme) VALUES ('PC'),('Mobile'),('PlayStation'),('Xbox'),('Nintendo Switch');

INSERT INTO product(nom_product, id_category, prix, description_product, id_platforme) VALUES 
('The Legend of Zelda: Breath of the Wild', 5, 59.99, 'Explorez un vaste monde ouvert dans ce jeu d''aventure épique.', 5),
('Call of Duty: Modern Warfare', 2, 69.99, 'Plongez dans l''action intense de ce FPS moderne.', 3),
('FIFA 23', 4, 49.99, 'Jouez au football avec les meilleures équipes et joueurs du monde.', 3),
('Forza Horizon 5', 7, 59.99, 'Découvrez des paysages magnifiques et des courses palpitantes.', 4),
('Stardew Valley', 6, 14.99, 'Créez votre ferme et vivez une vie paisible à la campagne.', 1),
('Final Fantasy VII Remake', 8, 69.99, 'Revivez l''aventure classique avec des graphismes modernes.', 3),
('Age of Empires IV', 9, 49.99, 'Construisez votre empire et menez vos armées à la victoire.', 1),
('Super Mario Odyssey', 5, 59.99, 'Partez à l''aventure avec Mario dans un monde coloré et fantastique.', 5),
('Resident Evil Village', 5, 59.99, 'Survivez à l''horreur dans ce jeu d''aventure terrifiant.', 3),
('The Witcher 3: Wild Hunt', 8, 39.99, 'Incarnez Geralt de Riv dans un monde ouvert rempli de quêtes et de monstres.', 1),
('Minecraft', 6, 26.95, 'Construisez et explorez des mondes infinis dans ce jeu de création.', 1),
('Grand Theft Auto V', 5, 29.99, 'Vivez la vie criminelle dans cette aventure en monde ouvert.', 1),
('Overwatch', 2, 39.99, 'Participez à des combats d''équipe intenses dans ce FPS multijoueur.', 1),
('Animal Crossing: New Horizons', 5, 59.99, 'Créez votre île paradisiaque et interagissez avec les habitants.', 5),
('Cyberpunk 2077', 8, 59.99, 'Plongez dans un futur dystopique rempli de technologie et de danger.', 1);