--2. feladat
SELECT diaknev FROM vizsgazo WHERE evfolyam=12 AND osztaly="D" ORDER BY diaknev;

--3. feladat
SELECT evfolyam, osztaly, COUNT(*) as letszam FROM vizsgazo WHERE evfolyam=12 GROUP BY osztaly, evfolyam;

--4. feladat
SELECT DISTINCT tanar.nev FROM tanar INNER JOIN vizsgak ON tanar.id = vizsgak.tanarid WHERE vizsgak.vizsgatargy = 'angol nyelv';

--5. feladat
SELECT diaknev, evfolyam, osztaly FROM vizsgazo INNER JOIN vizsgak ON vizsgazo.id = vizsgak.vizsgazoid GROUP BY vizsgazo.id HAVING COUNT(*) > 3;