<?php
include "includes/db.php";

// Gegevens uit het formulier
$voornaam = htmlspecialchars($_POST['voornaam'] ?? '');
$aantal = (int) ($_POST['aantal'] ?? 1); // (int) maakt er altijd een heel getal van

// Zoek het bestelde product op in de database
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$_POST['product_id'] ?? 0]);
$product = $stmt->fetch();
if (!$product) {
    echo "Product niet gevonden";
    exit;
}
$titel = "Bedankt - Steam-keys";
?>
<?php include "includes/header.php"; ?>

<h2>Bedankt, <?php echo $voornaam; ?>!</h2>
<p>Je bestelling van de <strong><?php echo htmlspecialchars($product['naam']); ?></strong> is ontvangen.</p>

<?php $totaal = $aantal * $product['prijs']; ?>
<p>
    Aantal: <?php echo htmlspecialchars($aantal); ?><br>
    Totaal: &euro; <?php echo number_format($totaal, 2, ',', '.'); ?>
</p>

<?php include "includes/footer.php"; ?>
