-- Step: 01
-- Goal: Create database jamin for BE-opdracht 04 (Overzicht allergenen)
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            27-11-2026      Arda Ozkaya                 Structuur, relaties en testdata
-- 02            09-12-2026      Arda Ozkaya                 Drop ninja's en Hom Ken Food (ContactId NULL)
-- **********************************************************************************

DROP DATABASE IF EXISTS `jamin`;

CREATE DATABASE IF NOT EXISTS `jamin`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `jamin`;

SET FOREIGN_KEY_CHECKS = 0;

-- Step: 02
-- Goal: Create table Product
-- **********************************************************************************

DROP TABLE IF EXISTS Product;

CREATE TABLE Product
(
    Id                  INT             UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,Naam                VARCHAR(100)                    NOT NULL
   ,Barcode             CHAR(13)                        NOT NULL
   ,IsActief            BIT                             NOT NULL    DEFAULT 1
   ,Opmerking           VARCHAR(250)                        NULL    DEFAULT NULL
   ,DatumAangemaakt     DATETIME(6)                     NOT NULL    DEFAULT CURRENT_TIMESTAMP(6)
   ,DatumGewijzigd      DATETIME(6)                     NOT NULL    DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)

   ,CONSTRAINT      PK_Product_Id           PRIMARY KEY (Id)
   ,CONSTRAINT      UC_Product_Barcode      UNIQUE (Barcode)
) ENGINE=InnoDB;


INSERT INTO Product (Id, Naam, Barcode) VALUES
     (1,  'Mintnopjes',     '8719587231278')
    ,(2,  'Schoolkrijt',    '8719587326713')
    ,(3,  'Honingdrop',     '8719587327836')
    ,(4,  'Zure Beren',     '8719587321441')
    ,(5,  'Cola Flesjes',   '8719587321237')
    ,(6,  'Turtles',        '8719587322245')
    ,(7,  'Witte Muizen',   '8719587328256')
    ,(8,  'Reuzen Slangen', '8719587325641')
    ,(9,  'Zoute Rijen',    '8719587322739')
    ,(10, 'Winegums',       '8719587327527')
    ,(11, 'Drop Munten',    '8719587322345')
    ,(12, 'Kruis Drop',     '8719587322265')
    ,(13, 'Zoute Ruitjes',  '8719587323256')
    ,(14, 'Drop ninja''s',  '8719587323277');


-- Step: 03
-- Goal: Create table Allergeen
-- **********************************************************************************

DROP TABLE IF EXISTS Allergeen;

CREATE TABLE Allergeen
(
    Id                  INT             UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,Naam                VARCHAR(100)                    NOT NULL
   ,Omschrijving        VARCHAR(255)                    NOT NULL
   ,IsActief            BIT                             NOT NULL    DEFAULT 1
   ,Opmerking           VARCHAR(250)                        NULL    DEFAULT NULL
   ,DatumAangemaakt     DATETIME(6)                     NOT NULL    DEFAULT CURRENT_TIMESTAMP(6)
   ,DatumGewijzigd      DATETIME(6)                     NOT NULL    DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)

   ,CONSTRAINT      PK_Allergeen_Id     PRIMARY KEY (Id)
) ENGINE=InnoDB;


INSERT INTO Allergeen (Id, Naam, Omschrijving) VALUES
     (1, 'Gluten',        'Dit product bevat gluten')
    ,(2, 'Gelatine',      'Dit product bevat gelatine')
    ,(3, 'AZO-Kleurstof', 'Dit product bevat AZO-kleurstoffen')
    ,(4, 'Lactose',       'Dit product bevat lactose')
    ,(5, 'Soja',          'Dit product bevat soja');


-- Step: 04
-- Goal: Create table Contact
-- Postcode 145XC van De Bron is bewust ongeldig (geen 4 cijfers + 2 letters).
-- Daardoor weigert sp_WijzigLeverancier een wijziging van die leverancier.
-- **********************************************************************************

DROP TABLE IF EXISTS Contact;

