-- A feladatok megoldására elkészített SQL parancsokat illessze be a feladat sorszáma után!


-- 1. feladat:
CREATE DATABASE IF NOT EXISTS nagykonyv DEFAULT CHARACTER SET utf8 COLLATE utf8_hungarian_ci;

-- 3. feladat:
SELECT DISTINCT nemzetiseg FROM szerzo WHERE nemzetiseg != 'magyar';

-- 4. feladat:
SELECT nev, 2005-szulEv as kor FROM szerzo WHERE halEv IS NULL;

-- 5. feladat:
SELECT nev, MIN(konyv.helyezes) as legjobb FROM szerzo INNER JOIN konyv ON szerzo.id = konyv.szerzoId WHERE nemzetiseg = 'magyar' GROUP BY nev ORDER BY legjobb;

-- 6. feladat:
SELECT nev, COUNT(cim) as konyvek FROM szerzo INNER JOIN konyv ON szerzo.id = konyv.szerzoId GROUP BY nev HAVING konyvek > 1 ORDER BY konyvek DESC, nev;
