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
        ['ContactId', 'INT UNSIGNED', '', 'Ja', 'FK naar Contact.Id, UNIQUE. NULL bij Hom Ken Food: die leverancier heeft geen adres.'],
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
        ['Id', 'INT UNSIGNED', '', 'Nee', 'PK, AUTO_INCREMENT. Rij 18 koppelt product Drop ninja\'s aan leverancier Hom Ken Food.'],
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
$spec .= paragraph('Opdracht: BE-opdracht 04, Overzicht allergenen');
$spec .= paragraph('Naam: Arda Ozkaya');
$spec .= paragraph('Klas: IO-SD-2509AB');
$spec .= paragraph('Datum: 09-12-2026');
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
$spec .= paragraph('sp_GetAllergenen(): keuzelijst, gesorteerd op naam.');
$spec .= paragraph('sp_GetProductenMetAllergenen(allergeenId, limit, offset): producten die minstens één allergeen hebben. Zonder allergeenId alle producten, anders alleen producten met dat allergeen. Gesorteerd op productnaam. De applicatie stuurt limit 4.');
$spec .= paragraph('sp_TelProductenMetAllergenen(allergeenId): totaal voor de paginering van het allergeenoverzicht.');
$spec .= paragraph('sp_GetProduct(id): één product, voor de leverancierspagina.');
$spec .= paragraph('sp_GetLeveranciersBijProduct(productId, limit, offset): leveranciers van een product. Contact is een LEFT JOIN, zodat een leverancier zonder adres toch terugkomt.');
$spec .= paragraph('sp_TelLeveranciersBijProduct(productId): aantal leveranciers van een product.');

saveDocx($docs.'/DatabaseSpecificatieTabel.docx', $spec, true);

