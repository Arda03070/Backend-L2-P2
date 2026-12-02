# Jamin Manager

Laravel-applicatie voor BE-opdracht 03: user story **Wijzigen leverancier**.

De schermen gebruiken het MVC-patroon van Laravel. Leveranciergegevens worden gelezen en opgeslagen met PDO en stored procedures.

## Starten

1. Importeer de database (WAMP, MySQL 8):

```powershell
& "C:\wamp64\bin\mysql\mysql8.4.7\bin\mysql.exe" -u root -e "source database/create_script.sql"
& "C:\wamp64\bin\mysql\mysql8.4.7\bin\mysql.exe" -u root -e "source database/stored_procedures.sql"
```

2. Start de site:

```powershell
php artisan serve
```

3. Log in op http://127.0.0.1:8000

- E-mail: `manager@jamin.nl`
- Wachtwoord: `Welkom123`

## Scenario's

- **Astra Sweets:** mobiel `06-39398825` en straatnaam `Den Dolderlaan` worden opgeslagen.
- **De Bron:** opslaan lukt niet. De postcode in de testdata is `145XC` (geen geldige Nederlandse postcode). De stored procedure breekt de wijziging af en de site toont de technische storing.

Het overzicht toont maximaal 4 leveranciers per pagina. De tweede pagina bevat Quality Street en Venco.

De map `docs` bevat het testplan, het testrapport, de database-specificatie en het klassediagram. De database-export staat in `db/jamin.sql`.

Zet de browseropname (maximaal 60 seconden, Windows-toets + G) in de map `vids`.

## Tests

```powershell
php artisan test --testsuite=Unit
```

# Backend-L2-P2

