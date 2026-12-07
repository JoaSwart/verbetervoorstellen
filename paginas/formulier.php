<?php
// Pagina: Reserveringsformulier (alleen voor ingelogde gasten)
// (user stories 3 en 5: kamer reserveren, kiezen of je ontbijt wilt)
// De reservering wordt hier nog NIET opgeslagen: dat gebeurt pas na het betalen.

$type = $kamers->vindKamertype((int)($_REQUEST["type"] ?? 0));
if ($type === null) {
    Pagina::melding($taal->t("fout_kamertype"), "fout");
    Pagina::naar("reserveren");
}

$gasten  = max(1, (int)($_GET["gasten"] ?? 1));
$waarden = [   // standaardwaarden voor het formulier
    "aankomst"    => $_POST["aankomst"] ?? ($_GET["aankomst"] ?? ""),
    "vertrek"     => $_POST["vertrek"] ?? ($_GET["vertrek"] ?? ""),
    "volwassenen" => (int)($_POST["volwassenen"] ?? min(8, $gasten)),
    "kinderen"    => (int)($_POST["kinderen"] ?? 0),
    "huisdieren"  => (int)($_POST["huisdieren"] ?? 0),
    "ontbijt"     => isset($_POST["ontbijt"]),
    "kamers"      => (int)($_POST["aantal_kamers"] ?? ($_GET["kamers"] ?? 1)),
];
$fout = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $r = new Reservering();
    $r->setKamertype($type, $taal->getCode());
    $r->setOntbijtGewenst($waarden["ontbijt"]);

    // De controles zitten in de class Reservering. Elke controle geeft "" of een foutcode.
    $code = $r->setDatums($waarden["aankomst"], $waarden["vertrek"]);
    if ($code === "") {
        $code = $r->setPersonen($waarden["volwassenen"], $waarden["kinderen"], $waarden["huisdieren"]);
    }
    if ($code === "") {
        $code = $r->setAantalKamers($waarden["kamers"], $type->getMaxPersonen());
    }
    if ($code === "" && count($kamers->beschikbareKamers((int)$type->getId(), $r->getAankomstdatum(),
            $r->getVertrekdatum())) < $r->getAantalKamers()) {
        $code = "fout_niet_genoeg";
    }

    if ($code !== "") {
        $fout = $taal->t($code);
    } else {
        $_SESSION["concept_reservering"] = $r->naarArray();   // bewaren tot na het betalen
        Pagina::naar("betalen");
    }
}

Pagina::kop($taal->t("formulier_titel"), $gebruiker, $taal);
?>
<div class="smal">
    <h1><?= $taal->t("formulier_titel") ?></h1>
    <?php Pagina::fout($fout); ?>
    <form class="paneel" method="post" action="?p=formulier">
        <?= Pagina::csrfVeld() ?>
        <input type="hidden" name="type" value="<?= $type->getId() ?>">
        <div class="rij">
            <label><?= $taal->t("voornaam") ?> *<input value="<?= Pagina::e($gebruiker->getVoornaam()) ?>" readonly></label>
            <label><?= $taal->t("achternaam") ?> *<input value="<?= Pagina::e($gebruiker->getAchternaam()) ?>" readonly></label>
        </div>
        <label><?= $taal->t("email") ?> *<input value="<?= Pagina::e($gebruiker->getEmail()) ?>" readonly></label>
        <div class="rij">
            <label><?= $taal->t("telefoon") ?> *<input value="<?= Pagina::e($gebruiker->getTelefoonnummer()) ?>" readonly></label>
            <label><?= $taal->t("volwassenen") ?>
                <select name="volwassenen"><?php for ($i = 1; $i <= 8; $i++): ?>
                    <option <?= $i === $waarden["volwassenen"] ? "selected" : "" ?>><?= $i ?></option><?php endfor; ?></select>
            </label>
            <label><?= $taal->t("kinderen") ?>
                <select name="kinderen"><?php for ($i = 0; $i <= 6; $i++): ?>
                    <option <?= $i === $waarden["kinderen"] ? "selected" : "" ?>><?= $i ?></option><?php endfor; ?></select>
            </label>
        </div>
        <p class="klein"><?= $taal->t("gegevens_account") ?></p>
        <div class="rij">
            <label><?= $taal->t("huisdieren") ?>
                <select name="huisdieren"><?php for ($i = 0; $i <= 2; $i++): ?>
                    <option <?= $i === $waarden["huisdieren"] ? "selected" : "" ?>><?= $i ?></option><?php endfor; ?></select>
            </label>
            <label class="vinkje"><input type="checkbox" name="ontbijt" <?= $waarden["ontbijt"] ? "checked" : "" ?>>
                <?= $taal->t("ontbijt_uitleg", $taal->geld(Reservering::ONTBIJT_PRIJS)) ?></label>
        </div>
        <div class="rij">
            <label><?= $taal->t("gekozen_kamer") ?> *<input value="<?= Pagina::e($type->getNaam($taal->getCode())) ?>" readonly></label>
            <label><?= $taal->t("aantal_kamers") ?> *<input type="number" name="aantal_kamers" min="1" max="10" value="<?= $waarden["kamers"] ?>" required></label>
        </div>
        <div class="rij">
            <label><?= $taal->t("checkin") ?> *<input type="date" name="aankomst" value="<?= Pagina::e($waarden["aankomst"]) ?>" required></label>
            <label><?= $taal->t("checkout") ?> *<input type="date" name="vertrek" value="<?= Pagina::e($waarden["vertrek"]) ?>" required></label>
        </div>
        <button class="knop knop-zwart breed"><?= $taal->t("verder_betalen") ?></button>
        <p class="klein midden"><?= $taal->t("let_op") ?></p>
    </form>
</div>
<?php Pagina::voet($taal);
