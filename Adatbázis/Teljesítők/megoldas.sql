--2. feladat
SELECT teljesites.nev FROM teljesites WHERE teljesites.nevelotag = 'ifj.';

--3. feladat
SELECT teljesites.nev, telepules.nev, telepules.orszag FROM teljesites INNER JOIN telepules ON teljesites.telepulesid = telepules.id WHERE (megye IS NULL OR megye='') AND YEAR(datum) < 1990;

--4. feladat
SELECT telepules.nev, MIN(teljesites.datum) as elso_adat FROM telepules INNER JOIN teljesites ON teljesites.telepulesid = telepules.id GROUP BY telepules.id, telepules.nev;

--5. feladat
SELECT teljesites.nev, teljesites.szulev, COUNT(*) as hanyszor FROM teljesites GROUP BY teljesites.nev, teljesites.szulev ORDER BY hanyszor DESC LIMIT 1;

--6. feladat
SELECT teljesites.nev, (2018-teljesites.szulev) as eletkor FROM teljesites WHERE year(datum) = 2018 AND 2018-teljesites.szulev > 60;

--7. feladat
SELECT telepules.nev, teljesites.nev, teljesites.datum FROM telepules INNER JOIN teljesites ON telepules.id = teljesites.telepulesid WHERE megye = 'Heves' ORDER BY telepules.nev, teljesites.nev;


--2. feladat
SELECT teljesites.nev FROM teljesites WHERE teljesites.nevelotag = 'ifj.';

--3. feladat
SELECT teljesites.nev, telepules.nev, telepules.orszag FROM teljesites INNER JOIN telepules ON teljesites.telepulesid = telepules.id WHERE (telepules.megye IS NULL OR telepules.megye = '') AND YEAR(datum) < 1990;

--4. feladat
SELECT telepules.nev, MIN(teljesites.datum) as elso_teljesites FROM telepules INNER JOIN teljesites ON telepules.id = teljesites.telepulesid GROUP BY telepules.nev;

--5. feladat
SELECT teljesites.nev, teljesites.szulev, COUNT(*) as osszesen FROM teljesites INNER JOIN telepules ON teljesites.telepulesid = telepules.id GROUP BY teljesites.nev, teljesites.szulev ORDER BY osszesen DESC LIMIT 1;

--6. feladat
SELECT teljesites.nev,(2018-szulev) as eletkor FROM teljesites INNER JOIN telepules ON teljesites.telepulesid = telepules.id WHERE YEAR(datum) = 2018 AND (2018-teljesites.szulev) > 60;

--7. feladat
SELECT telepules.nev, teljesites.nev, teljesites.datum FROM telepules INNER JOIN teljesites ON telepules.id = teljesites.telepulesid WHERE megye = 'Heves' ORDER BY telepules.nev, teljesites.nev;