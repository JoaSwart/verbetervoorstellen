# Hotel Aurora Gouda – de website om te testen

> Tip: druk in VS Code op **Ctrl+Shift+V** om dit netjes te lezen.

Deze website is gebouwd naar het ontwerp van **groep Julia, Joã en Divine** (`Groep Julia.pdf`):
hun user stories, product backlog, wireframes, mock-ups, ERD en functionaliteiten.
Hij is gemaakt in **PHP met OOP** en een **MySQL-database**, zodat jij hem kunt testen en verbetervoorstellen kunt doen.

---

## 1. Starten

1. Open het **XAMPP Control Panel** en start **Apache** en **MySQL**.
2. De database staat er al op. Op een andere pc, of om **alles terug te zetten naar de beginstand**:
   open `http://localhost/phpmyadmin` > tabblad **SQL** > plak de inhoud van `database.sql` > **Start**.
3. Ga naar **`http://localhost/verbetervoorstellen/`**

Op school staat MariaDB op poort **3307**. Dat verander je in `classes/Database.php` bij `$poort`.

## 2. Testaccounts

| Rol | E-mail | Wachtwoord | Komt na inloggen op |
|---|---|---|---|
| Gast | `jan@test.nl` | `gast1234` | Reserveren |
| Gast (Engels) | `fatima@test.nl` | `gast1234` | Reserveren |
| Administrator | `admin@aurora.nl` | `aurora123` | Accounts, rollen en kamers beheren |
| Manager | `manager@aurora.nl` | `aurora123` | Kamerstatus en prijzen |
| Receptionist | `receptie@aurora.nl` | `aurora123` | Reserveringen beheren |
| Onderhoudsmedewerker | `onderhoud@aurora.nl` | `aurora123` | Kamers in onderhoud |
| Schoonmaker | `schoonmaak@aurora.nl` | `aurora123` | Kamers schoonmaken |
| Keukenmedewerker | `keuken@aurora.nl` | `aurora123` | Ontbijtoverzicht |
| Eigenaar | `eigenaar@aurora.nl` | `aurora123` | Overzicht reserveringen |

De testdata bevat 45 kamers (15 eenpersoons: 101–115, 30 tweepersoons: 201–230), waarvan **105 en 214 in onderhoud**,
en 4 reserveringen rond vandaag. Zo staat er bij de keuken, schoonmaak en receptie meteen iets.

---

## 3. Welke user stories zitten erin?

Nummers volgens de **product backlog** van groep Julia.

