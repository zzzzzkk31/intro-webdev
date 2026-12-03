<?php
include "includes/db.php";

// Gegevens uit het formulier
$voornaam = htmlspecialchars($_POST['voornaam'] ?? '');
$aantal = (int) ($_POST['aantal'] ?? 1);

// Zoek de bestelde game op in de database
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$_POST['product_id'] ?? 0]);
$product = $stmt->fetch();
if (!$product) {
    echo "Product niet gevonden";
    exit;
}
$totaal = $aantal * $product['prijs'];
?>
<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bedankt - Steam Key Watcher</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div id="container">
        <div id="header">
            <h1>Steam Key Watcher</h1>
            <ul id="menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php">Games</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </div> <!-- einde header -->

        <div id="content">
            <h2>Bedankt, <?php echo $voornaam; ?>!</h2>
            <p>Je bestelling van <strong><?php echo htmlspecialchars($product['naam']); ?></strong> is ontvangen.</p>
            <p>
                Aantal: <?php echo $aantal; ?><br>
                Totaal: &euro; <?php echo number_format($totaal, 2, ',', '.'); ?>
            </p>
            <a href="index.php">&larr; Terug naar alle games</a>
        </div> <!-- einde content -->

        <div id="footer">
            <p>&copy; 2026 Steam Key Watcher</p>
        </div> <!-- einde footer -->
    </div> <!-- einde container -->
</body>
</html>
