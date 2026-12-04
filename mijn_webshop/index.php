<?php
// Verbinding maken met de database
include "includes/db.php";

// alle categorieen ophalen voor de filterknoppen (elke categorie 1 keer)
$categorieen = $pdo->query("SELECT DISTINCT categorie FROM producten ORDER BY categorie")->fetchAll();

// gekozen categorie uit de url, bijvoorbeeld index.php?categorie=Shooter
$gekozen_categorie = $_GET['categorie'] ?? '';

// alleen games uit die categorie, of alles als er niks gekozen is
if ($gekozen_categorie != '') {
    $stmt = $pdo->prepare("SELECT * FROM producten WHERE categorie = :categorie");
    $stmt->execute(['categorie' => $gekozen_categorie]);
    $producten = $stmt->fetchAll();
} else {
    $producten = $pdo->query("SELECT * FROM producten")->fetchAll();
}

$titel = "Steam Key Watcher";
include "includes/header.php";
?>
            <p>Welkom bij Steam Key Watcher. Hier vind je de goedkoopste Steam-keys.</p>

            <h2 id="games">Onze games</h2>

            <!-- filter op categorie, de gekozen knop krijgt class actief -->
            <div class="filter">
                <a href="index.php#games" class="<?php if ($gekozen_categorie == '') { echo 'actief'; } ?>">Alle games</a>
                <?php foreach ($categorieen as $cat) { ?>
                    <a href="index.php?categorie=<?php echo urlencode($cat['categorie']); ?>#games" class="<?php if ($gekozen_categorie == $cat['categorie']) { echo 'actief'; } ?>">
                        <?php echo htmlspecialchars($cat['categorie']); ?>
                    </a>
                <?php } ?>
            </div>

            <?php if (!$producten) { ?>
                <p>Geen games gevonden in deze categorie.</p>
            <?php } ?>

            <!-- Voor elke game uit de database een kaart -->
            <div class="producten">
                <?php foreach ($producten as $product) { ?>
                    <div class="product">
                        <img src="images/<?php echo htmlspecialchars($product['afbeelding']); ?>" alt="<?php echo htmlspecialchars($product['naam']); ?>">
                        <p class="categorie"><?php echo htmlspecialchars($product['categorie']); ?></p>
                        <h3><?php echo htmlspecialchars($product['naam']); ?></h3>
                        <p class="prijs">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>
                        <a href="detail.php?id=<?php echo (int) $product['id']; ?>" class="knop">Bekijk</a>
                    </div>
                <?php } ?>
            </div>

            <h2 id="over-ons">Over ons</h2>
            <p>Steam Key Watcher is gemaakt door een student van het GLU.</p>

            <h3>Hoe werkt onze website?</h3>
            <ol>
                <li>Onze watcher houdt de prijzen van Steam-games in de gaten</li>
                <li>Wij laten de goedkoopste prijs zien, inclusief btw</li>
                <li>Jij koopt de key bij de goedkoopste winkel</li>
            </ol>

            <p>Meer weten over Steam? Kijk op <a href="https://nl.wikipedia.org/wiki/Steam_(software)" target="_blank">Wikipedia</a>.</p>
<?php include "includes/footer.php"; ?>
