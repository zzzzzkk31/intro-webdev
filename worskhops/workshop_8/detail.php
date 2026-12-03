<?php
include "includes/db.php";
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) {
    echo "Product niet gevonden";
    exit;
}
$titel = $product['naam'] . " - Steam-keys";
?>
<?php include "includes/header.php"; ?>

            <a href="index.php">&larr; Terug naar alle games</a>

            <div class="detail">
                <img src="images/<?php echo htmlspecialchars($product['afbeelding']); ?>" alt="<?php echo htmlspecialchars($product['naam']); ?>">
                <div class="info">
                    <h2><?php echo htmlspecialchars($product['naam']); ?></h2>
                    <p class="prijs">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>
                    <p><?php echo htmlspecialchars($product['omschrijving']); ?></p>
                    <a href="bestellen.php?id=<?php echo $product['id']; ?>" class="knop">Bestellen</a>
                </div>
            </div>

<?php include "includes/footer.php"; ?>
