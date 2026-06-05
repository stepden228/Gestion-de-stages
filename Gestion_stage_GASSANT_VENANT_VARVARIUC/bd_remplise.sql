DROP DATABASE IF EXISTS gestion_stages;

CREATE DATABASE gestion_stages DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE gestion_stages;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE utilisateur (
  id int(11) NOT NULL,
  email varchar(255) NOT NULL,
  mot_de_passe varchar(255) NOT NULL,
  role enum('etudiant','enseignant','admin') NOT NULL,
  sous_role enum('responsable_stage','jury','chef_departement') DEFAULT NULL,
  compte_valide tinyint(1) DEFAULT 0,
  date_inscription datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE etudiant (
  id int(11) NOT NULL,
  utilisateur_id int(11) NOT NULL,
  matricule varchar(50) NOT NULL,
  nom varchar(100) NOT NULL,
  prenom varchar(100) NOT NULL,
  telephone varchar(20) DEFAULT NULL,
  date_naissance date DEFAULT NULL,
  lieu_naissance varchar(100) DEFAULT NULL,
  adresse_postale text DEFAULT NULL,
  promotion varchar(50) DEFAULT NULL,
  groupe_td varchar(10) DEFAULT NULL,
  groupe_tp varchar(10) DEFAULT NULL,
  annee enum('MMI1','MMI2','MMI3') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE enseignant (
  id int(11) NOT NULL,
  utilisateur_id int(11) NOT NULL,
  matricule varchar(50) NOT NULL,
  nom varchar(100) NOT NULL,
  prenom varchar(100) NOT NULL,
  telephone varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE offre_stage (
  id int(11) NOT NULL,
  intitule varchar(255) NOT NULL,
  description text NOT NULL,
  competences text DEFAULT NULL,
  duree varchar(100) DEFAULT NULL,
  lieu varchar(255) DEFAULT NULL,
  date_debut date DEFAULT NULL,
  date_fin date DEFAULT NULL,
  remuneration varchar(100) DEFAULT NULL,
  contact_entreprise varchar(255) DEFAULT NULL,
  promotion_concernee varchar(50) DEFAULT NULL,
  annee_concernee enum('MMI1','MMI2','MMI3') DEFAULT NULL,
  enseignant_id int(11) NOT NULL,
  date_creation datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE demande_stage (
  id int(11) NOT NULL,
  etudiant_id int(11) NOT NULL,
  offre_id int(11) DEFAULT NULL,
  entreprise_nom varchar(255) DEFAULT NULL,
  entreprise_contact varchar(255) DEFAULT NULL,
  sujet varchar(255) DEFAULT NULL,
  date_debut date DEFAULT NULL,
  date_fin date DEFAULT NULL,
  statut enum('en_attente','validee','refusee') DEFAULT 'en_attente',
  date_demande datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE soutenance (
  id int(11) NOT NULL,
  etudiant_id int(11) NOT NULL,
  date_soutenance datetime NOT NULL,
  salle varchar(100) DEFAULT NULL,
  jury1_id int(11) DEFAULT NULL,
  jury2_id int(11) DEFAULT NULL,
  note_rapport_jury1 decimal(4,2) DEFAULT NULL,
  note_rapport_jury2 decimal(4,2) DEFAULT NULL,
  note_oral_jury1 decimal(4,2) DEFAULT NULL,
  note_oral_jury2 decimal(4,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE probleme (
  id int(11) NOT NULL,
  etudiant_id int(11) DEFAULT NULL,
  enseignant_id int(11) DEFAULT NULL,
  description text NOT NULL,
  date_signalement datetime DEFAULT current_timestamp(),
  statut enum('ouvert','traite') DEFAULT 'ouvert'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO utilisateur (id, email, mot_de_passe, role, sous_role, compte_valide, date_inscription) VALUES
(1, 'admin@mmi.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, 1, '2026-05-31 11:17:24'),
(2, 'etudiant@mmi.fr', '$2y$10$GdHZ/02iT/1OfO9U6rXFJ.v2y8IVqRGgLECeaOyPIlmtEg.Ga3V8e', 'etudiant', NULL, 1, '2026-05-31 11:20:08'),
(4, 'enseignant@mmi.fr', '$2y$10$nS.XQZooX/HGfEoY/qTNt.ICZT3/vLUB7lIi6RcqZc5twNV0OVSIi', 'enseignant', 'responsable_stage', 1, '2026-05-31 11:38:30'),
(5, 'jury@mmi.fr', '$2y$10$ayE83X5I8uNfJJqTfZXhwueK7TMM4AeavitgkJEZpUDotz0P0BXXq', 'enseignant', 'jury', 1, '2026-05-31 12:59:24');

INSERT INTO etudiant (id, utilisateur_id, matricule, nom, prenom, telephone, date_naissance, lieu_naissance, adresse_postale, promotion, groupe_td, groupe_tp, annee) VALUES
(1, 2, '1255655', 'VARVARIUC', 'Aveli', '0780219080', '2007-04-01', 'edinet', '38 avenue pauline', '2026', '1', 'A', 'MMI1');

INSERT INTO enseignant (id, utilisateur_id, matricule, nom, prenom, telephone) VALUES
(1, 4, '1565215', 'Prof', 'prof', '0780219090'),
(2, 5, '156845421', 'Amghar', 'Fatima', '0780219070');

INSERT INTO offre_stage (id, intitule, description, competences, duree, lieu, date_debut, date_fin, remuneration, contact_entreprise, promotion_concernee, annee_concernee, enseignant_id, date_creation) VALUES
(1, 'M JOJO', 'dev de site web', 'html', '1 mois', 'meaux', '2026-06-01', '2026-07-01', 'non remunere', '078502152', '2026', 'MMI1', 1, '2026-05-31 11:45:53');

INSERT INTO demande_stage (id, etudiant_id, offre_id, entreprise_nom, entreprise_contact, sujet, date_debut, date_fin, statut, date_demande) VALUES
(1, 1, 1, '078502152', 'varvariucaveli3@gmail.com', 'M JOJO', '2026-06-01', '2026-07-01', 'validee', '2026-05-31 11:54:27');

INSERT INTO soutenance (id, etudiant_id, date_soutenance, salle, jury1_id, jury2_id, note_rapport_jury1, note_rapport_jury2, note_oral_jury1, note_oral_jury2) VALUES
(1, 1, '2026-07-01 14:00:00', 'B151', 1, 2, 12.00, 14.00, 13.00, 15.00);

ALTER TABLE utilisateur
  ADD PRIMARY KEY (id),
  ADD UNIQUE KEY email (email);

ALTER TABLE etudiant
  ADD PRIMARY KEY (id),
  ADD UNIQUE KEY utilisateur_id (utilisateur_id),
  ADD UNIQUE KEY matricule (matricule);

ALTER TABLE enseignant
  ADD PRIMARY KEY (id),
  ADD UNIQUE KEY utilisateur_id (utilisateur_id),
  ADD UNIQUE KEY matricule (matricule);

ALTER TABLE offre_stage
  ADD PRIMARY KEY (id),
  ADD KEY enseignant_id (enseignant_id);

ALTER TABLE demande_stage
  ADD PRIMARY KEY (id),
  ADD KEY etudiant_id (etudiant_id),
  ADD KEY offre_id (offre_id);

ALTER TABLE soutenance
  ADD PRIMARY KEY (id),
  ADD KEY etudiant_id (etudiant_id),
  ADD KEY jury1_id (jury1_id),
  ADD KEY jury2_id (jury2_id);

ALTER TABLE probleme
  ADD PRIMARY KEY (id),
  ADD KEY etudiant_id (etudiant_id),
  ADD KEY enseignant_id (enseignant_id);

ALTER TABLE utilisateur
  MODIFY id int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

ALTER TABLE etudiant
  MODIFY id int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE enseignant
  MODIFY id int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE offre_stage
  MODIFY id int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE demande_stage
  MODIFY id int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE soutenance
  MODIFY id int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE probleme
  MODIFY id int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE etudiant
  ADD CONSTRAINT etudiant_ibfk_1 FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id) ON DELETE CASCADE;

ALTER TABLE enseignant
  ADD CONSTRAINT enseignant_ibfk_1 FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id) ON DELETE CASCADE;

ALTER TABLE offre_stage
  ADD CONSTRAINT offre_stage_ibfk_1 FOREIGN KEY (enseignant_id) REFERENCES enseignant (id) ON DELETE CASCADE;

ALTER TABLE demande_stage
  ADD CONSTRAINT demande_stage_ibfk_1 FOREIGN KEY (etudiant_id) REFERENCES etudiant (id) ON DELETE CASCADE,
  ADD CONSTRAINT demande_stage_ibfk_2 FOREIGN KEY (offre_id) REFERENCES offre_stage (id) ON DELETE SET NULL;

ALTER TABLE soutenance
  ADD CONSTRAINT soutenance_ibfk_1 FOREIGN KEY (etudiant_id) REFERENCES etudiant (id) ON DELETE CASCADE,
  ADD CONSTRAINT soutenance_ibfk_2 FOREIGN KEY (jury1_id) REFERENCES enseignant (id) ON DELETE SET NULL,
  ADD CONSTRAINT soutenance_ibfk_3 FOREIGN KEY (jury2_id) REFERENCES enseignant (id) ON DELETE SET NULL;

ALTER TABLE probleme
  ADD CONSTRAINT probleme_ibfk_1 FOREIGN KEY (etudiant_id) REFERENCES etudiant (id) ON DELETE CASCADE,
  ADD CONSTRAINT probleme_ibfk_2 FOREIGN KEY (enseignant_id) REFERENCES enseignant (id) ON DELETE CASCADE;

COMMIT;
