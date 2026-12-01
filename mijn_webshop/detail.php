<?php
include "includes/db.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = :id");
$stmt->execute(['id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['naam']); ?> - Steam Key Watcher</title>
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
            <a href="index.php">&larr; Terug naar alle games</a>

            <div class="detail">
                <img src="images/<?php echo htmlspecialchars($product['afbeelding']); ?>" alt="<?php echo htmlspecialchars($product['naam']); ?>">
                <div class="info">
                    <h2><?php echo htmlspecialchars($product['naam']); ?></h2>
                    <p class="prijs">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>
                    <p><?php echo nl2br(htmlspecialchars($product['omschrijving'])); ?></p>
                    <a href="bestellen.php?id=<?php echo (int) $product['id']; ?>" class="knop">Bestellen</a>
                </div>
            </div>
        </div> <!-- einde content -->

        <div id="footer">
            <p>&copy; 2026 Steam Key Watcher</p>
        </div> <!-- einde footer -->
    </div> <!-- einde container -->
</body>
</html>