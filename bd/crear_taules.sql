-- bd/crear_taules.sql - Crea totes les taules de la botiga.
-- ATENCIÓ: esborra les taules que ja existeixin, amb totes les dades.

DROP TABLE IF EXISTS linia_comanda, comanda, producte, categoria, usuari CASCADE;

CREATE TABLE categoria
(
  id         SERIAL       PRIMARY KEY,
  nom        VARCHAR(50)  NOT NULL,
  descripcio TEXT,
  imatge     VARCHAR(255)
);

CREATE TABLE producte
(
  id           SERIAL        PRIMARY KEY,
  nom          VARCHAR(100)  NOT NULL,
  descripcio   TEXT          NOT NULL,
  preu         NUMERIC(8,2)  NOT NULL,
  imatge       VARCHAR(255)  NOT NULL,
  actiu        BOOLEAN       NOT NULL DEFAULT TRUE,
  categoria_id INTEGER       NOT NULL REFERENCES categoria (id)
);

CREATE TABLE usuari
(
  id          SERIAL        PRIMARY KEY,
  nom         VARCHAR(100)  NOT NULL,
  email       VARCHAR(255)  NOT NULL UNIQUE,
  password    VARCHAR(255)  NOT NULL,
  direccio    VARCHAR(30)   NOT NULL,
  poblacio    VARCHAR(30)   NOT NULL,
  codi_postal CHAR(5)       NOT NULL,
  imatge      VARCHAR(255)
);

CREATE TABLE comanda
(
  id        SERIAL         PRIMARY KEY,
  data      TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  quantitat INTEGER        NOT NULL DEFAULT 0,
  preu      NUMERIC(10,2)  NOT NULL,
  usuari_id INTEGER        NOT NULL REFERENCES usuari (id)
);

CREATE TABLE linia_comanda
(
  id          SERIAL        PRIMARY KEY,
  nom         VARCHAR(100)  NOT NULL DEFAULT '',
  quantitat   INTEGER       NOT NULL DEFAULT 1,
  preu        NUMERIC(8,2)  NOT NULL,
  producte_id INTEGER       NOT NULL REFERENCES producte (id),
  comanda_id  INTEGER       NOT NULL REFERENCES comanda (id)
);