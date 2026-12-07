<?php
// Pagina: Eigenaar (user story 4) - overzicht van alle reserveringen (alleen bekijken)
// De administrator mag deze pagina ook zien (reserveringen inzien en controleren, user story 21).
$stats     = $reserveringen->statistieken();
$lijst     = $reserveringen->alle(false);
$metActies = false;
Pagina::kop("Overzicht", $gebruiker, $taal);
?>
<div class="breed-blok">
    <h1>Overzicht reserveringen</h1>
    <div class="vier">
        <div class="paneel midden"><div class="groot-getal"><?= (int)$stats["totaal"] ?></div>reserveringen in totaal</div>
        <div class="paneel midden"><div class="groot-getal"><?= (int)$stats["aankomend"] ?></div>aankomend / nu in het hotel</div>
        <div class="paneel midden"><div class="groot-getal"><?= (int)$stats["bezet_vannacht"] ?>/<?= (int)$stats["kamers"] ?></div>kamers bezet vannacht</div>
        <div class="paneel midden"><div class="groot-getal">€ <?= number_format((float)$stats["omzet"], 0, ",", ".") ?></div>betaald in totaal</div>
    </div>
    <?php require __DIR__ . "/_reserveringen-tabel.php"; ?>
</div>
<?php Pagina::voet($taal);
