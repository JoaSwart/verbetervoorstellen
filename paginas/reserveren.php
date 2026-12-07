<?php
// Pagina: Reserveren - aankomst, vertrek en aantal gasten kiezen en beschikbare kamers tonen
// (user stories 1 en 16: beschikbare kamers bekijken, aankomst- en vertrekdatum kiezen)

$morgen   = date("Y-m-d", strtotime("+1 day"));
$aankomst = $_GET["aankomst"] ?? "";
$vertrek  = $_GET["vertrek"] ?? "";
$aantal   = max(1, min(20, (int)($_GET["gasten"] ?? 2)));
$fout     = "";
$zoeken   = $aankomst !== "" || $vertrek !== "";
$resultaten = [];

if ($zoeken) {
    $test = new Reservering();
    $code = $test->setDatums($aankomst, $vertrek);
    if ($code !== "") {
        $fout = $taal->t($code);
    } else {
        foreach ($kamers->alleKamertypes() as $type) {
            $vrij   = count($kamers->beschikbareKamers((int)$type->getId(), $aankomst, $vertrek));
            $nodig  = (int)ceil($aantal / $type->getMaxPersonen());   // hoeveel kamers voor deze groep?
            $totaal = $test->getAantalNachten() * $type->getPrijsPerNacht() * $nodig;
            $resultaten[] = ["type" => $type, "vrij" => $vrij, "nodig" => $nodig, "totaal" => $totaal];
        }
    }
}

Pagina::kop($taal->t("nav_reserveren"), $gebruiker, $taal);
?>
<div class="smal">
    <form class="zoekbalk" method="get">
        <input type="hidden" name="p" value="reserveren">
        <label><?= $taal->t("aankomst") ?>
            <input type="date" name="aankomst" min="<?= date("Y-m-d") ?>" value="<?= Pagina::e($aankomst ?: date("Y-m-d")) ?>" required>
        </label>
        <label><?= $taal->t("vertrek") ?>
            <input type="date" name="vertrek" min="<?= $morgen ?>" value="<?= Pagina::e($vertrek ?: $morgen) ?>" required>
        </label>
        <label><?= $taal->t("gasten") ?>
            <input type="number" name="gasten" min="1" max="20" value="<?= $aantal ?>" required>
        </label>
        <button class="knop knop-zwart"><?= $taal->t("zoek_kamer") ?></button>
    </form>

    <?php Pagina::fout($fout); ?>

    <?php if (!$zoeken): ?>
        <p class="sub links"><?= $taal->t("zoek_uitleg") ?></p>
    <?php elseif ($fout === ""): ?>
        <h2 class="links"><?= $taal->t("beschikbare_kamers") ?></h2>
        <p class="sub links"><?= $taal->t("nachten_gasten", $test->getAantalNachten(), $aantal) ?></p>

        <?php foreach ($resultaten as $i => $res):
            $type = $res["type"];
            $genoeg = $res["vrij"] >= $res["nodig"]; ?>
            <div class="kamerkaart breed">
                <div class="foto foto-<?= $i % 2 ?>"></div>
                <div class="kamerinfo">
                    <div class="regel">
                        <h3><?= Pagina::e($type->getNaam($taal->getCode())) ?></h3>
                        <span class="label <?= $genoeg ? "" : "label-uit" ?>">
                            <?= $genoeg ? $taal->t("beschikbaar") : $taal->t("niet_beschikbaar") ?>
                        </span>
                    </div>
                    <p class="klein"><?= $taal->t("geschikt_voor", $type->getMaxPersonen()) ?>
                        · <?= $taal->t("kamers_vrij", $res["vrij"]) ?>
                        <?php if ($res["nodig"] > 1): ?> · <?= $taal->t("kamers_nodig", $res["nodig"], $aantal) ?><?php endif; ?>
                    </p>
                    <p><?= Pagina::e($type->getOmschrijving($taal->getCode())) ?></p>
                    <div class="regel onder">
                        <div><div class="klein hoofd"><?= $taal->t("prijs") ?></div>
                            <span class="prijs">€<?= $taal->geld($type->getPrijsPerNacht()) ?></span> <?= $taal->t("per_nacht") ?></div>
                        <div><div class="klein hoofd"><?= $taal->t("totaal") ?></div>
                            <span class="prijs">€<?= $taal->geld($res["totaal"]) ?></span> <?= $taal->t("in_totaal") ?></div>
                        <?php if ($genoeg): ?>
                            <a class="knop knop-rand" href="?p=formulier&type=<?= $type->getId() ?>&aankomst=<?= Pagina::e($aankomst)
                                ?>&vertrek=<?= Pagina::e($vertrek) ?>&gasten=<?= $aantal ?>&kamers=<?= $res["nodig"] ?>"><?= $taal->t("reserveren") ?></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php Pagina::voet($taal);
