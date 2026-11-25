-- A feladatok megoldására elkészített SQL parancsokat illessze be a feladat sorszáma után!


-- 8. feladat:
CREATE DATABASE IF NOT EXISTS konyvtarak DEFAULT CHARACTER SET utf8 COLLATE utf8_hungarian_ci;

-- 10. feladat:
UPDATE megyek SET megyeNev = 'Budapest' WHERE megyeNev = 'BP';

-- 11. feladat:
SELECT konyvtarNev, irsz FROM konyvtarak WHERE konyvtarNev LIKE '%Szakkönyvtár%';

-- 12. feladat:
SELECT konyvtarNev, irsz, cim FROM konyvtarak WHERE irsz LIKE '1__%' ORDER BY irsz;

-- 13. feladat:
SELECT telepNev, COUNT(*) as konyvtarDarab FROM telepulesek INNER JOIN konyvtarak ON telepulesek.irsz = konyvtarak.irsz GROUP BY telepNev HAVING konyvtarDarab >= 7;

-- 14. feladat:
SELECT megyeNev, COUNT(DISTINCT telepulesek.irsz) as telepulesDarab FROM megyek INNER JOIN telepulesek ON megyek.id = telepulesek.megyeId INNER JOIN konyvtarak ON telepulesek.irsz = konyvtarak.irsz WHERE megyeNev != 'Budapest' GROUP BY megyeNev ORDER BY telepulesDarab DESC;

