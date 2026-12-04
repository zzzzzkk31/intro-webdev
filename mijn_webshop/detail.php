<?php
include "includes/db.php";

// Het id uit de url halen, bijvoorbeeld detail.php?id=3
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// De game met dit id opzoeken
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = :id");
$stmt->execute(['id' => $id]);
$product = $stmt->fetch();

// extra foto's van deze game voor de gallery
$stmt = $pdo->prepare("SELECT * FROM fotos WHERE product_id = :id");
$stmt->execute(['id' => $id]);
$fotos = [];
foreach ($stmt->fetchAll() as $foto) {
    // alleen foto's die echt in de map staan, anders krijg je kapotte plaatjes
    if (file_exists("images/gallery/" . $foto['bestand'])) {
        $fotos[] = $foto;
    }
}

// Titel van het tabblad: naam van de game, of een melding als hij niet bestaat
$titel = $product ? $product['naam'] . " - Steam Key Watcher" : "Game niet gevonden - Steam Key Watcher";
include "includes/header.php";
?>
            <a href="index.php">&larr; Terug naar alle games</a>

            <?php if (!$product) { ?>
                <!-- Melding als er geen game met dit id is -->
                <div class="melding">
                    <h2>Game niet gevonden</h2>
                    <p>Deze game bestaat niet (meer). Kies een andere game uit het overzicht.</p>
                    <a href="index.php" class="knop">Naar alle games</a>
                </div>
            <?php } else { ?>
                <div class="detail">
                    <div class="gallery">
                        <!-- grote foto, wordt vervangen als je op een kleine foto klikt -->
                        <img src="images/<?php echo htmlspecialchars($product['afbeelding']); ?>" alt="<?php echo htmlspecialchars($product['naam']); ?>" id="grote-foto">

                        <?php if ($fotos) { ?>
                            <div class="thumbs">
                                <!-- de hoofdfoto ook als kleine foto, zodat je terug kan -->
                                <img src="images/<?php echo htmlspecialchars($product['afbeelding']); ?>" alt="<?php echo htmlspecialchars($product['naam']); ?>" onclick="toonFoto(this)">
                                <?php foreach ($fotos as $foto) { ?>
                                    <img src="images/gallery/<?php echo htmlspecialchars($foto['bestand']); ?>" alt="Screenshot van <?php echo htmlspecialchars($product['naam']); ?>" onclick="toonFoto(this)">
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="info">
                        <p class="categorie"><?php echo htmlspecialchars($product['categorie']); ?></p>
                        <h2><?php echo htmlspecialchars($product['naam']); ?></h2>
                        <p class="prijs">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>
                        <p><?php echo nl2br(htmlspecialchars($product['omschrijving'])); ?></p>
                        <a href="bestellen.php?id=<?php echo (int) $product['id']; ?>" class="knop">Bestellen</a>
                    </div>
                </div>
            <?php } ?>

            <script>
                // klik op een kleine foto: die wordt de grote foto
                function toonFoto(thumb) {
                    document.getElementById('grote-foto').src = thumb.src;
                }
            </script>
<?php include "includes/footer.php"; ?>
