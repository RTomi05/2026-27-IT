# SQL Gyakorló Adatbázis és Feladatsor

## Adatbázis séma és mintaadatok (SQL)

## 1. Egyszerű adatlekérdezések (1 tábla)

1. Listázd ki az összes ügyfél minden adatát az `ugyfelek` táblából!
SELECT * FROM ugyfelek;
2. Kérdezd le a termékek nevét és árát, az ár oszlopot pedig nevezd el `egysegar`-nak (`AS`)!
SELECT nev, ar as egysegar FROM termekek;
3. Listázd ki az ügyfelelek lakóhelyeit (`varos`) ismétlődések nélkül (`DISTINCT`)!ű
SELECT DISTINCT varos FROM ugyfelek;
4. Rendezd a termékeket ár szerint csökkenő sorrendbe (`ORDER BY`)!
SELECT nev from termekek ORDER BY ar DESC;
5. Jelenítsd meg a 3 legkorábban regisztrált ügyfél nevét és regisztrációs dátumát (`LIMIT`)!
SELECT nev FROM ugyfelek ORDER BY regisztracio_datuma LIMIT 3;
6. Számítsd ki minden terméknél a teljes készletértéket (`ar * keszlet`), és jelenítsd meg a termék neve mellett `keszletertek` néven!
SELECT nev, (ar*keszlet) as keszletertek FROM termekek;
7. Kérdezd le a rendelések azonosítóját, a rendelt mennyiséget és a rendelés dátumát, dátum szerint növekvő sorrendben!
SELECT rendeles_id,mennyiseg,rendeles_datuma FROM rendelesek ORDER BY rendeles_datuma;
8. Számold meg, hány ügyfél szerepel összesen az adatbázisban (`COUNT`)!
SELECT COUNT(*) as osszesen FROM ugyfelek;
9. Kérdezd le a termékek átlagárát, valamint a legolcsóbb és a legdrágább termék árát egyetlen lekérdezésben (`AVG`, `MIN`, `MAX`)!
SELECT AVG(ar), MIN(ar), MAX(ar) FROM termekek;
10. Csoportosítsd a termékeket kategória szerint (`GROUP BY`), és add meg, hány termék tartozik az egyes kategóriákba!
SELECT kategoria, COUNT(*) as osszesen FROM termekek GROUP BY kategoria;

---

## 2. Lekérdezések 2 táblából (JOIN)

1. Listázd ki minden rendelés azonosítóját, a rendelés dátumát és a megrendelő ügyfél nevét!
SELECT rendeles_id, rendeles_datuma, ugyfelek.nev FROM rendelesek INNER JOIN ugyfelek ON ugyfelek.ugyfel_id = rendelesek.ugyfel_id;
2. Jelenítsd meg minden rendeléshez a rendelt termék nevét és a rendelt mennyiséget!
SELECT termekek.nev, mennyiseg FROM termekek INNER JOIN rendelesek ON termekek.termek_id = rendelesek.termek_id;
3. Listázd ki azokat az ügyfeleket (név, város), akik már adtak le legalább egy rendelést (ismétlődések nélkül)!
SELECT DISTINCT nev, varos FROM ugyfelek INNER JOIN rendelesek ON ugyfelek.ugyfel_id = rendelesek.ugyfel_id;
# 4. Kérdezd le az összes ügyfél nevét és a rendeléseik azonosítóját – azokat az ügyfeleket is jelenítsd meg, akik még egyszer sem rendeltek (`LEFT JOIN`)!
SELECT u.nev, r.rendeles_id FROM ugyfelek u LEFT JOIN rendelesek r ON u.ugyfel_id = r.ugyfel_id;
5. Melyik termékekből nem rendeltek még egyetlen darabot sem? (Használj `LEFT JOIN`-t a `termekek` és `rendelesek` táblák között!)
SELECT termekek.nev FROM termekek LEFT JOIN rendelesek ON termekek.termek_id = rendelesek.termek_id WHERE rendelesek.rendeles_id IS NULL;
6. Számold meg, hogy az egyes ügyfelek hány rendelést adtak le összesen (ügyfél neve és a rendelések száma)!
SELECT ugyfelek.nev, COUNT(mennyiseg) as rendelesek_szama FROM ugyfelek INNER JOIN rendelesek ON ugyfelek.ugyfel_id = rendelesek.ugyfel_id GROUP BY ugyfelek.nev;
7. Listázd ki, hogy az egyes termékekből összesen hány darabot rendeltek eddig (termék neve és az összes rendelt mennyiség)!
8. Jelenítsd meg minden rendelésnél a rendelés azonosítóját, a termék nevét, egységárát, a rendelt mennyiséget és a tétel végösszegét (`ar * mennyiseg`)!
9. Kérdezd le a budapesti ügyfelek által leadott rendelések azonosítóját és dátumát!
10. Mely ügyfelek írtak megjegyzést a rendelésükhöz? Listázd ki az ügyfél nevét és a megjegyzés szövegét!

