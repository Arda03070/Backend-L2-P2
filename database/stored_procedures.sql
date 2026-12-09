-- Step: 01
-- Goal: Stored procedures for wijzigen leverancier
-- Run this script after database/create_script.sql
-- **********************************************************************************
-- Version       Date:           Author:                     Description:
-- *******       **********      ****************            ******************
-- 01            27-11-2026      Arda Ozkaya                 PDO calls these procedures
-- **********************************************************************************

USE `jamin`;

DROP PROCEDURE IF EXISTS sp_GetLeveranciersOverzicht;
DROP PROCEDURE IF EXISTS sp_TelLeveranciers;
DROP PROCEDURE IF EXISTS sp_GetLeverancierDetails;
DROP PROCEDURE IF EXISTS sp_WijzigLeverancier;
DROP PROCEDURE IF EXISTS sp_GetAllergenen;
DROP PROCEDURE IF EXISTS sp_GetProductenMetAllergenen;
DROP PROCEDURE IF EXISTS sp_TelProductenMetAllergenen;
DROP PROCEDURE IF EXISTS sp_GetProduct;
DROP PROCEDURE IF EXISTS sp_GetLeveranciersBijProduct;
DROP PROCEDURE IF EXISTS sp_TelLeveranciersBijProduct;

DELIMITER $$

-- Server-side pagination: the application always sends a maximum of 4.
CREATE PROCEDURE sp_GetLeveranciersOverzicht(
    IN pLimit INT,
    IN pOffset INT
)
BEGIN
    SELECT
         l.Id
        ,l.Naam
        ,l.ContactPersoon
        ,l.LeverancierNummer
        ,l.Mobiel
    FROM Leverancier AS l
    ORDER BY l.Naam ASC
    LIMIT pOffset, pLimit;
END$$


CREATE PROCEDURE sp_TelLeveranciers()
BEGIN
    SELECT COUNT(*) AS Totaal
    FROM Leverancier;
END$$


CREATE PROCEDURE sp_GetLeverancierDetails(
    IN pId INT UNSIGNED
)
BEGIN
    SELECT
         l.Id
        ,l.Naam
        ,l.ContactPersoon
        ,l.LeverancierNummer
        ,l.Mobiel
        ,c.Straat
        ,c.Huisnummer
        ,c.Postcode
        ,c.Stad
    FROM Leverancier AS l
    LEFT JOIN Contact AS c
        ON c.Id = l.ContactId
    WHERE l.Id = pId;
END$$


-- Updates supplier and address together.
-- A Dutch postcode must be 4 digits and 2 letters.
-- Contact 5 (De Bron) has postcode 145XC, so this procedure aborts
-- and the application shows the technical-error message.
CREATE PROCEDURE sp_WijzigLeverancier(
    IN pId INT UNSIGNED,
    IN pNaam VARCHAR(100),
    IN pContactPersoon VARCHAR(100),
    IN pLeverancierNummer VARCHAR(20),
    IN pMobiel VARCHAR(20),
    IN pStraat VARCHAR(100),
    IN pHuisnummer VARCHAR(10),
    IN pPostcode VARCHAR(6),
    IN pStad VARCHAR(100)
)
BEGIN
    DECLARE vContactId INT UNSIGNED;

    IF pPostcode NOT REGEXP '^[1-9][0-9]{3}[A-Za-z]{2}$' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Ongeldige postcode: wijziging is afgebroken';
    END IF;

    SELECT ContactId
    INTO vContactId
    FROM Leverancier
    WHERE Id = pId;

    IF vContactId IS NULL THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Leverancier niet gevonden';
    END IF;

    START TRANSACTION;

    UPDATE Leverancier
    SET
         Naam = pNaam
        ,ContactPersoon = pContactPersoon
        ,LeverancierNummer = pLeverancierNummer
        ,Mobiel = pMobiel
        ,DatumGewijzigd = NOW(6)
    WHERE Id = pId;

    UPDATE Contact
    SET
         Straat = pStraat
        ,Huisnummer = pHuisnummer
        ,Postcode = UPPER(pPostcode)
        ,Stad = pStad
        ,DatumGewijzigd = NOW(6)
    WHERE Id = vContactId;

    COMMIT;
END$$


CREATE PROCEDURE sp_GetAllergenen()
BEGIN
    SELECT
         Id
        ,Naam
    FROM Allergeen
    ORDER BY Naam ASC;
END$$


-- pAllergeenId NULL means every product that has at least one allergen.
-- The application always sends a maximum of 4 rows per page.
CREATE PROCEDURE sp_GetProductenMetAllergenen(
    IN pAllergeenId INT,
    IN pLimit INT,
    IN pOffset INT
)
BEGIN
    SELECT
         p.Id
        ,p.Naam
        ,GROUP_CONCAT(DISTINCT a.Naam ORDER BY a.Naam SEPARATOR ', ') AS Allergenen
    FROM Product AS p
    INNER JOIN ProductPerAllergeen AS ppa
        ON ppa.ProductId = p.Id
    INNER JOIN Allergeen AS a
        ON a.Id = ppa.AllergeenId
    WHERE pAllergeenId IS NULL
       OR pAllergeenId = 0
       OR EXISTS (
            SELECT 1
            FROM ProductPerAllergeen AS gekozen
            WHERE gekozen.ProductId = p.Id
              AND gekozen.AllergeenId = pAllergeenId
       )
    GROUP BY p.Id, p.Naam
    ORDER BY p.Naam ASC
    LIMIT pOffset, pLimit;
END$$


CREATE PROCEDURE sp_TelProductenMetAllergenen(
    IN pAllergeenId INT
)
BEGIN
    SELECT COUNT(DISTINCT p.Id) AS Totaal
    FROM Product AS p
    INNER JOIN ProductPerAllergeen AS ppa
        ON ppa.ProductId = p.Id
    WHERE pAllergeenId IS NULL
       OR pAllergeenId = 0
       OR ppa.AllergeenId = pAllergeenId;
END$$


CREATE PROCEDURE sp_GetProduct(
    IN pId INT UNSIGNED
)
BEGIN
    SELECT
         Id
        ,Naam
    FROM Product
    WHERE Id = pId;
END$$


CREATE PROCEDURE sp_GetLeveranciersBijProduct(
    IN pProductId INT UNSIGNED,
    IN pLimit INT,
    IN pOffset INT
)
BEGIN
    SELECT
         l.Id
        ,l.Naam
        ,l.ContactPersoon
        ,l.LeverancierNummer
        ,l.Mobiel
        ,c.Straat
        ,c.Huisnummer
        ,c.Postcode
        ,c.Stad
    FROM ProductPerLeverancier AS ppl
    INNER JOIN Leverancier AS l
        ON l.Id = ppl.LeverancierId
    LEFT JOIN Contact AS c
        ON c.Id = l.ContactId
    WHERE ppl.ProductId = pProductId
    GROUP BY
         l.Id
        ,l.Naam
        ,l.ContactPersoon
        ,l.LeverancierNummer
        ,l.Mobiel
        ,c.Straat
        ,c.Huisnummer
        ,c.Postcode
        ,c.Stad
    ORDER BY l.Naam ASC
    LIMIT pOffset, pLimit;
END$$


CREATE PROCEDURE sp_TelLeveranciersBijProduct(
    IN pProductId INT UNSIGNED
)
BEGIN
    SELECT COUNT(DISTINCT ppl.LeverancierId) AS Totaal
    FROM ProductPerLeverancier AS ppl
    WHERE ppl.ProductId = pProductId;
END$$

DELIMITER ;
