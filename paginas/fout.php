<?php
// Pagina: Geen toegang (403) of Niet gevonden (404)
Pagina::kop($foutTitel, $gebruiker, $taal);
?>
<div class="smal midden">
    <h1><?= Pagina::e($foutTitel) ?></h1>
    <?php if (http_response_code() === 403): ?><p><?= $taal->t("geen_toegang_tekst") ?></p><?php endif; ?>
    <a class="knop knop-rand" href="?p=home"><?= $taal->t("nav_home") ?></a>
</div>
<?php Pagina::voet($taal);
