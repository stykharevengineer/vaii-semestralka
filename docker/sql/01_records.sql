-- Tabuľka vinylových platní pre aplikáciu 33 RPM (vygenerované pomocou AI)
-- Docker tento skript automaticky spustí pri prvom štarte databázy.

-- Kódovanie UTF-8, aby sa správne uložili slovenské znaky (á, ž, ť, ...)
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `records`
(
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `title`       VARCHAR(150) NOT NULL,
    `artist`      VARCHAR(150) NOT NULL,
    `genre`       VARCHAR(50)  NOT NULL,
    `releaseYear` INT          NOT NULL,
    `description` TEXT         NULL
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_slovak_ci;

-- Ukážkové dáta
INSERT INTO `records` (`title`, `artist`, `genre`, `releaseYear`, `description`)
VALUES ('Abbey Road', 'The Beatles', 'Rock', 1969,
        'Jedenásty štúdiový album skupiny The Beatles a posledný, ktorý kapela nahrala spoločne.'),
       ('Kind of Blue', 'Miles Davis', 'Jazz', 1959,
        'Jeden z najpredávanejších jazzových albumov všetkých čias.'),
       ('Rumours', 'Fleetwood Mac', 'Rock', 1977,
        'Album plný chytľavých melódií, ktorý patrí medzi klasiku 70. rokov.'),
       ('Thriller', 'Michael Jackson', 'Pop', 1982,
        'Najpredávanejší album v histórii hudby.'),
       ('Random Access Memories', 'Daft Punk', 'Elektronická', 2013,
        'Album, ktorým sa francúzske duo vrátilo k živým nástrojom a zvuku 70. rokov.');
