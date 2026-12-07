<?php
//---------------------------------------------------------------------------------------------------//
// Naam script       : ReserveringBeheer.php
// Omschrijving      : Class ReserveringBeheer - alle SQL voor reserveringen en betalingen:
//                     opslaan (met betaling), overzichten, wijzigen, annuleren, ontbijtoverzicht
// Project           : Hotel Aurora Gouda (Testen 10 - Verbetervoorstellen)
//---------------------------------------------------------------------------------------------------//

require_once __DIR__ . "/Reservering.php";
require_once __DIR__ . "/Betaling.php";
require_once __DIR__ . "/KamerBeheer.php";

class ReserveringBeheer
{
    private mysqli $conn;
    private KamerBeheer $kamerBeheer;

    private const BASIS_SQL = "SELECT r.*, CONCAT(g.voornaam, ' ', g.achternaam) AS gastnaam, g.email,
            MIN(t.kamertype_id) AS kamertype_id, MIN(t.naam) AS typenaam,
            MIN(t.prijs_per_nacht) AS prijs, COUNT(rk.kamer_id) AS aantal_kamers,
            GROUP_CONCAT(k.kamernummer ORDER BY k.kamernummer SEPARATOR ', ') AS kamers,
            MIN(b.bedrag) AS bedrag, MIN(b.betaalmethode) AS betaalmethode
        FROM reservering r
        JOIN gast g ON g.gast_id = r.gast_id
        LEFT JOIN reservering_kamer rk ON rk.reservering_id = r.reservering_id
        LEFT JOIN kamer k ON k.kamer_id = rk.kamer_id
        LEFT JOIN kamertype t ON t.kamertype_id = k.kamertype_id
        LEFT JOIN betaling b ON b.reservering_id = r.reservering_id";

    public function __construct(mysqli $conn, KamerBeheer $kamerBeheer)
    {
        $this->conn        = $conn;
        $this->kamerBeheer = $kamerBeheer;
    }

    private function maakReservering(array $rij): Reservering
    {
        $r = new Reservering();
        $r->vulVanuitDatabase($rij);
        $r->setGastNaam($rij["gastnaam"]);
        $r->setGastEmail($rij["email"]);
        $r->setKamertypeGegevens((int)$rij["kamertype_id"], (string)$rij["typenaam"], (float)$rij["prijs"]);
        $r->setAantalKamersZonderControle((int)$rij["aantal_kamers"]);
        $r->setKamernummers((string)$rij["kamers"]);
        $r->setBetaling($rij["bedrag"] !== null ? (float)$rij["bedrag"] : null, (string)$rij["betaalmethode"]);
        return $r;
    }

