<?php
//---------------------------------------------------------------------------------------------------//
// Naam script       : Gast.php
// Omschrijving      : Class Gast - iemand die een kamer wil reserveren (erft van Gebruiker)
// Project           : Hotel Aurora Gouda (Testen 10 - Verbetervoorstellen)
//---------------------------------------------------------------------------------------------------//

require_once __DIR__ . "/Gebruiker.php";

class Gast extends Gebruiker
{
    private string $voornaam       = "";
    private string $achternaam     = "";
    private string $telefoonnummer = "";
    private string $taalvoorkeur   = "nl";

    public function getVoornaam(): string
    {
        return $this->voornaam;
    }

    public function setVoornaam(string $voornaam): bool
    {
        $voornaam = trim($voornaam);
        if ($voornaam === "" || mb_strlen($voornaam) > 30) {
            return false;
        }
        $this->voornaam = $voornaam;
        return true;
    }

    public function getAchternaam(): string
    {
        return $this->achternaam;
    }

    public function setAchternaam(string $achternaam): bool
    {
        $achternaam = trim($achternaam);
        if ($achternaam === "" || mb_strlen($achternaam) > 30) {
            return false;
        }
        $this->achternaam = $achternaam;
        return true;
    }

    public function getTelefoonnummer(): string
    {
        return $this->telefoonnummer;
    }

    // Alleen cijfers, spaties, +, - en haakjes, 6 tot 20 tekens
    public function setTelefoonnummer(string $nummer): bool
    {
        $nummer = trim($nummer);
        if (preg_match('/^[0-9+\-\s()]{6,20}$/', $nummer) !== 1) {
            return false;
        }
        $this->telefoonnummer = $nummer;
        return true;
    }

    public function getTaalvoorkeur(): string
    {
        return $this->taalvoorkeur;
    }

    public function setTaalvoorkeur(string $taal): void
    {
        $this->taalvoorkeur = in_array($taal, ["nl", "en"], true) ? $taal : "nl";
    }

    //---------------------------------- polymorphism ----------------------------------//
    public function getNaam(): string
    {
        return $this->voornaam . " " . $this->achternaam;
    }

    public function getRol(): string
    {
        return "gast";
    }

    public function getRolNaam(): string
    {
        return "Gast";
    }

    public function getStartpagina(): string
    {
        return "reserveren";
    }

    public function magPagina(string $pagina): bool
    {
        return in_array($pagina, ["mijn-reserveringen", "formulier", "betalen", "bevestiging"], true);
    }
}
