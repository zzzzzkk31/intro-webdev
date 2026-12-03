<?php
include "includes/db.php";
// Welk product wordt besteld? bestellen.php?id=1
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) {
    echo "Product niet gevonden";
    exit;
}
$titel = "Bestellen - Steam-keys";
?>
<?php include "includes/header.php"; ?>

            <h2>Bestellen: <?php echo htmlspecialchars($product['naam']); ?></h2>

            <form action="bedankt.php" method="post" class="formulier">
                <div class="veld">
                    <label for="voornaam">Voornaam</label>
                    <input type="text" id="voornaam" name="voornaam" placeholder="Bijvoorbeeld: Sanne" required>
                </div>

                <div class="veld">
                    <label for="achternaam">Achternaam</label>
                    <input type="text" id="achternaam" name="achternaam" required>
                </div>

                <div class="veld">
                    <label for="email">E-mailadres</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="veld">
                    <label for="aantal">Aantal</label>
                    <input type="number" id="aantal" name="aantal" min="1" max="10" value="1" required>
                </div>

                <div class="veld">
                    <label for="platform">Platform</label>
                    <select id="platform" name="platform">
                        <option value="windows">Windows</option>
                        <option value="mac">macOS</option>
                        <option value="linux">Linux</option>
                    </select>
                </div>

                <div class="veld vinkje">
                    <input type="checkbox" id="voorwaarden" name="voorwaarden" required>
                    <label for="voorwaarden">Ik ga akkoord met de voorwaarden</label>
                </div>

                <!-- Onzichtbaar veld: stuurt mee welk product besteld wordt -->
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <input type="submit" value="Bestelling plaatsen" class="knop">
            </form>

<?php include "includes/footer.php"; ?>