$plan = paragraph('Testplan van Jamin Manager - Overzicht allergenen', true);
$plan .= paragraph('');
$plan .= paragraph('Naam tester: Arda Ozkaya');
$plan .= paragraph('Scrumteam: Arda Ozkaya');
$plan .= paragraph('Naam ontwikkelaar: Arda Ozkaya');
$plan .= paragraph('Klas: IO-SD-2509AB');
$plan .= paragraph('Datum: 09-12-2026');
$plan .= paragraph('Versie: 1.0');
$plan .= paragraph('');
$plan .= paragraph('Versiebeheer', true);
$plan .= table([
    ['Versie', 'Datum', 'Beschrijving', 'Door'],
    ['1.0', '09-12-2026', 'Testplan voor user story Overzicht allergenen', 'Arda Ozkaya'],
]);
$plan .= paragraph('');
$plan .= paragraph('Inleiding', true);
$plan .= paragraph('Dit document is geschreven voor de product-owner, testers en ontwikkelaars. Het beschrijft hoe user story 01, Overzicht allergenen, wordt getest.');
$plan .= paragraph('');
$plan .= paragraph('Planning en control', true);
$plan .= paragraph('De gebruikte test is een functionele test door de tester, gebaseerd op de acceptatiecriteria van de user story.');
$plan .= table([
    ['Activiteit', 'Document', 'Verantwoording', 'Individueel/Groep', 'Einddatum'],
    ['Maken testcases', 'Testplan', 'Tester', 'Individueel', '09-12-2026'],
    ['Maken testscenario\'s', 'Testplan', 'Tester', 'Individueel', '09-12-2026'],
    ['Maken testformulier', 'Testplan', 'Tester', 'Individueel', '09-12-2026'],
    ['Uitvoeren test', 'Testrapport', 'Tester', 'Individueel', '09-12-2026'],
    ['Conclusie trekken', 'Testrapport', 'Tester', 'Individueel', '09-12-2026'],
]);
$plan .= paragraph('');
$plan .= paragraph('Testomgeving', true);
$plan .= paragraph('Laravel-applicatie op http://127.0.0.1:8000, database jamin in MySQL 8. Inloggen met manager@jamin.nl. Als een klanteis ontbreekt, wordt het product niet geaccepteerd.');
$plan .= paragraph('');
$plan .= paragraph('Beschrijving rol tester', true);
$plan .= paragraph('De tester is verantwoordelijk voor de testformulieren, het testplan, het testrapport en het uitvoeren van de tests.');
$plan .= paragraph('');
$plan .= paragraph('User story 1', true);
$plan .= paragraph('Feature: Overzicht allergenen');
$plan .= paragraph('Als manager wil ik een overzicht kunnen zien van producten die allergenen bevatten en informatie over de leverancier, zodat ik snel de leverancier kan bellen als er een noodgeval is met betrekking tot het allergeen.');
$plan .= paragraph('');
$plan .= paragraph('Testscenario\'s (acceptatiecriteria)', true);
$plan .= paragraph('Scenario_01: Ik kan een overzicht inzien van alleen die producten die allergenen bevatten.', true);
$plan .= paragraph('Gegeven: ik ben ingelogd en klik op Overzicht Allergenen. Ik zie producten met allergenen, gesorteerd op productnaam van A tot Z. Maximaal 4 producten per pagina.');
$plan .= paragraph('Wanneer: ik in de keuzelijst Lactose selecteer en op Maak selectie klik.');
$plan .= paragraph('Dan: zie ik alleen Honingdrop, Kruis Drop en Zoute Ruitjes.');
$plan .= paragraph('');
$plan .= paragraph('Scenario_02: Ik kan informatie zien over de leverancier van een product met een allergeen.', true);
$plan .= paragraph('Gegeven: het overzicht is gefilterd op Lactose.');
$plan .= paragraph('Wanneer: ik op het vraagteken klik bij Kruis Drop.');
$plan .= paragraph('Dan: kom ik op Overzicht leverancier gegevens van De Bron, met contactpersoon Remco Veenstra, nummer L1023857736, mobiel 06-34291234 en adres Leon van Bonstraat 213, 145XC Lunteren.');
$plan .= paragraph('');
$plan .= paragraph('Scenario_03: Ik kan geen contactgegevens zien over de leverancier van een product met een allergeen.', true);
$plan .= paragraph('Gegeven: ik selecteer Soja en klik op Maak selectie. Ik zie alleen producten met soja.');
$plan .= paragraph('Wanneer: ik op het vraagteken klik bij Drop ninja\'s.');
$plan .= paragraph('Dan: kom ik op Overzicht leverancier gegevens van Hom Ken Food en zie ik de mededeling "Er is zijn geen adresgegevens bekent".');
$plan .= paragraph('');
$plan .= paragraph('Testcasussen', true);
$plan .= paragraph('User story 1: Overzicht allergenen');
$plan .= paragraph('Datum: 09-12-2026. Naam tester: Arda Ozkaya.');
$plan .= paragraph('');
$plan .= paragraph('Testscenario: overzicht allergenen en leverancierinformatie');
$plan .= table([
    ['TestId', 'Ik doe', 'Ik zie', 'Ik verwacht'],
    ['1', 'Ik log in, klik op Overzicht Allergenen, controleer de sortering en dat pagina 1 maximaal 4 producten toont, kies Lactose en klik Maak selectie.', 'Alleen Honingdrop, Kruis Drop en Zoute Ruitjes.', 'Alleen producten met het allergeen Lactose, gesorteerd op productnaam, maximaal 4 per pagina.'],
    ['2', 'Bij de Lactose-selectie klik ik op het vraagteken van Kruis Drop.', 'Overzicht leverancier gegevens van De Bron, met adres Leon van Bonstraat 213, 145XC Lunteren.', 'Alle leveranciergegevens van de leverancier van Kruis Drop.'],
    ['3', 'Ik ga terug, kies Soja, klik Maak selectie en daarna het vraagteken van Drop ninja\'s.', 'Hom Ken Food, en de mededeling "Er is zijn geen adresgegevens bekent".', 'De leverancier van Drop ninja\'s, zonder adresgegevens, met precies die mededeling.'],
]);

saveDocx($docs.'/Testplan.docx', $plan);

