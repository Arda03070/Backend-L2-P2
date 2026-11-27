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
    INNER JOIN Contact AS c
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

DELIMITER ;
