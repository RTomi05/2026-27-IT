-- A feladatok megoldására elkészített SQL parancsokat illessze be a feladat sorszáma után!


-- 1. feladat:
CREATE DATABASE IF NOT EXISTS euroskills DEFAULT CHARACTER SET utf8 COLLATE utf8_hungarian_ci;

-- 3. feladat:
SELECT COUNT(*) as ermek FROM versenyzo WHERE pont >= 700;

-- 4. feladat:
SELECT DISTINCT orszagNev FROM orszag INNER JOIN versenyzo ON versenyzo.orszagId = orszag.id WHERE pont >= 1 ORDER BY orszagNev;

-- 5. feladat:
SELECT szakmaNev, COUNT(*) as 'versenyzok szama' FROM szakma INNER JOIN versenyzo ON szakma.id = versenyzo.szakmaId GROUP BY szakmaNev ORDER BY COUNT(*) DESC;

-- 6. feladat:
SELECT nev, orszagNev, szakmaNev, pont FROM versenyzo INNER JOIN szakma ON szakma.id = versenyzo.szakmaId INNER JOIN orszag ON orszag.id = versenyzo.orszagId ORDER BY pont DESC, nev LIMIT 25;