$report = paragraph('Testrapport: Jamin Manager - Overzicht allergenen', true);
$report .= paragraph('');
$report .= paragraph('Naam tester: Arda Ozkaya');
$report .= paragraph('Naam ontwikkelaar: Arda Ozkaya');
$report .= paragraph('Datum: 09-12-2026');
$report .= paragraph('Klas: IO-SD-2509AB');
$report .= paragraph('');
$report .= table([
    ['Versie', 'Opmerkingen', 'Datum', 'Door'],
    ['1.0', 'Ik heb user story Overzicht allergenen getest in de browser.', '09-12-2026', 'Arda Ozkaya'],
]);
$report .= paragraph('');
$report .= paragraph('Inleiding', true);
$report .= paragraph('Dit document is opgesteld voor ontwikkelaars, product-owners en testers. Het bespreekt de testresultaten van de drie scenario\'s van user story 01 en een verbetervoorstel.');
$report .= paragraph('');
$report .= paragraph('Conclusies', true);
$report .= paragraph('De drie scenario\'s doen wat de user story beschrijft. Het overzicht toont alleen producten met allergenen, gesorteerd op productnaam, met maximaal 4 producten per pagina. Er zijn geen afwijkingen tussen het verwachte en het echte resultaat.');
$report .= paragraph('');
$report .= paragraph('User story 1: Overzicht allergenen', true);
$report .= paragraph('');
$report .= paragraph('Benoem bugs', true);
$report .= paragraph('Geen bugs. Het resultaat van de drie scenario\'s komt overeen met het verwachte resultaat.');
$report .= paragraph('');
$report .= paragraph('TestId 1');
$report .= paragraph('Ik doe: inloggen, Overzicht Allergenen openen, Lactose kiezen en op Maak selectie klikken.');
$report .= paragraph('Ik zie: Honingdrop, Kruis Drop en Zoute Ruitjes. Producten zonder dat allergeen staan er niet bij.');
$report .= paragraph('Ik verwacht: alleen producten met Lactose, op naam gesorteerd. Resultaat: geslaagd.');
$report .= paragraph('');
$report .= paragraph('TestId 2');
$report .= paragraph('Ik doe: bij Kruis Drop op het vraagteken klikken.');
$report .= paragraph('Ik zie: De Bron, Remco Veenstra, L1023857736, 06-34291234, Leon van Bonstraat 213, 145XC, Lunteren.');
$report .= paragraph('Ik verwacht: alle leveranciergegevens van Kruis Drop. Resultaat: geslaagd.');
$report .= paragraph('');
$report .= paragraph('TestId 3');
$report .= paragraph('Ik doe: Soja selecteren, Maak selectie klikken en bij Drop ninja\'s op het vraagteken klikken.');
$report .= paragraph('Ik zie: Hom Ken Food en de mededeling "Er is zijn geen adresgegevens bekent".');
$report .= paragraph('Ik verwacht: de leverancier zonder adres, met precies die mededeling. Resultaat: geslaagd.');
$report .= paragraph('Toelichting, geen bug: Leverancier.ContactId van Hom Ken Food is NULL. De stored procedure koppelt het adres met een LEFT JOIN, en de pagina toont daarom de afgesproken mededeling.');
$report .= paragraph('');
$report .= paragraph('Benoem ontbrekend scenario van bestaande user story', true);
$report .= paragraph('Scenario_04: Ik kan een onbekend allergeen niet selecteren via de adresbalk.');
$report .= paragraph('Gegeven: ik ben ingelogd.');
$report .= paragraph('Wanneer: ik /allergenen?allergeen=999 open.');
$report .= paragraph('Dan: zie ik de melding "Het gekozen allergeen bestaat niet." en het volledige overzicht van producten met allergenen.');
$report .= paragraph('Dit scenario zit niet in de opdracht. De applicatie doet dit al wel.');
$report .= paragraph('');
$report .= paragraph('Benoem nieuwe user story (verbetervoorstel)', true);
$report .= paragraph('Feature: Telefoonnummer direct bellen');
$report .= paragraph('Als manager wil ik op het leverancierscherm op het mobiele nummer kunnen tikken, zodat ik bij een noodgeval meteen kan bellen.');
$report .= paragraph('Scenario: bellen vanuit de leverancierspagina.');
$report .= paragraph('Gegeven: ik sta op Overzicht leverancier gegevens van De Bron.');
$report .= paragraph('Wanneer: ik op 06-34291234 klik.');
$report .= paragraph('Dan: opent het apparaat een belactie naar dat nummer.');

saveDocx($docs.'/Testrapport.docx', $report);

echo "documenten geschreven\n";