---

## 3. Lekérdezések mind a 3 táblából (többszörös JOIN)

1. Listázd ki minden rendeléshez a megrendelő ügyfél nevét, a rendelt termék nevét, a mennyiséget és a rendelés dátumát!
2. Jelenítsd meg minden rendelésnél az ügyfél nevét, a termék nevét, valamint a tétel teljes összegét (`ar * mennyiseg`)!
3. Listázd ki, hogy az egyes ügyfelek mely termékkategóriákból vásároltak (ügyfél neve, kategória – ismétlődések nélkül)!
4. Mely ügyfelek rendeltek „Elektronika” kategóriájú terméket? Add meg az ügyfél nevét és a termék nevét!
5. Számítsd ki ügyfelenként, hogy összesen mekkora értékben vásároltak eddig (ügyfél neve és teljes költés, csökkenő sorrendben)!
6. Listázd ki, hogy városonként összesen hány darab terméket rendeltek az ügyfelek!
7. Melyik termékeket rendelte meg „Kiss Anna”? Jelenítsd meg a termék nevét, kategóriáját és a rendelt mennyiséget!
8. Kérdezd le azokat a rendeléseket (ügyfél neve, termék neve, rendelés dátuma), ahol a megrendelt termék jelenleg nincs raktáron (`keszlet = 0`)!
9. Számítsd ki termékkategóriánként a teljes bevételt az eddigi rendelések alapján!
10. Listázd ki az összes ügyfelet, és ha volt rendelésük, jelenítsd meg a rendelt termék nevét és a rendelés dátumát is (aki nem rendelt, annál `NULL` szerepeljen)!

---

## 4. Szűrési feltételek gyakorlása (`WHERE`)

1. Listázd ki azokat a termékeket, amelyek ára **10 000 Ft felett** van!
2. Kérdezd le azokat az ügyfeleket, akik **Budapesten** élnek (`varos = 'Budapest'`)!
3. Jelenítsd meg azokat a termékeket, amelyek az **Irodaszer** kategóriába tartoznak **ÉS** a készletük legalább **50 darab**!
4. Listázd ki azokat az ügyfeleket, akik **Debrecenben VAGY Szegeden** laknak (használj `OR` vagy `IN` operátort)!
5. Kérdezd le azokat a termékeket, amelyek ára **5 000 Ft és 15 000 Ft között** van (`BETWEEN`)!
6. Listázd ki azokat a rendeléseket, amelyeket **2025. március 1. és 2025. május 31. között** adtak le!
7. Keresd meg azokat a termékeket, amelyek nevében szerepel az **„egér”** szó (`LIKE`)!
8. Listázd ki azokat az ügyfeleket, akiknek a neve **„K” vagy „S” betűvel kezdődik**!
9. Jelenítsd meg azokat az ügyfeleket, akiknek **nincs megadva az e-mail-címe** (`IS NULL`)!
10. Listázd ki azokat a rendeléseket, amelyekhez **tartozik megjegyzés** (`IS NOT NULL`), és a rendelt mennyiség **nagyobb mint 1**!