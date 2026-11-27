<?php

$docs = __DIR__.'/../docs';

function xml(string $value): string
{
    return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

function paragraph(string $text, bool $bold = false): string
{
    $style = $bold ? '<w:rPr><w:b/></w:rPr>' : '';

    return '<w:p><w:r>'.$style.'<w:t xml:space="preserve">'.xml($text).'</w:t></w:r></w:p>';
}

function table(array $rows): string
{
    $body = '<w:tbl><w:tblPr><w:tblW w:w="5000" w:type="pct"/><w:tblBorders>'
        .'<w:top w:val="single" w:sz="4" w:space="0" w:color="1F4E79"/>'
        .'<w:left w:val="single" w:sz="4" w:space="0" w:color="1F4E79"/>'
        .'<w:bottom w:val="single" w:sz="4" w:space="0" w:color="1F4E79"/>'
        .'<w:right w:val="single" w:sz="4" w:space="0" w:color="1F4E79"/>'
        .'<w:insideH w:val="single" w:sz="4" w:space="0" w:color="CCCCCC"/>'
        .'<w:insideV w:val="single" w:sz="4" w:space="0" w:color="CCCCCC"/>'
        .'</w:tblBorders></w:tblPr>';

    foreach ($rows as $index => $row) {
        $body .= '<w:tr>';
        foreach ($row as $cell) {
            $bold = $index === 0 ? '<w:b/>' : '';
            $body .= '<w:tc><w:p><w:r><w:rPr>'.$bold.'<w:sz w:val="18"/></w:rPr><w:t xml:space="preserve">'.xml((string) $cell).'</w:t></w:r></w:p></w:tc>';
        }
        $body .= '</w:tr>';
    }

    return $body.'</w:tbl>';
}

function saveDocx(string $path, string $body, bool $landscape = false): void
{
    $page = $landscape
        ? '<w:pgSz w:w="16838" w:h="11906" w:orient="landscape"/>'
        : '<w:pgSz w:w="11906" w:h="16838"/>';

    $document = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        .'<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body>'
        .$body
        .'<w:sectPr>'.$page.'<w:pgMar w:top="720" w:right="720" w:bottom="720" w:left="720"/></w:sectPr>'
        .'</w:body></w:document>';

    $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
        .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
        .'<Default Extension="xml" ContentType="application/xml"/>'
        .'<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
        .'</Types>';

    $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
        .'</Relationships>';
    $documentRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"></Relationships>';

    if (is_file($path)) {
        unlink($path);
    }

    $zip = new ZipArchive;
    $zip->open($path, ZipArchive::CREATE);
    $zip->addFromString('[Content_Types].xml', $contentTypes);
    $zip->addFromString('_rels/.rels', $rels);
    $zip->addFromString('word/document.xml', $document);
    $zip->addFromString('word/_rels/document.xml.rels', $documentRels);
    $zip->close();
}

$system = [
    ['IsActief', 'BIT', '', 'Nee', 'DEFAULT 1. Systeemveld.'],
    ['Opmerking', 'VARCHAR', '250', 'Ja', 'DEFAULT NULL. Systeemveld.'],
    ['DatumAangemaakt', 'DATETIME(6)', '', 'Nee', 'DEFAULT CURRENT_TIMESTAMP(6). Systeemveld.'],
    ['DatumGewijzigd', 'DATETIME(6)', '', 'Nee', 'DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6). Systeemveld.'],
];

$tables = [
    'Product' => [
        ['Id', 'INT UNSIGNED', '', 'Nee', 'PK, AUTO_INCREMENT. Unieke sleutel van het product.'],
        ['Naam', 'VARCHAR', '100', 'Nee', 'Naam van het product.'],
        ['Barcode', 'CHAR', '13', 'Nee', 'UNIQUE. Barcode van het product.'],
    ],
    'Allergeen' => [
        ['Id', 'INT UNSIGNED', '', 'Nee', 'PK, AUTO_INCREMENT. Unieke sleutel van het allergeen.'],
        ['Naam', 'VARCHAR', '100', 'Nee', 'Naam van het allergeen.'],
        ['Omschrijving', 'VARCHAR', '255', 'Nee', 'Uitleg over het allergeen.'],
    ],
    'Contact' => [
        ['Id', 'INT UNSIGNED', '', 'Nee', 'PK, AUTO_INCREMENT. Unieke sleutel van het adres.'],
        ['Straat', 'VARCHAR', '100', 'Nee', 'Straatnaam. In het scherm heet dit veld Straatnaam.'],
        ['Huisnummer', 'VARCHAR', '10', 'Nee', 'Huisnummer, als tekst zodat een toevoeging mogelijk blijft.'],
        ['Postcode', 'VARCHAR', '6', 'Nee', 'Nederlandse postcode. 145XC van De Bron past wel in de kolom, maar is geen geldige postcode.'],
        ['Stad', 'VARCHAR', '100', 'Nee', 'Woonplaats.'],
    ],
    'Leverancier' => [
        ['Id', 'INT UNSIGNED', '', 'Nee', 'PK, AUTO_INCREMENT. Unieke sleutel van de leverancier.'],
        ['Naam', 'VARCHAR', '100', 'Nee', 'Naam van de leverancier.'],
        ['ContactPersoon', 'VARCHAR', '100', 'Nee', 'Naam van de contactpersoon.'],
        ['LeverancierNummer', 'VARCHAR', '20', 'Nee', 'UNIQUE. Nummer zoals L1029284315.'],
        ['Mobiel', 'VARCHAR', '20', 'Nee', 'Mobiel nummer, bijvoorbeeld 06-39398734.'],
        ['ContactId', 'INT UNSIGNED', '', 'Nee', 'FK naar Contact.Id, UNIQUE. Elk adres hoort bij één leverancier.'],
    ],
    'Magazijn' => [
        ['Id', 'INT UNSIGNED', '', 'Nee', 'PK, AUTO_INCREMENT. Unieke sleutel van het voorraadrecord.'],
        ['ProductId', 'INT UNSIGNED', '', 'Nee', 'FK naar Product.Id, UNIQUE. Eén voorraadregel per product.'],
        ['VerpakkingsEenheid', 'DECIMAL(5,2)', '5,2', 'Nee', 'Verpakkingseenheid, bijvoorbeeld 2,50 of 10,00.'],
        ['AantalAanwezig', 'INT', '', 'Ja', 'Aantal op voorraad. NULL bij Winegums.'],
    ],
    'ProductPerAllergeen' => [
        ['Id', 'INT UNSIGNED', '', 'Nee', 'PK, AUTO_INCREMENT. Unieke sleutel van de koppeling.'],
        ['ProductId', 'INT UNSIGNED', '', 'Nee', 'FK naar Product.Id.'],
        ['AllergeenId', 'INT UNSIGNED', '', 'Nee', 'FK naar Allergeen.Id. Samen met ProductId UNIQUE.'],
    ],
    'ProductPerLeverancier' => [
        ['Id', 'INT UNSIGNED', '', 'Nee', 'PK, AUTO_INCREMENT. De specificatie noemt Id 14 twee keer; de tweede rij is Id 15 en de volgende id\'s schuiven op.'],
        ['LeverancierId', 'INT UNSIGNED', '', 'Nee', 'FK naar Leverancier.Id.'],
        ['ProductId', 'INT UNSIGNED', '', 'Nee', 'FK naar Product.Id.'],
        ['DatumLevering', 'DATE', '', 'Nee', 'Datum van de levering.'],
        ['Aantal', 'INT UNSIGNED', '', 'Nee', 'Geleverd aantal.'],
        ['DatumEerstVolgendeLevering', 'DATE', '', 'Ja', 'Verwachte volgende levering. NULL als die niet bekend is.'],
    ],
    'users' => [
        ['id', 'BIGINT UNSIGNED', '', 'Nee', 'PK, AUTO_INCREMENT. Laravel-login.'],
        ['name', 'VARCHAR', '255', 'Nee', 'Naam van de gebruiker.'],
        ['email', 'VARCHAR', '255', 'Nee', 'UNIQUE. E-mailadres om in te loggen.'],
        ['email_verified_at', 'TIMESTAMP', '', 'Ja', 'Moment van verificatie.'],
        ['password', 'VARCHAR', '255', 'Nee', 'Gehasht wachtwoord.'],
        ['remember_token', 'VARCHAR', '100', 'Ja', 'Token voor onthouden.'],
        ['created_at', 'TIMESTAMP', '', 'Ja', 'Laravel-tijdstempel.'],
        ['updated_at', 'TIMESTAMP', '', 'Ja', 'Laravel-tijdstempel.'],
    ],
];

$spec = paragraph('Database specificatie tabel', true);
$spec .= paragraph('Database: jamin');
$spec .= paragraph('Opdracht: BE-opdracht 03, Wijzigen leverancier');
$spec .= paragraph('Naam: Arda Ozkaya');
$spec .= paragraph('Klas: IO-SD-2509AB');
$spec .= paragraph('Datum: 27-11-2026');
$spec .= paragraph('Elke tabel heeft de systeemvelden IsActief, Opmerking, DatumAangemaakt en DatumGewijzigd.');
$spec .= paragraph('');

foreach ($tables as $name => $columns) {
    $spec .= paragraph('Tabel '.$name, true);
    $rows = [['Tabelnaam', 'Kolomnaam', 'Datatype', 'Lengte', 'Nullable', 'Opmerking']];
    foreach (array_merge($columns, $system) as $column) {
        $rows[] = [$name, $column[0], $column[1], $column[2], $column[3], $column[4]];
    }
    $spec .= table($rows);
    $spec .= paragraph('');
}

$spec .= paragraph('Relaties', true);
$spec .= paragraph('Leverancier.ContactId verwijst naar Contact.Id.');
$spec .= paragraph('Magazijn.ProductId verwijst naar Product.Id.');
$spec .= paragraph('ProductPerAllergeen.ProductId verwijst naar Product.Id.');
$spec .= paragraph('ProductPerAllergeen.AllergeenId verwijst naar Allergeen.Id.');
$spec .= paragraph('ProductPerLeverancier.LeverancierId verwijst naar Leverancier.Id.');
$spec .= paragraph('ProductPerLeverancier.ProductId verwijst naar Product.Id.');
$spec .= paragraph('');
$spec .= paragraph('Stored procedures', true);
$spec .= paragraph('sp_GetLeveranciersOverzicht(limit, offset): pagina van het overzicht, gesorteerd op naam. De applicatie stuurt limit 4.');
$spec .= paragraph('sp_TelLeveranciers(): totaal aantal leveranciers voor de paginering.');
$spec .= paragraph('sp_GetLeverancierDetails(id): leverancier plus adres.');
$spec .= paragraph('sp_WijzigLeverancier(...): wijzigt leverancier en contact in één transactie. Een postcode moet 4 cijfers en 2 letters zijn. Postcode 145XC van De Bron voldoet daar niet, dus de procedure breekt af.');

saveDocx($docs.'/DatabaseSpecificatieTabel.docx', $spec, true);

$plan = paragraph('Testplan van Jamin Manager - Wijzigen leverancier', true);
$plan .= paragraph('');
$plan .= paragraph('Naam tester: Arda Ozkaya');
$plan .= paragraph('Scrumteam: Arda Ozkaya');
$plan .= paragraph('Naam ontwikkelaar: Arda Ozkaya');
$plan .= paragraph('Klas: IO-SD-2509AB');
$plan .= paragraph('Datum: 27-11-2026');
$plan .= paragraph('Versie: 1.0');
$plan .= paragraph('');
$plan .= paragraph('Versiebeheer', true);
$plan .= table([
    ['Versie', 'Datum', 'Beschrijving', 'Door'],
    ['1.0', '27-11-2026', 'Testplan voor user story Wijzigen leverancier', 'Arda Ozkaya'],
]);
$plan .= paragraph('');
$plan .= paragraph('Inleiding', true);
$plan .= paragraph('Dit document is geschreven voor de product-owner, testers en ontwikkelaars. Het beschrijft hoe user story 01, Wijzigen leverancier, wordt getest.');
$plan .= paragraph('');
$plan .= paragraph('Planning en control', true);
$plan .= paragraph('De gebruikte test is een functionele test door de tester, gebaseerd op de acceptatiecriteria van de user story.');
$plan .= table([
    ['Activiteit', 'Document', 'Verantwoording', 'Individueel/Groep', 'Einddatum'],
    ['Maken testcases', 'Testplan', 'Tester', 'Individueel', '27-11-2026'],
    ['Maken testscenario\'s', 'Testplan', 'Tester', 'Individueel', '27-11-2026'],
    ['Maken testformulier', 'Testplan', 'Tester', 'Individueel', '27-11-2026'],
    ['Uitvoeren test', 'Testrapport', 'Tester', 'Individueel', '27-11-2026'],
    ['Conclusie trekken', 'Testrapport', 'Tester', 'Individueel', '27-11-2026'],
]);
$plan .= paragraph('');
$plan .= paragraph('Testomgeving', true);
$plan .= paragraph('Laravel-applicatie op http://127.0.0.1:8000, database jamin in MySQL 8. Inloggen met manager@jamin.nl. Als een klanteis ontbreekt, wordt het product niet geaccepteerd.');
$plan .= paragraph('');
$plan .= paragraph('Beschrijving rol tester', true);
$plan .= paragraph('De tester is verantwoordelijk voor de testformulieren, het testplan, het testrapport en het uitvoeren van de tests.');
$plan .= paragraph('');
$plan .= paragraph('User story 1', true);
$plan .= paragraph('Feature: Wijzigen leverancier');
$plan .= paragraph('Als manager wil ik leveranciergegevens kunnen wijzigen zodat ik alle leveranciergegevens up-to-date kan houden.');
$plan .= paragraph('');
$plan .= paragraph('Testscenario\'s (acceptatiecriteria)', true);
$plan .= paragraph('Scenario_01: Ik kan leveranciergegevens wijzigen.', true);
$plan .= paragraph('Gegeven: ik ben ingelogd in de webapplicatie van Jamin. Ik klik op Wijzigen Leveranciers en kom op Overzicht leveranciers. Er is server-side pagination met maximaal 4 records. Ik open Astra Sweets via het pen-icoon, klik op Wijzig en zie het formulier.');
$plan .= paragraph('Wanneer: ik Mobiel wijzig in 06-39398825, Straatnaam wijzig in Den Dolderlaan en op Sla op klik.');
$plan .= paragraph('Dan: ik krijg de melding "De wijzigingen zijn doorgevoerd" en word na 3 seconden doorgestuurd naar Leverancier Details van Astra Sweets.');
$plan .= paragraph('');
$plan .= paragraph('Scenario_02: Ik kan niet leveranciergegevens wijzigen.', true);
$plan .= paragraph('Gegeven: dezelfde route als scenario 1, maar ik open De Bron.');
$plan .= paragraph('Wanneer: ik Mobiel wijzig in 06-39398825 en op Sla op klik.');
$plan .= paragraph('Dan: ik krijg de melding "Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens" en word na 3 seconden doorgestuurd naar Leverancier Details van De Bron.');
$plan .= paragraph('Oorzaak in de testdata: de postcode van De Bron is 145XC. Een Nederlandse postcode heeft 4 cijfers en 2 letters. De stored procedure breekt de wijziging daarom af.');
$plan .= paragraph('');
$plan .= paragraph('Testcasussen', true);
$plan .= paragraph('User story 1: Wijzigen leverancier');
$plan .= paragraph('Datum: 27-11-2026. Naam tester: Arda Ozkaya.');
$plan .= paragraph('');
$plan .= paragraph('Testscenario: leveranciergegevens wijzigen');
$plan .= table([
    ['TestId', 'Ik doe', 'Ik zie', 'Ik verwacht'],
    ['1', 'Ik log in, open Wijzigen Leveranciers, controleer dat pagina 1 maximaal 4 leveranciers toont, open Astra Sweets, klik Wijzig, zet Mobiel op 06-39398825 en Straatnaam op Den Dolderlaan en klik Sla op.', 'De melding "De wijzigingen zijn doorgevoerd". Na 3 seconden de detailpagina met mobiel 06-39398825 en straatnaam Den Dolderlaan.', 'De melding "De wijzigingen zijn doorgevoerd" en na 3 seconden Leverancier Details van Astra Sweets met de nieuwe waarden.'],
    ['2', 'Vanaf het overzicht open ik pagina 2 en controleer ik Quality Street en Venco. Daarna ga ik terug, open De Bron, klik Wijzig, zet alleen Mobiel op 06-39398825 en klik Sla op.', 'De melding over de technische storing. Na 3 seconden de detailpagina van De Bron. Mobiel staat nog op 06-34291234.', 'De melding "Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens" en na 3 seconden Leverancier Details van De Bron, zonder dat de wijziging is opgeslagen.'],
]);

saveDocx($docs.'/Testplan.docx', $plan);

$report = paragraph('Testrapport: Jamin Manager - Wijzigen leverancier', true);
$report .= paragraph('');
$report .= paragraph('Naam tester: Arda Ozkaya');
$report .= paragraph('Naam ontwikkelaar: Arda Ozkaya');
$report .= paragraph('Datum: 27-11-2026');
$report .= paragraph('Klas: IO-SD-2509AB');
$report .= paragraph('');
$report .= table([
    ['Versie', 'Opmerkingen', 'Datum', 'Door'],
    ['1.0', 'Ik heb user story Wijzigen leverancier getest in de browser.', '27-11-2026', 'Arda Ozkaya'],
]);
$report .= paragraph('');
$report .= paragraph('Inleiding', true);
$report .= paragraph('Dit document is opgesteld voor ontwikkelaars, product-owners en testers. Het bespreekt de testresultaten van de acceptatiecriteria van user story 01 en een verbetervoorstel.');
$report .= paragraph('');
$report .= paragraph('Conclusies', true);
$report .= paragraph('Scenario 1 en scenario 2 doen wat de user story beschrijft. Het overzicht toont maximaal 4 leveranciers per pagina. Pagina 2 toont Quality Street en Venco. Er zijn geen afwijkingen tussen het verwachte en het echte resultaat.');
$report .= paragraph('');
$report .= paragraph('User story 1: Wijzigen leverancier', true);
$report .= paragraph('');
$report .= paragraph('Benoem bugs', true);
$report .= paragraph('Geen bugs. Het resultaat van het happy scenario en het unhappy scenario komt overeen met het verwachte resultaat.');
$report .= paragraph('');
$report .= paragraph('TestId 1');
$report .= paragraph('Ik doe: Astra Sweets wijzigen, mobiel 06-39398825 en straatnaam Den Dolderlaan.');
$report .= paragraph('Ik zie: de melding "De wijzigingen zijn doorgevoerd" en na 3 seconden de detailpagina met die nieuwe waarden.');
$report .= paragraph('Ik verwacht: dezelfde melding en dezelfde doorverwijzing. Resultaat: geslaagd.');
$report .= paragraph('');
$report .= paragraph('TestId 2');
$report .= paragraph('Ik doe: bij De Bron alleen het mobiele nummer wijzigen in 06-39398825.');
$report .= paragraph('Ik zie: de melding over de technische storing. Na 3 seconden staat op de detailpagina nog het oude nummer 06-34291234.');
$report .= paragraph('Ik verwacht: die storingmelding en geen opgeslagen wijziging. Resultaat: geslaagd.');
$report .= paragraph('Toelichting, geen bug: Contact.Postcode van De Bron is 145XC. sp_WijzigLeverancier eist 4 cijfers en 2 letters en gooit daarom een databasefout. De applicatie vangt die fout af en toont de afgesproken melding.');
$report .= paragraph('');
$report .= paragraph('Benoem ontbrekend scenario van bestaande user story', true);
$report .= paragraph('Scenario_03: Ik kan een leverancier niet opslaan als een verplicht veld leeg is.');
$report .= paragraph('Gegeven: ik ben ingelogd en sta op Wijzig Leveranciergegevens van Astra Sweets.');
$report .= paragraph('Wanneer: ik het veld Mobiel leegmaak en op Sla op klik.');
$report .= paragraph('Dan: blijf ik op het formulier en zie ik de melding "Het veld mobiel is verplicht."');
$report .= paragraph('Dit scenario zit niet in de opdracht. Het formulier doet dit al wel.');
$report .= paragraph('');
$report .= paragraph('Benoem nieuwe user story (verbetervoorstel)', true);
$report .= paragraph('Feature: Ongeldige postcode herstellen');
$report .= paragraph('Als manager wil ik bij een mislukte wijziging zien welk veld de technische fout veroorzaakt, zodat ik de gegevens kan corrigeren zonder te gokken.');
$report .= paragraph('Scenario: De Bron krijgt een geldige postcode.');
$report .= paragraph('Gegeven: ik sta op het wijzigformulier van De Bron en de postcode is 145XC.');
$report .= paragraph('Wanneer: ik de postcode wijzig in 6741XC, het mobiele nummer wijzig en op Sla op klik.');
$report .= paragraph('Dan: krijg ik de melding "De wijzigingen zijn doorgevoerd" en zijn mobiel en postcode opgeslagen.');

saveDocx($docs.'/Testrapport.docx', $report);

echo "documenten geschreven\n";
