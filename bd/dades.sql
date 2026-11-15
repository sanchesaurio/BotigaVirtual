-- Categories
-- 1 Ciencia, 2 Deportes, 3 Televisión, 4 Videojuegos, 5 Variado
INSERT INTO categoria (nom, descripcio, imatge)
VALUES
  ('Ciencia',     'Explora el universo, la tecnología y los misterios de la naturaleza con pósteres que muestran grandes descubrimientos científicos y conocimientos.',                    'img/posters/newton.png'),
  ('Deportes',    'Lleva la emoción de la competencia a tus paredes con pósteres de equipos, jugadores, torneos y momentos icónicos del mundo de los deportes electrónicos.',              'img/posters/Espanya.png'),
  ('Televisión',  'Revive tus series y programas favoritos con pósteres de personajes, escenas memorables y universos que han dejado huella en la historia de la televisión.',             'img/posters/Duende.png'),
  ('Videojuegos', 'Decora tu espacio con pósteres de tus videojuegos favoritos, personajes legendarios, mundos fantásticos y aventuras inolvidables.',                                      'img/posters/Titanfall.png'),
  ('Variado',     'Encuentra pósteres de diversas temáticas, estilos y diseños. Una colección para descubrir algo nuevo y darle personalidad a cualquier espacio.',                        'img/posters/why.png');

-- Productes
INSERT INTO producte (nom, descripcio, preu, imatge, categoria_id)
VALUES
  -- Ciencia
  ('STEM',                      'Dibujo de Nikola Tesla y Albert Einstein, espalda con espalda, empuñando sus descubrimientos como poderes sobrenaturales.', 15.00, 'img/posters/espalda.png', 1),
  ('Bad Bunny > Mozart',        'Por sus increíbles letras y los rebuscados significados que estas portan, el nombrado ápex musical del siglo XXI se ve vagamente confrontado por Wolfgang Amadeus Mozart, un hombre desprovisto de talento.', 3.00, 'img/posters/Gravedad.png', 1),
  ('¡Cuidado, Isaac!',          'Si a Isaac Newton le hubiera caído un durián en la cabeza en lugar de una manzana, hoy en día no habría descrito la ley de gravitación universal. Una pena, podríamos ir volando a la universidad...', 30.00, 'img/posters/newton.png', 1),
  ('OMG ALBERT EINSTEIN',       'Oh... Dios... mío... ¿Albert Einstein paseando por ahí?', 16.00, 'img/posters/omgalbert.png', 1),
  ('Ozuna matemático',          '¿Y si Ozuna hubiera dedicado su juventud a las ciencias? Nunca lo sabremos...', 14.00, 'img/posters/ozuna-pensar.png', 1),

  -- Deportes
  ('Inamovible vs. imparable',  'La defensa perfecta del youtuber de Clash Royale Beniju, enfrentada a la delantera del FC Barcelona 2026.', 2.60, 'img/posters/Beniju.png', 2),
  ('Atajada',                   '¿Iker Casillas 2010 podría haber evitado que cayeras en su trampa?', 26.00, 'img/posters/Casillas.png', 2),
  ('Final de España 2026',      'Celebración de la selección española tras ganar su segundo mundial de fútbol este siglo.', 13.00, 'img/posters/Espanya.png', 2),
  ('Crossover',                 'El diablo, tan malo compitiendo como en todo lo demás, es humillado por nuestro Salvador en un intenso cambio de mano.', 26.00, 'img/posters/jesus.png', 2),
  ('La defensa de Roma',        '¿Y si Maldini en su prime hubiera estado entre las filas del Imperio romano de Occidente?', 18.00, 'img/posters/Maldini.png', 2),

  -- Televisión
  ('Donna y el problema',       'Donna, una verdadera profesional y solucionadora de problemas, se ve en la situación de consolar a Rachel, AKA el mayor problema.', 16.00, 'img/posters/donna.png', 3),
  ('Viejo Duende Aura',         'El viejo duende sabio imitando a su ídolo Piccolo en un espectacular despliegue de AURA.', 26.00, 'img/posters/Duende.png', 3),
  ('Doctor Vivienda',           'Retrato de Hugh Laurie personificando al doctor House, personaje de Doctor House.', 6.00, 'img/posters/House.png', 3),
  ('El verdadero monstruo',     'El monstruoso leviatán fantasma se ve enfrentado a Jeremy Wade, un monstruo sobre el río.', 29.00, 'img/posters/JeremyWade.png', 3),
  ('El último baile',           'Imagen del retiro del famoso presentador de los informativos de Telecinco Pedro Piqueras.', 7.00, 'img/posters/telecinco.png', 3),

  -- Videojuegos
  ('Gloria Arstotzka',          'Escudo de la administración y la milicia arstotzkas, del famoso videojuego "Papers, Please".', 12.00, 'img/posters/Arstotzka.png', 4),
  ('Inamovible vs. imparable',  'La defensa perfecta del youtuber de Clash Royale Beniju, enfrentada a la delantera del FC Barcelona 2026.', 2.60, 'img/posters/Beniju.png', 4),
  ('Ikora Fraude',              'La hechicera Ikora Rey tratará de aprobar esta asignatura. Pese a ser considerada un genio, también es todo un fraude, por lo que se mantiene la intriga.', 5000.00, 'img/posters/Ikora.png', 4),
  ('Titanfall 2',               'Imagen promocional del lanzamiento del videojuego Titanfall 2.', 20.00, 'img/posters/Titanfall.png', 4),
  ('¿Descubridor o pirata?',    'Cristòfor Colom, descubridor de América y famoso navegante español, se ve enfrentado al reto de encontrar el token pirata en los cofres del battle royale Fortnite.', 1.00, 'img/posters/token.png', 4),

  -- Variado
  ('Una más',                   'Una de tantas imágenes extravagantes que caracterizan al actor Willem Dafoe.', 10.00, 'img/posters/dafoe.png', 5),
  ('Es un Adiós',               'Tras la dimisión forzada del CEO de NVIDIA debido a una rimbombante polémica, todos los true investors estamos de luto.', 17.00, 'img/posters/jensen.png', 5),
  ('FISH FACT OF THE WEEK',     'FISH FACT OF THE WEEEEEEEEK', 24.00, 'img/posters/krum.png', 5),
  ('Tuchê Caralho',             'El gato con botas, si hubiera tenido obesidad y hablado portugués, cuando se encontró a la Muerte en su segunda película spin-off de Shrek.', 14.00, 'img/posters/tuche.png', 5),
  ('Pingüino nihilista',        'But one of them caught our eye—the one in the center. He would neither go towards the feeding grounds at the edge of the ice, nor return to the colony.', 18.00, 'img/posters/why.png', 5);
