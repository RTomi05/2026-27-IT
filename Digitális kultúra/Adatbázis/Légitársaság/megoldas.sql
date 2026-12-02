--1. feladat
CREATE DATABASE IF NOT EXISTS legitars DEFAULT CHARACTER SET utf8 COLLATE utf8_hungarian_ci;

--2. feladat
SELECT honnan FROM utvonal WHERE hova = 'Budapest' ORDER BY honnan;

--3. feladat
SELECT DISTINCT hova FROM utvonal INNER JOIN kapcsolo ON kapcsolo.utvonalid = utvonal.id INNER JOIN jarat ON jarat.id = kapcsolo.jaratid WHERE honnan = 'Pozsony' AND foglalt < utasmax;

--4. feladat
SELECT hova, indul FROM utvonal INNER JOIN kapcsolo ON kapcsolo.utvonalid = utvonal.id INNER JOIN jarat ON jarat.id = kapcsolo.jaratid WHERE honnan = 'Budapest' ORDER BY indul LIMIT 1;

--5. feladat
SELECT jarat.id, indul, utasmax-foglalt as 'szabad helyek száma' FROM jarat INNER JOIN kapcsolo ON kapcsolo.jaratid = jarat.id INNER JOIN utvonal ON kapcsolo.utvonalid = utvonal.id WHERE honnan = 'Bécs' AND hova = 'London' ORDER BY utasmax-foglalt;

--6. feladat
SELECT hova FROM utvonal INNER JOIN kapcsolo ON kapcsolo.utvonalid = utvonal.id INNER JOIN jarat ON jarat.id = kapcsolo.jaratid WHERE honnan = 'Dubrovnik' ORDER BY erkezik-indul LIMIT 1;

--7. feladat
SELECT honnan, SUM(foglalt) FROM utvonal INNER JOIN kapcsolo ON kapcsolo.utvonalid = utvonal.id INNER JOIN jarat ON jarat.id = kapcsolo.jaratid GROUP BY honnan HAVING SUM(foglalt) > 2000;