<?php
// Onderdeel (geen eigen pagina): tabel met reserveringen. Gebruikt door receptie en eigenaar.
// Verwacht: $lijst (array met Reservering-objecten) en $metActies (true = knoppen tonen)
?>
<table class="tabel lijst">
    <tr><th>#</th><th>Gast</th><th>Kamer(s)</th><th>Aankomst</th><th>Vertrek</th><th>Nachten</th>
        <th>Personen</th><th>Huisdieren</th><th>Ontbijt</th><th>Betaald</th><?php if ($metActies): ?><th></th><?php endif; ?></tr>
    <?php foreach ($lijst as $r): ?>
        <tr>
            <td><?= $r->getId() ?></td>
            <td><?= Pagina::e($r->getGastNaam()) ?><br><span class="klein"><?= Pagina::e($r->getGastEmail()) ?></span></td>
            <td><?= $r->getAantalKamers() ?> x <?= Pagina::e($r->getKamertypeNaam()) ?><br><span class="klein"><?= Pagina::e($r->getKamernummers()) ?></span></td>
            <td><?= date("d-m-Y", strtotime($r->getAankomstdatum())) ?></td>
            <td><?= date("d-m-Y", strtotime($r->getVertrekdatum())) ?></td>
            <td><?= $r->getAantalNachten() ?></td>
            <td><?= $r->getVolwassenen() ?> + <?= $r->getKinderen() ?></td>
            <td><?= $r->getHuisdieren() ?></td>
            <td><?= $r->isOntbijtGewenst() ? "Ja" : "Nee" ?></td>
            <td>€ <?= number_format((float)$r->getBetaaldBedrag(), 2, ",", ".") ?><br><span class="klein"><?= Pagina::e($r->getBetaalmethode()) ?></span></td>
            <?php if ($metActies): ?>
                <td class="acties">
                    <a class="knop knop-rand klein" href="?p=receptie&wijzig=<?= $r->getId() ?>">Wijzigen</a>
                    <form method="post" action="?p=receptie" onsubmit="return confirm('Reservering #<?= $r->getId() ?> annuleren?')">
                        <?= Pagina::csrfVeld() ?>
                        <input type="hidden" name="actie" value="annuleren">
                        <input type="hidden" name="id" value="<?= $r->getId() ?>">
                        <button class="knop knop-rood klein">Annuleren</button>
                    </form>
                </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
    <?php if (count($lijst) === 0): ?>
        <tr><td colspan="11">Geen reserveringen gevonden.</td></tr>
    <?php endif; ?>
</table>
