A feladatok megoldására elkészített SQL parancsokat illessze be a feladat sorszáma után!


1. feladat:
CREATE DATABASE IF NOT EXISTS teke DEFAULT CHARACTER SET utf8 COLLATE utf8_hungarian_ci;

3. feladat:
SELECT versenyzok.nev FROM versenyzok WHERE korcsop = 'A' ORDER BY versenyzok.nev;

4. feladat:
SELECT DISTINCT versenyzok.rajtszam FROM versenyzok INNER JOIN eredmenyek ON versenyzok.rajtszam = eredmenyek.versenyzo WHERE ures > 0;

5. feladat:
SELECT versenyzok.nev, AVG(eredmenyek.tarolas) as atlagpont FROM versenyzok INNER JOIN eredmenyek ON eredmenyek.versenyzo = versenyzok.rajtszam GROUP BY versenyzok.nev ORDER BY atlagpont DESC;

6. feladat:
SELECT egyesuletek.nev FROM egyesuletek INNER JOIN versenyzok ON egyesuletek.id = versenyzok.egyid GROUP BY egyesuletek.nev ORDER BY COUNT(*) DESC LIMIT 1;

7. feladat:
SELECT versenyzok.nev, SUM(eredmenyek.teli + eredmenyek.tarolas) as eredmeny, SUM(eredmenyek.tarolas) as tarolas, SUM(eredmenyek.ures) as ures FROM versenyzok INNER JOIN eredmenyek ON eredmenyek.versenyzo = versenyzok.rajtszam WHERE versenyzok.korcsop = 'B' GROUP BY versenyzok.nev ORDER BY eredmeny DESC, eredmenyek.tarolas DESC, eredmenyek.ures;
