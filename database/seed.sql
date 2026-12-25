USE skillhub_db;

INSERT INTO categories (id, name) VALUES
(1, 'Developpement Web'),
(2, 'Design'), 
(3, 'Marketing Digital'), 
(4, 'Data'), 
(5, 'Management');

INSERT INTO formateurs (id, name) VALUES
(1, 'Sara Alaoui'), 
(2, 'Youssef Benali'), 
(3, 'Imane Tazi');

INSERT INTO formations (title, description, category_id, formateur_id, level, duration, price, start_date, places, image_url, status) VALUES
('PHP et MySQL', 'Application web avec PHP et PDO.', 1, 1, 'Debutant', 40, 2500, '2027-01-11', 20, 'https://picsum.photos/seed/php/600/400', 'Disponible'),
('UI Design', 'Concevoir des interfaces claires.', 2, 3, 'Intermediaire', 30, 1800, '2027-02-01', 15, 'https://picsum.photos/seed/ui/600/400', 'Disponible'),
('Reseaux sociaux', 'Strategie de contenu.', 3, 2, 'Debutant', 20, 1200, '2027-02-15', 25, 'https://picsum.photos/seed/social/600/400', 'Complet'),
('Analyse de donnees', 'Analyser des donnees avec SQL.', 4, 2, 'Avance', 50, 3500, '2027-03-01', 12, 'https://picsum.photos/seed/data/600/400', 'Disponible'),
('Gestion Agile', 'Travailler avec Scrum.', 5, 1, 'Intermediaire', 24, 2000, '2027-03-15', 18, 'https://picsum.photos/seed/agile/600/400', 'Annule');