CREATE TABLE Contact
(
    Id                  INT             UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,Straat              VARCHAR(100)                    NOT NULL
   ,Huisnummer          VARCHAR(10)                     NOT NULL
   ,Postcode            VARCHAR(6)                      NOT NULL
   ,Stad                VARCHAR(100)                    NOT NULL
   ,IsActief            BIT                             NOT NULL    DEFAULT 1
   ,Opmerking           VARCHAR(250)                        NULL    DEFAULT NULL
   ,DatumAangemaakt     DATETIME(6)                     NOT NULL    DEFAULT CURRENT_TIMESTAMP(6)
   ,DatumGewijzigd      DATETIME(6)                     NOT NULL    DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)

   ,CONSTRAINT      PK_Contact_Id       PRIMARY KEY (Id)
) ENGINE=InnoDB;


INSERT INTO Contact (Id, Straat, Huisnummer, Postcode, Stad) VALUES
     (1, 'Van Gilslaan',        '34',  '1045CB', 'Hilvarenbeek')
    ,(2, 'Den Dolderpad',       '2',   '1067RC', 'Utrecht')
    ,(3, 'Fredo Raalteweg',     '257', '1236OP', 'Nijmegen')
    ,(4, 'Bertrand Russellhof', '21',  '2034AP', 'Den Haag')
    ,(5, 'Leon van Bonstraat',  '213', '145XC',  'Lunteren')
    ,(6, 'Bea van Lingenlaan',  '234', '2197FG', 'Sint Pancras');


-- Step: 05
-- Goal: Create table Leverancier
-- Hom Ken Food (Id 7) heeft geen contactrecord. ContactId mag daarom NULL zijn.
-- **********************************************************************************

DROP TABLE IF EXISTS Leverancier;

CREATE TABLE Leverancier
(
    Id                  INT             UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,Naam                VARCHAR(100)                    NOT NULL
   ,ContactPersoon      VARCHAR(100)                    NOT NULL
   ,LeverancierNummer   VARCHAR(20)                     NOT NULL
   ,Mobiel              VARCHAR(20)                     NOT NULL
   ,ContactId           INT             UNSIGNED            NULL    DEFAULT NULL
   ,IsActief            BIT                             NOT NULL    DEFAULT 1
   ,Opmerking           VARCHAR(250)                        NULL    DEFAULT NULL
   ,DatumAangemaakt     DATETIME(6)                     NOT NULL    DEFAULT CURRENT_TIMESTAMP(6)
   ,DatumGewijzigd      DATETIME(6)                     NOT NULL    DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)

   ,CONSTRAINT      PK_Leverancier_Id                       PRIMARY KEY (Id)
   ,CONSTRAINT      UC_Leverancier_LeverancierNummer        UNIQUE (LeverancierNummer)
   ,CONSTRAINT      UC_Leverancier_ContactId                UNIQUE (ContactId)
   ,CONSTRAINT      FK_Leverancier_ContactId_Contact_Id     FOREIGN KEY (ContactId) REFERENCES Contact (Id)
) ENGINE=InnoDB;


INSERT INTO Leverancier (Id, Naam, ContactPersoon, LeverancierNummer, Mobiel, ContactId) VALUES
     (1, 'Venco',          'Bert van Linge',    'L1029384719', '06-28493827', 1)
    ,(2, 'Astra Sweets',   'Jasper del Monte',  'L1029284315', '06-39398734', 2)
    ,(3, 'Haribo',         'Sven Stalman',      'L1029324748', '06-24383291', 3)
    ,(4, 'Basset',         'Joyce Stelterberg', 'L1023845773', '06-48293823', 4)
    ,(5, 'De Bron',        'Remco Veenstra',    'L1023857736', '06-34291234', 5)
    ,(6, 'Quality Street', 'Johan Nooij',       'L1029234586', '06-23458456', 6)
    ,(7, 'Hom Ken Food',   'Hom Ken',           'L1029234599', '06-23458477', NULL);


-- Step: 06
-- Goal: Create table Magazijn
-- **********************************************************************************

DROP TABLE IF EXISTS Magazijn;

