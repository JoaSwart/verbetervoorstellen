<?php
// Pagina: Manager (user stories 11 en 14) - kamerstatus (beschikbaar/onderhoud) en prijzen beheren

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $actie = $_POST["actie"] ?? "";

    if ($actie === "status") {
        $kamer = $kamers->vindKamer((int)($_POST["kamer_id"] ?? 0));
        if ($kamer !== null && $kamer->setStatus((string)($_POST["status"] ?? ""))) {
            $kamers->statusOpslaan($kamer);
            Pagina::melding("Kamer " . $kamer->getKamernummer() . " staat nu op: " . $kamer->getStatus() . ".");
        } else {
            Pagina::melding("De status kon niet worden opgeslagen.", "fout");
        }

    } elseif ($actie === "prijs") {
        $type  = $kamers->vindKamertype((int)($_POST["kamertype_id"] ?? 0));
        $prijs = (float)str_replace(",", ".", (string)($_POST["prijs"] ?? ""));
        if ($type !== null && $type->setPrijsPerNacht($prijs)) {
            $kamers->prijsOpslaan($type);
            Pagina::melding("De prijs van " . $type->getNaam() . " is nu € " . number_format($prijs, 2, ",", ".") . " per nacht.");
        } else {
            Pagina::melding("Vul een prijs in tussen € 1 en € 10.000.", "fout");
        }
    }
    Pagina::naar("manager");
}

Pagina::kop("Manager", $gebruiker, $taal);
?>
<div class="breed-blok">
    <h1>Manager</h1>

    <h2 class="links">Kamerprijzen</h2>
    <table class="tabel lijst">
        <tr><th>Kamertype</th><th>Max. personen</th><th>Prijs per nacht</th></tr>
        <?php foreach ($kamers->alleKamertypes() as $type): ?>
            <tr><td><?= Pagina::e($type->getNaam()) ?></td><td><?= $type->getMaxPersonen() ?></td>
                <td>
                    <form class="inline" method="post" action="?p=manager">
                        <?= Pagina::csrfVeld() ?>
                        <input type="hidden" name="actie" value="prijs">
                        <input type="hidden" name="kamertype_id" value="<?= $type->getId() ?>">
                        € <input class="kort" name="prijs" value="<?= number_format($type->getPrijsPerNacht(), 2, ",", "") ?>">
                        <button class="knop knop-zwart klein">Opslaan</button>
                    </form>
                </td></tr>
        <?php endforeach; ?>
    </table>

    <h2 class="links">Status van de kamers</h2>
    <p class="klein">Een kamer in onderhoud kan niet geboekt worden en verschijnt bij de onderhoudsmedewerker.</p>
    <table class="tabel lijst">
        <tr><th>Kamer</th><th>Type</th><th>Status</th></tr>
        <?php foreach ($kamers->alleKamers() as $kamer): ?>
            <tr class="<?= $kamer->isBeschikbaar() ? "" : "rij-onderhoud" ?>">
                <td><?= Pagina::e($kamer->getKamernummer()) ?></td><td><?= Pagina::e($kamer->getKamertypeNaam()) ?></td>
                <td>
                    <form class="inline" method="post" action="?p=manager">
                        <?= Pagina::csrfVeld() ?>
                        <input type="hidden" name="actie" value="status">
                        <input type="hidden" name="kamer_id" value="<?= $kamer->getId() ?>">
                        <select name="status">
                            <?php foreach (Kamer::STATUSSEN as $status): ?>
                                <option <?= $status === $kamer->getStatus() ? "selected" : "" ?>><?= $status ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="knop knop-rand klein">Opslaan</button>
                    </form>
                </td></tr>
        <?php endforeach; ?>
    </table>
</div>
<?php Pagina::voet($taal);
