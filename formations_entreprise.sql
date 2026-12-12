-- RESET COMPLET : supprime puis recrée la base formations_entreprise avec les données de test
-- Mot de passe de tous les comptes : Test1234
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
DROP DATABASE IF EXISTS formations_entreprise;
SET FOREIGN_KEY_CHECKS = 1;


CREATE DATABASE IF NOT EXISTS formations_entreprise
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE formations_entreprise;

CREATE TABLE utilisateur (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  nom           VARCHAR(100) NOT NULL,
  prenom        VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL UNIQUE,
  mot_de_passe  VARCHAR(255) NOT NULL,
  telephone     VARCHAR(20),
  service       VARCHAR(100),
  poste         VARCHAR(100),
  role          ENUM('ADMINISTRATEUR','FORMATEUR','EMPLOYE') NOT NULL DEFAULT 'EMPLOYE'
) ENGINE=InnoDB;

CREATE TABLE formation (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  titre        VARCHAR(150) NOT NULL,
  description  TEXT,
  domaine      ENUM('INFORMATIQUE','MANAGEMENT','MARKETING','COMMUNICATION','SECURITE') NOT NULL,
  duree        INT NOT NULL COMMENT 'en heures',
  niveau       VARCHAR(50) NOT NULL,
  type         ENUM('INTERNE','EXTERNE') NOT NULL DEFAULT 'INTERNE',
  admin_id     INT NOT NULL,
  CONSTRAINT fk_formation_admin FOREIGN KEY (admin_id) REFERENCES utilisateur(id),
  CONSTRAINT chk_duree CHECK (duree > 0)
) ENGINE=InnoDB;

