<?php
// Pagina: Home (volgens de mock-up). De kamers en prijzen komen uit de database.
$types = $kamers->alleKamertypes();
Pagina::kop($taal->t("nav_home"), $gebruiker, $taal);
?>
<section class="hero">
    <div class="hero-tekst">
        <div class="sterren">★★★★★</div>
        <h1><?= $taal->t("home_titel") ?></h1>
        <p><?= $taal->t("home_tekst1") ?></p>
        <p><?= $taal->t("home_tekst2") ?></p>
        <a class="knop knop-goud" href="?p=reserveren"><?= $taal->t("bekijk_kamer") ?> →</a>
    </div>
    <a class="scroll" href="#waarom"><?= $taal->t("scroll") ?><br>⌄</a>
</section>

<section class="blok" id="waarom">
    <h2><?= $taal->t("waarom_titel") ?></h2>
    <p class="sub"><?= $taal->t("waarom_sub") ?></p>
    <div class="drie">
        <div class="kaart"><div class="icoon">☆</div><h3><?= $taal->t("w1_t") ?></h3><p><?= $taal->t("w1_s") ?></p></div>
        <div class="kaart"><div class="icoon">⌂</div><h3><?= $taal->t("w2_t") ?></h3><p><?= $taal->t("w2_s") ?></p></div>
        <div class="kaart"><div class="icoon">♡</div><h3><?= $taal->t("w3_t") ?></h3><p><?= $taal->t("w3_s") ?></p></div>
    </div>
</section>

<section class="blok blok-grijs" id="kamers">
    <h2><?= $taal->t("kamers_titel") ?></h2>
    <p class="sub"><?= $taal->t("kamers_sub") ?></p>
    <div class="twee">
        <?php foreach ($types as $i => $type): ?>
            <div class="kamerkaart">
                <div class="foto foto-<?= $i % 2 ?>"></div>
                <div class="kamerinfo">
                    <h3><?= Pagina::e($type->getNaam($taal->getCode())) ?></h3>
                    <p><?= Pagina::e($type->getOmschrijving($taal->getCode())) ?></p>
                    <div class="klein hoofd"><?= $taal->t("vanaf") ?></div>
                    <div class="prijs">€ <?= $taal->geld($type->getPrijsPerNacht()) ?> <span><?= $taal->t("per_nacht") ?></span></div>
                    <a class="knop knop-rand" href="?p=reserveren"><?= $taal->t("bekijk_kamer") ?> →</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="blok" id="faciliteiten">
    <h2><?= $taal->t("fac_titel") ?></h2>
    <p class="sub"><?= $taal->t("fac_sub") ?></p>
    <div class="drie faciliteiten">
        <div><div class="icoon">☕</div><h3><?= $taal->t("f1_t") ?></h3><p><?= $taal->t("f1_s") ?></p></div>
        <div><div class="icoon">≋</div><h3><?= $taal->t("f2_t") ?></h3><p><?= $taal->t("f2_s") ?></p></div>
        <div><div class="icoon">⌖</div><h3><?= $taal->t("f3_t") ?></h3><p><?= $taal->t("f3_s") ?></p></div>
    </div>
</section>
<?php Pagina::voet($taal);
