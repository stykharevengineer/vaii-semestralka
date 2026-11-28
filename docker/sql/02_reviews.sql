SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `reviews`
(
    `id`        INT AUTO_INCREMENT PRIMARY KEY,
    `recordId`  INT          NOT NULL,
    `author`    VARCHAR(50)  NOT NULL,
    `rating`    TINYINT      NOT NULL,
    `text`      TEXT         NOT NULL,
    `createdAt` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_reviews_record`
        FOREIGN KEY (`recordId`) REFERENCES `records` (`id`)
            ON DELETE CASCADE
            ON UPDATE CASCADE,
    CONSTRAINT `chk_reviews_rating` CHECK (`rating` BETWEEN 1 AND 5)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_slovak_ci;

INSERT INTO `reviews` (`recordId`, `author`, `rating`, `text`, `createdAt`)
VALUES (1, 'mr_mesko', 5,
        'Absolútna klasika, ktorá by nemala chýbať v žiadnej zbierke. Druhá strana je jednoducho dokonalá.',
        '2026-10-12 18:30:00'),
       (1, 'stykharev', 4,
        'Výborný album, aj keď niektoré skladby na prvej strane ma až tak nezaujali.',
        '2026-10-03 10:15:00'),
       (1, 'lucia_novak', 4,
        'Kúpila som si ju ako prvú platňu do zbierky a neľutujem. Odporúčam!',
        '2026-09-28 20:00:00'),
       (2, 'stykharev', 5,
        'Najlepší jazzový album, aký poznám. Ideálny na večerné počúvanie.',
        '2026-10-20 21:45:00'),
       (4, 'lucia_novak', 4,
        'Hity jeden za druhým, zvuk z vinylu je výborný.',
        '2026-11-02 16:20:00');
