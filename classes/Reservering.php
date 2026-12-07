<?php
//---------------------------------------------------------------------------------------------------//
// Naam script       : Reservering.php
// Omschrijving      : Class Reservering - een boeking van 1 of meer kamers van hetzelfde type.
//                     Rekent zelf het aantal nachten en de totaalprijs uit (berekenTotaalprijs).
//                     Controle-functies geven "" terug als het goed is, anders een foutcode
//                     (de foutcode wordt in de class Taal vertaald naar NL of EN).
// Project           : Hotel Aurora Gouda (Testen 10 - Verbetervoorstellen)
//---------------------------------------------------------------------------------------------------//

class Reservering
{
    public const ONTBIJT_PRIJS = 15.00;   // per persoon per nacht
    public const MAX_NACHTEN   = 30;

    private ?int   $id             = null;
    private int    $gastId         = 0;
    private string $gastNaam       = "";   // alleen om te tonen
    private string $gastEmail      = "";   // alleen om te tonen
    private string $aankomstdatum  = "";
    private string $vertrekdatum   = "";
    private int    $volwassenen    = 1;
    private int    $kinderen       = 0;
    private int    $huisdieren     = 0;
    private bool   $ontbijtGewenst = false;
    private int    $kamertypeId    = 0;
    private string $kamertypeNaam  = "";
    private int    $aantalKamers   = 1;
    private float  $prijsPerNacht  = 0.0;
    private string $kamernummers   = "";   // bijv. "202, 203"
    private ?float $betaaldBedrag  = null;
    private string $betaalmethode  = "";

