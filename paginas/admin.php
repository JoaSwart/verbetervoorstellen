<?php
// Pagina: Administrator (user stories 17 t/m 21)
// Medewerkersaccounts aanmaken/verwijderen, rollen beheren, alle gebruikers bekijken,
// kamers toevoegen/wijzigen/verwijderen. Reserveringen inzien kan via "Overzicht".

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $actie = $_POST["actie"] ?? "";

    if ($actie === "medewerker_toevoegen") {
        $m = Medewerker::maak((string)($_POST["rol"] ?? ""));   // het juiste object bij de rol
        if ($m === null) {
            Pagina::melding("Kies een geldige rol.", "fout");
        } elseif (!$m->setNaam((string)($_POST["naam"] ?? ""))) {
            Pagina::melding("Vul een naam in.", "fout");
        } elseif (!$m->setEmail((string)($_POST["email"] ?? ""))) {
            Pagina::melding("Vul een geldig e-mailadres in.", "fout");
        } elseif (!$m->setWachtwoord((string)($_POST["wachtwoord"] ?? ""))) {
            Pagina::melding("Het wachtwoord moet minimaal " . Gebruiker::MIN_WACHTWOORD . " tekens hebben.", "fout");
        } elseif ($gebruikers->emailBestaat($m->getEmail())) {
            Pagina::melding("Er bestaat al een account met dit e-mailadres.", "fout");
        } else {
            $gebruikers->medewerkerToevoegen($m);
            Pagina::melding("Account voor " . $m->getNaam() . " (" . $m->getRolNaam() . ") is aangemaakt.");
        }

    } elseif ($actie === "medewerker_verwijderen") {
        $id = (int)($_POST["id"] ?? 0);
        if ($id === $gebruiker->getId()) {
            Pagina::melding("Je kunt je eigen account niet verwijderen.", "fout");
        } else {
            $gebruikers->medewerkerVerwijderen($id);
            Pagina::melding("Het account is verwijderd.");
        }

    } elseif ($actie === "rol_wijzigen") {
        $id = (int)($_POST["id"] ?? 0);
        if ($id === $gebruiker->getId()) {
            Pagina::melding("Je kunt je eigen rol niet wijzigen.", "fout");
        } elseif ($gebruikers->rolWijzigen($id, (string)($_POST["rol"] ?? ""))) {
            Pagina::melding("De rol is gewijzigd.");
        } else {
            Pagina::melding("Kies een geldige rol.", "fout");
        }

    } elseif ($actie === "kamer_toevoegen" || $actie === "kamer_wijzigen") {
        $kamer = $actie === "kamer_wijzigen" ? $kamers->vindKamer((int)($_POST["kamer_id"] ?? 0)) : new Kamer();
        $type  = $kamers->vindKamertype((int)($_POST["kamertype_id"] ?? 0));
        if ($kamer === null || $type === null) {
            Pagina::melding("Kamer of kamertype bestaat niet.", "fout");
        } elseif (!$kamer->setKamernummer((string)($_POST["kamernummer"] ?? ""))) {
            Pagina::melding("Een kamernummer bestaat uit cijfers en/of letters (max. 10 tekens).", "fout");
        } elseif ($kamers->kamernummerBestaat($kamer->getKamernummer(), (int)$kamer->getId())) {
            Pagina::melding("Kamernummer " . $kamer->getKamernummer() . " bestaat al.", "fout");
        } else {
            $kamer->setKamertypeId((int)$type->getId());
            if ($actie === "kamer_toevoegen") {
                $kamers->kamerToevoegen($kamer);
                Pagina::melding("Kamer " . $kamer->getKamernummer() . " is toegevoegd.");
            } else {
                $kamers->kamerOpslaan($kamer);
                Pagina::melding("Kamer " . $kamer->getKamernummer() . " is opgeslagen.");
            }
        }

    } elseif ($actie === "kamer_verwijderen") {
        if ($kamers->kamerVerwijderen((int)($_POST["kamer_id"] ?? 0))) {
            Pagina::melding("De kamer is verwijderd.");
        } else {
            Pagina::melding("Deze kamer kan niet verwijderd worden, want hij zit in een reservering.", "fout");
        }
    }
    Pagina::naar("admin");
}

