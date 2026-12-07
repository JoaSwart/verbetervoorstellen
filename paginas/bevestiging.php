<?php
// Pagina: Bevestiging na het betalen
$r = $reserveringen->vind((int)($_GET["id"] ?? 0));
if ($r === null || $r->getGastId() !== $gebruiker->getId()) {   // alleen je eigen reservering
    Pagina::naar("mijn-reserveringen");
}
Pagina::kop($taal->t("bevestiging_titel"), $gebruiker, $taal);
?>
<div class="smal">
    <div class="paneel midden">
        <div class="icoon groot">✓</div>
        <h1><?= $taal->t("bevestiging_titel") ?></h1>
        <p><?= $taal->t("bevestiging_tekst", Pagina::e($gebruiker->getEmail())) ?></p>
        <table class="tabel">
            <tr><td><?= $taal->t("reserveringsnummer") ?></td><td><b>#<?= $r->getId() ?></b></td></tr>
            <tr><td><?= $taal->t("gekozen_kamer") ?></td><td><?= $r->getAantalKamers() ?> x <?= Pagina::e($r->getKamertypeNaam()) ?></td></tr>
            <tr><td><?= $taal->t("kamernummers") ?></td><td><?= Pagina::e($r->getKamernummers()) ?></td></tr>
            <tr><td><?= $taal->t("checkin") ?></td><td><?= $taal->datum($r->getAankomstdatum()) ?></td></tr>
            <tr><td><?= $taal->t("checkout") ?></td><td><?= $taal->datum($r->getVertrekdatum()) ?></td></tr>
            <tr><td><?= $taal->t("ontbijt") ?></td><td><?= $r->isOntbijtGewenst() ? $taal->t("ja") : $taal->t("nee") ?></td></tr>
            <tr><td><?= $taal->t("betaald") ?></td><td>€ <?= $taal->geld((float)$r->getBetaaldBedrag()) ?> (<?= Pagina::e($r->getBetaalmethode()) ?>)</td></tr>
        </table>
        <p class="klein"><?= $taal->t("let_op") ?></p>
        <a class="knop knop-rand" href="?p=mijn-reserveringen"><?= $taal->t("mijn_reserveringen") ?></a>
    </div>
</div>
<?php Pagina::voet($taal);
