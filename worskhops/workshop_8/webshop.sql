CREATE DATABASE IF NOT EXISTS webshop CHARACTER SET utf8mb4;
USE webshop;

DROP TABLE IF EXISTS producten;
CREATE TABLE producten (
  id INT AUTO_INCREMENT PRIMARY KEY,
  naam VARCHAR(100) NOT NULL,
  prijs DECIMAL(6,2) NOT NULL,
  omschrijving TEXT,
  afbeelding VARCHAR(100)
);

INSERT INTO producten (naam, prijs, omschrijving, afbeelding) VALUES
('Postal 2', 9.99, 'Live a week in the life of "The POSTAL Dude"; a hapless everyman just trying to check off some chores. Buying milk, returning an overdue library book, what could possibly go wrong?', 'postal2.jpg'),
('Portal 2', 8.19, 'Los puzzels op met je portal gun, alleen of samen in co-op.', 'portal2.jpg'),
('Counter-Strike 2', 0.00, 'De bekende tactische shooter van Valve, gratis te spelen.', 'cs2.jpg'),
('Left 4 Dead 2', 9.75, 'Overleef met vier spelers samen hordes zombies.', 'left4dead.jpg'),
('Half-Life 2', 9.75, 'Speel als Gordon Freeman in de klassieke shooter van Valve.', 'halflife2.jpg'),
('Team Fortress 2', 0.00, 'Gratis team-shooter met negen verschillende classes.', 'tf2.jpg');
