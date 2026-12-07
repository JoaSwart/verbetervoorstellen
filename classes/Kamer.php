<?php
//---------------------------------------------------------------------------------------------------//
// Naam script       : Kamer.php
// Omschrijving      : Class Kamer - een kamer met een nummer, een kamertype en een status
// Project           : Hotel Aurora Gouda (Testen 10 - Verbetervoorstellen)
//---------------------------------------------------------------------------------------------------//

class Kamer
{
    public const STATUSSEN = ["beschikbaar", "onderhoud"];

    private ?int   $id            = null;
    private string $kamernummer   = "";
    private int    $kamertypeId   = 0;
    private string $kamertypeNaam = "";   // alleen om te tonen
    private string $status        = "beschikbaar";

    public function getId(): ?int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }

    public function getKamernummer(): string { return $this->kamernummer; }

    // Letters, cijfers en een streepje, maximaal 10 tekens
    public function setKamernummer(string $nummer): bool
    {
        $nummer = trim($nummer);
        if (preg_match('/^[0-9A-Za-z\-]{1,10}$/', $nummer) !== 1) {
            return false;
        }
        $this->kamernummer = $nummer;
        return true;
    }

    public function getKamertypeId(): int { return $this->kamertypeId; }
    public function setKamertypeId(int $id): void { $this->kamertypeId = $id; }

    public function getKamertypeNaam(): string { return $this->kamertypeNaam; }
    public function setKamertypeNaam(string $naam): void { $this->kamertypeNaam = $naam; }

    public function getStatus(): string { return $this->status; }

    public function setStatus(string $status): bool
    {
        if (!in_array($status, self::STATUSSEN, true)) {
            return false;
        }
        $this->status = $status;
        return true;
    }

    public function isBeschikbaar(): bool
    {
        return $this->status === "beschikbaar";
    }
}
