<?php
// Pagina: Betalen (user story 2: online vooraf betalen)
// LET OP: dit is een TEST-betaling. Er wordt geen echt geld afgeschreven.
// Pas na het betalen wordt de reservering opgeslagen (geen reservering zonder betaling).

if (empty($_SESSION["concept_reservering"])) {
    Pagina::naar("reserveren");
}
$r    = Reservering::vanArray($_SESSION["concept_reservering"]);
$fout = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $betaling = new Betaling();
    $betaling->setBedrag($r->berekenTotaalprijs());
    if (!$betaling->setBetaalmethode($_POST["betaalmethode"] ?? "")) {
        $fout = $taal->t("fout_betaalmethode");
    } else {
        $id = $reserveringen->reserveringOpslaan($r, (int)$gebruiker->getId(), $betaling);
        if ($id === 0) {
            unset($_SESSION["concept_reservering"]);
            Pagina::melding($taal->t("fout_vergeven"), "fout");
            Pagina::naar("reserveren");
        }
        unset($_SESSION["concept_reservering"]);
        $mailer->stuurBevestiging($gebruiker, $r, $taal);   // bevestigingsmail (user story 7)
        Pagina::naar("bevestiging", "id=" . $id);
    }
}

Pagina::kop($taal->t("betalen_titel"), $gebruiker, $taal);
?>
<div class="smal">
    <h1><?= $taal->t("betalen_titel") ?></h1>
    <?php Pagina::fout($fout); ?>
    <div class="paneel">
        <h3><?= $taal->t("overzicht") ?></h3>
        <table class="tabel">
            <tr><td><?= $taal->t("gekozen_kamer") ?></td><td><?= $r->getAantalKamers() ?> x <?= Pagina::e($r->getKamertypeNaam()) ?></td></tr>
            <tr><td><?= $taal->t("checkin") ?> – <?= $taal->t("checkout") ?></td>
                <td><?= $taal->datum($r->getAankomstdatum()) ?> – <?= $taal->datum($r->getVertrekdatum()) ?>
                    (<?= $r->getAantalNachten() ?> <?= $taal->t("nachten") ?>)</td></tr>
            <tr><td><?= $taal->t("gasten") ?></td><td><?= $r->getVolwassenen() ?> <?= $taal->t("volwassenen") ?>,
                    <?= $r->getKinderen() ?> <?= $taal->t("kinderen") ?>, <?= $r->getHuisdieren() ?> <?= $taal->t("huisdieren") ?></td></tr>
            <tr><td><?= $taal->t("kamerprijs") ?></td>
                <td><?= $r->getAantalNachten() ?> x € <?= $taal->geld($r->getPrijsPerNacht()) ?> x <?= $r->getAantalKamers() ?>
                    = € <?= $taal->geld($r->berekenKamerprijs()) ?></td></tr>
            <tr><td><?= $taal->t("ontbijt") ?></td>
                <td><?= $r->isOntbijtGewenst() ? "€ " . $taal->geld($r->berekenOntbijtprijs()) : $taal->t("nee") ?></td></tr>
            <tr class="vet"><td><?= $taal->t("totaal") ?></td><td>€ <?= $taal->geld($r->berekenTotaalprijs()) ?></td></tr>
        </table>

        <form method="post" action="?p=betalen">
            <?= Pagina::csrfVeld() ?>
            <label><?= $taal->t("betaalmethode") ?>
                <select name="betaalmethode" required>
                    <option value="">–</option>
                    <?php foreach (Betaling::METHODES as $methode): ?>
                        <option><?= $methode ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <p class="melding melding-info"><?= $taal->t("test_betaling") ?></p>
            <button class="knop knop-zwart breed"><?= $taal->t("betaal_knop", $taal->geld($r->berekenTotaalprijs())) ?></button>
        </form>
        <p class="klein midden"><?= $taal->t("let_op") ?></p>
    </div>
</div>
<?php Pagina::voet($taal);
