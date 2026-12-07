<?php
//---------------------------------------------------------------------------------------------------//
// Naam script       : Gebruiker.php
// Omschrijving      : Abstracte class Gebruiker - de ouder van Gast en Medewerker (inheritance).
//                     Gegevens zijn private en gaan via get/set (encapsulation).
// Project           : Hotel Aurora Gouda (Testen 10 - Verbetervoorstellen)
//---------------------------------------------------------------------------------------------------//

abstract class Gebruiker
{
    private ?int   $id             = null;
    private string $email          = "";
    private string $wachtwoordHash = "";   // altijd versleuteld, nooit het echte wachtwoord

    public const MIN_WACHTWOORD = 8;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    // Geeft false terug als het geen geldig e-mailadres is
    public function setEmail(string $email): bool
    {
        $email = strtolower(trim($email));
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($email) > 100) {
            return false;
        }
        $this->email = $email;
        return true;
    }

    // Nieuw wachtwoord: minimaal 8 tekens, wordt meteen versleuteld
    public function setWachtwoord(string $wachtwoord): bool
    {
        if (strlen($wachtwoord) < self::MIN_WACHTWOORD) {
            return false;
        }
        $this->wachtwoordHash = password_hash($wachtwoord, PASSWORD_DEFAULT);
        return true;
    }

    public function setWachtwoordHash(string $hash): void
    {
        $this->wachtwoordHash = $hash;
    }

    public function getWachtwoordHash(): string
    {
        return $this->wachtwoordHash;
    }

    public function controleerWachtwoord(string $wachtwoord): bool
    {
        return password_verify($wachtwoord, $this->wachtwoordHash);
    }

    //---------------------------------- polymorphism ----------------------------------//
    // Elke soort gebruiker vult deze functies op zijn eigen manier in.

    abstract public function getNaam(): string;
    abstract public function getRol(): string;            // bijv. "gast" of "manager"
    abstract public function getRolNaam(): string;        // zoals op het scherm: "Manager"
    abstract public function getStartpagina(): string;    // waar je heen gaat na het inloggen
    abstract public function magPagina(string $pagina): bool;
}
