<?php
include "includes/db.php";
$producten = $pdo->query("SELECT * FROM producten")->fetchAll();
?>
<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Steam Key Watcher</title>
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
            <p>Welkom bij Steam Key Watcher. Hier vind je de goedkoopste Steam-keys.</p>

            <h2>Onze games</h2>
<div class="producten">
    <?php foreach ($producten as $product) { ?>
        <div class="product">
            <img src="images/<?php echo $product['afbeelding']; ?>" alt="<?php echo $product['naam']; ?>">
            <h3><?php echo $product['naam']; ?></h3>
            <p class="prijs">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>
            <a href="detail.php?id=<?php echo $product['id']; ?>" class="knop">Bekijk</a>
        </div>
    <?php } ?>
</div>
            <h2>Over ons</h2>
            <p>Steam Key Watcher is gemaakt door een student van het GLU.</p>

            <h3>Hoe werkt onze website?</h3>
            <ol>
                <li>Onze watcher houdt de prijzen van Steam-games in de gaten</li>
                <li>Wij laten de goedkoopste prijs zien, inclusief btw</li>
                <li>Jij koopt de key bij de goedkoopste winkel</li>
            </ol>

            <p>Meer weten over Steam? Kijk op <a href="https://nl.wikipedia.org/wiki/Steam_(software)" target="_blank">Wikipedia</a>.</p>
        </div> <!-- einde content -->

        <div id="footer">
            <p>&copy; 2026 Steam Key Watcher</p>
        </div> <!-- einde footer -->
    </div> <!-- einde container -->
</body>
</html>
