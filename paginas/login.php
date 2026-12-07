<?php
// Pagina: Inloggen / Registreren (user story 6). Gasten en medewerkers loggen hier in.
$tab  = ($_GET["tab"] ?? "") === "registreren" ? "registreren" : "inloggen";
$fout = "";
$w = ["email" => "", "voornaam" => "", "achternaam" => "", "telefoon" => ""];

// Na het inloggen: terug naar de pagina waar je heen wilde, of naar je startpagina
function naInloggen(Gebruiker $g): void
{
    session_regenerate_id(true);
    $_SESSION["login"] = ["type" => $g instanceof Medewerker ? "medewerker" : "gast", "id" => $g->getId()];
    $terug = $_SESSION["na_login"] ?? "";
    unset($_SESSION["na_login"]);
    parse_str($terug, $vars);
    if ($terug !== "" && $g->magPagina((string)($vars["p"] ?? ""))) {
        header("Location: ?" . $terug);
        exit;
    }
    Pagina::naar($g->getStartpagina());   // polymorphism: elke rol heeft zijn eigen startpagina
}

if ($gebruiker !== null) {
    Pagina::naar($gebruiker->getStartpagina());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $actie = $_POST["actie"] ?? "";
    $w["email"] = trim((string)($_POST["email"] ?? ""));

    if ($actie === "inloggen") {
        $ingelogd = $gebruikers->inloggen($w["email"], (string)($_POST["wachtwoord"] ?? ""));
        if ($ingelogd === null) {
            $fout = $taal->t("fout_login");
        } else {
            if ($ingelogd instanceof Gast) {
                $taal->kiesTaal($ingelogd->getTaalvoorkeur());
            }
            naInloggen($ingelogd);
        }

    } elseif ($actie === "registreren") {
        $tab = "registreren";
        $w["voornaam"]   = (string)($_POST["voornaam"] ?? "");
        $w["achternaam"] = (string)($_POST["achternaam"] ?? "");
        $w["telefoon"]   = (string)($_POST["telefoon"] ?? "");
        $wachtwoord      = (string)($_POST["wachtwoord"] ?? "");

        $gast = new Gast();
        if (!$gast->setVoornaam($w["voornaam"])) {
            $fout = $taal->t("fout_voornaam");
        } elseif (!$gast->setAchternaam($w["achternaam"])) {
            $fout = $taal->t("fout_achternaam");
        } elseif (!$gast->setEmail($w["email"])) {
            $fout = $taal->t("fout_email");
        } elseif (!$gast->setTelefoonnummer($w["telefoon"])) {
            $fout = $taal->t("fout_telefoon");
        } elseif (!$gast->setWachtwoord($wachtwoord)) {
            $fout = $taal->t("fout_wachtwoord", Gebruiker::MIN_WACHTWOORD);
        } elseif ($wachtwoord !== ($_POST["wachtwoord2"] ?? "")) {
            $fout = $taal->t("fout_wachtwoord_herhaal");
        } elseif ($gebruikers->emailBestaat($gast->getEmail())) {
            $fout = $taal->t("fout_email_bestaat");
        } else {
            $gast->setTaalvoorkeur($taal->getCode());
            $gebruikers->registreren($gast);
            Pagina::melding($taal->t("account_aangemaakt"));
            naInloggen($gast);
        }
    }
}

Pagina::kop($taal->t($tab), $gebruiker, $taal);
?>
<div class="smal smalst">
    <div class="logo groot midden">Aurora<span>HOTEL GOUDA</span></div>
    <?php Pagina::fout($fout); ?>
    <div class="paneel">
        <div class="tabs">
            <a class="<?= $tab === "inloggen" ? "actief" : "" ?>" href="?p=login"><?= $taal->t("inloggen") ?></a>
            <a class="<?= $tab === "registreren" ? "actief" : "" ?>" href="?p=login&tab=registreren"><?= $taal->t("registreren") ?></a>
        </div>

        <?php if ($tab === "inloggen"): ?>
            <form method="post" action="?p=login">
                <?= Pagina::csrfVeld() ?>
                <input type="hidden" name="actie" value="inloggen">
                <label class="hoofd"><?= $taal->t("email") ?><input type="email" name="email" placeholder="uw@emailadres.nl" value="<?= Pagina::e($w["email"]) ?>" required></label>
                <label class="hoofd"><?= $taal->t("wachtwoord") ?><input type="password" name="wachtwoord" required></label>
                <p class="rechts klein"><a href="?p=contact"><?= $taal->t("wachtwoord_vergeten") ?></a></p>
                <button class="knop knop-zwart breed"><?= $taal->t("inloggen") ?></button>
            </form>
        <?php else: ?>
            <form method="post" action="?p=login&tab=registreren">
                <?= Pagina::csrfVeld() ?>
                <input type="hidden" name="actie" value="registreren">
                <div class="rij">
                    <label><?= $taal->t("voornaam") ?> *<input name="voornaam" value="<?= Pagina::e($w["voornaam"]) ?>" maxlength="30" required></label>
                    <label><?= $taal->t("achternaam") ?> *<input name="achternaam" value="<?= Pagina::e($w["achternaam"]) ?>" maxlength="30" required></label>
                </div>
                <label><?= $taal->t("email") ?> *<input type="email" name="email" value="<?= Pagina::e($w["email"]) ?>" required></label>
                <label><?= $taal->t("telefoon") ?> *<input name="telefoon" value="<?= Pagina::e($w["telefoon"]) ?>" required></label>
                <label><?= $taal->t("wachtwoord") ?> * <span class="klein">(<?= $taal->t("wachtwoord_regel", Gebruiker::MIN_WACHTWOORD) ?>)</span>
                    <input type="password" name="wachtwoord" required></label>
                <label><?= $taal->t("wachtwoord_herhalen") ?> *<input type="password" name="wachtwoord2" required></label>
                <button class="knop knop-zwart breed"><?= $taal->t("registreren") ?></button>
            </form>
        <?php endif; ?>
    </div>
    <?php if ($tab === "inloggen"): ?>
        <p class="midden klein"><?= $taal->t("geen_account") ?> <a href="?p=login&tab=registreren"><?= $taal->t("registreer_gratis") ?></a></p>
    <?php endif; ?>
</div>
<?php Pagina::voet($taal);
