-- Categories
INSERT INTO categoria (nom, descripcio, imatge)
VALUES
  ('Natura',    'Boscos, muntanyes i mar del Pirineu i la costa.',   'img/categories/natura.jpg'),
  ('Ciutats',   'Carrers, places i edificis de ciutats catalanes.',  'img/categories/ciutats.jpg'),
  ('Botànica',  'Il·lustracions de plantes i flors.',                'img/categories/botanica.jpg'),
  ('Mapes',     'Mapes antics i moderns de pobles i comarques.',     'img/categories/mapes.jpg'),
  ('Abstracte', 'Formes i colors per a qualsevol paret.',            'img/categories/abstracte.jpg');

-- Productes
INSERT INTO producte (nom, descripcio, preu, imatge, categoria_id)
VALUES
  ('Bosc amb boira',     'Un bosc de pins en un matí de boira. Paper 100% reciclat.',            24.90, 'img/posters/bosc.jpg',        1),
  ('Muntanya nevada',    'El Pedraforca després d''una nevada. Paper 100% reciclat.',            29.90, 'img/posters/muntanya.jpg',    1),
  ('Onades',             'Onades trencant a la Costa Brava. Paper 100% reciclat.',               19.90, 'img/posters/mar.jpg',         1),
  ('Rambla',             'Il·lustració d''una rambla un diumenge al matí.',                      22.90, 'img/posters/rambla.jpg',      2),
  ('Terrats',            'Vista dels terrats d''una ciutat al capvespre.',                       24.90, 'img/posters/terrats.jpg',     2),
  ('Falguera',           'Làmina botànica d''una falguera, estil gravat antic.',                 18.90, 'img/posters/falguera.jpg',    3),
  ('Rosella',            'Roselles d''un camp de blat, en aquarel·la.',                          18.90, 'img/posters/rosella.jpg',     3),
  ('Mapa del Vallès',    'Mapa il·lustrat de la comarca del Vallès.',                            27.90, 'img/posters/valles.jpg',      4),
  ('Cercles',            'Composició de cercles en tons verds i ocres.',                         21.90, 'img/posters/cercles.jpg',     5),
  ('Línies',             'Línies paral·leles que formen un degradat.',                           21.90, 'img/posters/linies.jpg',      5);