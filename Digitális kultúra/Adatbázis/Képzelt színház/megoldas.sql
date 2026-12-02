--2. feladat
SELECT bemutato, utolso
FROM darab
WHERE cim LIKE '%Traviata'
ORDER BY bemutato;

--3. feladat
SELECT cim
FROM darab
WHERE bemutato <= '2000-12-31' AND utolso >= '2000-12-31'; --ORDER BY bemutato ASC;

--VAGY

SELECT cim
FROM darab
WHERE '2000-12-31' BETWEEN bemutato AND utolso; --ORDER BY bemutato ASC;

--4. feladat
SELECT cim, nev
FROM darab
JOIN mufaj ON darab.mufajid = mufaj.id
ORDER BY DATEDIFF(darab.utolso, darab.bemutato) DESC
LIMIT 1;

--5. feladat
SELECT DISTINCT cim, mufaj.nev
FROM darab
JOIN mufaj ON darab.mufajid = mufaj.id
WHERE (mufaj.nev = 'opera' OR mufaj.nev = 'operett')
AND cim LIKE '%asszony%';

--6. feladat
SELECT cim
FROM darab
WHERE hanyszor > 
	(SELECT hanyszor FROM darab WHERE cim = "Szabadon foglak");