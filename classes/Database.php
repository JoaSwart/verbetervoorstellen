<?php
//---------------------------------------------------------------------------------------------------//
// Naam script       : Database.php
// Omschrijving      : Class Database - maakt de connectie met MySQL (MariaDB in XAMPP)
// Project           : Hotel Aurora Gouda (Testen 10 - Verbetervoorstellen)
//---------------------------------------------------------------------------------------------------//

class Database
{
    private string $servername = "localhost";
    private string $username   = "root";
    private string $password   = "";
    private string $database   = "hotel_aurora";
    private int    $poort      = 3306;   // thuis 3306, op school staat MariaDB op 3307
    private ?mysqli $conn      = null;

    // Maak de connectie en geef hem terug
    public function connect(): mysqli
    {
        try {
            $this->conn = new mysqli($this->servername, $this->username, $this->password,
                $this->database, $this->poort);
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $fout) {
            die("Geen verbinding met de database. Staat MySQL aan in XAMPP en is database.sql "
                . "uitgevoerd? (" . htmlspecialchars($fout->getMessage()) . ")");
        }
        return $this->conn;
    }

    public function close(): void
    {
        if ($this->conn !== null) {
            $this->conn->close();
            $this->conn = null;
        }
    }
}
