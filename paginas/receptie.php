<?php
// Pagina: Receptie (user stories 9 en 10) - reserveringen bekijken, wijzigen en annuleren
// en de berichten van het contactformulier lezen.

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $actie = $_POST["actie"] ?? "";
    $r = $reserveringen->vind((int)($_POST["id"] ?? 0));

    if ($r === null) {
        Pagina::melding("Deze reservering bestaat niet (meer).", "fout");
    } elseif ($actie === "annuleren") {
        $reserveringen->annuleren((int)$r->getId());
        Pagina::melding("Reservering #" . $r->getId() . " is geannuleerd. Vergeet niet het bedrag terug te betalen.");
    } elseif ($actie === "wijzigen") {
        $type = $kamers->vindKamertype($r->getKamertypeId());
        $code = $r->setPersonen((int)($_POST["volwassenen"] ?? 0), (int)($_POST["kinderen"] ?? 0),
            (int)($_POST["huisdieren"] ?? 0));
        if ($code === "" && $type !== null) {
            $code = $r->setAantalKamers($r->getAantalKamers(), $type->getMaxPersonen());
        }
        if ($code !== "") {
            Pagina::melding($taal->t($code), "fout");
            Pagina::naar("receptie", "wijzig=" . $r->getId());
        }
        $r->setOntbijtGewenst(isset($_POST["ontbijt"]));
        $reserveringen->wijzigen($r);
        Pagina::melding("Reservering #" . $r->getId() . " is gewijzigd. Een eventueel prijsverschil regel je aan de balie.");
    }
    Pagina::naar("receptie");
}

$alleen = ($_GET["toon"] ?? "aankomend") !== "alle";
$lijst  = $reserveringen->alle($alleen);
$teWijzigen = isset($_GET["wijzig"]) ? $reserveringen->vind((int)$_GET["wijzig"]) : null;
$metActies  = true;

Pagina::kop("Receptie", $gebruiker, $taal);
?>
<div class="breed-blok">
    <h1>Receptie – reserveringen</h1>

    <?php if ($teWijzigen !== null): $r = $teWijzigen; ?>
        <form class="paneel" method="post" action="?p=receptie">
            <h3>Reservering #<?= $r->getId() ?> wijzigen (<?= Pagina::e($r->getGastNaam()) ?>)</h3>
            <p class="klein">Datums en kamers kunnen niet gewijzigd worden. Annuleer dan en maak een nieuwe reservering.</p>
            <?= Pagina::csrfVeld() ?>
            <input type="hidden" name="actie" value="wijzigen">
            <input type="hidden" name="id" value="<?= $r->getId() ?>">
            <div class="rij">
                <label>Volwassenen<input type="number" name="volwassenen" min="1" max="8" value="<?= $r->getVolwassenen() ?>"></label>
                <label>Kinderen<input type="number" name="kinderen" min="0" max="6" value="<?= $r->getKinderen() ?>"></label>
                <label>Huisdieren<input type="number" name="huisdieren" min="0" max="2" value="<?= $r->getHuisdieren() ?>"></label>
                <label class="vinkje"><input type="checkbox" name="ontbijt" <?= $r->isOntbijtGewenst() ? "checked" : "" ?>> Ontbijt</label>
            </div>
            <button class="knop knop-zwart">Opslaan</button> <a href="?p=receptie">Annuleren</a>
        </form>
    <?php endif; ?>

    <p>
        <a class="knop <?= $alleen ? "knop-zwart" : "knop-rand" ?>" href="?p=receptie">Aankomend en nu in het hotel</a>
        <a class="knop <?= $alleen ? "knop-rand" : "knop-zwart" ?>" href="?p=receptie&toon=alle">Alle reserveringen</a>
    </p>
    <?php require __DIR__ . "/_reserveringen-tabel.php"; ?>

    <h2 class="links">Berichten via het contactformulier</h2>
    <table class="tabel lijst">
        <tr><th>Datum</th><th>Naam</th><th>E-mail</th><th>Onderwerp</th><th>Bericht</th></tr>
        <?php foreach ($contact->alleBerichten() as $b): ?>
            <tr><td><?= date("d-m-Y H:i", strtotime($b["verzonden_op"])) ?></td><td><?= Pagina::e($b["naam"]) ?></td>
                <td><?= Pagina::e($b["email"]) ?></td><td><?= Pagina::e($b["onderwerp"]) ?></td>
                <td><?= nl2br(Pagina::e($b["bericht"])) ?></td></tr>
        <?php endforeach; ?>
    </table>
</div>
<?php Pagina::voet($taal);
