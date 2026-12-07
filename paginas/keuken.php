<?php
// Pagina: Keukenmedewerker (user story 13) - dag invoeren en ontbijtgasten tellen
// Ontbijt is de ochtend na elke nacht: van de dag na aankomst t/m de vertrekdag.
$datum = $_GET["datum"] ?? date("Y-m-d");
if (DateTime::createFromFormat("!Y-m-d", $datum) === false) {
    $datum = date("Y-m-d");
}
$lijst   = $reserveringen->ontbijtOverzicht($datum);
$totaal  = 0;
foreach ($lijst as $r) {
    $totaal += $r->getAantalPersonen();
}
Pagina::kop("Keuken", $gebruiker, $taal);
?>
<div class="smal">
    <h1>Ontbijtoverzicht</h1>
    <form class="zoekbalk" method="get">
        <input type="hidden" name="p" value="keuken">
        <label>Datum<input type="date" name="datum" value="<?= Pagina::e($datum) ?>"></label>
        <button class="knop knop-zwart">Toon</button>
    </form>
    <div class="paneel midden">
        <div class="klein hoofd">Ontbijt op <?= date("d-m-Y", strtotime($datum)) ?></div>
        <div class="groot-getal"><?= $totaal ?></div>
        <div>personen</div>
    </div>
    <table class="tabel lijst">
        <tr><th>Gast</th><th>Kamer(s)</th><th>Volwassenen</th><th>Kinderen</th></tr>
        <?php foreach ($lijst as $r): ?>
            <tr><td><?= Pagina::e($r->getGastNaam()) ?></td><td><?= Pagina::e($r->getKamernummers()) ?></td>
                <td><?= $r->getVolwassenen() ?></td><td><?= $r->getKinderen() ?></td></tr>
        <?php endforeach; ?>
        <?php if (count($lijst) === 0): ?><tr><td colspan="4">Geen ontbijtgasten op deze dag.</td></tr><?php endif; ?>
    </table>
</div>
<?php Pagina::voet($taal);
