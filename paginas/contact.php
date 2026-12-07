<?php
// Pagina: Contact (volgens de wireframe). Berichten worden opgeslagen; de receptie ziet ze.
$fout = "";
$w = ["naam" => "", "email" => "", "onderwerp" => "", "bericht" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($w as $veld => $leeg) {
        $w[$veld] = trim((string)($_POST[$veld] ?? ""));
    }
    if ($w["naam"] === "" || $w["bericht"] === "" || filter_var($w["email"], FILTER_VALIDATE_EMAIL) === false
        || mb_strlen($w["naam"]) > 60 || mb_strlen($w["onderwerp"]) > 100 || mb_strlen($w["bericht"]) > 2000) {
        $fout = $taal->t("fout_bericht");
    } else {
        $contact->berichtOpslaan($w["naam"], strtolower($w["email"]), $w["onderwerp"], $w["bericht"]);
        Pagina::melding($taal->t("bericht_verzonden"));
        Pagina::naar("contact");
    }
}

Pagina::kop($taal->t("contact_titel"), $gebruiker, $taal);
?>
<div class="smal">
    <h1 class="midden"><?= $taal->t("contact_titel") ?></h1>
    <?php Pagina::fout($fout); ?>
    <div class="paneel contact">
        <div>
            <h3><?= $taal->t("onze_gegevens") ?></h3>
            <p><b><?= $taal->t("adres") ?>:</b><br>Markt 1<br>2801 JK Gouda</p>
            <p><b><?= $taal->t("telefoon") ?>:</b><br>0182 - 123 456</p>
            <p><b><?= $taal->t("email") ?>:</b><br>info@hotelaurora.nl</p>
            <p><b><?= $taal->t("openingstijden") ?>:</b><br>07:00 - 23:00</p>
        </div>
        <form method="post" action="?p=contact">
            <?= Pagina::csrfVeld() ?>
            <div class="rij">
                <label><?= $taal->t("naam") ?> *<input name="naam" value="<?= Pagina::e($w["naam"]) ?>" maxlength="60" required></label>
                <label><?= $taal->t("email") ?> *<input type="email" name="email" value="<?= Pagina::e($w["email"]) ?>" required></label>
            </div>
            <label><?= $taal->t("onderwerp") ?><input name="onderwerp" value="<?= Pagina::e($w["onderwerp"]) ?>" maxlength="100"></label>
            <label><?= $taal->t("bericht") ?> *<textarea name="bericht" rows="6" maxlength="2000" required><?= Pagina::e($w["bericht"]) ?></textarea></label>
            <button class="knop knop-grijs"><?= $taal->t("verstuur") ?></button>
        </form>
    </div>
</div>
<?php Pagina::voet($taal);
