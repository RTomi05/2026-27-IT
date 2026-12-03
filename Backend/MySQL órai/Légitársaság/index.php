<?php

$config["host"]="localhost";
$config["user"]="root";
$config["password"]="";
$config["database"]="legitars";

echo router();

function layout($cim,$leiras,$feladatMegoldas)
{
    $content = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cím</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</head>
<body>
    <div class="container-fluid">
        <header class="row bg-dark text-white">
            <h1><a class="nav-link" href="legitarsasag.pdf" target="_blank">Légitársaság</a></h1>
        </header>
<div class="row">
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
	  <li class="nav-item">
          <a class="nav-link" href="?menu=1">Adatbázis betöltése</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?menu=2">2. feladat</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?menu=3">3. feladat</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?menu=4">4. feladat</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?menu=5">5. feladat</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?menu=6">6. feladat</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?menu=7">7. feladat</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
        <main class="row">
            <h2 class="col-12 mb-2">'.$cim.'</h2>
            <pre class="col-12">'.$leiras.'</pre>
            <article class="col-12">'.$feladatMegoldas.'</article>
        </main>
        <footer class="row bg-dark text-white">
           Tomi &copy; 2026. 11. 30. - 2026. 12. 03.
        </footer>
    </div>
</body>
</html>';
    return $content;
}

function router()
{
    switch($_GET["menu"] ?? 0)
    {
		case 1:
        default:
            $cim = "";
            $leiras = "";
            $feladatMegoldas = betoltes();
            break;
        case 2:
            $cim = "2. feladat";
            $leiras = "<h6>Sorolja fel lekérdezés segítségével ábécérendben azokat a városokat, amelyekből közvetlen járattal lehet Budapestre utazni!</h6>";
            $feladatMegoldas = feladat2();
            break;
        case 3:
            $cim = "3. feladat";
            $leiras = "<h6>Készítsen lekérdezést, amely megadja azokat a városokat, ahova Pozsonyból indulva valamelyik járaton még van szabad hely! A városok neve csak egyszer jelenjen meg a listában!</h6>";
            $feladatMegoldas = feladat3();
            break;
        case 4:
            $cim = "4. feladat";
            $leiras = "<h6>Készítsen lekérdezést, amely megadja azt a várost és indulási időpontot, ahova és amikor a legkorábban indul járat Budapestről!</h6>";
            $feladatMegoldas = feladat4();
            break;
        case 5:
            $cim = "5. feladat";
            $leiras = "<h6>Sorolja fel a Bécsből Londonba közlekedő járatokat! Lekérdezéssel adja meg a járatok azonosítóját, az indulási időt és a szabad helyek számát! A listát a szabad helyek száma szerint növekvően jelenítse meg!</h6>";
            $feladatMegoldas = feladat5();
            break;
        case 6:
            $cim = "6. feladat";
            $leiras = "<h6>Készítsen lekérdezést, amely meghatározza, hogy Dubrovnikból a legrövidebb utazási idővel hova lehet repülni a légitársaság járataival! A célállomás nevét jelenítse meg!</h6>";
            $feladatMegoldas = feladat6();
            break;
        case 7:
            $cim = "7. feladat";
            $leiras = "<h6>Adja meg lekérdezés segítségével azokat a városokat, amelyekből induló gépekre összesen 2000-nél több utas számára van foglalás a légitársaságnál! A város nevét és az utasok számát jelenítse meg!</h6>";
            $feladatMegoldas = feladat7();
            break;
    }

    return layout($cim,$leiras,$feladatMegoldas);
}

