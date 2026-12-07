<?php
// Pagina: Schoonmaker (user story 8) - kamers die schoongemaakt moeten worden
// Dat zijn de kamers waar op de gekozen dag gasten uitchecken.
$datum = $_GET["datum"] ?? date("Y-m-d");
if (DateTime::createFromFormat("!Y-m-d", $datum) === false) {
    $datum = date("Y-m-d");
}
$lijst = $kamers->kamersSchoonmaken($datum);
Pagina::kop("Schoonmaak", $gebruiker, $taal);
?>
<div class="smal">
    <h1>Kamers schoonmaken</h1>
    <form class="zoekbalk" method="get">
        <input type="hidden" name="p" value="schoonmaak">
        <label>Datum<input type="date" name="datum" value="<?= Pagina::e($datum) ?>"></label>
        <button class="knop knop-zwart">Toon</button>
    </form>
    <p class="klein">Kamers waar gasten op <?= date("d-m-Y", strtotime($datum)) ?> uitchecken.</p>
    <table class="tabel lijst">
        <tr><th>Kamer</th><th>Type</th><th>Gast checkt uit</th></tr>
        <?php foreach ($lijst as $rij): ?>
            <tr><td><?= Pagina::e($rij["kamernummer"]) ?></td><td><?= Pagina::e($rij["typenaam"]) ?></td><td><?= Pagina::e($rij["gast"]) ?></td></tr>
        <?php endforeach; ?>
        <?php if (count($lijst) === 0): ?><tr><td colspan="3">Geen kamers om schoon te maken op deze dag.</td></tr><?php endif; ?>
    </table>
</div>
<?php Pagina::voet($taal);
