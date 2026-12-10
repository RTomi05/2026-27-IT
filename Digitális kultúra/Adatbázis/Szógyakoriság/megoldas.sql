--2. feladat
SELECT szoto FROM szavak WHERE szofaj = 'ige' AND gyakori >= 500000;

--3. feladat
SELECT szoto, gyakori FROM szavak WHERE szofaj = 'mn' AND szoto LIKE 'br%';

--4. feladat
SELECT szoto FROM szavak WHERE szofaj = 'hsz' ORDER BY gyakori DESC LIMIT 10;

--5. feladat
SELECT szofaj, COUNT(*) as darab FROM szavak GROUP BY szofaj;

--6. feladat
SELECT szoto FROM szavak GROUP BY szoto HAVING COUNT(szofaj) >= 3;