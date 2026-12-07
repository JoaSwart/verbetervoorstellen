<?php
//---------------------------------------------------------------------------------------------------//
// Naam script       : Medewerker.php
// Omschrijving      : Abstracte class Medewerker en de 7 soorten medewerkers.
//                     Generalisatie uit het ontwerp: manager, receptionist, onderhouds-,
//                     schoonmaak- en keukenmedewerker (plus eigenaar en administrator)
//                     zijn allemaal medewerkers. Elke rol bepaalt zelf welke pagina's
//                     hij mag openen (polymorphism).
// Project           : Hotel Aurora Gouda (Testen 10 - Verbetervoorstellen)
//---------------------------------------------------------------------------------------------------//

require_once __DIR__ . "/Gebruiker.php";

abstract class Medewerker extends Gebruiker
{
    private string $naam = "";

    public function getNaam(): string
    {
        return $this->naam;
    }

    public function setNaam(string $naam): bool
    {
        $naam = trim($naam);
        if ($naam === "" || mb_strlen($naam) > 60) {
            return false;
        }
        $this->naam = $naam;
        return true;
    }

    // Welke medewerker-pagina's mag deze rol openen? De eerste is de startpagina.
    abstract protected function paginas(): array;

    public function magPagina(string $pagina): bool
    {
        return in_array($pagina, $this->paginas(), true);
    }

    public function getStartpagina(): string
    {
        return $this->paginas()[0];
    }

    // Alle rollen met hun naam op het scherm
    public static function rollen(): array
    {
        return [
            "administrator"        => "Administrator",
            "manager"              => "Manager",
            "receptionist"         => "Receptionist",
            "onderhoudsmedewerker" => "Onderhoudsmedewerker",
            "schoonmaker"          => "Schoonmaker",
            "keukenmedewerker"     => "Keukenmedewerker",
            "eigenaar"             => "Eigenaar",
        ];
    }

    // Maakt het juiste object bij een rol (bijv. "manager" -> new Manager())
    public static function maak(string $rol): ?Medewerker
    {
        return match ($rol) {
            "administrator"        => new Administrator(),
            "manager"              => new Manager(),
            "receptionist"         => new Receptionist(),
            "onderhoudsmedewerker" => new Onderhoudsmedewerker(),
            "schoonmaker"          => new Schoonmaker(),
            "keukenmedewerker"     => new Keukenmedewerker(),
            "eigenaar"             => new Eigenaar(),
            default                => null,
        };
    }

    public function getRolNaam(): string
    {
        return self::rollen()[$this->getRol()];
    }
}

class Administrator extends Medewerker
{
    public function getRol(): string { return "administrator"; }
    // Accounts, rollen en kamers beheren + reserveringen inzien en controleren
    protected function paginas(): array { return ["admin", "eigenaar", "receptie"]; }
}

class Manager extends Medewerker
{
    public function getRol(): string { return "manager"; }
    // Kamerstatus (onderhoud/beschikbaar) en kamerprijzen beheren
    protected function paginas(): array { return ["manager"]; }
}

class Receptionist extends Medewerker
{
    public function getRol(): string { return "receptionist"; }
    // Reserveringen bekijken, wijzigen en annuleren
    protected function paginas(): array { return ["receptie"]; }
}

class Onderhoudsmedewerker extends Medewerker
{
    public function getRol(): string { return "onderhoudsmedewerker"; }
    // Ziet alleen de kamers die onderhoud nodig hebben
    protected function paginas(): array { return ["onderhoud"]; }
}

class Schoonmaker extends Medewerker
{
    public function getRol(): string { return "schoonmaker"; }
    protected function paginas(): array { return ["schoonmaak"]; }
}

class Keukenmedewerker extends Medewerker
{
    public function getRol(): string { return "keukenmedewerker"; }
    protected function paginas(): array { return ["keuken"]; }
}

class Eigenaar extends Medewerker
{
    public function getRol(): string { return "eigenaar"; }
    // Overzicht van alle reserveringen
    protected function paginas(): array { return ["eigenaar"]; }
}
