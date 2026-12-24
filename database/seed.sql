
SET NAMES utf8mb4;


DELETE FROM formations;
DELETE FROM formateurs;
DELETE FROM categories;

INSERT INTO categories (id,nom) VALUES
(1,'Développement Web'),
(2,'Design'),
(3,'Marketing Digital'),
(4,'Data'),
(5,'Management');


INSERT INTO formateurs (id,nom_complet, email, specialite, telephone) VALUES
(1,'Ahmed Benali', 'ahmed@gmail.com', 'Développement Web', '0612345678'),
(2,'Sara El Amrani', 'sara@gmail.com', 'Design Graphique', '0612345679'),
(3,'Youssef Karim', 'youssef@gmail.com', 'Marketing Digital', '0612345680'),
(4,'Nadia Fassi', 'nadia@gmail.com', 'Analyse des Données', '0612345681'),
(5,'Omar Tazi', 'omar@gmail.com', 'Python', '0612345682'),
(6,'Salma Idrissi', 'salma@gmail.com', 'Gestion de Projet', '0612345683'),
(7,'Mehdi Alaoui', 'mehdi@gmail.com', 'UI/UX Design', '0612345684'),
(8,'Karim Bennis', 'karim@gmail.com', 'Cybersécurité', '0612345685'),
(9,'Lina Chraibi', 'lina@gmail.com', 'Bases de Données', '0612345686'),
(10,'Amine Haddad', 'amine@gmail.com', 'Applications Mobiles', '0612345687');


INSERT INTO formations
(id,intitule, descri_ption, categorie_id, formateur_id,
 niveau, duree, prix, date_debut, places, imagee, statut)
VALUES

(1,'Développement Web Full Stack',
'Créer des applications web avec HTML, CSS, JavaScript et PHP.',
1, 1, 'Avance', 60, 2500, '2027-01-15', 15,
'https://images.unsplash.com/photo-1498050108023-c5249f4df085',
'Disponible'),

(2,'Design Graphique',
'Apprendre les bases du design graphique et créer des visuels.',
2, 2, 'Debutant', 30, 1200, '2027-01-20', 20,
'https://images.unsplash.com/photo-1626785774573-4b799315345d',
'Disponible'),

(3,'Marketing Digital',
'Maîtriser les stratégies de marketing digital et les réseaux sociaux.',
3, 3, 'Intermediaire', 40, 1800, '2027-01-25', 12,
'https://images.unsplash.com/photo-1460925895917-afdab827c52f',
'Disponible'),

(4,'Analyse des Données avec Excel',
'Apprendre à analyser les données avec Excel.',
4, 4, 'Debutant', 25, 900, '2027-02-01', 0,
'https://images.unsplash.com/photo-1551288049-bebda4e38f71',
'Complet'),

(5,'Programmation Python',
'Apprendre les fondamentaux du langage Python.',
1, 5, 'Intermediaire', 45, 2000, '2027-02-05', 10,
'https://images.unsplash.com/photo-1526379095098-d400fd0bf935',
'Disponible'),

(6,'Gestion de Projet',
'Découvrir les méthodes et outils de gestion de projet.',
5, 6, 'Avance', 35, 1500, '2027-02-10', 8,
'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40',
'Disponible'),

(7,'UI/UX Design',
'Concevoir des interfaces modernes et faciles à utiliser.',
2, 7, 'Intermediaire', 40, 1700, '2027-02-15', 18,
'https://images.unsplash.com/photo-1586717791821-3f44a563fa4c',
'Disponible'),

(8,'Introduction à la Cybersécurité',
'Comprendre les bases de la sécurité informatique.',
1, 8, 'Debutant', 20, 1000, '2027-02-20', 0,
'https://images.unsplash.com/photo-1550751827-4bd374c3f58b',
'Annule'),

(9,'Bases de Données SQL',
'Apprendre à créer et gérer des bases de données SQL.',
4, 9, 'Intermediaire', 30, 1300, '2027-03-01', 14,
'https://images.unsplash.com/photo-1544383835-bda2bc66a55d',
'Disponible'),

(10,'Développement d''Applications Mobiles',
'Découvrir les étapes de création des applications mobiles.',
1, 10, 'Avance', 55, 2300, '2027-03-05', 10,
'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9',
'Disponible');


SELECT * FROM categories;

SELECT * FROM formateurs;

SELECT * FROM formations;

