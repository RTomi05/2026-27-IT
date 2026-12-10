INSERT INTO ugyfelek (ugyfel_id, nev, email, varos, regisztracio_datuma) VALUES
(1, 'Kiss Anna', 'anna.kiss@email.hu', 'Budapest', '2023-03-15'),
(2, 'Nagy Péter', 'peter.nagy@email.hu', 'Debrecen', '2023-06-20'),
(3, 'Szabó Eszter', NULL, 'Szeged', '2024-01-10'),
(4, 'Tóth Gábor', 'gabor.toth@email.hu', 'Budapest', '2024-02-28'),
(5, 'Horváth Zsófia', 'zsofia.h@email.hu', 'Győr', '2024-05-12'),
(6, 'Varga Bence', 'bence.varga@email.hu', 'Budapest', '2025-01-05'),
(7, 'Molnár Réka', 'reka.molnar@email.hu', 'Pécs', '2025-04-18'),
(8, 'Farkas Dániel', NULL, 'Debrecen', '2025-09-01');

INSERT INTO termekek (termek_id, nev, kategoria, ar, keszlet) VALUES
(1, 'Vezeték nélküli egér', 'Elektronika', 8500, 25),
(2, 'Mechanikus billentyűzet', 'Elektronika', 24900, 10),
(3, 'SQL alapok könyv', 'Könyv', 6900, 15),
(4, 'Adatbázis-tervezés kézikönyv', 'Könyv', 9500, 8),
(5, 'A4-es jegyzetfüzet', 'Irodaszer', 1200, 100),
(6, 'Golyóstoll készlet', 'Irodaszer', 2500, 50),
(7, 'USB-C hub', 'Elektronika', 14500, 0),
(8, 'Ergonomikus egérpad', 'Irodaszer', 4200, 30);

INSERT INTO rendelesek (rendeles_id, ugyfel_id, termek_id, mennyiseg, rendeles_datuma, megjegyzes) VALUES
(1, 1, 1, 2, '2025-02-10', 'Sürgős szállítás'),
(2, 1, 3, 1, '2025-02-15', NULL),
(3, 2, 2, 1, '2025-03-01', 'Ajándékcsomagolást kérek'),
(4, 3, 5, 5, '2025-03-12', NULL),
(5, 4, 4, 1, '2025-04-05', 'Csomagautomatába'),
(6, 2, 6, 3, '2025-04-20', NULL),
(7, 5, 1, 1, '2025-05-02', 'Délután 16 óra után'),
(8, 6, 2, 2, '2025-05-18', NULL),
(9, 1, 5, 10, '2025-06-01', 'Irodai beszerzés'),
(10, 7, 7, 1, '2025-06-15', NULL),
(11, 4, 6, 2, '2025-07-03', 'Kapucsengő nem működik'),
(12, 3, 3, 1, '2025-07-22', NULL);