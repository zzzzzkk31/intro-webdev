<?php
// Alle games ophalen voor de keuzelijst
include "includes/db.php";
$producten = $pdo->query("SELECT * FROM producten")->fetchAll();

// Welke game komt uit detail.php? bestellen.php?id=1
$gekozen_id = (int) ($_GET['id'] ?? 0);

// De gekozen game opzoeken, zodat we de naam boven het formulier kunnen tonen
$gekozen = null;
foreach ($producten as $product) {
    if ($product['id'] == $gekozen_id) {
        $gekozen = $product;
    }
}

$titel = "Bestellen - Steam Key Watcher";
include "includes/header.php";
?>
            <a href="index.php">&larr; Terug naar alle games</a>

            <?php if ($gekozen) { ?>
                <!-- Laat zien welke game de bezoeker bestelt -->
                <h2>Bestellen: <?php echo htmlspecialchars($gekozen['naam']); ?></h2>
                <img src="images/<?php echo htmlspecialchars($gekozen['afbeelding']); ?>" alt="<?php echo htmlspecialchars($gekozen['naam']); ?>" class="besteld-plaatje">
            <?php } else { ?>
                <h2>Bestellen</h2>
                <p>Kies hieronder welke game je wilt bestellen.</p>
            <?php } ?>

            <!-- Het formulier stuurt de gegevens naar bedankt.php -->
            <form action="bedankt.php" method="post" class="formulier">
                <div class="veld">
                    <label for="game">Game</label>
                    <select id="game" name="product_id">
                        <?php foreach ($producten as $product) { ?>
                            <option value="<?php echo (int) $product['id']; ?>" <?php if ($product['id'] == $gekozen_id) { echo 'selected'; } ?>>
                                <?php echo htmlspecialchars($product['naam']); ?> - &euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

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
                    <input type="email" id="email" name="email" placeholder="naam@voorbeeld.nl" required>
                </div>

                <div class="veld">
                    <label for="aantal">Aantal keys</label>
                    <input type="number" id="aantal" name="aantal" min="1" max="10" value="1" required>
                </div>

                <div class="veld">
                    <label for="opmerking">Opmerking</label>
                    <textarea id="opmerking" name="opmerking" rows="4" placeholder="Bijvoorbeeld: het is een cadeau"></textarea>
                </div>

                <div class="veld vinkje">
                    <input type="checkbox" id="voorwaarden" name="voorwaarden" required>
                    <label for="voorwaarden">Ik ga akkoord met de voorwaarden</label>
                </div>

                <input type="submit" value="Bestelling plaatsen" class="knop">
            </form>
<?php include "includes/footer.php"; ?>
