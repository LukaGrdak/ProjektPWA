CREATE DATABASE IF NOT EXISTS debate
    CHARACTER SET utf8
    COLLATE utf8_croatian_ci;

USE debate;

CREATE TABLE IF NOT EXISTS vijesti (
    id          INT(11)      NOT NULL AUTO_INCREMENT,
    datum       VARCHAR(32)  COLLATE utf8_croatian_ci NOT NULL,
    naslov      VARCHAR(64)  COLLATE latin2_croatian_ci NOT NULL,
    sazetak     TEXT         COLLATE latin2_croatian_ci NOT NULL,
    tekst       TEXT         COLLATE latin2_croatian_ci NOT NULL,
    slika       VARCHAR(64)  COLLATE latin2_croatian_ci NOT NULL,
    kategorija  VARCHAR(64)  COLLATE latin2_croatian_ci NOT NULL,
    arhiva      TINYINT(1)   NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS korisnik (
    id              INT(11)      NOT NULL AUTO_INCREMENT,
    ime             VARCHAR(32)  COLLATE utf8_croatian_ci NOT NULL,
    prezime         VARCHAR(32)  COLLATE utf8_croatian_ci NOT NULL,
    korisnicko_ime  VARCHAR(32)  COLLATE utf8_croatian_ci NOT NULL,
    lozinka         VARCHAR(255) COLLATE utf8_croatian_ci NOT NULL,
    razina          TINYINT(1)   NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    UNIQUE KEY korisnicko_ime (korisnicko_ime)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