| Nr | User story | Waar in de website |
|---|---|---|
| 1 | Gast: beschikbare kamers bekijken | Reserveren |
| 2 | Gast: aankomst- en vertrekdatum kiezen | Reserveren (zoekbalk) |
| 3 | Gast: kamer reserveren | Reserveren > Reserveren > formulier |
| 4 | Gast: online betalen | Betalen (**testbetaling**, zie hoofdstuk 5) |
| 5 | Gast: account aanmaken en inloggen | Login > Registreren |
| 6 | Gast: bevestiging per mail | Na het betalen (**mail als bestand**, zie hoofdstuk 5) |
| 7 | Administrator: medewerkersaccounts aanmaken en verwijderen | Administrator |
| 8 | Administrator: rollen en rechten beheren | Administrator (rol kiezen; elke rol ziet alleen zijn eigen pagina's) |
| 9 | Receptioniste: reserveringen bekijken en beheren | Receptie |
| 10 | Manager: kamerstatus beheren (onderhoud/beschikbaar) | Manager |
| 11 | Gast: ontbijt erbij of niet | Formulier (vinkje), Mijn reserveringen |
| 12 | Receptioniste: reserveringen annuleren en wijzigen | Receptie |
| 13 | Manager: kamerprijzen aanpassen | Manager |
| 14 | Administrator: reserveringen inzien en controleren | Administrator > Reserveringen inzien |
| 15 | Administrator: kamers toevoegen, aanpassen, verwijderen | Administrator > Kamers |
| 16 | Eigenaar: overzichtspagina | Eigenaar |
| 17 | Schoonmaker: overzicht kamers schoonmaken | Schoonmaak |
| – | Onderhoudsmedewerker: kamers die onderhoud nodig hebben (user story 12 uit hun lijst) | Onderhoud |
| – | Keukenmedewerker: hoeveel gasten ontbijt hebben (user story 13 uit hun lijst) | Keuken |
| – | Gast: website in NL of EN (user story 15 uit hun lijst) | NL / EN in het menu |
| – | Administrator: overzicht van alle gebruikers (user story 20 uit hun lijst) | Administrator > Gasten en Medewerkers |

---

## 4. Hoe zit de code in elkaar? (OOP)

```
verbetervoorstellen/
├── index.php              de "router": maakt de objecten, controleert toegang, laadt de pagina
├── database.sql           database + testdata (zet ook alles terug naar de beginstand)
├── classes/               alle classes
├── paginas/               één bestand per pagina (home, reserveren, receptie, ...)
├── css/style.css          opmaak volgens de mock-ups
└── mails/                 hier komen de bevestigingsmails (als .txt)
```

| Class | Wat doet hij? |
|---|---|
| `Gebruiker` (abstract) | Ouder van Gast en Medewerker: e-mail, wachtwoord (versleuteld), en abstracte functies |
| `Gast` | Gast met voornaam, achternaam, telefoon en taalvoorkeur |
| `Medewerker` (abstract) | Ouder van de 7 rollen: `Administrator`, `Manager`, `Receptionist`, `Onderhoudsmedewerker`, `Schoonmaker`, `Keukenmedewerker`, `Eigenaar` |
| `Kamertype`, `Kamer` | Kamersoort met vaste prijs (normalisatie), en een kamer met nummer en status |
| `Reservering` | Rekent nachten en totaalprijs uit (`berekenTotaalprijs()`) en controleert datums en personen |
| `Betaling` | Testbetaling met bedrag en betaalmethode |
| `GebruikerBeheer`, `KamerBeheer`, `ReserveringBeheer`, `ContactBeheer` | Alle SQL (met prepared statements) |
| `Taal` | Alle teksten in NL en EN (`kiesTaal()`) |
| `Mailer` | Maakt de bevestigingsmail |
| `Pagina` | Menu, voettekst, meldingen, XSS- en CSRF-beveiliging |

**De vier OOP-principes:**
- **Class/object:** elk record uit de database wordt een object (bijv. `new Kamer()`).
- **Encapsulation:** alle eigenschappen zijn `private`. De set-functies controleren de invoer
  (bijv. `setWachtwoord()` minimaal 8 tekens, `setPrijsPerNacht()` tussen € 1 en € 10.000).
- **Inheritance:** `Gast` en `Medewerker` erven van `Gebruiker`, en de 7 rollen erven van `Medewerker`
  (zoals de "generalisatie" in hun ERD).
- **Polymorphism:** elke rol heeft zijn eigen `magPagina()` en `getStartpagina()`. In `index.php` staat alleen
  `$gebruiker->magPagina($p)`, zonder if voor elke rol: het object weet zelf wat het mag.

**Naamgeving:** camelCase, zoals groep Julia in hun code-conventies heeft afgesproken.

---

## 5. Keuzes die ik heb gemaakt (handig voor je verbetervoorstellen!)

Het ontwerp zegt niet overal precies wat er moet gebeuren. Dit zijn de keuzes en de dingen die (nog) ontbreken.
**Dit zijn goede punten om te testen en verbetervoorstellen over te schrijven.**

| Onderwerp | Wat de website nu doet |
|---|---|
| Betalen | **Testbetaling**: je kiest iDEAL/Creditcard/PayPal, maar er wordt niets echt betaald. |
| Bevestigingsmail | XAMPP heeft geen mailserver. De mail wordt als `.txt` opgeslagen in de map `mails`. |
| Reserveren zonder account | Kan niet: je moet eerst inloggen of registreren. Het formulier gebruikt de gegevens van je account. |
| Paspoort en adres | In het interview staat dat het hotel paspoort en adres nodig heeft. Daar is in de database plek voor, maar het wordt **niet gevraagd** bij registreren. |
| Wachtwoord vergeten | De link gaat naar de contactpagina. Er is geen echte "wachtwoord vergeten"-functie. |
| Familiekamer | De mock-up toont een "Familie kamer", maar het interview noemt alleen 1- en 2-persoonskamers. Er zijn dus 2 kamertypes. |
| Annuleren | Alleen via de receptie (zoals in het interview). De regel "tot 1 dag van tevoren" wordt **niet** gecontroleerd. Bij annuleren wordt de reservering verwijderd; terugbetalen moet de receptie zelf regelen. |
| Wijzigen door receptie | Alleen personen, huisdieren en ontbijt. Datums en kamers wijzigen kan niet. De prijs wordt niet opnieuw berekend. |
| Huisdieren | Worden opgeslagen, maar kosten niets extra en er zijn geen regels voor. |
| Ontbijt | € 15 per persoon per nacht (het ontwerp noemt geen prijs). |
| Schoonmaak | Toont de kamers waar gasten op een gekozen dag **uitchecken**. |
| Taal | Gastpagina's in NL en EN. De medewerkerspagina's zijn alleen Nederlands. |
| Foto's | Er staan kleurvlakken in plaats van foto's van de kamers. |
| Voettekst | Privacy, Algemene voorwaarden en Cookies zijn (nog) geen pagina's. |
| Wachtwoord | Minimaal 8 tekens. Er is geen controle op hoofdletters of cijfers. |

## 6. Beveiliging die er wel in zit

- **SQL-injectie:** overal prepared statements met `?` en `bind_param`.
- **XSS:** alles wat op het scherm komt gaat door `Pagina::e()` (`htmlspecialchars`).
- **CSRF:** elk formulier stuurt een geheime code mee. Zonder die code wordt het formulier geweigerd.
- **Wachtwoorden:** opgeslagen met `password_hash`, nooit als gewone tekst.
- **Toegang:** elke rol mag alleen zijn eigen pagina's zien. Anders krijg je "Geen toegang" (403).
- **Geen dubbele reservering:** vlak voor het opslaan wordt opnieuw gecontroleerd of de kamers nog vrij zijn (in een transactie).
- De mappen `classes`, `paginas` en `mails` en het bestand `database.sql` zijn via Apache niet direct te openen (`.htaccess`).