CREATE TABLE Magazijn
(
    Id                      INT             UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,ProductId               INT             UNSIGNED        NOT NULL
   ,VerpakkingsEenheid      DECIMAL(5, 2)                   NOT NULL
   ,AantalAanwezig          INT                                 NULL    DEFAULT NULL
   ,IsActief                BIT                             NOT NULL    DEFAULT 1
   ,Opmerking               VARCHAR(250)                        NULL    DEFAULT NULL
   ,DatumAangemaakt         DATETIME(6)                     NOT NULL    DEFAULT CURRENT_TIMESTAMP(6)
   ,DatumGewijzigd          DATETIME(6)                     NOT NULL    DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)

   ,CONSTRAINT      PK_Magazijn_Id                          PRIMARY KEY (Id)
   ,CONSTRAINT      UC_Magazijn_ProductId                   UNIQUE (ProductId)
   ,CONSTRAINT      FK_Magazijn_ProductId_Product_Id        FOREIGN KEY (ProductId) REFERENCES Product (Id)
) ENGINE=InnoDB;


INSERT INTO Magazijn (Id, ProductId, VerpakkingsEenheid, AantalAanwezig) VALUES
     (1,  1,  5.00,  453)
    ,(2,  2,  2.50,  400)
    ,(3,  3,  5.00,  1)
    ,(4,  4,  1.00,  800)
    ,(5,  5,  3.00,  234)
    ,(6,  6,  2.00,  345)
    ,(7,  7,  1.00,  795)
    ,(8,  8,  10.00, 233)
    ,(9,  9,  2.50,  123)
    ,(10, 10, 3.00,  NULL)
    ,(11, 11, 2.00,  367)
    ,(12, 12, 1.00,  467)
    ,(13, 13, 5.00,  20);


-- Step: 07
-- Goal: Create table ProductPerAllergeen
-- **********************************************************************************

DROP TABLE IF EXISTS ProductPerAllergeen;

CREATE TABLE ProductPerAllergeen
(
    Id                  INT             UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,ProductId           INT             UNSIGNED        NOT NULL
   ,AllergeenId         INT             UNSIGNED        NOT NULL
   ,IsActief            BIT                             NOT NULL    DEFAULT 1
   ,Opmerking           VARCHAR(250)                        NULL    DEFAULT NULL
   ,DatumAangemaakt     DATETIME(6)                     NOT NULL    DEFAULT CURRENT_TIMESTAMP(6)
   ,DatumGewijzigd      DATETIME(6)                     NOT NULL    DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)

   ,CONSTRAINT      PK_ProductPerAllergeen_Id                           PRIMARY KEY (Id)
   ,CONSTRAINT      UC_ProductPerAllergeen_ProductId_AllergeenId        UNIQUE (ProductId, AllergeenId)
   ,CONSTRAINT      FK_ProductPerAllergeen_ProductId_Product_Id         FOREIGN KEY (ProductId) REFERENCES Product (Id)
   ,CONSTRAINT      FK_ProductPerAllergeen_AllergeenId_Allergeen_Id     FOREIGN KEY (AllergeenId) REFERENCES Allergeen (Id)
) ENGINE=InnoDB;


INSERT INTO ProductPerAllergeen (Id, ProductId, AllergeenId) VALUES
     (1,  1,  2)
    ,(2,  1,  1)
    ,(3,  1,  3)
    ,(4,  3,  4)
    ,(5,  6,  5)
    ,(6,  9,  2)
    ,(7,  9,  5)
    ,(8,  10, 2)
    ,(9,  12, 4)
    ,(10, 13, 1)
    ,(11, 13, 4)
    ,(12, 13, 5)
    ,(13, 14, 5);


-- Step: 08
-- Goal: Create table ProductPerLeverancier
-- Rij 18 koppelt Drop ninja's aan Hom Ken Food. Die leverancier heeft geen adres.
-- **********************************************************************************

DROP TABLE IF EXISTS ProductPerLeverancier;

