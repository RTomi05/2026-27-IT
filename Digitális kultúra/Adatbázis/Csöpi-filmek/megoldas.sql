--2. feladat
SELECT szinesz FROM szereplo WHERE szinesz = szerep;

--3. feladat
SELECT (SUM(hossz)/60) as osszesen FROM film;

--4. feladat
SELECT szinesz, szerep FROM szereplo INNER JOIN stab ON stab.szereploid = szereplo.id INNER JOIN film ON stab.filmid = film.id WHERE cim = 'Hamis a baba';

--5. feladat
SELECT szinesz, COUNT(*) AS osszesen FROM szereplo GROUP BY szinesz HAVING COUNT(*) > 1 ORDER BY osszesen DESC;

--6. feladat
SELECT szinesz, szerep FROM szereplo INNER JOIN stab ON szereplo.id = stab.szereploid GROUP BY szereplo.id, szinesz, szerep HAVING COUNT(filmid) = 7;