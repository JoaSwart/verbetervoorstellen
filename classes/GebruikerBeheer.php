<?php
//---------------------------------------------------------------------------------------------------//
// Naam script       : GebruikerBeheer.php
// Omschrijving      : Class GebruikerBeheer - alle SQL voor gasten en medewerkers:
//                     registreren, inloggen, accounts aanmaken/verwijderen, rollen wijzigen
// Project           : Hotel Aurora Gouda (Testen 10 - Verbetervoorstellen)
//---------------------------------------------------------------------------------------------------//

require_once __DIR__ . "/Gast.php";
require_once __DIR__ . "/Medewerker.php";

class GebruikerBeheer
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    //---------------------------------- objecten maken ----------------------------------//
    private function maakGast(array $rij): Gast
    {
        $gast = new Gast();
        $gast->setId((int)$rij["gast_id"]);
        $gast->setVoornaam($rij["voornaam"]);
        $gast->setAchternaam($rij["achternaam"]);
        $gast->setEmail($rij["email"]);
        $gast->setTelefoonnummer($rij["telefoonnummer"]);
        $gast->setTaalvoorkeur($rij["taalvoorkeur"]);
        $gast->setWachtwoordHash($rij["wachtwoord"]);
        return $gast;
    }

    private function maakMedewerker(array $rij): ?Medewerker
    {
        $medewerker = Medewerker::maak($rij["rol"]);   // het juiste kind-object bij de rol
        if ($medewerker === null) {
            return null;
        }
        $medewerker->setId((int)$rij["medewerker_id"]);
        $medewerker->setNaam($rij["naam"]);
        $medewerker->setEmail($rij["email"]);
        $medewerker->setWachtwoordHash($rij["wachtwoord"]);
        return $medewerker;
    }

    private function haalRij(string $sql, string $types, ...$waarden): ?array
    {
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$waarden);
        $stmt->execute();
        $rij = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $rij ?: null;
    }

    //---------------------------------- zoeken ----------------------------------//
    public function vindGast(int $id): ?Gast
    {
        $rij = $this->haalRij("SELECT * FROM gast WHERE gast_id = ?", "i", $id);
        return $rij ? $this->maakGast($rij) : null;
    }

    public function vindMedewerker(int $id): ?Medewerker
    {
        $rij = $this->haalRij("SELECT * FROM medewerker WHERE medewerker_id = ?", "i", $id);
        return $rij ? $this->maakMedewerker($rij) : null;
    }

    // Wie is er ingelogd? (uit de sessie)
    public function vindIngelogde(?array $login): ?Gebruiker
    {
        if (!is_array($login) || !isset($login["type"], $login["id"])) {
            return null;
        }
        return $login["type"] === "medewerker"
            ? $this->vindMedewerker((int)$login["id"])
            : $this->vindGast((int)$login["id"]);
    }

    public function emailBestaat(string $email): bool
    {
        $email = strtolower(trim($email));
        return $this->haalRij("SELECT gast_id FROM gast WHERE email = ?", "s", $email) !== null
            || $this->haalRij("SELECT medewerker_id FROM medewerker WHERE email = ?", "s", $email) !== null;
    }

    //---------------------------------- registreren en inloggen ----------------------------------//
    public function registreren(Gast $gast): void
    {
        $voornaam   = $gast->getVoornaam();
        $achternaam = $gast->getAchternaam();
        $email      = $gast->getEmail();
        $hash       = $gast->getWachtwoordHash();
        $telefoon   = $gast->getTelefoonnummer();
        $taal       = $gast->getTaalvoorkeur();

        $stmt = $this->conn->prepare("INSERT INTO gast (voornaam, achternaam, email, wachtwoord, "
            . "telefoonnummer, taalvoorkeur) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $voornaam, $achternaam, $email, $hash, $telefoon, $taal);
        $stmt->execute();
        $gast->setId($this->conn->insert_id);
        $stmt->close();
    }

    // Eerst zoeken bij de medewerkers, daarna bij de gasten
    public function inloggen(string $email, string $wachtwoord): ?Gebruiker
    {
        $email = strtolower(trim($email));
        $rij = $this->haalRij("SELECT * FROM medewerker WHERE email = ?", "s", $email);
        $gebruiker = $rij ? $this->maakMedewerker($rij) : null;
        if ($gebruiker === null) {
            $rij = $this->haalRij("SELECT * FROM gast WHERE email = ?", "s", $email);
            $gebruiker = $rij ? $this->maakGast($rij) : null;
        }
        if ($gebruiker !== null && $gebruiker->controleerWachtwoord($wachtwoord)) {
            return $gebruiker;
        }
        return null;
    }

    public function slaTaalvoorkeurOp(Gast $gast): void
    {
        $taal = $gast->getTaalvoorkeur();
        $id   = $gast->getId();
        $stmt = $this->conn->prepare("UPDATE gast SET taalvoorkeur = ? WHERE gast_id = ?");
        $stmt->bind_param("si", $taal, $id);
        $stmt->execute();
        $stmt->close();
    }

    //---------------------------------- overzichten (administrator) ----------------------------------//
    public function alleGasten(): array
    {
        $gasten = [];
        $result = $this->conn->query("SELECT * FROM gast ORDER BY achternaam, voornaam");
        while ($rij = $result->fetch_assoc()) {
            $gasten[] = $this->maakGast($rij);
        }
        return $gasten;
    }

    public function alleMedewerkers(): array
    {
        $medewerkers = [];
        $result = $this->conn->query("SELECT * FROM medewerker ORDER BY rol, naam");
        while ($rij = $result->fetch_assoc()) {
            $m = $this->maakMedewerker($rij);
            if ($m !== null) {
                $medewerkers[] = $m;
            }
        }
        return $medewerkers;
    }

    //---------------------------------- medewerkers beheren (administrator) ----------------------------------//
    public function medewerkerToevoegen(Medewerker $m): void
    {
        $naam  = $m->getNaam();
        $email = $m->getEmail();
        $hash  = $m->getWachtwoordHash();
        $rol   = $m->getRol();   // polymorphism: elk kind geeft zijn eigen rol
        $stmt = $this->conn->prepare("INSERT INTO medewerker (naam, email, wachtwoord, rol) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $naam, $email, $hash, $rol);
        $stmt->execute();
        $stmt->close();
    }

    public function medewerkerVerwijderen(int $id): void
    {
        $stmt = $this->conn->prepare("DELETE FROM medewerker WHERE medewerker_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    public function rolWijzigen(int $id, string $rol): bool
    {
        if (!array_key_exists($rol, Medewerker::rollen())) {
            return false;
        }
        $stmt = $this->conn->prepare("UPDATE medewerker SET rol = ? WHERE medewerker_id = ?");
        $stmt->bind_param("si", $rol, $id);
        $stmt->execute();
        $stmt->close();
        return true;
    }
}
