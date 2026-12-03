<?php
include "includes/db.php";
$producten = $pdo->query("SELECT * FROM producten")->fetchAll();
$titel = "Steam-keys";
?>
<?php include "includes/header.php"; ?>

            <h2>Onze games</h2>

            <div class="producten">
                <?php foreach ($producten as $product): ?>
                <div class="product">
                    <img src="images/<?php echo htmlspecialchars($product['afbeelding']); ?>" alt="<?php echo htmlspecialchars($product['naam']); ?>">
                    <h3><?php echo htmlspecialchars($product['naam']); ?></h3>
                    <p class="prijs">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>
                    <a href="detail.php?id=<?php echo $product['id']; ?>" class="knop">Bekijk</a>
                </div>
                <?php endforeach; ?>
            </div> <!-- einde producten -->

<?php include "includes/footer.php"; ?>