function betoltes()
{
	$sqlek = "CREATE DATABASE IF NOT EXISTS `legitars` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_hungarian_ci;
USE `legitars`;

DROP TABLE IF EXISTS `jarat`;
CREATE TABLE `jarat` (
  `id` varchar(100) NOT NULL,
  `indul` time NOT NULL,
  `erkezik` time NOT NULL,
  `utasmax` int(11) NOT NULL,
  `foglalt` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

INSERT INTO `jarat` (`id`, `indul`, `erkezik`, `utasmax`, `foglalt`) VALUES
('LEG101', '10:30:00', '12:25:00', 149, 142),
('LEG102', '09:15:00', '11:15:00', 149, 130),
('LEG103', '10:30:00', '14:50:00', 149, 132),
('LEG104', '10:15:00', '12:25:00', 149, 149),
('LEG105', '09:30:00', '14:15:00', 149, 143),
('LEG106', '16:25:00', '18:20:00', 149, 132),
('LEG107', '13:25:00', '15:25:00', 149, 132),
('LEG108', '18:05:00', '20:05:00', 149, 149),
('LEG109', '18:05:00', '22:50:00', 149, 149),
('LEG111', '06:00:00', '07:20:00', 149, 144),
('LEG112', '08:00:00', '09:10:00', 149, 140),
('LEG113', '06:00:00', '08:50:00', 149, 131),
('LEG114', '06:00:00', '09:20:00', 149, 141),
('LEG115', '08:20:00', '11:40:00', 149, 137),
('LEG116', '11:55:00', '15:15:00', 149, 133),
('LEG117', '17:35:00', '20:55:00', 149, 149),
('LEG121', '13:50:00', '16:20:00', 133, 133),
('LEG122', '18:55:00', '21:25:00', 133, 115),
('LEG123', '14:35:00', '19:05:00', 133, 129),
('LEG124', '09:30:00', '12:10:00', 133, 133),
('LEG125', '20:00:00', '00:30:00', 133, 120),
('LEG131', '05:30:00', '09:45:00', 149, 138),
('LEG132', '19:00:00', '23:45:00', 149, 147),
('LEG133', '15:05:00', '17:40:00', 149, 134),
('LEG134', '10:20:00', '13:45:00', 149, 136),
('LEG135', '16:00:00', '19:10:00', 149, 137),
('LEG136', '04:50:00', '07:30:00', 149, 138),
('LEG137', '04:50:00', '06:45:00', 149, 139),
('LEG138', '14:40:00', '18:15:00', 133, 120),
('LEG139', '04:50:00', '08:15:00', 133, 116),
('LEG140', '04:50:00', '08:45:00', 133, 133),
('LEG141', '14:40:00', '16:25:00', 133, 133),
('LEG142', '04:50:00', '08:15:00', 133, 128),
('LEG143', '04:50:00', '08:45:00', 133, 130),
('LEG144', '14:40:00', '16:15:00', 133, 133),
('LEG145', '14:40:00', '15:20:00', 133, 121),
('LEG146', '13:45:00', '18:00:00', 149, 142),
('LEG147', '10:20:00', '13:00:00', 149, 138),
('LEG148', '16:00:00', '18:40:00', 149, 140),
('LEG149', '14:40:00', '16:35:00', 149, 131),
('LEG151', '08:15:00', '10:35:00', 149, 134),
('LEG152', '19:20:00', '22:45:00', 133, 129),
('LEG153', '16:35:00', '19:15:00', 133, 125),
('LEG154', '11:50:00', '13:40:00', 133, 125),
('LEG155', '19:10:00', '20:25:00', 133, 133),
('LEG156', '08:00:00', '09:30:00', 133, 123),
('LEG157', '13:20:00', '14:50:00', 133, 133),
('LEG158', '09:20:00', '11:15:00', 133, 116),
('LEG159', '07:00:00', '09:25:00', 133, 114),
('LEG160', '13:55:00', '15:35:00', 149, 137),
('LEG161', '12:10:00', '13:20:00', 149, 141),
('LEG162', '13:40:00', '15:05:00', 149, 136),
('LEG163', '10:35:00', '12:55:00', 149, 137),
('LEG164', '14:45:00', '17:05:00', 149, 143),
('LEG165', '18:15:00', '20:35:00', 149, 142),
('LEG166', '11:00:00', '13:25:00', 149, 140),
('LEG167', '17:15:00', '19:40:00', 149, 132),
('LEG171', '18:40:00', '20:30:00', 149, 147),
('LEG172', '18:35:00', '19:50:00', 149, 148),
('LEG173', '19:35:00', '22:35:00', 149, 136),
('LEG174', '19:30:00', '23:20:00', 149, 134),
('LEG181', '06:15:00', '09:50:00', 149, 142),
('LEG182', '16:20:00', '20:45:00', 149, 131),
('LEG183', '12:35:00', '13:30:00', 149, 131),
('LEG184', '08:10:00', '11:35:00', 149, 142),
('LEG185', '15:10:00', '18:05:00', 149, 132),
('LEG186', '14:25:00', '17:20:00', 149, 147),
('LEG187', '15:25:00', '19:40:00', 149, 132),
('LEG188', '09:10:00', '11:15:00', 149, 144),
('LEG189', '06:15:00', '10:05:00', 149, 138),
('LEG190', '06:20:00', '07:05:00', 149, 133),
('LEG191', '18:10:00', '23:05:00', 149, 130),
('LEG192', '15:25:00', '18:35:00', 149, 135),
('LEG193', '16:15:00', '19:00:00', 149, 139),
('LEG194', '06:15:00', '08:00:00', 149, 136),
('LEG195', '06:15:00', '10:00:00', 149, 140),
('LEG196', '13:30:00', '14:15:00', 149, 147),
('LEG197', '19:30:00', '20:15:00', 149, 146),
('LEG201', '11:00:00', '12:40:00', 133, 116),
('LEG202', '09:00:00', '10:50:00', 133, 126),
('LEG203', '12:00:00', '16:50:00', 133, 123),
('LEG204', '12:00:00', '15:40:00', 133, 122),
('LEG211', '07:30:00', '09:35:00', 133, 133),
('LEG212', '07:00:00', '09:50:00', 133, 116),
('LEG213', '07:40:00', '09:10:00', 133, 124),
('LEG214', '06:20:00', '08:10:00', 133, 125),
('LEG215', '11:30:00', '13:50:00', 133, 133),
('LEG216', '13:40:00', '15:45:00', 133, 130),
('LEG221', '18:50:00', '22:00:00', 149, 144),
('LEG222', '10:10:00', '13:20:00', 149, 143),
('LEG223', '08:00:00', '13:50:00', 149, 149),
('LEG224', '09:50:00', '13:00:00', 149, 149),
('LEG225', '09:00:00', '12:10:00', 149, 149),
('LEG226', '08:10:00', '11:30:00', 149, 130),
('LEG227', '16:10:00', '19:20:00', 149, 139),
('LEG228', '13:20:00', '16:30:00', 149, 149),
('LEG229', '18:40:00', '21:50:00', 149, 130),
('LEG231', '20:10:00', '21:30:00', 149, 131),
('LEG232', '16:20:00', '17:45:00', 149, 141),
('LEG233', '19:10:00', '22:35:00', 149, 145),
('LEG234', '10:45:00', '12:25:00', 149, 138),
('LEG235', '14:15:00', '17:35:00', 149, 134),
('LEG241', '11:25:00', '12:45:00', 149, 147),
('LEG242', '09:45:00', '11:35:00', 149, 138),
('LEG243', '09:45:00', '14:50:00', 149, 134),
('LEG244', '09:45:00', '12:05:00', 149, 145),
('LEG251', '11:00:00', '13:00:00', 149, 147),
('LEG252', '10:05:00', '12:20:00', 149, 131),
('LEG253', '10:00:00', '13:50:00', 149, 140),
('LEG254', '10:00:00', '12:55:00', 149, 136),
('LEG255', '10:00:00', '13:00:00', 149, 149),
('LEG256', '12:30:00', '14:45:00', 149, 145),
('LEG257', '12:20:00', '14:35:00', 149, 131),
('LEG258', '15:45:00', '18:00:00', 149, 135),
('LEG259', '18:10:00', '20:25:00', 149, 137),
('LEG260', '21:30:00', '23:45:00', 149, 142),
('LEG261', '13:00:00', '15:00:00', 149, 140),
('LEG262', '21:30:00', '00:45:00', 149, 134),
('LEG263', '11:30:00', '13:55:00', 149, 149),
('LEG264', '15:30:00', '16:15:00', 149, 149),
('LEG265', '22:45:00', '23:35:00', 149, 144),
('LEG266', '08:45:00', '10:30:00', 149, 146),
('LEG267', '16:20:00', '18:10:00', 149, 133),
('LEG268', '15:50:00', '16:40:00', 149, 134),
('LEG269', '07:10:00', '08:30:00', 149, 145),
('LEG270', '18:15:00', '19:40:00', 149, 149),
('LEG271', '17:15:00', '19:25:00', 149, 130),
('LEG272', '13:30:00', '15:10:00', 149, 147),
('LEG273', '11:20:00', '12:50:00', 149, 142),
('LEG274', '16:30:00', '18:15:00', 149, 140),
('LEG275', '09:25:00', '10:55:00', 149, 138),
('LEG276', '09:35:00', '10:55:00', 149, 130),
('LEG277', '13:00:00', '14:30:00', 149, 132),
('LEG278', '09:10:00', '11:00:00', 149, 137),
('LEG279', '19:10:00', '20:30:00', 149, 148),
('LEG281', '18:20:00', '19:50:00', 149, 134),
('LEG291', '15:30:00', '17:10:00', 149, 147),
('LEG292', '15:20:00', '17:05:00', 149, 148),
('LEG293', '19:00:00', '21:00:00', 149, 149),
('LEG294', '15:30:00', '18:15:00', 149, 149),
('LEG295', '15:30:00', '17:55:00', 149, 139),
('LEG301', '10:10:00', '11:30:00', 149, 131),
('LEG302', '14:50:00', '16:00:00', 149, 145),
('LEG303', '19:00:00', '22:35:00', 149, 147),
('LEG304', '14:45:00', '18:35:00', 149, 135),
('LEG311', '09:30:00', '11:00:00', 133, 114),
('LEG312', '11:00:00', '13:15:00', 133, 132),
('LEG313', '12:00:00', '13:25:00', 133, 116),
('LEG314', '12:00:00', '13:15:00', 133, 132),
('LEG315', '18:15:00', '20:35:00', 133, 125),
('LEG316', '18:15:00', '20:45:00', 133, 127),
('LEG317', '15:30:00', '16:55:00', 133, 114),
('LEG318', '18:45:00', '20:10:00', 133, 117),
('LEG321', '10:25:00', '11:55:00', 149, 142),
('LEG322', '10:25:00', '11:50:00', 149, 136),
('LEG323', '19:00:00', '22:35:00', 149, 132),
('LEG324', '14:45:00', '16:10:00', 149, 140),
('LEG331', '15:00:00', '16:40:00', 149, 149),
('LEG332', '15:00:00', '16:50:00', 149, 145),
('LEG341', '10:30:00', '12:15:00', 149, 143),
('LEG342', '19:25:00', '21:15:00', 149, 138),
('LEG343', '19:25:00', '21:05:00', 149, 130),
('LEG344', '09:40:00', '10:52:00', 40, 27),
('LEG345', '18:05:00', '19:22:00', 40, 13);

DROP TABLE IF EXISTS `kapcsolo`;
CREATE TABLE `kapcsolo` (
  `utvonalid` int(11) NOT NULL,
  `jaratid` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

INSERT INTO `kapcsolo` (`utvonalid`, `jaratid`) VALUES
(1, 'LEG101'),
(1, 'LEG106'),
(2, 'LEG102'),
(2, 'LEG107'),
(2, 'LEG108'),
(3, 'LEG103'),
(4, 'LEG104'),
(5, 'LEG105'),
(5, 'LEG109'),
(6, 'LEG111'),
(7, 'LEG112'),
(8, 'LEG113'),
(9, 'LEG114'),
(9, 'LEG115'),
(9, 'LEG116'),
(9, 'LEG117'),
(10, 'LEG121'),
(11, 'LEG122'),
(12, 'LEG123'),
(12, 'LEG125'),
(13, 'LEG124'),
(14, 'LEG261'),
(15, 'LEG262'),
(16, 'LEG263'),
(17, 'LEG264'),
(18, 'LEG265'),
(19, 'LEG266'),
(20, 'LEG267'),
(21, 'LEG268'),
(22, 'LEG269'),
(22, 'LEG279'),
(23, 'LEG270'),
(24, 'LEG271'),
(25, 'LEG272'),
(26, 'LEG273'),
(27, 'LEG274'),
(28, 'LEG275'),
(29, 'LEG276'),
(30, 'LEG277'),
(31, 'LEG278'),
(32, 'LEG151'),
(32, 'LEG163'),
(32, 'LEG164'),
(32, 'LEG165'),
(33, 'LEG152'),
(34, 'LEG153'),
(35, 'LEG154'),
(36, 'LEG155'),
(37, 'LEG156'),
(38, 'LEG157'),
(39, 'LEG158'),
(40, 'LEG159'),
(40, 'LEG166'),
(40, 'LEG167'),
(41, 'LEG160'),
(42, 'LEG161'),
(43, 'LEG162'),
(44, 'LEG201'),
(45, 'LEG202'),
(46, 'LEG203'),
(47, 'LEG204'),
(48, 'LEG171'),
(49, 'LEG172'),
(50, 'LEG173'),
(51, 'LEG174'),
(52, 'LEG181'),
(53, 'LEG182'),
(54, 'LEG183'),
(55, 'LEG184'),
(56, 'LEG185'),
(57, 'LEG186'),
(58, 'LEG187'),
(59, 'LEG188'),
(60, 'LEG189'),
(61, 'LEG190'),
(61, 'LEG196'),
(61, 'LEG197'),
(62, 'LEG191'),
(63, 'LEG192'),
(64, 'LEG193'),
(65, 'LEG194'),
(66, 'LEG195'),
(67, 'LEG211'),
(68, 'LEG212'),
(69, 'LEG213'),
(70, 'LEG214'),
(71, 'LEG215'),
(72, 'LEG216'),
(73, 'LEG221'),
(74, 'LEG222'),
(74, 'LEG227'),
(75, 'LEG223'),
(76, 'LEG224'),
(77, 'LEG225'),
(77, 'LEG228'),
(77, 'LEG229'),
(78, 'LEG226'),
(79, 'LEG231'),
(80, 'LEG232'),
(81, 'LEG233'),
(82, 'LEG234'),
(83, 'LEG235'),
(84, 'LEG241'),
(85, 'LEG242'),
(86, 'LEG243'),
(87, 'LEG244'),
(88, 'LEG251'),
(89, 'LEG252'),
(89, 'LEG257'),
(89, 'LEG258'),
(89, 'LEG259'),
(89, 'LEG260'),
(90, 'LEG253'),
(91, 'LEG254'),
(92, 'LEG255'),
(93, 'LEG256'),
(94, 'LEG281'),
(95, 'LEG291'),
(96, 'LEG292'),
(97, 'LEG293'),
(98, 'LEG294'),
(99, 'LEG295'),
(100, 'LEG301'),
(101, 'LEG302'),
(102, 'LEG303'),
(103, 'LEG304'),
(104, 'LEG321'),
(105, 'LEG322'),
(106, 'LEG323'),
(107, 'LEG324'),
(108, 'LEG131'),
(108, 'LEG146'),
(109, 'LEG132'),
(110, 'LEG133'),
(111, 'LEG134'),
(112, 'LEG135'),
(113, 'LEG136'),
(113, 'LEG147'),
(113, 'LEG148'),
(114, 'LEG137'),
(114, 'LEG149'),
(115, 'LEG138'),
(116, 'LEG139'),
(117, 'LEG140'),
(118, 'LEG141'),
(119, 'LEG142'),
(120, 'LEG143'),
(121, 'LEG144'),
(122, 'LEG145'),
(123, 'LEG311'),
(124, 'LEG312'),
(125, 'LEG313'),
(125, 'LEG317'),
(125, 'LEG318'),
(126, 'LEG314'),
(127, 'LEG315'),
(128, 'LEG316'),
(129, 'LEG331'),
(130, 'LEG332'),
(131, 'LEG341'),
(132, 'LEG342'),
(133, 'LEG343'),
(134, 'LEG344'),
(135, 'LEG345');

DROP TABLE IF EXISTS `utvonal`;
CREATE TABLE `utvonal` (
  `id` int(11) NOT NULL,
  `honnan` varchar(100) NOT NULL,
  `hova` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_hungarian_ci;

INSERT INTO `utvonal` (`id`, `honnan`, `hova`) VALUES
(1, 'Amszterdam', 'Pozsony'),
(2, 'Amszterdam', 'Budapest'),
(3, 'Amszterdam', 'Kassa'),
(4, 'Amszterdam', 'Krakkó'),
(5, 'Amszterdam', 'Bécs'),
(6, 'Athén', 'Pozsony'),
(7, 'Athén', 'Budapest'),
(8, 'Athén', 'Kassa'),
(9, 'Athén', 'Bécs'),
(10, 'Barcelona', 'Pozsony'),
(11, 'Barcelona', 'Budapest'),
(12, 'Barcelona', 'Bécs'),
(13, 'Barcelona', 'Krakkó'),
(14, 'Pozsony', 'Amszterdam'),
(15, 'Pozsony', 'Athén'),
(16, 'Pozsony', 'Barcelona'),
(17, 'Pozsony', 'Budapest'),
(18, 'Pozsony', 'Krakkó'),
(19, 'Pozsony', 'Koppenhága'),
(20, 'Pozsony', 'Dubrovnik'),
(21, 'Pozsony', 'Kassa'),
(22, 'Pozsony', 'London'),
(23, 'Pozsony', 'Milánó'),
(24, 'Pozsony', 'Párizs'),
(25, 'Pozsony', 'Róma'),
(26, 'Pozsony', 'Split'),
(27, 'Pozsony', 'Stuttgart'),
(28, 'Pozsony', 'Velence'),
(29, 'Pozsony', 'Varsó'),
(30, 'Pozsony', 'Zadar'),
(31, 'Pozsony', 'Zürich'),
(32, 'Budapest', 'Amszterdam'),
(33, 'Budapest', 'Athén'),
(34, 'Budapest', 'Barcelona'),
(35, 'Budapest', 'Koppenhága'),
(36, 'Budapest', 'Dubrovnik'),
(37, 'Budapest', 'London'),
(38, 'Budapest', 'Milánó'),
(39, 'Budapest', 'Nizza'),
(40, 'Budapest', 'Párizs'),
(41, 'Budapest', 'Róma'),
(42, 'Budapest', 'Split'),
(43, 'Budapest', 'Velence'),
(44, 'Koppenhága', 'Pozsony'),
(45, 'Koppenhága', 'Budapest'),
(46, 'Koppenhága', 'Kassa'),
(47, 'Koppenhága', 'Bécs'),
(48, 'Dubrovnik', 'Pozsony'),
(49, 'Dubrovnik', 'Budapest'),
(50, 'Dubrovnik', 'Kassa'),
(51, 'Dubrovnik', 'Bécs'),
(52, 'Kassa', 'Amszterdam'),
(53, 'Kassa', 'Athén'),
(54, 'Kassa', 'Pozsony'),
(55, 'Kassa', 'Koppenhága'),
(56, 'Kassa', 'Dubrovnik'),
(57, 'Kassa', 'London'),
(58, 'Kassa', 'Milánó'),
(59, 'Kassa', 'Nizza'),
(60, 'Kassa', 'Párizs'),
(61, 'Kassa', 'Prága'),
(62, 'Kassa', 'Split'),
(63, 'Kassa', 'Stuttgart'),
(64, 'Kassa', 'Bécs'),
(65, 'Kassa', 'Varsó'),
(66, 'Kassa', 'Zürich'),
(67, 'Krakkó', 'Amszterdam'),
(68, 'Krakkó', 'Barcelona'),
(69, 'Krakkó', 'London'),
(70, 'Krakkó', 'Milánó'),
(71, 'Krakkó', 'Párizs'),
(72, 'Krakkó', 'Róma'),
(73, 'London', 'Pozsony'),
(74, 'London', 'Budapest'),
(75, 'London', 'Kassa'),
(76, 'London', 'Krakkó'),
(77, 'London', 'Bécs'),
(78, 'London', 'Varsó'),
(79, 'Milánó', 'Pozsony'),
(80, 'Milánó', 'Budapest'),
(81, 'Milánó', 'Kassa'),
(82, 'Milánó', 'Krakkó'),
(83, 'Milánó', 'Bécs'),
(84, 'Nizza', 'Pozsony'),
(85, 'Nizza', 'Budapest'),
(86, 'Nizza', 'Kassa'),
(87, 'Nizza', 'Bécs'),
(88, 'Párizs', 'Pozsony'),
(89, 'Párizs', 'Budapest'),
(90, 'Párizs', 'Kassa'),
(91, 'Párizs', 'Krakkó'),
(92, 'Párizs', 'Bécs'),
(93, 'Párizs', 'Varsó'),
(94, 'Prága', 'Kassa'),
(95, 'Róma', 'Pozsony'),
(96, 'Róma', 'Budapest'),
(97, 'Róma', 'Krakkó'),
(98, 'Róma', 'Bécs'),
(99, 'Róma', 'Varsó'),
(100, 'Split', 'Pozsony'),
(101, 'Split', 'Budapest'),
(102, 'Split', 'Kassa'),
(103, 'Split', 'Bécs'),
(104, 'Velence', 'Pozsony'),
(105, 'Velence', 'Budapest'),
(106, 'Velence', 'Kassa'),
(107, 'Velence', 'Bécs'),
(108, 'Bécs', 'Amszterdam'),
(109, 'Bécs', 'Athén'),
(110, 'Bécs', 'Barcelona'),
(111, 'Bécs', 'Koppenhága'),
(112, 'Bécs', 'Dubrovnik'),
(113, 'Bécs', 'London'),
(114, 'Bécs', 'Párizs'),
(115, 'Bécs', 'Milánó'),
(116, 'Bécs', 'Nizza'),
(117, 'Bécs', 'Róma'),
(118, 'Bécs', 'Split'),
(119, 'Bécs', 'Velence'),
(120, 'Bécs', 'Varsó'),
(121, 'Bécs', 'Zadar'),
(122, 'Bécs', 'Zürich'),
(123, 'Varsó', 'Pozsony'),
(124, 'Varsó', 'Kassa'),
(125, 'Varsó', 'London'),
(126, 'Varsó', 'Bécs'),
(127, 'Varsó', 'Párizs'),
(128, 'Varsó', 'Róma'),
(129, 'Zadar', 'Pozsony'),
(130, 'Zadar', 'Bécs'),
(131, 'Zürich', 'Pozsony'),
(132, 'Zürich', 'Kassa'),
(133, 'Zürich', 'Bécs'),
(134, 'Budapest', 'Marosvásárhely'),
(135, 'Marosvásárhely', 'Budapest');


ALTER TABLE `jarat`
  ADD UNIQUE KEY `id` (`id`);

ALTER TABLE `kapcsolo`
  ADD KEY `utvonalid` (`utvonalid`,`jaratid`);

ALTER TABLE `utvonal`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `utvonal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=136;";
/*-----------------------------------------------------------------------------------------*/
	global $config;
	$conn = new mysqli($config["host"], $config["user"], $config["password"]);
	if ($conn->connect_error) {
  		die("Connection failed: " . $conn->connect_error);
	}
	//echo "Connected successfully";
	if ($conn->multi_query($sqlek) === TRUE)
	{
		return "<h3>Adatbázis létrehozva</h3>";
		//echo "New record created successfully";
	}
	else
	{
		return "Hiba az adatbázis létrehozásánál";
		//echo "Error: " . $sqlek . "<br>" . $conn->error;
	}

	return "oké";
}

function feladat2()
{
    global $config;
    $conn = new mysqli($config["host"], $config["user"], $config["password"], $config["database"]);
    
    if ($conn->connect_error) {
        return "Kapcsolódási hiba: " . $conn->connect_error;
    }

    $content = "";
    $sqlek = "SELECT honnan FROM utvonal WHERE hova = 'Budapest' ORDER BY honnan;";
    $result = $conn->query($sqlek);

    if ($result) {
        $content .= "<table class='table table-striped'>";
        $content .= "<thead>";
        $content .= "<tr><th>Indulás helye</th></tr>";
        $content .= "</thead>";
        $content .= "<tbody>";

        while ($row = $result->fetch_row()) {
            foreach ($row as $data) {
                $content .= "<tr>";
                $content .= "<td>$data</td>";
                $content .= "</tr>";
            }
        }

        $content .= "</tbody>";
        $content .= "</table>";
    }
	else {
        $content = "Hiba a lekérdezésben: " . $conn->error;
    }

    $conn->close();
    return $content;
}

function feladat3()
{
	global $config;
    $conn = new mysqli($config["host"], $config["user"], $config["password"], $config["database"]);
    
    if ($conn->connect_error) {
        return "Kapcsolódási hiba: " . $conn->connect_error;
    }

    $content = "";
	$sqlek = "SELECT DISTINCT hova FROM utvonal INNER JOIN kapcsolo ON kapcsolo.utvonalid = utvonal.id INNER JOIN jarat ON jarat.id = kapcsolo.jaratid WHERE honnan = 'Pozsony' AND foglalt < utasmax;";
    $result = $conn->query($sqlek);

    if ($result) {
        $content .= "<table class='table table-striped'>";
        $content .= "<thead>";
        $content .= "<tr><th>Hova</th></tr>";
        $content .= "</thead>";
        $content .= "<tbody>";

        while ($row = $result->fetch_row()) {
            foreach ($row as $data) {
                $content .= "<tr>";
                $content .= "<td>$data</td>";
                $content .= "</tr>";
            }
        }

        $content .= "</tbody>";
        $content .= "</table>";
    }
	else {
        $content = "Hiba a lekérdezésben: " . $conn->error;
    }

    $conn->close();
    return $content;
}


function feladat4()
{
	global $config;
    $conn = new mysqli($config["host"], $config["user"], $config["password"], $config["database"]);
    
    if ($conn->connect_error) {
        return "Kapcsolódási hiba: " . $conn->connect_error;
    }

    $content = "";
	$sqlek = "SELECT hova, indul FROM utvonal INNER JOIN kapcsolo ON kapcsolo.utvonalid = utvonal.id INNER JOIN jarat ON jarat.id = kapcsolo.jaratid WHERE honnan = 'Budapest' ORDER BY indul LIMIT 1;";
    $result = $conn->query($sqlek);

    if ($result) {
        $content .= "<table class='table table-striped'>";
        $content .= "<thead>";
        $content .= "<tr><th>Város</th><th>Időpont</th></tr>";
        $content .= "</thead>";
        $content .= "<tbody>";

        while ($row = $result->fetch_row()) {
		$content .= "<tr>";
		
		foreach ($row as $data) {
			$content .= "<td>$data</td>";
		}
		
		$content .= "</tr>";
		}

        $content .= "</tbody>";
        $content .= "</table>";
    }
	else {
        $content = "Hiba a lekérdezésben: " . $conn->error;
    }

    $conn->close();
    return $content;
}

function feladat5()
{
	global $config;
	$conn = new mysqli($config["host"], $config["user"], $config["password"], $config["database"]);

	if ($conn->connect_error) {
		return "Kapcsolódási hiba: " . $conn->connect_error;
	}

	$content = "";
	$sqlek = "SELECT jarat.id, indul, utasmax-foglalt as 'szabad helyek száma' FROM jarat INNER JOIN kapcsolo ON kapcsolo.jaratid = jarat.id INNER JOIN utvonal ON kapcsolo.utvonalid = utvonal.id WHERE honnan = 'Bécs' AND hova = 'London' ORDER BY utasmax-foglalt;";
	$result = $conn->query($sqlek);

	if ($result) {
		$content .= "<table class='table table-striped'>";
		$content .= "<thead>";
		$content .= "<tr><th>Járat ID</th><th>Indulási idő</th><th>Szabad helyek száma</th></tr>";
		$content .= "</thead>";
		$content .= "<tbody>";

		while ($row = $result->fetch_row()) {
			$content .= "<tr>";
			foreach ($row as $data) {
				$content .= "<td>$data</td>";
			}
			$content .= "</tr>";
		}

		$content .= "</tbody>";
		$content .= "</table>";
	} else {
		$content = "Hiba a lekérdezésben: " . $conn->error;
	}

	$conn->close();
	return $content;
}

function feladat6()
{
	global $config;
    $conn = new mysqli($config["host"], $config["user"], $config["password"], $config["database"]);
    
    if ($conn->connect_error) {
        return "Kapcsolódási hiba: " . $conn->connect_error;
    }

    $content = "";
    $sqlek = "SELECT hova FROM utvonal INNER JOIN kapcsolo ON kapcsolo.utvonalid = utvonal.id INNER JOIN jarat ON jarat.id = kapcsolo.jaratid WHERE honnan = 'Dubrovnik' ORDER BY erkezik-indul LIMIT 1;";
    $result = $conn->query($sqlek);

    if ($result) {
        $content .= "<table class='table table-striped'>";
        $content .= "<thead>";
        $content .= "<tr><th>Célállomás neve</th></tr>";
        $content .= "</thead>";
        $content .= "<tbody>";

        while ($row = $result->fetch_row()) {
            foreach ($row as $data) {
                $content .= "<tr>";
                $content .= "<td>$data</td>";
                $content .= "</tr>";
            }
        }

        $content .= "</tbody>";
        $content .= "</table>";
    }
	else {
        $content = "Hiba a lekérdezésben: " . $conn->error;
    }

    $conn->close();
    return $content;
}

function feladat7()
{
	global $config;
	$conn = new mysqli($config["host"], $config["user"], $config["password"], $config["database"]);

	if ($conn->connect_error) {
		return "Kapcsolódási hiba: " . $conn->connect_error;
	}

	$content = "";
	$sqlek = "SELECT honnan, SUM(foglalt) FROM utvonal INNER JOIN kapcsolo ON kapcsolo.utvonalid = utvonal.id INNER JOIN jarat ON jarat.id = kapcsolo.jaratid GROUP BY honnan HAVING SUM(foglalt) > 2000;";
	$result = $conn->query($sqlek);

	if ($result) {
		$content .= "<table class='table table-striped'>";
		$content .= "<thead>";
		$content .= "<tr><th>Város</th><th>Utasok száma</th></tr>";
		$content .= "</thead>";
		$content .= "<tbody>";

		while ($row = $result->fetch_row()) {
			$content .= "<tr>";
			foreach ($row as $data) {
				$content .= "<td>$data</td>";
			}
			$content .= "</tr>";
		}

		$content .= "</tbody>";
		$content .= "</table>";
	} else {
		$content = "Hiba a lekérdezésben: " . $conn->error;
	}

	$conn->close();
	return $content;
}
?>