$types = $kamers->alleKamertypes();
Pagina::kop("Administrator", $gebruiker, $taal);
?>
<div class="breed-blok">
    <h1>Administrator</h1>
    <p><a class="knop knop-rand" href="?p=eigenaar">Reserveringen inzien</a>
       <a class="knop knop-rand" href="?p=receptie">Reserveringen beheren</a></p>

    <h2 class="links">Medewerkers</h2>
    <table class="tabel lijst">
        <tr><th>Naam</th><th>E-mail</th><th>Rol</th><th></th></tr>
        <?php foreach ($gebruikers->alleMedewerkers() as $m): ?>
            <tr><td><?= Pagina::e($m->getNaam()) ?></td><td><?= Pagina::e($m->getEmail()) ?></td>
                <td>
                    <form class="inline" method="post" action="?p=admin">
                        <?= Pagina::csrfVeld() ?>
                        <input type="hidden" name="actie" value="rol_wijzigen">
                        <input type="hidden" name="id" value="<?= $m->getId() ?>">
                        <select name="rol">
                            <?php foreach (Medewerker::rollen() as $rol => $naam): ?>
                                <option value="<?= $rol ?>" <?= $rol === $m->getRol() ? "selected" : "" ?>><?= $naam ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="knop knop-rand klein">Opslaan</button>
                    </form>
                </td>
                <td>
                    <?php if ($m->getId() !== $gebruiker->getId()): ?>
                        <form method="post" action="?p=admin" onsubmit="return confirm('Account van <?= Pagina::e($m->getNaam()) ?> verwijderen?')">
                            <?= Pagina::csrfVeld() ?>
                            <input type="hidden" name="actie" value="medewerker_verwijderen">
                            <input type="hidden" name="id" value="<?= $m->getId() ?>">
                            <button class="knop knop-rood klein">Verwijderen</button>
                        </form>
                    <?php else: ?><span class="klein">(jij)</span><?php endif; ?>
                </td></tr>
        <?php endforeach; ?>
    </table>

    <form class="paneel" method="post" action="?p=admin">
        <h3>Nieuw medewerkersaccount</h3>
        <?= Pagina::csrfVeld() ?>
        <input type="hidden" name="actie" value="medewerker_toevoegen">
        <div class="rij">
            <label>Naam<input name="naam" maxlength="60" required></label>
            <label>E-mail<input type="email" name="email" required></label>
            <label>Wachtwoord (min. <?= Gebruiker::MIN_WACHTWOORD ?>)<input type="password" name="wachtwoord" required></label>
            <label>Rol<select name="rol"><?php foreach (Medewerker::rollen() as $rol => $naam): ?>
                <option value="<?= $rol ?>"><?= $naam ?></option><?php endforeach; ?></select></label>
        </div>
        <button class="knop knop-zwart">Account aanmaken</button>
    </form>

    <h2 class="links">Gasten</h2>
    <table class="tabel lijst">
        <tr><th>Naam</th><th>E-mail</th><th>Telefoon</th><th>Taal</th></tr>
        <?php foreach ($gebruikers->alleGasten() as $g): ?>
            <tr><td><?= Pagina::e($g->getNaam()) ?></td><td><?= Pagina::e($g->getEmail()) ?></td>
                <td><?= Pagina::e($g->getTelefoonnummer()) ?></td><td><?= strtoupper($g->getTaalvoorkeur()) ?></td></tr>
        <?php endforeach; ?>
    </table>

    <h2 class="links">Kamers</h2>
    <form class="paneel" method="post" action="?p=admin">
        <h3>Kamer toevoegen</h3>
        <?= Pagina::csrfVeld() ?>
        <input type="hidden" name="actie" value="kamer_toevoegen">
        <div class="rij">
            <label>Kamernummer<input name="kamernummer" maxlength="10" required></label>
            <label>Kamertype<select name="kamertype_id"><?php foreach ($types as $t): ?>
                <option value="<?= $t->getId() ?>"><?= Pagina::e($t->getNaam()) ?></option><?php endforeach; ?></select></label>
        </div>
        <button class="knop knop-zwart">Toevoegen</button>
    </form>
    <table class="tabel lijst">
        <tr><th>Kamernummer en type</th><th>Status</th><th></th></tr>
        <?php foreach ($kamers->alleKamers() as $kamer): ?>
            <tr>
                <td>
                    <form class="inline" method="post" action="?p=admin">
                        <?= Pagina::csrfVeld() ?>
                        <input type="hidden" name="actie" value="kamer_wijzigen">
                        <input type="hidden" name="kamer_id" value="<?= $kamer->getId() ?>">
                        <input class="kort" name="kamernummer" value="<?= Pagina::e($kamer->getKamernummer()) ?>" maxlength="10">
                        <select name="kamertype_id"><?php foreach ($types as $t): ?>
                            <option value="<?= $t->getId() ?>" <?= $t->getId() === $kamer->getKamertypeId() ? "selected" : "" ?>><?= Pagina::e($t->getNaam()) ?></option><?php endforeach; ?></select>
                        <button class="knop knop-rand klein">Opslaan</button>
                    </form>
                </td>
                <td><?= Pagina::e($kamer->getStatus()) ?></td>
                <td>
                    <form method="post" action="?p=admin" onsubmit="return confirm('Kamer <?= Pagina::e($kamer->getKamernummer()) ?> verwijderen?')">
                        <?= Pagina::csrfVeld() ?>
                        <input type="hidden" name="actie" value="kamer_verwijderen">
                        <input type="hidden" name="kamer_id" value="<?= $kamer->getId() ?>">
                        <button class="knop knop-rood klein">Verwijderen</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php Pagina::voet($taal);
