CREATE DATABASE IF NOT EXISTS rso_manchester_united
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE rso_manchester_united;

CREATE TABLE IF NOT EXISTS uporabniki (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    vzdevek VARCHAR(40) NOT NULL,
    email VARCHAR(254) NOT NULL,
    geslo_hash VARCHAR(255) NOT NULL,
    admin TINYINT UNSIGNED NOT NULL DEFAULT 0,
    ustvarjen TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY enkraten_email (email)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS komentarji (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    uporabnik_id INT UNSIGNED NOT NULL,
    parent_id INT UNSIGNED NULL DEFAULT NULL,
    vsebina TEXT NOT NULL,
    ustvarjen TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY avtor (uporabnik_id),
    KEY nadrejeni_komentar (parent_id),
    CONSTRAINT komentar_avtor
        FOREIGN KEY (uporabnik_id)
        REFERENCES uporabniki (id)
        ON DELETE CASCADE,
    CONSTRAINT komentar_nadrejeni
        FOREIGN KEY (parent_id)
        REFERENCES komentarji (id)
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

SET @ukaz = IF(
    (
        SELECT COUNT(*)
        FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'uporabniki'
          AND COLUMN_NAME = 'admin'
    ) = 0,
    'ALTER TABLE uporabniki ADD COLUMN admin TINYINT UNSIGNED NOT NULL DEFAULT 0',
    'SELECT 1'
);

PREPARE nadgradnja FROM @ukaz;
EXECUTE nadgradnja;
DEALLOCATE PREPARE nadgradnja;

SET @ukaz = IF(
    (
        SELECT COUNT(*)
        FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'komentarji'
          AND COLUMN_NAME = 'parent_id'
    ) = 0,
    'ALTER TABLE komentarji ADD COLUMN parent_id INT UNSIGNED NULL DEFAULT NULL',
    'SELECT 1'
);

PREPARE nadgradnja FROM @ukaz;
EXECUTE nadgradnja;
DEALLOCATE PREPARE nadgradnja;

SET @ukaz = IF(
    (
        SELECT COUNT(*)
        FROM information_schema.TABLE_CONSTRAINTS
        WHERE CONSTRAINT_SCHEMA = DATABASE()
          AND TABLE_NAME = 'komentarji'
          AND CONSTRAINT_NAME = 'komentar_nadrejeni'
          AND CONSTRAINT_TYPE = 'FOREIGN KEY'
    ) = 0,
    'ALTER TABLE komentarji ADD CONSTRAINT komentar_nadrejeni FOREIGN KEY (parent_id) REFERENCES komentarji(id) ON DELETE CASCADE',
    'SELECT 1'
);

PREPARE nadgradnja FROM @ukaz;
EXECUTE nadgradnja;
DEALLOCATE PREPARE nadgradnja;

INSERT INTO uporabniki (
    vzdevek,
    email,
    geslo_hash,
    admin
)
VALUES (
    'Administrator',
    'admin@gmail.com',
    '$2y$12$CZu/lALaXjdUkXopi6pW2.yV3Hn27WnkA7a/bYLU8MOuPcQLplstW',
    1
)
ON DUPLICATE KEY UPDATE
    vzdevek = 'Administrator',
    geslo_hash = '$2y$12$CZu/lALaXjdUkXopi6pW2.yV3Hn27WnkA7a/bYLU8MOuPcQLplstW',
    admin = 1;