<?php
include "includes/db.php";

// Gegevens uit het formulier
$voornaam = htmlspecialchars($_POST['voornaam'] ?? '');
$aantal = (int) ($_POST['aantal'] ?? 1);

// Zoek de bestelde game op in de database
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$_POST['product_id'] ?? 0]);
$product = $stmt->fetch();

// Totaalprijs: aantal keer de prijs
$totaal = $product ? $aantal * $product['prijs'] : 0;

$titel = "Bedankt - Steam Key Watcher";
include "includes/header.php";
?>
            <?php if (!$product) { ?>
                <!-- Melding als er geen geldige game is gekozen -->
                <div class="melding">
                    <h2>Er ging iets mis</h2>
                    <p>We konden de gekozen game niet vinden. Probeer het opnieuw.</p>
                    <a href="bestellen.php" class="knop">Terug naar bestellen</a>
                </div>
            <?php } else { ?>
                <h2>Bedankt, <?php echo $voornaam; ?>!</h2>
                <p>Je bestelling van <strong><?php echo htmlspecialchars($product['naam']); ?></strong> is ontvangen.</p>
                <p>
                    Aantal: <?php echo $aantal; ?><br>
                    Totaal: &euro; <?php echo number_format($totaal, 2, ',', '.'); ?>
                </p>
                <a href="index.php">&larr; Terug naar alle games</a>
            <?php } ?>
<?php include "includes/footer.php"; ?>
