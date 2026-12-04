<?php
include "includes/db.php";

// Gegevens uit het formulier
$voornaam = trim($_POST['voornaam'] ?? '');
$achternaam = trim($_POST['achternaam'] ?? '');
$email = trim($_POST['email'] ?? '');
$aantal = (int) ($_POST['aantal'] ?? 1);

// Controle op de server: de browser-controle (required) kun je omzeilen
$fouten = [];
if ($voornaam == '') {
    $fouten[] = "Vul je voornaam in.";
}
if ($achternaam == '') {
    $fouten[] = "Vul je achternaam in.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $fouten[] = "Vul een geldig e-mailadres in, bijvoorbeeld naam@voorbeeld.nl.";
}
if ($aantal < 1 || $aantal > 10) {
    $fouten[] = "Je kunt 1 tot en met 10 keys bestellen.";
}
if (!isset($_POST['voorwaarden'])) {
    $fouten[] = "Ga akkoord met de voorwaarden.";
}

// Zoek de bestelde game op in de database
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$_POST['product_id'] ?? 0]);
$product = $stmt->fetch();

// Totaalprijs: aantal keer de prijs
$totaal = $product ? $aantal * $product['prijs'] : 0;

$titel = "Bedankt - Steam Key Watcher";
include "includes/header.php";
?>
            <?php if (!$product || $fouten) { ?>
                <!-- Melding als er geen geldige game is gekozen -->
                <div class="melding">
                    <h2>Er ging iets mis</h2>
                    <?php if (!$product) { ?>
                        <p>We konden de gekozen game niet vinden. Probeer het opnieuw.</p>
                    <?php } ?>
                    <ul>
                        <?php foreach ($fouten as $fout) { ?>
                            <li><?php echo $fout; ?></li>
                        <?php } ?>
                    </ul>
                    <a href="bestellen.php<?php if ($product) { echo '?id=' . (int) $product['id']; } ?>" class="knop">Terug naar bestellen</a>
                </div>
            <?php } else { ?>
                <h2>Bedankt, <?php echo htmlspecialchars($voornaam); ?>!</h2>
                <p>Je bestelling van <strong><?php echo htmlspecialchars($product['naam']); ?></strong> is ontvangen.</p>
                <p>
                    Aantal: <?php echo $aantal; ?><br>
                    Totaal: &euro; <?php echo number_format($totaal, 2, ',', '.'); ?>
                </p>
                <a href="index.php">&larr; Terug naar alle games</a>
            <?php } ?>
<?php include "includes/footer.php"; ?>
