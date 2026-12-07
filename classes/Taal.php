<?php
//---------------------------------------------------------------------------------------------------//
// Naam script       : Taal.php
// Omschrijving      : Class Taal - de website in het Nederlands of Engels (user story 15).
//                     De gekozen taal staat in de sessie. Teksten haal je op met $taal->t("sleutel").
//                     De medewerkerspagina's zijn alleen in het Nederlands.
// Project           : Hotel Aurora Gouda (Testen 10 - Verbetervoorstellen)
//---------------------------------------------------------------------------------------------------//

class Taal
{
    private string $code;

    private const TEKSTEN = [
        "nl" => [
            "nav_reserveren" => "Reserveren", "nav_home" => "Home", "nav_contact" => "Contact",
            "nav_login" => "Login", "nav_uitloggen" => "Uitloggen", "nav_mijn" => "Mijn reserveringen",
            "nav_dashboard" => "Dashboard",
            "home_titel" => "Verblijf in het beste hotel van Gouda",
            "home_tekst1" => "Hotel Aurora is uitgeroepen tot Beste Hotel van Gouda 2026. Ervaar zelf waarom. Geniet van stijlvolle kamers, persoonlijke service en een verblijf waarbij comfort en gastvrijheid centraal staan.",
            "home_tekst2" => "Of je nu komt voor een romantisch weekend, een ontspannen nacht of een bezoek aan Gouda: bij Hotel Aurora ben je verzekerd van een verblijf om naar uit te kijken.",
            "bekijk_kamer" => "Bekijk kamer", "scroll" => "Scroll down",
            "waarom_titel" => "Waarom Aurora", "waarom_sub" => "Meer dan een hotel. Een bijzondere plek in het hart van Gouda.",
            "w1_t" => "Beste hotel van Gouda 2026", "w1_s" => "Uitgeroepen tot beste hotel van Gouda 2026, een erkenning voor onze service en kwaliteit.",
            "w2_t" => "Rust en comfort", "w2_s" => "Stijlvolle kamers, heerlijke bedden en een rustige sfeer voor een ontspannen verblijf.",
            "w3_t" => "Persoonlijke gastvrijheid", "w3_s" => "Een warm welkom en persoonlijke aandacht maken het verschil.",
            "kamers_titel" => "Onze kamers", "kamers_sub" => "Kies de kamer die bij jouw verblijf past.",
            "vanaf" => "Vanaf", "per_nacht" => "per nacht",
            "fac_titel" => "Ontbijt & faciliteiten", "fac_sub" => "Alles wat je nodig hebt voor een zorgeloos verblijf.",
            "f1_t" => "Ontbijt optioneel", "f1_s" => "Geniet van een uitgebreid ontbijt in onze ontbijtruimte.",
            "f2_t" => "Gratis wifi", "f2_s" => "Snel internet in alle kamers en in de lounge.",
            "f3_t" => "Centrale ligging", "f3_s" => "Op loopafstand van de Markt en het station van Gouda.",
            "aankomst" => "Aankomst", "vertrek" => "Vertrek", "gasten" => "Gasten", "zoek_kamer" => "Zoek een kamer",
            "beschikbare_kamers" => "Beschikbare kamers", "nachten_gasten" => "%d nachten, %d gasten",
            "beschikbaar" => "Beschikbaar", "niet_beschikbaar" => "Niet beschikbaar",
            "geschikt_voor" => "Geschikt voor %d persoon/personen per kamer", "prijs" => "Prijs", "totaal" => "Totaal",
            "in_totaal" => "in totaal", "reserveren" => "Reserveren", "kamers_vrij" => "nog %d kamer(s) vrij",
            "kamers_nodig" => "%d kamers nodig voor %d gasten", "zoek_uitleg" => "Kies je aankomst- en vertrekdatum om te zien welke kamers vrij zijn.",
            "formulier_titel" => "Reserveringsformulier", "voornaam" => "Naam", "achternaam" => "Achternaam",
            "email" => "E-mail", "telefoon" => "Telefoon", "volwassenen" => "Volwassenen", "kinderen" => "Kinderen",
            "huisdieren" => "Huisdieren", "ontbijt" => "Ontbijt", "ontbijt_uitleg" => "Ja, ik wil ontbijt (€ %s per persoon per nacht)",
            "gekozen_kamer" => "Gekozen kamer", "aantal_kamers" => "Aantal kamers", "checkin" => "Check-in", "checkout" => "Check-out",
            "verder_betalen" => "Verder naar betalen", "boek_nu" => "Boek nu",
            "let_op" => "Let op! Wijzigingen of annuleringen kunnen alleen telefonisch via de receptie behandeld worden.",
            "gegevens_account" => "Deze gegevens komen uit je account.",
            "betalen_titel" => "Betalen", "overzicht" => "Overzicht", "kamerprijs" => "Kamers",
            "nachten" => "nachten", "betaalmethode" => "Betaalmethode", "betaal_knop" => "Betaal € %s",
            "test_betaling" => "Testomgeving: er wordt geen echt geld afgeschreven.",
            "bevestiging_titel" => "Bedankt voor je reservering!",
            "bevestiging_tekst" => "Je reservering is betaald en bevestigd. Je ontvangt een bevestiging per e-mail op %s.",
            "reserveringsnummer" => "Reserveringsnummer", "kamernummers" => "Kamernummer(s)", "betaald" => "Betaald",
            "contact_titel" => "Contact", "onze_gegevens" => "Onze gegevens", "adres" => "Adres",
            "openingstijden" => "Openingstijden receptie", "naam" => "Naam", "onderwerp" => "Onderwerp",
            "bericht" => "Bericht", "verstuur" => "Verstuur bericht", "bericht_verzonden" => "Bedankt! Je bericht is verstuurd.",
            "inloggen" => "Inloggen", "registreren" => "Registreren", "wachtwoord" => "Wachtwoord",
            "wachtwoord_herhalen" => "Herhaal wachtwoord", "wachtwoord_vergeten" => "Wachtwoord vergeten?",
            "wachtwoord_regel" => "Minimaal %d tekens", "geen_account" => "Nog geen account?", "registreer_gratis" => "Registreer gratis",
            "account_aangemaakt" => "Je account is aangemaakt. Welkom!", "welkom" => "Welkom, %s!",
            "mijn_reserveringen" => "Mijn reserveringen", "geen_reserveringen" => "Je hebt nog geen reserveringen.",
            "wijzigen_via_receptie" => "Wil je iets wijzigen of annuleren? Bel de receptie: 0182 - 123 456.",
            "login_eerst" => "Log eerst in of maak een account aan om te reserveren.",
            "uitgelogd" => "Je bent uitgelogd.", "ja" => "Ja", "nee" => "Nee",
            "kamers" => "Kamers", "faciliteiten" => "Faciliteiten", "over" => "Over Aurora",
            "privacy" => "Privacy", "voorwaarden" => "Algemene voorwaarden", "cookies" => "Cookies",
            "rechten" => "© 2026 Hotel Aurora Gouda. Alle rechten voorbehouden.",
            "fout_login" => "E-mail of wachtwoord is onjuist.", "fout_velden" => "Vul alle verplichte velden goed in.",
            "fout_voornaam" => "Vul je naam in.", "fout_achternaam" => "Vul je achternaam in.",
            "fout_email" => "Vul een geldig e-mailadres in.", "fout_email_bestaat" => "Er bestaat al een account met dit e-mailadres.",
            "fout_telefoon" => "Vul een geldig telefoonnummer in.", "fout_wachtwoord" => "Het wachtwoord moet minimaal %d tekens hebben.",
            "fout_wachtwoord_herhaal" => "De wachtwoorden zijn niet hetzelfde.",
            "fout_datum" => "Vul een geldige datum in.", "fout_datum_verleden" => "De aankomstdatum mag niet in het verleden liggen.",
            "fout_datum_volgorde" => "De vertrekdatum moet na de aankomstdatum liggen.",
            "fout_te_lang" => "Je kunt maximaal 30 nachten reserveren.", "fout_personen" => "Kies een geldig aantal personen.",
            "fout_aantal_kamers" => "Kies 1 tot 10 kamers.", "fout_capaciteit" => "Er passen niet zoveel personen in dit aantal kamers.",
            "fout_niet_genoeg" => "Er zijn niet genoeg kamers van dit type vrij in deze periode.",
            "fout_kamertype" => "Deze kamer bestaat niet.", "fout_betaalmethode" => "Kies een betaalmethode.",
            "fout_vergeven" => "Helaas, de kamer is net door iemand anders geboekt. Kies een andere kamer of datum.",
            "fout_bericht" => "Vul je naam, een geldig e-mailadres en een bericht in.",
            "geen_toegang" => "Geen toegang", "geen_toegang_tekst" => "Je hebt geen toegang tot deze pagina.",
            "niet_gevonden" => "Pagina niet gevonden",
        ],
        "en" => [
            "nav_reserveren" => "Book", "nav_home" => "Home", "nav_contact" => "Contact",
            "nav_login" => "Login", "nav_uitloggen" => "Log out", "nav_mijn" => "My bookings",
            "nav_dashboard" => "Dashboard",
            "home_titel" => "Stay at the best hotel in Gouda",
            "home_tekst1" => "Hotel Aurora has been named Best Hotel in Gouda 2026. Experience why for yourself. Enjoy stylish rooms, personal service and a stay where comfort and hospitality come first.",
            "home_tekst2" => "Whether you come for a romantic weekend, a relaxing night or a visit to Gouda: at Hotel Aurora you are assured of a stay to look forward to.",
            "bekijk_kamer" => "View room", "scroll" => "Scroll down",
            "waarom_titel" => "Why Aurora", "waarom_sub" => "More than a hotel. A special place in the heart of Gouda.",
            "w1_t" => "Best hotel in Gouda 2026", "w1_s" => "Named best hotel in Gouda 2026, a recognition of our service and quality.",
            "w2_t" => "Peace and comfort", "w2_s" => "Stylish rooms, wonderful beds and a calm atmosphere for a relaxing stay.",
            "w3_t" => "Personal hospitality", "w3_s" => "A warm welcome and personal attention make the difference.",
            "kamers_titel" => "Our rooms", "kamers_sub" => "Choose the room that suits your stay.",
            "vanaf" => "From", "per_nacht" => "per night",
            "fac_titel" => "Breakfast & facilities", "fac_sub" => "Everything you need for a carefree stay.",
            "f1_t" => "Optional breakfast", "f1_s" => "Enjoy an extensive breakfast in our breakfast room.",
            "f2_t" => "Free wifi", "f2_s" => "Fast internet in all rooms and in the lounge.",
            "f3_t" => "Central location", "f3_s" => "Within walking distance of the Market square and Gouda station.",
            "aankomst" => "Arrival", "vertrek" => "Departure", "gasten" => "Guests", "zoek_kamer" => "Find a room",
            "beschikbare_kamers" => "Available rooms", "nachten_gasten" => "%d nights, %d guests",
            "beschikbaar" => "Available", "niet_beschikbaar" => "Not available",
            "geschikt_voor" => "Suitable for %d person(s) per room", "prijs" => "Price", "totaal" => "Total",
            "in_totaal" => "in total", "reserveren" => "Book", "kamers_vrij" => "%d room(s) left",
            "kamers_nodig" => "%d rooms needed for %d guests", "zoek_uitleg" => "Choose your arrival and departure date to see which rooms are available.",
            "formulier_titel" => "Booking form", "voornaam" => "First name", "achternaam" => "Last name",
            "email" => "Email", "telefoon" => "Phone", "volwassenen" => "Adults", "kinderen" => "Children",
            "huisdieren" => "Pets", "ontbijt" => "Breakfast", "ontbijt_uitleg" => "Yes, I would like breakfast (€ %s per person per night)",
            "gekozen_kamer" => "Chosen room", "aantal_kamers" => "Number of rooms", "checkin" => "Check-in", "checkout" => "Check-out",
            "verder_betalen" => "Continue to payment", "boek_nu" => "Book now",
            "let_op" => "Please note! Changes or cancellations can only be handled by phone via the reception.",
            "gegevens_account" => "These details come from your account.",
            "betalen_titel" => "Payment", "overzicht" => "Summary", "kamerprijs" => "Rooms",
            "nachten" => "nights", "betaalmethode" => "Payment method", "betaal_knop" => "Pay € %s",
            "test_betaling" => "Test environment: no real money will be charged.",
            "bevestiging_titel" => "Thank you for your booking!",
            "bevestiging_tekst" => "Your booking has been paid and confirmed. You will receive a confirmation by email at %s.",
            "reserveringsnummer" => "Booking number", "kamernummers" => "Room number(s)", "betaald" => "Paid",
            "contact_titel" => "Contact", "onze_gegevens" => "Our details", "adres" => "Address",
            "openingstijden" => "Reception opening hours", "naam" => "Name", "onderwerp" => "Subject",
            "bericht" => "Message", "verstuur" => "Send message", "bericht_verzonden" => "Thank you! Your message has been sent.",
            "inloggen" => "Log in", "registreren" => "Register", "wachtwoord" => "Password",
            "wachtwoord_herhalen" => "Repeat password", "wachtwoord_vergeten" => "Forgot password?",
            "wachtwoord_regel" => "At least %d characters", "geen_account" => "No account yet?", "registreer_gratis" => "Register for free",
            "account_aangemaakt" => "Your account has been created. Welcome!", "welkom" => "Welcome, %s!",
            "mijn_reserveringen" => "My bookings", "geen_reserveringen" => "You have no bookings yet.",
            "wijzigen_via_receptie" => "Want to change or cancel something? Call the reception: +31 182 123 456.",
            "login_eerst" => "Please log in or create an account to book.",
            "uitgelogd" => "You have been logged out.", "ja" => "Yes", "nee" => "No",
            "kamers" => "Rooms", "faciliteiten" => "Facilities", "over" => "About Aurora",
            "privacy" => "Privacy", "voorwaarden" => "Terms and conditions", "cookies" => "Cookies",
            "rechten" => "© 2026 Hotel Aurora Gouda. All rights reserved.",
            "fout_login" => "Email or password is incorrect.", "fout_velden" => "Please fill in all required fields correctly.",
            "fout_voornaam" => "Please enter your first name.", "fout_achternaam" => "Please enter your last name.",
            "fout_email" => "Please enter a valid email address.", "fout_email_bestaat" => "An account with this email address already exists.",
            "fout_telefoon" => "Please enter a valid phone number.", "fout_wachtwoord" => "The password must have at least %d characters.",
            "fout_wachtwoord_herhaal" => "The passwords do not match.",
            "fout_datum" => "Please enter a valid date.", "fout_datum_verleden" => "The arrival date cannot be in the past.",
            "fout_datum_volgorde" => "The departure date must be after the arrival date.",
            "fout_te_lang" => "You can book a maximum of 30 nights.", "fout_personen" => "Please choose a valid number of people.",
            "fout_aantal_kamers" => "Choose 1 to 10 rooms.", "fout_capaciteit" => "That many people do not fit in this number of rooms.",
            "fout_niet_genoeg" => "There are not enough rooms of this type available in this period.",
            "fout_kamertype" => "This room does not exist.", "fout_betaalmethode" => "Please choose a payment method.",
            "fout_vergeven" => "Sorry, the room has just been booked by someone else. Please choose another room or date.",
            "fout_bericht" => "Please enter your name, a valid email address and a message.",
            "geen_toegang" => "No access", "geen_toegang_tekst" => "You do not have access to this page.",
            "niet_gevonden" => "Page not found",
        ],
    ];

