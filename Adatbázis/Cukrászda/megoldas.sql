--2. feladat
SELECT nev FROM suti WHERE dijazott AND tipus = 'torta' ORDER BY nev ASC;

--3. feladat
SELECT tipus, AVG(ertek) as atlag FROM suti INNER JOIN ar ON suti.id = ar.sutiid WHERE egyseg = 'db' GROUP BY tipus;

--4. feladat
SELECT nev, tipus FROM suti INNER JOIN ar ON suti.id = ar.sutiid INNER JOIN tartalom ON suti.id = tartalom.sutiid WHERE (tipus = 'pite' OR tipus = 'tortaszelet') AND mentes = 'L';

--5. feladat
SELECT egyseg as meret, nev, ertek as ar FROM suti INNER JOIN ar ON suti.id = ar.sutiid WHERE tipus = 'torta' ORDER BY meret, nev ASC;

--6. feladat
SELECT nev, tipus FROM suti INNER JOIN tartalom ON suti.id = tartalom.sutiid WHERE mentes = 'G' AND mentes = 'To';
--valami HAVING
--DE NINCS IS ILYEN