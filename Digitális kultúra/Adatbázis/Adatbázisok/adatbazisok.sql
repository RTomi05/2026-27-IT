CREATE DATABASE IF NOT EXISTS `adatbazisok` DEFAULT CHARACTER SET utf8 COLLATE utf8_hungarian_ci;
USE `adatbazisok`;

DROP TABLE IF EXISTS `feladatok`;
CREATE TABLE `feladatok` (
  `id` int(11) NOT NULL,
  `tipusId` int(11) DEFAULT NULL,
  `nev` varchar(100) DEFAULT NULL,
  `datum` date DEFAULT NULL,
  `szint` varchar(100) DEFAULT NULL,
  `kesz` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_hungarian_ci;

INSERT INTO `feladatok` (`id`, `tipusId`, `nev`, `datum`, `szint`, `kesz`) VALUES
(1, 1, 'Rádió', '2026-10-20', 'közép', 1),
(2, 1, 'Kvízjáték', '2026-10-20', 'emelt', 0),
(3, 1, 'Képzelt színház', '2026-05-11', 'közép', 1),
(4, 1, 'Taxitársaság', '2026-05-18', 'emelt', 1),
(5, 1, 'Tour de France', '2025-10-21', 'közép', 1),
(6, 1, 'Fórum', '2025-10-21', 'emelt', 0),
(7, 1, 'Szógyakoriság', '2025-05-12', 'közép', 1),
(8, 1, 'Nyílt nap', '2025-05-19', 'emelt', 1),
(9, 4, 'Gyógyvizek', '2024-10-18', 'közép', 0),
(10, 1, 'Érettségi', '2024-10-22', 'közép', 1),
(11, 4, 'Cukrászda', '2024-10-18', 'emelt', 0),
(12, 1, 'Asztalitenisz', '2024-10-22', 'emelt', 0),
(13, 1, 'Földrengések', '2024-05-13', 'közép', 0),
(14, 1, 'Ingatlanközvetítő iroda', '2024-05-21', 'emelt', 0),
(15, 4, 'Gitár', '2024-05-15', 'közép', 0),
(16, 4, 'Mozaik rendezvényszervezés', '2024-05-15', 'emelt', 0),
(17, 4, 'Rubik-kocka', '2023-10-20', 'közép', 0),
(18, 4, 'Hamburgerező', '2023-10-20', 'emelt', 0),
(19, 2, 'Alapfilmek', '2023-10-25', 'közép', 0),
(20, 2, 'Szakkörök', '2023-10-25', 'emelt', 0),
(21, 1, 'Csöpi-filmek', '2023-10-25', 'közép', 0),
(22, 1, 'Kultúrtörténet', '2023-10-25', 'emelt', 0),
(23, 2, 'Elemek', '2023-05-15', 'közép', 0),
(24, 1, 'Kutyaaktivitás', '2023-05-15', 'közép', 0),
(25, 4, 'Paralimpia', '2023-05-17', 'közép', 0),
(26, 4, 'Fejlesztőközpont', '2023-05-17', 'emelt', 0),
(27, 2, 'Alvás', '2023-05-22', 'emelt', 0),
(28, 1, 'Szinkron', '2023-05-22', 'emelt', 0),
(29, 4, 'Kékszalag Vitorlás Verseny', '2022-10-21', 'közép', 0),
(30, 2, 'Budapest városrészei', '2022-10-25', 'közép', 0),
(31, 1, 'Thorma János Múzeum', '2022-10-25', 'közép', 0),
(32, 1, 'Állóképesség', '2022-10-25', 'emelt', 0),
(33, 4, 'Nebula Mozi', '2022-10-21', 'emelt', 0),
(34, 2, 'Magyarország autópályái', '2022-10-25', 'emelt', 0);

DROP TABLE IF EXISTS `tipusok`;
CREATE TABLE `tipusok` (
  `id` int(11) NOT NULL,
  `tipus` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_hungarian_ci;

INSERT INTO `tipusok` (`id`, `tipus`) VALUES
(1, 'Digitális kultúra'),
(2, 'Informatika'),
(3, 'Informatikai alapismeretek'),
(4, 'Informatikai ismeretek');

ALTER TABLE `feladatok`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tipusId` (`tipusId`);

ALTER TABLE `tipusok`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `feladatok`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

ALTER TABLE `tipusok`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

ALTER TABLE `feladatok`
  ADD CONSTRAINT `feladatok_ibfk_1` FOREIGN KEY (`tipusId`) REFERENCES `tipusok` (`id`);
COMMIT;