-- 9.feladat
CREATE DATABASE IF NOT EXISTS gyogyfurdo default character set utf8 COLLATE utf8_hungarian_ci;

-- 11.feladat
UPDATE telepules SET nev = 'Agárd' WHERE telepules.id = 2;

-- 12.feladat
DELETE FROM telepules WHERE nev = 'Zsámbék';

-- 13.feladat
SELECT furdo.nev FROM furdo WHERE furdo.nev LIKE '%Kemping%' ORDER BY furdo.nev;

-- 14.feladat
SELECT COUNT(*) as kulsobelso FROM gyogyviz WHERE gyogyviz.belsoleg = true AND gyogyviz.kulsoleg = true;

-- 15.feladat
SELECT furdo.nev FROM furdo INNER JOIN telepules ON furdo.telepId = telepules.id WHERE telepules.nev = 'Budapest';

-- 16.feladat
SELECT gyogyviz.nev, COUNT(*) as lelohelyekSzama FROM gyogyviz INNER JOIN kapcsolo ON gyogyviz.id = kapcsolo.gyvtipId GROUP BY kapcsolo.gyvtipId ORDER BY lelohelyekSzama DESC;
