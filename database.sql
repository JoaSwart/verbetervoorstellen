-- ---------------------------------------------------------------------------------------------------
-- Naam script       : database.sql
-- Omschrijving      : Database Hotel Aurora Gouda (ontwerp groep Julia, Joã en Divine)
--                     Tabellen volgens het ERD + normalisatie (adres en kamertype apart)
-- Project           : Testen 10 - Verbetervoorstellen
-- ---------------------------------------------------------------------------------------------------
-- Uitvoeren: phpMyAdmin (http://localhost/phpmyadmin) > tabblad SQL > plak dit script > Start.
-- Dit script zet ALLES terug naar de beginstand (handig voor het testen).
--
-- Testaccounts (wachtwoord medewerkers: aurora123, wachtwoord gasten: gast1234)
--   admin@aurora.nl        administrator      jan@test.nl     gast
--   manager@aurora.nl      manager            fatima@test.nl  gast
--   receptie@aurora.nl     receptionist
--   onderhoud@aurora.nl    onderhoudsmedewerker
--   schoonmaak@aurora.nl   schoonmaker
--   keuken@aurora.nl       keukenmedewerker
--   eigenaar@aurora.nl     eigenaar

CREATE DATABASE IF NOT EXISTS hotel_aurora CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE hotel_aurora;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS betaling, reservering_kamer, reservering, kamer, kamertype, gast, adres, medewerker, contactbericht;
SET FOREIGN_KEY_CHECKS = 1;

-- Adres apart (normalisatie)
CREATE TABLE adres (
  adres_id   INT          NOT NULL AUTO_INCREMENT,
  straat     VARCHAR(60)  NOT NULL,
  huisnummer VARCHAR(10)  NOT NULL,
  postcode   VARCHAR(10)  NOT NULL,
  woonplaats VARCHAR(60)  NOT NULL,
  PRIMARY KEY (adres_id)
);

CREATE TABLE gast (
  gast_id        INT          NOT NULL AUTO_INCREMENT,
  voornaam       VARCHAR(30)  NOT NULL,
  achternaam     VARCHAR(30)  NOT NULL,
  email          VARCHAR(100) NOT NULL,
  wachtwoord     VARCHAR(255) NOT NULL,
  telefoonnummer VARCHAR(20)  NOT NULL,
  paspoortnummer VARCHAR(20)  NULL,
  adres_id       INT          NULL,
  taalvoorkeur   CHAR(2)      NOT NULL DEFAULT 'nl',
  PRIMARY KEY (gast_id),
  UNIQUE KEY uk_gast_email (email),
  FOREIGN KEY (adres_id) REFERENCES adres (adres_id)
);

-- Generalisatie: alle medewerkers in 1 tabel, de rol bepaalt wat ze mogen
CREATE TABLE medewerker (
  medewerker_id INT          NOT NULL AUTO_INCREMENT,
  naam          VARCHAR(60)  NOT NULL,
  email         VARCHAR(100) NOT NULL,
  wachtwoord    VARCHAR(255) NOT NULL,
  rol           ENUM('administrator','manager','receptionist','onderhoudsmedewerker',
                     'schoonmaker','keukenmedewerker','eigenaar') NOT NULL,
  PRIMARY KEY (medewerker_id),
  UNIQUE KEY uk_medewerker_email (email)
);

-- Kamertype apart (normalisatie): de prijs staat 1 keer per type
CREATE TABLE kamertype (
  kamertype_id    INT           NOT NULL AUTO_INCREMENT,
  naam            VARCHAR(40)   NOT NULL,
  naam_en         VARCHAR(40)   NOT NULL,
  omschrijving    VARCHAR(255)  NOT NULL,
  omschrijving_en VARCHAR(255)  NOT NULL,
  max_personen    INT           NOT NULL,
  prijs_per_nacht DECIMAL(8,2)  NOT NULL,
  PRIMARY KEY (kamertype_id)
);

CREATE TABLE kamer (
  kamer_id     INT          NOT NULL AUTO_INCREMENT,
  kamernummer  VARCHAR(10)  NOT NULL,
  kamertype_id INT          NOT NULL,
  status       ENUM('beschikbaar','onderhoud') NOT NULL DEFAULT 'beschikbaar',
  PRIMARY KEY (kamer_id),
  UNIQUE KEY uk_kamernummer (kamernummer),
  FOREIGN KEY (kamertype_id) REFERENCES kamertype (kamertype_id)
);

CREATE TABLE reservering (
  reservering_id  INT        NOT NULL AUTO_INCREMENT,
  gast_id         INT        NOT NULL,
  aankomstdatum   DATE       NOT NULL,
  vertrekdatum    DATE       NOT NULL,
  volwassenen     INT        NOT NULL DEFAULT 1,
  kinderen        INT        NOT NULL DEFAULT 0,
  huisdieren      INT        NOT NULL DEFAULT 0,
  ontbijt_gewenst TINYINT(1) NOT NULL DEFAULT 0,
  aangemaakt_op   DATETIME   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (reservering_id),
  FOREIGN KEY (gast_id) REFERENCES gast (gast_id)
);

-- Koppeltabel: een reservering bevat 1 of meer kamers ("bevat")
CREATE TABLE reservering_kamer (
  reservering_id INT NOT NULL,
  kamer_id       INT NOT NULL,
  PRIMARY KEY (reservering_id, kamer_id),
  FOREIGN KEY (reservering_id) REFERENCES reservering (reservering_id) ON DELETE CASCADE,
  FOREIGN KEY (kamer_id)       REFERENCES kamer (kamer_id)
);

-- 1 reservering heeft 1 betaling ("heeft")
CREATE TABLE betaling (
  betaling_id    INT           NOT NULL AUTO_INCREMENT,
  reservering_id INT           NOT NULL,
  bedrag         DECIMAL(10,2) NOT NULL,
  betaaldatum    DATETIME      NOT NULL,
  betaalmethode  VARCHAR(30)   NOT NULL,
  status         ENUM('betaald','terugbetaald') NOT NULL DEFAULT 'betaald',
  PRIMARY KEY (betaling_id),
  UNIQUE KEY uk_betaling_reservering (reservering_id),
  FOREIGN KEY (reservering_id) REFERENCES reservering (reservering_id) ON DELETE CASCADE
);

CREATE TABLE contactbericht (
  bericht_id   INT           NOT NULL AUTO_INCREMENT,
  naam         VARCHAR(60)   NOT NULL,
  email        VARCHAR(100)  NOT NULL,
  onderwerp    VARCHAR(100)  NOT NULL DEFAULT '',
  bericht      TEXT          NOT NULL,
  verzonden_op DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (bericht_id)
);

-- ---------------------------------- testdata ----------------------------------

INSERT INTO kamertype (naam, naam_en, omschrijving, omschrijving_en, max_personen, prijs_per_nacht) VALUES
  ('Eenpersoonskamer', 'Single room',
   'Een comfortabele kamer met alle benodigde faciliteiten voor een prettig verblijf.',
   'A comfortable room with all the facilities you need for a pleasant stay.', 1, 95.00),
  ('Tweepersoonskamer', 'Double room',
   'Ruime en stijlvolle kamer, ideaal voor een ontspannen weekend samen.',
   'Spacious and stylish room, ideal for a relaxing weekend together.', 2, 125.00);

-- 15 eenpersoonskamers (101-115) en 30 tweepersoonskamers (201-230), zoals in het interview
INSERT INTO kamer (kamernummer, kamertype_id) VALUES
  ('101',1),('102',1),('103',1),('104',1),('105',1),('106',1),('107',1),('108',1),
  ('109',1),('110',1),('111',1),('112',1),('113',1),('114',1),('115',1),
  ('201',2),('202',2),('203',2),('204',2),('205',2),('206',2),('207',2),('208',2),('209',2),('210',2),
  ('211',2),('212',2),('213',2),('214',2),('215',2),('216',2),('217',2),('218',2),('219',2),('220',2),
  ('221',2),('222',2),('223',2),('224',2),('225',2),('226',2),('227',2),('228',2),('229',2),('230',2);

UPDATE kamer SET status = 'onderhoud' WHERE kamernummer IN ('105', '214');

INSERT INTO medewerker (naam, email, wachtwoord, rol) VALUES
  ('Anna de Admin',      'admin@aurora.nl',      '$2y$10$Lj82zzWzprwsVTlpRvCA0eA8cpiWKXteGp/F6e5uTbxEZAkE3Qv7a', 'administrator'),
  ('Mark Manager',       'manager@aurora.nl',    '$2y$10$Lj82zzWzprwsVTlpRvCA0eA8cpiWKXteGp/F6e5uTbxEZAkE3Qv7a', 'manager'),
  ('Rosa Receptie',      'receptie@aurora.nl',   '$2y$10$Lj82zzWzprwsVTlpRvCA0eA8cpiWKXteGp/F6e5uTbxEZAkE3Qv7a', 'receptionist'),
  ('Otto Onderhoud',     'onderhoud@aurora.nl',  '$2y$10$Lj82zzWzprwsVTlpRvCA0eA8cpiWKXteGp/F6e5uTbxEZAkE3Qv7a', 'onderhoudsmedewerker'),
  ('Sara Schoonmaak',    'schoonmaak@aurora.nl', '$2y$10$Lj82zzWzprwsVTlpRvCA0eA8cpiWKXteGp/F6e5uTbxEZAkE3Qv7a', 'schoonmaker'),
  ('Karim Keuken',       'keuken@aurora.nl',     '$2y$10$Lj82zzWzprwsVTlpRvCA0eA8cpiWKXteGp/F6e5uTbxEZAkE3Qv7a', 'keukenmedewerker'),
  ('Els Eigenaar',       'eigenaar@aurora.nl',   '$2y$10$Lj82zzWzprwsVTlpRvCA0eA8cpiWKXteGp/F6e5uTbxEZAkE3Qv7a', 'eigenaar');

INSERT INTO adres (straat, huisnummer, postcode, woonplaats) VALUES ('Markt', '12', '2801 JK', 'Gouda');

INSERT INTO gast (voornaam, achternaam, email, wachtwoord, telefoonnummer, adres_id, taalvoorkeur) VALUES
  ('Jan',    'Jansen',    'jan@test.nl',    '$2y$10$h.U1cvQSW5/E9LGvQVItduUgGbz7.9el0mEcBv36o.pXmwhl6CKqq', '0612345678', 1, 'nl'),
  ('Fatima', 'El Amrani', 'fatima@test.nl', '$2y$10$h.U1cvQSW5/E9LGvQVItduUgGbz7.9el0mEcBv36o.pXmwhl6CKqq', '0687654321', NULL, 'en');

-- Reserveringen rond vandaag, zodat de overzichten meteen iets laten zien
INSERT INTO reservering (gast_id, aankomstdatum, vertrekdatum, volwassenen, kinderen, huisdieren, ontbijt_gewenst) VALUES
  (1, CURDATE() - INTERVAL 1 DAY, CURDATE() + INTERVAL 2 DAY,  2, 0, 0, 1),  -- Jan, kamer 201
  (2, CURDATE(),                  CURDATE() + INTERVAL 1 DAY,  1, 0, 0, 0),  -- Fatima, kamer 101
  (1, CURDATE() + INTERVAL 14 DAY, CURDATE() + INTERVAL 17 DAY, 3, 1, 0, 1), -- Jan, kamers 202 en 203
  (2, CURDATE() - INTERVAL 3 DAY, CURDATE(),                   1, 0, 0, 1);  -- Fatima, kamer 102 (vertrekt vandaag)

INSERT INTO reservering_kamer (reservering_id, kamer_id) VALUES (1, 16), (2, 1), (3, 17), (3, 18), (4, 2);

INSERT INTO betaling (reservering_id, bedrag, betaaldatum, betaalmethode) VALUES
  (1, 465.00, NOW() - INTERVAL 5 DAY,  'iDEAL'),
  (2,  95.00, NOW() - INTERVAL 2 DAY,  'Creditcard'),
  (3, 930.00, NOW() - INTERVAL 1 DAY,  'iDEAL'),
  (4, 330.00, NOW() - INTERVAL 10 DAY, 'PayPal');