    private function haalLijst(string $extraSql, string $types = "", ...$waarden): array
    {
        $stmt = $this->conn->prepare(self::BASIS_SQL . " " . $extraSql);
        if ($types !== "") {
            $stmt->bind_param($types, ...$waarden);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $lijst = [];
        while ($rij = $result->fetch_assoc()) {
            $lijst[] = $this->maakReservering($rij);
        }
        $stmt->close();
        return $lijst;
    }

    //---------------------------------- opslaan ----------------------------------//
    // Slaat reservering, kamers en betaling in 1 keer op (transactie): alles of niets.
    // Geeft het nieuwe reserveringsnummer terug, of 0 als er niet genoeg kamers meer vrij zijn.
    public function reserveringOpslaan(Reservering $r, int $gastId, Betaling $betaling): int
    {
        $this->conn->begin_transaction();
        try {
            // Opnieuw controleren: misschien heeft iemand anders net dezelfde kamer geboekt
            $vrij = $this->kamerBeheer->beschikbareKamers($r->getKamertypeId(),
                $r->getAankomstdatum(), $r->getVertrekdatum(), true);
            if (count($vrij) < $r->getAantalKamers()) {
                $this->conn->rollback();
                return 0;
            }

            $aankomst = $r->getAankomstdatum();
            $vertrek  = $r->getVertrekdatum();
            $volw     = $r->getVolwassenen();
            $kind     = $r->getKinderen();
            $dieren   = $r->getHuisdieren();
            $ontbijt  = $r->isOntbijtGewenst() ? 1 : 0;
            $stmt = $this->conn->prepare("INSERT INTO reservering (gast_id, aankomstdatum, vertrekdatum,
                volwassenen, kinderen, huisdieren, ontbijt_gewenst) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issiiii", $gastId, $aankomst, $vertrek, $volw, $kind, $dieren, $ontbijt);
            $stmt->execute();
            $reserveringId = $this->conn->insert_id;
            $stmt->close();

            $stmt = $this->conn->prepare("INSERT INTO reservering_kamer (reservering_id, kamer_id) VALUES (?, ?)");
            foreach (array_slice($vrij, 0, $r->getAantalKamers()) as $kamer) {
                $kamerId = $kamer->getId();
                $stmt->bind_param("ii", $reserveringId, $kamerId);
                $stmt->execute();
            }
            $stmt->close();

            $bedrag  = $betaling->getBedrag();
            $methode = $betaling->getBetaalmethode();
            $stmt = $this->conn->prepare("INSERT INTO betaling (reservering_id, bedrag, betaaldatum,
                betaalmethode, status) VALUES (?, ?, NOW(), ?, 'betaald')");
            $stmt->bind_param("ids", $reserveringId, $bedrag, $methode);
            $stmt->execute();
            $stmt->close();

            $this->conn->commit();
            $r->setId($reserveringId);
            return $reserveringId;
        } catch (mysqli_sql_exception $fout) {
            $this->conn->rollback();
            return 0;
        }
    }

    //---------------------------------- overzichten ----------------------------------//
    public function vind(int $id): ?Reservering
    {
        $lijst = $this->haalLijst("WHERE r.reservering_id = ? GROUP BY r.reservering_id", "i", $id);
        return $lijst[0] ?? null;
    }

    public function vanGast(int $gastId): array
    {
        return $this->haalLijst("WHERE r.gast_id = ? GROUP BY r.reservering_id ORDER BY r.aankomstdatum DESC",
            "i", $gastId);
    }

    // Alle reserveringen, of alleen die nog niet voorbij zijn
    public function alle(bool $alleenAankomend = false): array
    {
        if ($alleenAankomend) {
            return $this->haalLijst("WHERE r.vertrekdatum >= CURDATE() GROUP BY r.reservering_id
                ORDER BY r.aankomstdatum");
        }
        return $this->haalLijst("GROUP BY r.reservering_id ORDER BY r.aankomstdatum DESC");
    }

    // Keuken: reserveringen met ontbijt op de ochtend van $datum
    // (ontbijt is de ochtend na elke nacht, dus van de dag na aankomst t/m de vertrekdag)
    public function ontbijtOverzicht(string $datum): array
    {
        return $this->haalLijst("WHERE r.ontbijt_gewenst = 1 AND r.aankomstdatum < ? AND r.vertrekdatum >= ?
            GROUP BY r.reservering_id ORDER BY gastnaam", "ss", $datum, $datum);
    }

    // Eigenaar: een paar cijfers
    public function statistieken(): array
    {
        $rij = $this->conn->query("SELECT
            (SELECT COUNT(*) FROM reservering) AS totaal,
            (SELECT COUNT(*) FROM reservering WHERE vertrekdatum >= CURDATE()) AS aankomend,
            (SELECT COALESCE(SUM(bedrag), 0) FROM betaling WHERE status = 'betaald') AS omzet,
            (SELECT COUNT(DISTINCT rk.kamer_id) FROM reservering_kamer rk
               JOIN reservering r ON r.reservering_id = rk.reservering_id
               WHERE r.aankomstdatum <= CURDATE() AND r.vertrekdatum > CURDATE()) AS bezet_vannacht,
            (SELECT COUNT(*) FROM kamer) AS kamers")->fetch_assoc();
        return $rij;
    }

    //---------------------------------- receptie: wijzigen en annuleren ----------------------------------//
    // Alleen personen, huisdieren en ontbijt (datums of kamers wijzigen kan niet)
    public function wijzigen(Reservering $r): void
    {
        $volw    = $r->getVolwassenen();
        $kind    = $r->getKinderen();
        $dieren  = $r->getHuisdieren();
        $ontbijt = $r->isOntbijtGewenst() ? 1 : 0;
        $id      = $r->getId();
        $stmt = $this->conn->prepare("UPDATE reservering SET volwassenen = ?, kinderen = ?, huisdieren = ?,
            ontbijt_gewenst = ? WHERE reservering_id = ?");
        $stmt->bind_param("iiiii", $volw, $kind, $dieren, $ontbijt, $id);
        $stmt->execute();
        $stmt->close();
    }

    // Annuleren = verwijderen (kamers en betaling gaan mee door ON DELETE CASCADE)
    public function annuleren(int $id): void
    {
        $stmt = $this->conn->prepare("DELETE FROM reservering WHERE reservering_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}