    public function __construct()
    {
        $this->code = $_SESSION["taal"] ?? "nl";
        if (!isset(self::TEKSTEN[$this->code])) {
            $this->code = "nl";
        }
    }

    // Gast kiest een taal (NL of EN)
    public function kiesTaal(string $code): void
    {
        if (isset(self::TEKSTEN[$code])) {
            $this->code = $code;
            $_SESSION["taal"] = $code;
        }
    }

    public function getCode(): string
    {
        return $this->code;
    }

    // Tekst ophalen. Met extra waarden worden %d en %s ingevuld (sprintf).
    public function t(string $sleutel, ...$waarden): string
    {
        $tekst = self::TEKSTEN[$this->code][$sleutel] ?? self::TEKSTEN["nl"][$sleutel] ?? $sleutel;
        return $waarden ? sprintf($tekst, ...$waarden) : $tekst;
    }

    // Bedrag in euro's, zoals in de gekozen taal gebruikelijk is
    public function geld(float $bedrag): string
    {
        return $this->code === "en" ? number_format($bedrag, 2, ".", ",") : number_format($bedrag, 2, ",", ".");
    }

    public function datum(string $datum): string
    {
        $tijd = strtotime($datum);
        return $tijd ? date($this->code === "en" ? "d M Y" : "d-m-Y", $tijd) : $datum;
    }
}
