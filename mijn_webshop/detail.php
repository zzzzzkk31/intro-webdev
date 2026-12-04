<?php
include "includes/db.php";

// Het id uit de url halen, bijvoorbeeld detail.php?id=3
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// De game met dit id opzoeken
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = :id");
$stmt->execute(['id' => $id]);
$product = $stmt->fetch();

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
                    <img src="images/<?php echo htmlspecialchars($product['afbeelding']); ?>" alt="<?php echo htmlspecialchars($product['naam']); ?>">
                    <div class="info">
                        <p class="categorie"><?php echo htmlspecialchars($product['categorie']); ?></p>
                        <h2><?php echo htmlspecialchars($product['naam']); ?></h2>
                        <p class="prijs">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>
                        <p><?php echo nl2br(htmlspecialchars($product['omschrijving'])); ?></p>
                        <a href="bestellen.php?id=<?php echo (int) $product['id']; ?>" class="knop">Bestellen</a>
                    </div>
                </div>
            <?php } ?>
<?php include "includes/footer.php"; ?>
