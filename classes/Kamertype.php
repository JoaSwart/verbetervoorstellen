<?php
//---------------------------------------------------------------------------------------------------//
// Naam script       : Kamertype.php
// Omschrijving      : Class Kamertype - soort kamer met een vaste prijs per nacht (normalisatie)
// Project           : Hotel Aurora Gouda (Testen 10 - Verbetervoorstellen)
//---------------------------------------------------------------------------------------------------//

class Kamertype
{
    private ?int   $id             = null;
    private string $naam           = "";
    private string $naamEn         = "";
    private string $omschrijving   = "";
    private string $omschrijvingEn = "";
    private int    $maxPersonen    = 1;
    private float  $prijsPerNacht  = 0.0;

    public function getId(): ?int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }

    public function setNamen(string $nl, string $en): void
    {
        $this->naam   = $nl;
        $this->naamEn = $en;
    }

    public function setOmschrijvingen(string $nl, string $en): void
    {
        $this->omschrijving   = $nl;
        $this->omschrijvingEn = $en;
    }

    // Naam en omschrijving in de gekozen taal (NL of EN)
    public function getNaam(string $taal = "nl"): string
    {
        return $taal === "en" ? $this->naamEn : $this->naam;
    }

    public function getOmschrijving(string $taal = "nl"): string
    {
        return $taal === "en" ? $this->omschrijvingEn : $this->omschrijving;
    }

    public function getMaxPersonen(): int { return $this->maxPersonen; }
    public function setMaxPersonen(int $aantal): void { $this->maxPersonen = max(1, $aantal); }

    public function getPrijsPerNacht(): float { return $this->prijsPerNacht; }

    // Prijs moet tussen 1 en 10.000 euro liggen
    public function setPrijsPerNacht(float $prijs): bool
    {
        if ($prijs < 1 || $prijs > 10000) {
            return false;
        }
        $this->prijsPerNacht = round($prijs, 2);
        return true;
    }
}
