CREATE TABLE ugyfelek (
    ugyfel_id INT PRIMARY KEY,
    nev VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    varos VARCHAR(50) NOT NULL,
    regisztracio_datuma DATE NOT NULL
);

CREATE TABLE termekek (
    termek_id INT PRIMARY KEY,
    nev VARCHAR(100) NOT NULL,
    kategoria VARCHAR(50) NOT NULL,
    ar INT NOT NULL,
    keszlet INT NOT NULL
);

CREATE TABLE rendelesek (
    rendeles_id INT PRIMARY KEY,
    ugyfel_id INT NOT NULL,
    termek_id INT NOT NULL,
    mennyiseg INT NOT NULL,
    rendeles_datuma DATE NOT NULL,
    megjegyzes VARCHAR(200),
    FOREIGN KEY (ugyfel_id) REFERENCES ugyfelek(ugyfel_id),
    FOREIGN KEY (termek_id) REFERENCES termekek(termek_id)
);