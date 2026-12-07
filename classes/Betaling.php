<?php
//---------------------------------------------------------------------------------------------------//
// Naam script       : Betaling.php
// Omschrijving      : Class Betaling - de betaling vooraf van een reservering.
//                     LET OP: dit is een TEST-betaling. Er wordt geen echt geld afgeschreven.
// Project           : Hotel Aurora Gouda (Testen 10 - Verbetervoorstellen)
//---------------------------------------------------------------------------------------------------//

class Betaling
{
    public const METHODES = ["iDEAL", "Creditcard", "PayPal"];

    private ?int   $id            = null;
    private int    $reserveringId = 0;
    private float  $bedrag        = 0.0;
    private string $betaalmethode = "";
    private string $status        = "betaald";

    public function getId(): ?int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }

    public function getReserveringId(): int { return $this->reserveringId; }
    public function setReserveringId(int $id): void { $this->reserveringId = $id; }

    public function getBedrag(): float { return $this->bedrag; }

    public function setBedrag(float $bedrag): bool
    {
        if ($bedrag <= 0) {
            return false;
        }
        $this->bedrag = round($bedrag, 2);
        return true;
    }

    public function getBetaalmethode(): string { return $this->betaalmethode; }

    public function setBetaalmethode(string $methode): bool
    {
        if (!in_array($methode, self::METHODES, true)) {
            return false;
        }
        $this->betaalmethode = $methode;
        return true;
    }

    public function getStatus(): string { return $this->status; }
}