CREATE TABLE support_formation (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  titre           VARCHAR(150) NOT NULL,
  chemin_fichier  VARCHAR(255) NOT NULL,
  formation_id    INT NOT NULL,
  CONSTRAINT fk_support_formation FOREIGN KEY (formation_id) REFERENCES formation(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE session (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  date_debut     DATE NOT NULL,
  date_fin       DATE NOT NULL,
  lieu           VARCHAR(150) NOT NULL,
  nombre_places  INT NOT NULL,
  formation_id   INT NOT NULL,
  formateur_id   INT NOT NULL,
  CONSTRAINT fk_session_formation FOREIGN KEY (formation_id) REFERENCES formation(id),
  CONSTRAINT fk_session_formateur FOREIGN KEY (formateur_id) REFERENCES utilisateur(id),
  CONSTRAINT chk_dates CHECK (date_fin >= date_debut),
  CONSTRAINT chk_places CHECK (nombre_places > 0)
) ENGINE=InnoDB;

CREATE TABLE inscription (
  id                INT AUTO_INCREMENT PRIMARY KEY,
  date_inscription  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  statut            ENUM('CONFIRMEE','ANNULEE') NOT NULL DEFAULT 'CONFIRMEE',
  employe_id        INT NOT NULL,
  session_id        INT NOT NULL,
  CONSTRAINT uq_inscription UNIQUE (employe_id, session_id),
  CONSTRAINT fk_inscription_employe FOREIGN KEY (employe_id) REFERENCES utilisateur(id),
  CONSTRAINT fk_inscription_session FOREIGN KEY (session_id) REFERENCES session(id)
) ENGINE=InnoDB;

CREATE TABLE presence (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  date_presence   DATE NOT NULL,
  statut          ENUM('PRESENT','ABSENT','EXCUSE') NOT NULL,
  inscription_id  INT NOT NULL,
  CONSTRAINT uq_presence UNIQUE (inscription_id, date_presence),
  CONSTRAINT fk_presence_inscription FOREIGN KEY (inscription_id) REFERENCES inscription(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE evaluation (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  note            DECIMAL(4,2) NOT NULL,
  commentaire     TEXT,
  inscription_id  INT NOT NULL UNIQUE,
  formateur_id    INT NOT NULL,
  CONSTRAINT fk_evaluation_inscription FOREIGN KEY (inscription_id) REFERENCES inscription(id),
  CONSTRAINT fk_evaluation_formateur FOREIGN KEY (formateur_id) REFERENCES utilisateur(id),
  CONSTRAINT chk_note CHECK (note BETWEEN 0 AND 20)
) ENGINE=InnoDB;

CREATE TABLE demande_inscription (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  nom              VARCHAR(100) NOT NULL,
  prenom           VARCHAR(100) NOT NULL,
  email            VARCHAR(150) NOT NULL,
  mot_de_passe     VARCHAR(255) NOT NULL COMMENT 'hash bcrypt, copié dans utilisateur à l''acceptation',
  telephone        VARCHAR(20),
  service          VARCHAR(100),
  poste            VARCHAR(100),
  date_demande     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  statut           ENUM('EN_ATTENTE','ACCEPTEE','REFUSEE') NOT NULL DEFAULT 'EN_ATTENTE',
  date_traitement  DATETIME NULL,
  admin_id         INT NULL,
  INDEX idx_demande_email (email),
  INDEX idx_demande_statut (statut),
  CONSTRAINT fk_demande_admin FOREIGN KEY (admin_id) REFERENCES utilisateur(id) ON DELETE SET NULL
) ENGINE=InnoDB;

START TRANSACTION;

INSERT INTO utilisateur (id, nom, prenom, email, mot_de_passe, telephone, service, poste, role) VALUES
(1,'Alaoui','Samira','admin@entreprise.test','$2y$10$7EtSMfaQ0xrSR5Rlxfh5r.wdnq8MH9j7z6EAyUKcKbXvgncQkWMHi','0600000001','Ressources humaines','Responsable RH','ADMINISTRATEUR'),
(2,'Bennani','Karim','karim@entreprise.test','$2y$10$7EtSMfaQ0xrSR5Rlxfh5r.wdnq8MH9j7z6EAyUKcKbXvgncQkWMHi','0600000002','Formation','Formateur informatique','FORMATEUR'),
(3,'Idrissi','Nadia','nadia@entreprise.test','$2y$10$7EtSMfaQ0xrSR5Rlxfh5r.wdnq8MH9j7z6EAyUKcKbXvgncQkWMHi','0600000003','Formation','Formatrice management','FORMATEUR'),
(4,'Tazi','Youssef','youssef@entreprise.test','$2y$10$7EtSMfaQ0xrSR5Rlxfh5r.wdnq8MH9j7z6EAyUKcKbXvgncQkWMHi','0600000004','Informatique','Développeur','EMPLOYE'),
(5,'Chraibi','Salma','salma@entreprise.test','$2y$10$7EtSMfaQ0xrSR5Rlxfh5r.wdnq8MH9j7z6EAyUKcKbXvgncQkWMHi','0600000005','Marketing','Chargée de marketing','EMPLOYE'),
(6,'Fassi','Omar','omar@entreprise.test','$2y$10$7EtSMfaQ0xrSR5Rlxfh5r.wdnq8MH9j7z6EAyUKcKbXvgncQkWMHi','0600000006','Commercial','Commercial','EMPLOYE'),
(7,'Amrani','Hind','hind@entreprise.test','$2y$10$7EtSMfaQ0xrSR5Rlxfh5r.wdnq8MH9j7z6EAyUKcKbXvgncQkWMHi','0600000007','Informatique','Technicienne réseau','EMPLOYE'),
(8,'Berrada','Mehdi','mehdi@entreprise.test','$2y$10$7EtSMfaQ0xrSR5Rlxfh5r.wdnq8MH9j7z6EAyUKcKbXvgncQkWMHi','0600000008','Finance','Comptable','EMPLOYE');

INSERT INTO formation (id, titre, description, domaine, duree, niveau, type, admin_id) VALUES
(1,'Développement web avec PHP','Bases de PHP, MySQL et PDO','INFORMATIQUE',30,'Débutant','INTERNE',1),
(2,'Management d''équipe','Animer et motiver une équipe','MANAGEMENT',14,'Intermédiaire','INTERNE',1),
(3,'Marketing digital','Réseaux sociaux et référencement','MARKETING',21,'Débutant','EXTERNE',1),
(4,'Communication professionnelle','Prise de parole et écrits professionnels','COMMUNICATION',12,'Débutant','INTERNE',1),
(5,'Cybersécurité en entreprise','Bonnes pratiques et gestion des risques','SECURITE',18,'Intermédiaire','EXTERNE',1);

INSERT INTO support_formation (id, titre, chemin_fichier, formation_id) VALUES
(1,'Cours PHP et PDO','uploads/supports/cours_php_pdo.pdf',1),
(2,'Exercices MySQL','uploads/supports/exercices_mysql.pdf',1),
(3,'Guide du manager','uploads/supports/guide_manager.pdf',2),
(4,'Introduction au référencement','uploads/supports/intro_seo.pdf',3),
(5,'Guide de cybersécurité','uploads/supports/guide_securite.pdf',5);

INSERT INTO session (id, date_debut, date_fin, lieu, nombre_places, formation_id, formateur_id) VALUES
(1,'2026-10-05','2026-10-07','Casablanca - Salle A',12,1,2),
(2,'2026-11-09','2026-11-10','Rabat - Salle B',10,2,3),
(3,'2026-12-07','2026-12-11','Casablanca - Salle A',15,1,2),
(4,'2026-12-14','2026-12-16','En ligne',20,3,3),
(5,'2027-01-11','2027-01-12','Casablanca - Salle C',2,4,3),
(6,'2027-01-18','2027-01-20','El Jadida - Salle 1',10,5,2);

INSERT INTO inscription (id, date_inscription, statut, employe_id, session_id) VALUES
(1,'2026-09-15 09:00:00','CONFIRMEE',4,1),
(2,'2026-09-16 10:30:00','CONFIRMEE',7,1),
(3,'2026-09-18 14:00:00','CONFIRMEE',8,1),
(4,'2026-10-20 11:00:00','CONFIRMEE',5,2),
(5,'2026-10-22 15:20:00','CONFIRMEE',6,2),
(6,'2026-11-12 09:15:00','CONFIRMEE',5,3),
(7,'2026-11-13 16:45:00','CONFIRMEE',5,4),
(8,'2026-11-16 08:50:00','CONFIRMEE',4,5),
(9,'2026-11-17 10:10:00','CONFIRMEE',6,5),
(10,'2026-11-18 13:30:00','ANNULEE',8,6),
(11,'2026-11-20 09:40:00','CONFIRMEE',7,6);

INSERT INTO presence (date_presence, statut, inscription_id) VALUES
('2026-10-05','PRESENT',1),('2026-10-06','PRESENT',1),('2026-10-07','PRESENT',1),
('2026-10-05','PRESENT',2),('2026-10-06','ABSENT',2),('2026-10-07','PRESENT',2),
('2026-10-05','EXCUSE',3),('2026-10-06','PRESENT',3),('2026-10-07','PRESENT',3),
('2026-11-09','PRESENT',4),('2026-11-10','PRESENT',4),
('2026-11-09','PRESENT',5),('2026-11-10','EXCUSE',5);

INSERT INTO evaluation (note, commentaire, inscription_id, formateur_id) VALUES
(17.00,'Très bonne maîtrise',1,2),
(13.50,'Bon travail, à consolider',2,2),
(14.00,'Progrès réguliers',3,2),
(16.00,'Participation active',4,3),
(12.50,'Résultats satisfaisants',5,3);

-- Demandes de création de compte (à valider par l'administrateur) : mot de passe Test1234
INSERT INTO demande_inscription (nom, prenom, email, mot_de_passe, telephone, service, poste, date_demande, statut, date_traitement, admin_id) VALUES
('Lahlou','Reda','reda@entreprise.test','$2y$10$7EtSMfaQ0xrSR5Rlxfh5r.wdnq8MH9j7z6EAyUKcKbXvgncQkWMHi','0600000009','Logistique','Responsable logistique','2026-12-07 09:20:00','EN_ATTENTE',NULL,NULL),
('Benkirane','Imane','imane@entreprise.test','$2y$10$7EtSMfaQ0xrSR5Rlxfh5r.wdnq8MH9j7z6EAyUKcKbXvgncQkWMHi','0600000010','Juridique','Juriste','2026-12-08 14:05:00','EN_ATTENTE',NULL,NULL),
('Zniber','Anas','anas@entreprise.test','$2y$10$7EtSMfaQ0xrSR5Rlxfh5r.wdnq8MH9j7z6EAyUKcKbXvgncQkWMHi',NULL,'Commercial','Stagiaire','2026-12-01 11:00:00','REFUSEE','2026-12-02 08:30:00',1);

COMMIT;
