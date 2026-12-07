<?php
//---------------------------------------------------------------------------------------------------//
// Naam script       : KamerBeheer.php
// Omschrijving      : Class KamerBeheer - alle SQL voor kamers en kamertypes:
//                     beschikbaarheid zoeken, status en prijzen beheren, kamers toevoegen/wijzigen
// Project           : Hotel Aurora Gouda (Testen 10 - Verbetervoorstellen)
//---------------------------------------------------------------------------------------------------//

require_once __DIR__ . "/Kamer.php";
require_once __DIR__ . "/Kamertype.php";

class KamerBeheer
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    //---------------------------------- kamertypes ----------------------------------//
    private function maakKamertype(array $rij): Kamertype
    {
        $type = new Kamertype();
        $type->setId((int)$rij["kamertype_id"]);
        $type->setNamen($rij["naam"], $rij["naam_en"]);
        $type->setOmschrijvingen($rij["omschrijving"], $rij["omschrijving_en"]);
        $type->setMaxPersonen((int)$rij["max_personen"]);
        $type->setPrijsPerNacht((float)$rij["prijs_per_nacht"]);
        return $type;
    }

    public function alleKamertypes(): array
    {
        $types = [];
        $result = $this->conn->query("SELECT * FROM kamertype ORDER BY prijs_per_nacht");
        while ($rij = $result->fetch_assoc()) {
            $types[] = $this->maakKamertype($rij);
        }
        return $types;
    }

    public function vindKamertype(int $id): ?Kamertype
    {
        $stmt = $this->conn->prepare("SELECT * FROM kamertype WHERE kamertype_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $rij = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $rij ? $this->maakKamertype($rij) : null;
    }

    // Manager: nieuwe prijs opslaan
    public function prijsOpslaan(Kamertype $type): void
    {
        $prijs = $type->getPrijsPerNacht();
        $id    = $type->getId();
        $stmt = $this->conn->prepare("UPDATE kamertype SET prijs_per_nacht = ? WHERE kamertype_id = ?");
        $stmt->bind_param("di", $prijs, $id);
        $stmt->execute();
        $stmt->close();
    }

    //---------------------------------- kamers ----------------------------------//
    private function maakKamer(array $rij): Kamer
    {
        $kamer = new Kamer();
        $kamer->setId((int)$rij["kamer_id"]);
        $kamer->setKamernummer($rij["kamernummer"]);
        $kamer->setKamertypeId((int)$rij["kamertype_id"]);
        $kamer->setKamertypeNaam($rij["typenaam"] ?? "");
        $kamer->setStatus($rij["status"]);
        return $kamer;
    }

    // Alle kamers, of alleen kamers met een bepaalde status
    public function alleKamers(?string $status = null): array
    {
        $sql = "SELECT k.*, t.naam AS typenaam FROM kamer k JOIN kamertype t ON t.kamertype_id = k.kamertype_id";
        if ($status !== null) {
            $stmt = $this->conn->prepare($sql . " WHERE k.status = ? ORDER BY k.kamernummer");
            $stmt->bind_param("s", $status);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $result = $this->conn->query($sql . " ORDER BY k.kamernummer");
        }
        $kamers = [];
        while ($rij = $result->fetch_assoc()) {
            $kamers[] = $this->maakKamer($rij);
        }
        return $kamers;
    }

    public function vindKamer(int $id): ?Kamer
    {
        $stmt = $this->conn->prepare("SELECT k.*, t.naam AS typenaam FROM kamer k "
            . "JOIN kamertype t ON t.kamertype_id = k.kamertype_id WHERE k.kamer_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $rij = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $rij ? $this->maakKamer($rij) : null;
    }

    // Manager: status opslaan (beschikbaar / onderhoud)
    public function statusOpslaan(Kamer $kamer): void
    {
        $status = $kamer->getStatus();
        $id     = $kamer->getId();
        $stmt = $this->conn->prepare("UPDATE kamer SET status = ? WHERE kamer_id = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $stmt->close();
    }

    public function kamernummerBestaat(string $nummer, int $behalveId = 0): bool
    {
        $stmt = $this->conn->prepare("SELECT kamer_id FROM kamer WHERE kamernummer = ? AND kamer_id <> ?");
        $stmt->bind_param("si", $nummer, $behalveId);
        $stmt->execute();
        $bestaat = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        return $bestaat;
    }

    // Administrator: kamer toevoegen, wijzigen en verwijderen
    public function kamerToevoegen(Kamer $kamer): void
    {
        $nummer = $kamer->getKamernummer();
        $type   = $kamer->getKamertypeId();
        $status = $kamer->getStatus();
        $stmt = $this->conn->prepare("INSERT INTO kamer (kamernummer, kamertype_id, status) VALUES (?, ?, ?)");
        $stmt->bind_param("sis", $nummer, $type, $status);
        $stmt->execute();
        $stmt->close();
    }

    public function kamerOpslaan(Kamer $kamer): void
    {
        $nummer = $kamer->getKamernummer();
        $type   = $kamer->getKamertypeId();
        $id     = $kamer->getId();
        $stmt = $this->conn->prepare("UPDATE kamer SET kamernummer = ?, kamertype_id = ? WHERE kamer_id = ?");
        $stmt->bind_param("sii", $nummer, $type, $id);
        $stmt->execute();
        $stmt->close();
    }

    // Lukt niet als de kamer in een reservering zit (dan geeft hij false terug)
    public function kamerVerwijderen(int $id): bool
    {
        try {
            $stmt = $this->conn->prepare("DELETE FROM kamer WHERE kamer_id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
            return true;
        } catch (mysqli_sql_exception $fout) {
            return false;
        }
    }

    //---------------------------------- beschikbaarheid ----------------------------------//
    // Kamers van dit type die beschikbaar zijn (geen onderhoud) en in deze periode
    // nog niet door iemand anders gereserveerd zijn (geen dubbele reservering).
    public function beschikbareKamers(int $kamertypeId, string $aankomst, string $vertrek,
                                      bool $vergrendel = false): array
    {
        $sql = "SELECT k.*, t.naam AS typenaam FROM kamer k
                JOIN kamertype t ON t.kamertype_id = k.kamertype_id
                WHERE k.kamertype_id = ? AND k.status = 'beschikbaar'
                  AND k.kamer_id NOT IN (
                      SELECT rk.kamer_id FROM reservering_kamer rk
                      JOIN reservering r ON r.reservering_id = rk.reservering_id
                      WHERE r.aankomstdatum < ? AND r.vertrekdatum > ?)
                ORDER BY k.kamernummer" . ($vergrendel ? " FOR UPDATE" : "");
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iss", $kamertypeId, $vertrek, $aankomst);
        $stmt->execute();
        $result = $stmt->get_result();
        $kamers = [];
        while ($rij = $result->fetch_assoc()) {
            $kamers[] = $this->maakKamer($rij);
        }
        $stmt->close();
        return $kamers;
    }

    // Schoonmaker: kamers waar vandaag (of op $datum) gasten uitchecken
    public function kamersSchoonmaken(string $datum): array
    {
        $stmt = $this->conn->prepare("SELECT k.kamernummer, t.naam AS typenaam,
                CONCAT(g.voornaam, ' ', g.achternaam) AS gast, r.vertrekdatum
            FROM reservering r
            JOIN reservering_kamer rk ON rk.reservering_id = r.reservering_id
            JOIN kamer k ON k.kamer_id = rk.kamer_id
            JOIN kamertype t ON t.kamertype_id = k.kamertype_id
            JOIN gast g ON g.gast_id = r.gast_id
            WHERE r.vertrekdatum = ?
            ORDER BY k.kamernummer");
        $stmt->bind_param("s", $datum);
        $stmt->execute();
        $rijen = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rijen;
    }
}
