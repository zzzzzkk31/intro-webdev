<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Elke pagina zet zelf $titel voordat dit bestand wordt ingeladen -->
    <title><?php echo htmlspecialchars($titel ?? 'Steam Key Watcher'); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div id="container">
        <div id="header">
            <h1>Steam Key Watcher</h1>
            <ul id="menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#games">Games</a></li>
                <li><a href="index.php#over-ons">Over ons</a></li>
            </ul>
        </div> <!-- einde header -->

        <div id="content">
