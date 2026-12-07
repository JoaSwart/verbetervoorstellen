<?php
// Pagina: Onderhoudsmedewerker (user story 12) - ziet ALLEEN de kamers die onderhoud nodig hebben
// (uit het interview: hij hoeft niet te zien hoeveel kamers beschikbaar zijn)
$lijst = $kamers->alleKamers("onderhoud");
Pagina::kop("Onderhoud", $gebruiker, $taal);
?>
<div class="smal">
    <h1>Kamers die onderhoud nodig hebben</h1>
    <p class="klein">De manager bepaalt welke kamers onderhoud nodig hebben. Is een kamer klaar? Geef het door aan de manager.</p>
    <table class="tabel lijst">
        <tr><th>Kamer</th><th>Type</th></tr>
        <?php foreach ($lijst as $kamer): ?>
            <tr><td><?= Pagina::e($kamer->getKamernummer()) ?></td><td><?= Pagina::e($kamer->getKamertypeNaam()) ?></td></tr>
        <?php endforeach; ?>
        <?php if (count($lijst) === 0): ?><tr><td colspan="2">Er zijn geen kamers in onderhoud.</td></tr><?php endif; ?>
    </table>
</div>
<?php Pagina::voet($taal);
