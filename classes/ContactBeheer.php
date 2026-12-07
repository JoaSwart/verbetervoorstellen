<?php
//---------------------------------------------------------------------------------------------------//
// Naam script       : ContactBeheer.php
// Omschrijving      : Class ContactBeheer - berichten van het contactformulier opslaan en tonen
// Project           : Hotel Aurora Gouda (Testen 10 - Verbetervoorstellen)
//---------------------------------------------------------------------------------------------------//

class ContactBeheer
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function berichtOpslaan(string $naam, string $email, string $onderwerp, string $bericht): void
    {
        $stmt = $this->conn->prepare("INSERT INTO contactbericht (naam, email, onderwerp, bericht) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $naam, $email, $onderwerp, $bericht);
        $stmt->execute();
        $stmt->close();
    }

    public function alleBerichten(): array
    {
        return $this->conn->query("SELECT * FROM contactbericht ORDER BY verzonden_op DESC")->fetch_all(MYSQLI_ASSOC);
    }
}
