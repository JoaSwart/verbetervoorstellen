<?php
//---------------------------------------------------------------------------------------------------//
// Naam script       : Mailer.php
// Omschrijving      : Class Mailer - bevestigingsmail na het reserveren (user story 7).
//                     XAMPP heeft geen mailserver. Daarom wordt de mail NIET echt verstuurd,
//                     maar opgeslagen als tekstbestand in de map "mails". Zo kun je testen
//                     wat de gast zou ontvangen.
// Project           : Hotel Aurora Gouda (Testen 10 - Verbetervoorstellen)
//---------------------------------------------------------------------------------------------------//

class Mailer
{
    private string $map;

    public function __construct(string $map)
    {
        $this->map = $map;
        if (!is_dir($this->map)) {
            mkdir($this->map, 0777, true);
        }
    }

    public function stuurBevestiging(Gast $gast, Reservering $r, Taal $taal): string
    {
        $regels = [
            "Aan:       " . $gast->getEmail(),
            "Van:       reserveringen@hotelaurora.nl",
            "Onderwerp: " . $taal->t("bevestiging_titel") . " (#" . $r->getId() . ")",
            str_repeat("-", 60),
            $taal->t("welkom", $gast->getVoornaam()),
            "",
            $taal->t("reserveringsnummer") . ": " . $r->getId(),
            $taal->t("gekozen_kamer") . ": " . $r->getAantalKamers() . " x " . $r->getKamertypeNaam(),
            $taal->t("checkin") . ": " . $taal->datum($r->getAankomstdatum()),
            $taal->t("checkout") . ": " . $taal->datum($r->getVertrekdatum()),
            $taal->t("gasten") . ": " . $r->getVolwassenen() . " + " . $r->getKinderen(),
            $taal->t("ontbijt") . ": " . ($r->isOntbijtGewenst() ? $taal->t("ja") : $taal->t("nee")),
            $taal->t("betaald") . ": € " . $taal->geld($r->berekenTotaalprijs()),
            "",
            $taal->t("let_op"),
            "",
            "Hotel Aurora Gouda",
        ];
        $bestand = $this->map . "/" . date("Ymd-His") . "-reservering-" . $r->getId() . ".txt";
        file_put_contents($bestand, implode(PHP_EOL, $regels));
        return $bestand;
    }
}
