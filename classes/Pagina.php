<?php
//---------------------------------------------------------------------------------------------------//
// Naam script       : Pagina.php
// Omschrijving      : Class Pagina - hulpfuncties voor elke pagina: kop (menu) en voet,
//                     meldingen, doorsturen, veilig tonen van tekst (XSS) en CSRF-beveiliging
// Project           : Hotel Aurora Gouda (Testen 10 - Verbetervoorstellen)
//---------------------------------------------------------------------------------------------------//

class Pagina
{
    // Tekst veilig op het scherm zetten (tegen XSS)
    public static function e($tekst): string
    {
        return htmlspecialchars((string)$tekst, ENT_QUOTES, "UTF-8");
    }

    public static function naar(string $pagina, string $extra = ""): void
    {
        header("Location: ?p=" . $pagina . ($extra !== "" ? "&" . $extra : ""));
        exit;
    }

    //---------------------------------- meldingen ----------------------------------//
    // Een melding wordt bewaard in de sessie en op de volgende pagina getoond
    public static function melding(string $tekst, string $soort = "ok"): void
    {
        $_SESSION["melding"] = ["tekst" => $tekst, "soort" => $soort];
    }

    private static function toonMelding(): void
    {
        if (!empty($_SESSION["melding"])) {
            $m = $_SESSION["melding"];
            unset($_SESSION["melding"]);
            echo "<div class='melding melding-" . self::e($m["soort"]) . "'>" . self::e($m["tekst"]) . "</div>";
        }
    }

    public static function fout(string $tekst): void
    {
        if ($tekst !== "") {
            echo "<div class='melding melding-fout'>" . self::e($tekst) . "</div>";
        }
    }

    //---------------------------------- CSRF-beveiliging ----------------------------------//
    // Elk formulier krijgt een geheime code mee, zodat een andere website geen formulier
    // namens jou kan versturen.
    public static function csrfVeld(): string
    {
        if (empty($_SESSION["csrf"])) {
            $_SESSION["csrf"] = bin2hex(random_bytes(16));
        }
        return "<input type='hidden' name='csrf' value='" . $_SESSION["csrf"] . "'>";
    }

    public static function csrfKlopt(): bool
    {
        return !empty($_SESSION["csrf"]) && hash_equals($_SESSION["csrf"], (string)($_POST["csrf"] ?? ""));
    }

    //---------------------------------- kop en voet ----------------------------------//
    public static function kop(string $titel, ?Gebruiker $gebruiker, Taal $taal): void
    {
        $p = self::e($_GET["p"] ?? "home");
        ?>
<!doctype html>
<html lang="<?= $taal->getCode() ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= self::e($titel) ?> | Hotel Aurora Gouda</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="menu">
    <a class="logo" href="?p=home">Aurora<span>HOTEL GOUDA</span></a>
    <nav>
        <a href="?p=reserveren"><?= $taal->t("nav_reserveren") ?></a>
        <a href="?p=home"><?= $taal->t("nav_home") ?></a>
        <a href="?p=contact"><?= $taal->t("nav_contact") ?></a>
        <span class="streep"></span>
        <a class="taal<?= $taal->getCode() === "nl" ? " actief" : "" ?>" href="?p=taal&code=nl&terug=<?= $p ?>">NL</a>
        <a class="taal<?= $taal->getCode() === "en" ? " actief" : "" ?>" href="?p=taal&code=en&terug=<?= $p ?>">EN</a>
        <span class="streep"></span>
        <?php if ($gebruiker === null): ?>
            <a href="?p=login"><?= $taal->t("nav_login") ?></a>
        <?php else: ?>
            <?php if ($gebruiker instanceof Gast): ?>
                <a href="?p=mijn-reserveringen"><?= $taal->t("nav_mijn") ?></a>
            <?php else: ?>
                <a href="?p=<?= $gebruiker->getStartpagina() ?>"><?= $taal->t("nav_dashboard") ?></a>
            <?php endif; ?>
            <span class="wie"><?= self::e($gebruiker->getNaam()) ?> (<?= self::e($gebruiker->getRolNaam()) ?>)</span>
            <a href="?p=logout"><?= $taal->t("nav_uitloggen") ?></a>
        <?php endif; ?>
    </nav>
</header>
<main>
<?php self::toonMelding();
    }

    public static function voet(Taal $taal): void
    {
        ?>
</main>
<footer class="voet">
    <div>
        <a class="logo" href="?p=home">Aurora<span>HOTEL GOUDA</span></a>
        <p class="klein"><?= $taal->t("rechten") ?></p>
    </div>
    <nav>
        <a href="?p=home#kamers"><?= $taal->t("kamers") ?></a>
        <a href="?p=home#faciliteiten"><?= $taal->t("faciliteiten") ?></a>
        <a href="?p=home#waarom"><?= $taal->t("over") ?></a>
        <a href="?p=contact"><?= $taal->t("nav_contact") ?></a>
    </nav>
    <div class="klein">
        <?= $taal->t("privacy") ?> | <?= $taal->t("voorwaarden") ?> | <?= $taal->t("cookies") ?>
    </div>
</footer>
</body>
</html>
<?php
    }
}
