-- Database voor Steam Key Watcher (mijn_webshop)
CREATE DATABASE IF NOT EXISTS mijn_webshop CHARACTER SET utf8mb4;
USE mijn_webshop;

DROP TABLE IF EXISTS producten;
CREATE TABLE producten (
  id INT AUTO_INCREMENT PRIMARY KEY,
  naam VARCHAR(100) NOT NULL,
  prijs DECIMAL(6,2) NOT NULL,
  categorie VARCHAR(50),
  omschrijving TEXT,
  afbeelding VARCHAR(100)
);

INSERT INTO producten (naam, prijs, categorie, omschrijving, afbeelding) VALUES
('Postal 2', 9.99, 'Actie', 'Live a week in the life of "The POSTAL Dude"; a hapless everyman just trying to check off some chores. Buying milk, returning an overdue library book, getting Gary Coleman''s autograph, what could possibly go wrong?', 'postal2.jpg'),
('Portal 2', 8.19, 'Puzzel', 'The "Perpetual Testing Initiative" has been expanded to allow you to design co-op puzzles for you and your friends!', 'portal2.jpg'),
('Counter-Strike 2', 0.00, 'Shooter', 'For over two decades, Counter-Strike has offered an elite competitive experience, one shaped by millions of players from across the globe. And now the next chapter in the CS story is about to begin. This is Counter-Strike 2.', 'cs2.jpg'),
('Left 4 Dead 2', 9.75, 'Horror', 'Set in the zombie apocalypse, Left 4 Dead 2 is a co-operative action horror FPS takes you and your friends through the cities, swamps and cemeteries of the Deep South, from Savannah to New Orleans across five expansive campaigns.', 'left4dead.jpg'),
('Half-Life 2', 9.75, 'Shooter', 'Gordon Freeman komt aan in City 17, een stad onder controle van de Combine. Gewapend met de beroemde Gravity Gun vecht hij samen met het verzet terug. Een van de beste shooters ooit gemaakt.', 'halflife2.jpg'),
('Team Fortress 2', 0.00, 'Shooter', 'Een gratis multiplayer-shooter waarin twee teams tegen elkaar strijden. Kies uit negen klassen, van de snelle Scout tot de zware Heavy, en werk samen om te winnen.', 'tf2.jpg');

-- Extra foto's per game voor de fotogallery op de detailpagina
DROP TABLE IF EXISTS fotos;
CREATE TABLE fotos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  bestand VARCHAR(100) NOT NULL
);

-- screenshots staan in images/gallery/
INSERT INTO fotos (product_id, bestand) VALUES
(1, 'postal2_1.jpg'), (1, 'postal2_2.jpg'), (1, 'postal2_3.jpg'),
(2, 'portal2_1.jpg'), (2, 'portal2_2.jpg'), (2, 'portal2_3.jpg'),
(3, 'cs2_1.jpg'), (3, 'cs2_2.jpg'), (3, 'cs2_3.jpg'),
(4, 'left4dead_1.jpg'), (4, 'left4dead_2.jpg'), (4, 'left4dead_3.jpg'),
(5, 'halflife2_1.jpg'), (5, 'halflife2_2.jpg'), (5, 'halflife2_3.jpg'),
(6, 'tf2_1.jpg'), (6, 'tf2_2.jpg'), (6, 'tf2_3.jpg');

-- Hier komen de bestellingen in te staan (bedankt.php doet een INSERT)
DROP TABLE IF EXISTS bestellingen;
CREATE TABLE bestellingen (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  voornaam VARCHAR(50) NOT NULL,
  achternaam VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL,
  aantal INT NOT NULL,
  opmerking TEXT,
  totaal DECIMAL(8,2) NOT NULL,
  besteld_op DATETIME DEFAULT CURRENT_TIMESTAMP
);
