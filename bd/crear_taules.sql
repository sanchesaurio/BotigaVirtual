DROP TABLE IF EXISTS linia_comanda, comanda, producte, categoria, usuari CASCADE;
-- modificar cada cop que es vol fer una modificació, per a la creació inical no.

CREATE TABLE categoria
(
  id         INTEGER      PRIMARY KEY,
  nom        VARCHAR(100)  NOT NULL,
  descripcio TEXT	  NOT NULL,
  imatge     VARCHAR(255)
);

CREATE TABLE producte
(
  id           INTEGER       PRIMARY KEY,
  nom          VARCHAR(100)  NOT NULL,
  descripcio   TEXT          NOT NULL,
  preu         NUMERIC(8,2)  NOT NULL,
  imatge       VARCHAR(255),
  actiu        BOOLEAN       NOT NULL DEFAULT TRUE,
  categoria_id INTEGER       NOT NULL REFERENCES categoria (id)
);

CREATE TABLE usuari
(
  id          INTEGER       PRIMARY KEY,
  nom         VARCHAR(100)  NOT NULL,
  email       VARCHAR(255)  NOT NULL UNIQUE,
  password    VARCHAR(255)  NOT NULL,
  direccio    VARCHAR(255)   NOT NULL,
  poblacio    VARCHAR(30)   NOT NULL,
  codi_postal CHAR(5)       NOT NULL,
  imatge      VARCHAR(255)
);

CREATE TABLE comanda
(
  id        INTEGER        PRIMARY KEY,
  data      TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  preu      NUMERIC(10,2)  NOT NULL,
  usuari_id INTEGER        NOT NULL REFERENCES usuari (id)
);

CREATE TABLE linia_comanda
(
  id          INTEGER       PRIMARY KEY,
  quantitat   INTEGER       NOT NULL DEFAULT 1,
  preu        NUMERIC(8,2)  NOT NULL,
  producte_id INTEGER       NOT NULL REFERENCES producte (id),
  comanda_id  INTEGER       NOT NULL REFERENCES comanda (id)
);
