<?php
//---------------------------------------------------------------------------------------------------//
// Naam script       : index.php
// Omschrijving      : Hotel Aurora Gouda - online reserveringssysteem (OOP + MySQL)
//                     Gebouwd naar het ontwerp van groep Julia, Joã en Divine.
//                     Dit bestand is de "router": het maakt de objecten, controleert of je
//                     de pagina mag zien en laadt dan de juiste pagina uit de map "paginas".
// Project           : Testen 10 - Verbetervoorstellen
//---------------------------------------------------------------------------------------------------//
// Starten: XAMPP > Apache en MySQL starten > database.sql uitvoeren in phpMyAdmin
//          > http://localhost/verbetervoorstellen/
//---------------------------------------------------------------------------------------------------//

session_start();

require_once __DIR__ . "/classes/Database.php";
require_once __DIR__ . "/classes/GebruikerBeheer.php";
require_once __DIR__ . "/classes/KamerBeheer.php";
require_once __DIR__ . "/classes/ReserveringBeheer.php";
require_once __DIR__ . "/classes/ContactBeheer.php";
require_once __DIR__ . "/classes/Taal.php";
require_once __DIR__ . "/classes/Mailer.php";
require_once __DIR__ . "/classes/Pagina.php";

// stap_001 objecten maken
$db            = new Database();
$conn          = $db->connect();
$taal          = new Taal();
$gebruikers    = new GebruikerBeheer($conn);
$kamers        = new KamerBeheer($conn);
$reserveringen = new ReserveringBeheer($conn, $kamers);
$contact       = new ContactBeheer($conn);
$mailer        = new Mailer(__DIR__ . "/mails");

// stap_002 wie is er ingelogd? (een Gast, een Medewerker of null)
$gebruiker = $gebruikers->vindIngelogde($_SESSION["login"] ?? null);

$p = $_GET["p"] ?? "home";

// stap_003 uitloggen en taal kiezen
if ($p === "logout") {
    $taalCode = $taal->getCode();
    session_unset();
    session_regenerate_id(true);
    $_SESSION["taal"] = $taalCode;
    Pagina::melding($taal->t("uitgelogd"));
    Pagina::naar("home");
}

$openbaar = ["home", "reserveren", "contact", "login"];
$beveiligd = ["mijn-reserveringen", "formulier", "betalen", "bevestiging",
              "receptie", "manager", "onderhoud", "schoonmaak", "keuken", "eigenaar", "admin"];

if ($p === "taal") {
    $taal->kiesTaal($_GET["code"] ?? "nl");
    if ($gebruiker instanceof Gast) {                 // taalvoorkeur van de gast onthouden
        $gebruiker->setTaalvoorkeur($taal->getCode());
        $gebruikers->slaTaalvoorkeurOp($gebruiker);
    }
    $terug = $_GET["terug"] ?? "home";
    Pagina::naar(in_array($terug, array_merge($openbaar, $beveiligd), true) ? $terug : "home");
}

// stap_004 bestaat de pagina en mag je hem zien?
if (!in_array($p, array_merge($openbaar, $beveiligd), true)) {
    http_response_code(404);
    $foutTitel = $taal->t("niet_gevonden");
    require __DIR__ . "/paginas/fout.php";
    exit;
}

if (in_array($p, $beveiligd, true)) {
    if ($gebruiker === null) {
        $_SESSION["na_login"] = $_SERVER["QUERY_STRING"] ?? "";   // na het inloggen hierheen terug
        Pagina::melding($taal->t("login_eerst"), "fout");
        Pagina::naar("login");
    }
    if (!$gebruiker->magPagina($p)) {                 // polymorphism: elke rol beslist zelf
        http_response_code(403);
        $foutTitel = $taal->t("geen_toegang");
        require __DIR__ . "/paginas/fout.php";
        exit;
    }
}

// stap_005 elk formulier moet de geheime CSRF-code meesturen
if ($_SERVER["REQUEST_METHOD"] === "POST" && !Pagina::csrfKlopt()) {
    http_response_code(400);
    Pagina::melding("Het formulier is verlopen. Probeer het opnieuw.", "fout");
    Pagina::naar($p);
}

// stap_006 de pagina laden
require __DIR__ . "/paginas/" . $p . ".php";

$db->close();