CREATE TABLE ProductPerLeverancier
(
    Id                              INT             UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,LeverancierId                   INT             UNSIGNED        NOT NULL
   ,ProductId                       INT             UNSIGNED        NOT NULL
   ,DatumLevering                   DATE                            NOT NULL
   ,Aantal                          INT             UNSIGNED        NOT NULL
   ,DatumEerstVolgendeLevering      DATE                                NULL    DEFAULT NULL
   ,IsActief                        BIT                             NOT NULL    DEFAULT 1
   ,Opmerking                       VARCHAR(250)                        NULL    DEFAULT NULL
   ,DatumAangemaakt                 DATETIME(6)                     NOT NULL    DEFAULT CURRENT_TIMESTAMP(6)
   ,DatumGewijzigd                  DATETIME(6)                     NOT NULL    DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)

   ,CONSTRAINT      PK_ProductPerLeverancier_Id                         PRIMARY KEY (Id)
   ,CONSTRAINT      FK_ProductPerLeverancier_LeverancierId_Leverancier_Id
            FOREIGN KEY (LeverancierId) REFERENCES Leverancier (Id)
   ,CONSTRAINT      FK_ProductPerLeverancier_ProductId_Product_Id
            FOREIGN KEY (ProductId) REFERENCES Product (Id)
) ENGINE=InnoDB;


INSERT INTO ProductPerLeverancier
(
     Id
    ,LeverancierId
    ,ProductId
    ,DatumLevering
    ,Aantal
    ,DatumEerstVolgendeLevering
) VALUES
     (1,  1, 1,  '2023-04-09', 23, '2023-04-16')
    ,(2,  1, 1,  '2023-04-18', 21, '2023-04-25')
    ,(3,  1, 2,  '2023-04-09', 12, '2023-04-16')
    ,(4,  1, 3,  '2023-04-10', 11, '2023-04-17')
    ,(5,  2, 4,  '2023-04-14', 16, '2023-04-21')
    ,(6,  2, 4,  '2023-04-21', 23, '2023-04-28')
    ,(7,  2, 5,  '2023-04-14', 45, '2023-04-21')
    ,(8,  2, 6,  '2023-04-14', 30, '2023-04-21')
    ,(9,  3, 7,  '2023-04-12', 12, '2023-04-19')
    ,(10, 3, 7,  '2023-04-19', 23, '2023-04-26')
    ,(11, 3, 8,  '2023-04-10', 12, '2023-04-17')
    ,(12, 3, 9,  '2023-04-11', 1,  '2023-04-18')
    ,(13, 4, 10, '2023-04-16', 24, '2023-04-30')
    ,(14, 5, 11, '2023-04-10', 47, '2023-04-17')
    ,(15, 5, 11, '2023-04-19', 60, '2023-04-26')
    ,(16, 5, 12, '2023-04-11', 45, NULL)
    ,(17, 5, 13, '2023-04-12', 23, NULL)
    ,(18, 7, 14, '2023-04-14', 20, NULL);


-- Step: 09
-- Goal: Laravel login table for the manager
-- **********************************************************************************

DROP TABLE IF EXISTS users;

CREATE TABLE users
(
    id                      BIGINT          UNSIGNED        NOT NULL    AUTO_INCREMENT
   ,name                    VARCHAR(255)                    NOT NULL
   ,email                   VARCHAR(255)                    NOT NULL
   ,email_verified_at       TIMESTAMP                           NULL    DEFAULT NULL
   ,password                VARCHAR(255)                    NOT NULL
   ,remember_token          VARCHAR(100)                        NULL    DEFAULT NULL
   ,created_at              TIMESTAMP                           NULL    DEFAULT NULL
   ,updated_at              TIMESTAMP                           NULL    DEFAULT NULL
   ,IsActief                BIT                             NOT NULL    DEFAULT 1
   ,Opmerking               VARCHAR(250)                        NULL    DEFAULT NULL
   ,DatumAangemaakt         DATETIME(6)                     NOT NULL    DEFAULT CURRENT_TIMESTAMP(6)
   ,DatumGewijzigd          DATETIME(6)                     NOT NULL    DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)

   ,CONSTRAINT      PK_users_id             PRIMARY KEY (id)
   ,CONSTRAINT      UC_users_email          UNIQUE (email)
) ENGINE=InnoDB;


-- Wachtwoord: Welkom123
INSERT INTO users (name, email, email_verified_at, password, created_at, updated_at) VALUES
(
    'Manager Jamin',
    'manager@jamin.nl',
    NOW(),
    '$2y$12$eoLdGckzKTNj8QXJZWGAM.SA79a144Ik5CwnrZhR4mQoZiCstP8JK',
    NOW(),
    NOW()
);


SET FOREIGN_KEY_CHECKS = 1;