    //---------------------------------- id en gast ----------------------------------//
    public function getId(): ?int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }

    public function getGastId(): int { return $this->gastId; }
    public function setGastId(int $id): void { $this->gastId = $id; }

    public function getGastNaam(): string { return $this->gastNaam; }
    public function setGastNaam(string $naam): void { $this->gastNaam = $naam; }

    public function getGastEmail(): string { return $this->gastEmail; }
    public function setGastEmail(string $email): void { $this->gastEmail = $email; }

    //---------------------------------- datums ----------------------------------//
    public function getAankomstdatum(): string { return $this->aankomstdatum; }
    public function getVertrekdatum(): string { return $this->vertrekdatum; }

    // Controleert de datums. Bij $nieuw = true mag de aankomst niet in het verleden liggen.
    public function setDatums(string $aankomst, string $vertrek, bool $nieuw = true): string
    {
        $a = DateTime::createFromFormat("!Y-m-d", $aankomst);
        $v = DateTime::createFromFormat("!Y-m-d", $vertrek);
        if ($a === false || $v === false || $a->format("Y-m-d") !== $aankomst
            || $v->format("Y-m-d") !== $vertrek) {
            return "fout_datum";
        }
        if ($nieuw && $a < new DateTime("today")) {
            return "fout_datum_verleden";
        }
        if ($v <= $a) {
            return "fout_datum_volgorde";
        }
        if ($a->diff($v)->days > self::MAX_NACHTEN) {
            return "fout_te_lang";
        }
        $this->aankomstdatum = $aankomst;
        $this->vertrekdatum  = $vertrek;
        return "";
    }

    public function getAantalNachten(): int
    {
        if ($this->aankomstdatum === "" || $this->vertrekdatum === "") {
            return 0;
        }
        return (new DateTime($this->aankomstdatum))->diff(new DateTime($this->vertrekdatum))->days;
    }

    //---------------------------------- personen ----------------------------------//
    public function getVolwassenen(): int { return $this->volwassenen; }
    public function getKinderen(): int { return $this->kinderen; }
    public function getHuisdieren(): int { return $this->huisdieren; }

    public function getAantalPersonen(): int
    {
        return $this->volwassenen + $this->kinderen;
    }

    // Minimaal 1 volwassene, maximaal 8 volwassenen, 6 kinderen en 2 huisdieren
    public function setPersonen(int $volwassenen, int $kinderen, int $huisdieren): string
    {
        if ($volwassenen < 1 || $volwassenen > 8 || $kinderen < 0 || $kinderen > 6
            || $huisdieren < 0 || $huisdieren > 2) {
            return "fout_personen";
        }
        $this->volwassenen = $volwassenen;
        $this->kinderen    = $kinderen;
        $this->huisdieren  = $huisdieren;
        return "";
    }

    //---------------------------------- ontbijt ----------------------------------//
    public function isOntbijtGewenst(): bool { return $this->ontbijtGewenst; }
    public function setOntbijtGewenst(bool $ja): void { $this->ontbijtGewenst = $ja; }

    //---------------------------------- kamers ----------------------------------//
    public function getKamertypeId(): int { return $this->kamertypeId; }
    public function getKamertypeNaam(): string { return $this->kamertypeNaam; }
    public function getAantalKamers(): int { return $this->aantalKamers; }
    public function getPrijsPerNacht(): float { return $this->prijsPerNacht; }

    // Neemt het type, de naam en de prijs over van het gekozen kamertype
    public function setKamertype(Kamertype $type, string $taal = "nl"): void
    {
        $this->kamertypeId   = (int)$type->getId();
        $this->kamertypeNaam = $type->getNaam($taal);
        $this->prijsPerNacht = $type->getPrijsPerNacht();
    }

    public function setKamertypeGegevens(int $id, string $naam, float $prijs): void
    {
        $this->kamertypeId   = $id;
        $this->kamertypeNaam = $naam;
        $this->prijsPerNacht = $prijs;
    }

    // Past het aantal personen in het aantal kamers?
    public function setAantalKamers(int $aantal, int $maxPersonenPerKamer): string
    {
        if ($aantal < 1 || $aantal > 10) {
            return "fout_aantal_kamers";
        }
        if ($this->getAantalPersonen() > $aantal * $maxPersonenPerKamer) {
            return "fout_capaciteit";
        }
        $this->aantalKamers = $aantal;
        return "";
    }

    public function setAantalKamersZonderControle(int $aantal): void { $this->aantalKamers = $aantal; }

    public function getKamernummers(): string { return $this->kamernummers; }
    public function setKamernummers(string $nummers): void { $this->kamernummers = $nummers; }

    //---------------------------------- betaling ----------------------------------//
    public function getBetaaldBedrag(): ?float { return $this->betaaldBedrag; }
    public function getBetaalmethode(): string { return $this->betaalmethode; }

    public function setBetaling(?float $bedrag, string $methode): void
    {
        $this->betaaldBedrag = $bedrag;
        $this->betaalmethode = $methode;
    }

    //---------------------------------- prijzen ----------------------------------//
    public function berekenKamerprijs(): float
    {
        return $this->getAantalNachten() * $this->prijsPerNacht * $this->aantalKamers;
    }

    public function berekenOntbijtprijs(): float
    {
        if (!$this->ontbijtGewenst) {
            return 0.0;
        }
        return self::ONTBIJT_PRIJS * $this->getAantalPersonen() * $this->getAantalNachten();
    }

    // Totaalprijs = nachten x prijs per nacht x aantal kamers (+ ontbijt)
    public function berekenTotaalprijs(): float
    {
        return round($this->berekenKamerprijs() + $this->berekenOntbijtprijs(), 2);
    }

    //---------------------------------- opslaan in de sessie ----------------------------------//
    // Een nieuwe reservering wordt pas echt opgeslagen na het betalen.
    // Tot die tijd staat hij in de sessie als array.
    public function naarArray(): array
    {
        return [
            "aankomst" => $this->aankomstdatum, "vertrek" => $this->vertrekdatum,
            "volwassenen" => $this->volwassenen, "kinderen" => $this->kinderen,
            "huisdieren" => $this->huisdieren, "ontbijt" => $this->ontbijtGewenst,
            "typeId" => $this->kamertypeId, "typeNaam" => $this->kamertypeNaam,
            "prijs" => $this->prijsPerNacht, "aantalKamers" => $this->aantalKamers,
        ];
    }

    public static function vanArray(array $data): Reservering
    {
        $r = new Reservering();
        $r->aankomstdatum  = (string)$data["aankomst"];
        $r->vertrekdatum   = (string)$data["vertrek"];
        $r->volwassenen    = (int)$data["volwassenen"];
        $r->kinderen       = (int)$data["kinderen"];
        $r->huisdieren     = (int)$data["huisdieren"];
        $r->ontbijtGewenst = (bool)$data["ontbijt"];
        $r->kamertypeId    = (int)$data["typeId"];
        $r->kamertypeNaam  = (string)$data["typeNaam"];
        $r->prijsPerNacht  = (float)$data["prijs"];
        $r->aantalKamers   = (int)$data["aantalKamers"];
        return $r;
    }

    // Voor het vullen vanuit de database (zonder controles)
    public function vulVanuitDatabase(array $rij): void
    {
        $this->id             = (int)$rij["reservering_id"];
        $this->gastId         = (int)$rij["gast_id"];
        $this->aankomstdatum  = $rij["aankomstdatum"];
        $this->vertrekdatum   = $rij["vertrekdatum"];
        $this->volwassenen    = (int)$rij["volwassenen"];
        $this->kinderen       = (int)$rij["kinderen"];
        $this->huisdieren     = (int)$rij["huisdieren"];
        $this->ontbijtGewenst = (bool)$rij["ontbijt_gewenst"];
    }
}
