INSERT INTO categoria (nom, descripcio, imatge)
VALUES
  ('Natura',    'Boscos, muntanyes i mar.',                    'img/posters/bosc.jpg'),
  ('Arbres',    'Arbres singulars, de la soca a la capçada.',  'img/posters/arbre.jpg'),
  ('Ciutats',   'Carrers i llums de ciutat.',                  'img/posters/carrer.jpg'),
  ('Botànica',  'Flors i plantes.',                            'img/posters/margarida.jpg'),
  ('Abstracte', 'Formes i colors per a qualsevol paret.',      'img/posters/taques.jpg');

-- Pòsters (categoria_id: 1 Natura, 2 Arbres, 3 Ciutats, 4 Botànica, 5 Abstracte)
INSERT INTO producte (nom, descripcio, preu, imatge, categoria_id)
VALUES
  ('Bosc de pins',       'Un camí entre pins alts en un matí de tardor. Paper 100% reciclat.',        24.90, 'img/posters/bosc.jpg',      1),
  ('Cim entre núvols',   'Una agulla de roca que sobresurt d''un mar de núvols. Paper 100% reciclat.', 29.90, 'img/posters/muntanya.jpg',  1),
  ('Platja des de dalt', 'Les onades trencant a la sorra, vistes des de l''aire. Paper 100% reciclat.', 22.90, 'img/posters/platja.jpg',    1),
  ('Arbre centenari',    'Un arbre gegant amb les arrels a l''aire i el sol entre les branques.',     27.90, 'img/posters/arbre.jpg',     2),
  ('Capçada verda',      'La capçada d''un arbre vista des de sota la soca.',                         21.90, 'img/posters/capcada.jpg',   2),
  ('Avinguda',           'Un carrer llarg entre gratacels, just després de ploure.',                  24.90, 'img/posters/carrer.jpg',    3),
  ('Llums de nit',       'Les llums d''una ciutat de nit, desenfocades.',                             19.90, 'img/posters/llums.jpg',     3),
  ('Flor rosa',          'Una sola flor rosa sobre un fons gris clar.',                               18.90, 'img/posters/flor-rosa.jpg', 4),
  ('Margarida',          'Una margarida groga davant d''un cel ennuvolat.',                           18.90, 'img/posters/margarida.jpg', 4),
  ('Remolí',             'Fulles i cel barrejats en un moviment circular.',                           21.90, 'img/posters/remoli.jpg',    5),
  ('Ones de color',      'Capes de verd, ocre i rosa que formen ones.',                               21.90, 'img/posters/ones.jpg',      5),
  ('Taques',             'Formes de colors pintades a mà, en aquarel·la.',                            23.90, 'img/posters/taques.jpg',    5);