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

Overzicht allergenen:

- **Lactose:** alleen Honingdrop, Kruis Drop en Zoute Ruitjes.
- **Kruis Drop:** het vraagteken opent De Bron, inclusief adres Leon van Bonstraat 213, 145XC Lunteren.
- **Soja, Drop ninja's:** het vraagteken opent Hom Ken Food. Die leverancier heeft geen adres, dus de pagina toont "Er is zijn geen adresgegevens bekent".

Het allergeenoverzicht toont maximaal 4 producten per pagina, gesorteerd op productnaam.

Wijzigen leverancier blijft beschikbaar:

- **Astra Sweets:** mobiel `06-39398825` en straatnaam `Den Dolderlaan` worden opgeslagen.
- **De Bron:** opslaan lukt niet. De postcode in de testdata is `145XC`. De stored procedure breekt de wijziging af.

De map `docs` bevat het testplan, het testrapport, de database-specificatie en het klassediagram. De database-export staat in `db/jamin.sql`.

Zet de browseropname (maximaal 120 seconden) in de map `vids`.

## Tests

```powershell
php artisan test --testsuite=Unit
```

# Backend-L2-P2

