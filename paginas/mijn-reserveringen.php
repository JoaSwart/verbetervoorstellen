<?php
// Pagina: Mijn reserveringen (gast) - alleen bekijken; wijzigen/annuleren gaat via de receptie
$lijst = $reserveringen->vanGast((int)$gebruiker->getId());
Pagina::kop($taal->t("mijn_reserveringen"), $gebruiker, $taal);
?>
<div class="smal">
    <h1><?= $taal->t("mijn_reserveringen") ?></h1>
    <p class="melding melding-info"><?= $taal->t("wijzigen_via_receptie") ?></p>
    <?php if (count($lijst) === 0): ?>
        <p><?= $taal->t("geen_reserveringen") ?> <a href="?p=reserveren"><?= $taal->t("nav_reserveren") ?> →</a></p>
    <?php else: ?>
        <table class="tabel lijst">
            <tr><th>#</th><th><?= $taal->t("gekozen_kamer") ?></th><th><?= $taal->t("kamernummers") ?></th>
                <th><?= $taal->t("checkin") ?></th><th><?= $taal->t("checkout") ?></th><th><?= $taal->t("ontbijt") ?></th>
                <th><?= $taal->t("betaald") ?></th></tr>
            <?php foreach ($lijst as $r): ?>
                <tr><td><?= $r->getId() ?></td><td><?= $r->getAantalKamers() ?> x <?= Pagina::e($r->getKamertypeNaam()) ?></td>
                    <td><?= Pagina::e($r->getKamernummers()) ?></td><td><?= $taal->datum($r->getAankomstdatum()) ?></td>
                    <td><?= $taal->datum($r->getVertrekdatum()) ?></td>
                    <td><?= $r->isOntbijtGewenst() ? $taal->t("ja") : $taal->t("nee") ?></td>
                    <td>€ <?= $taal->geld((float)$r->getBetaaldBedrag()) ?></td></tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>
<?php Pagina::voet($taal);
