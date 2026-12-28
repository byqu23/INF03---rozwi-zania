SELECT kod, nazwa, cena FROM kursy ORDER BY cena ASC;


SELECT nazwa FROM kursy;


INSERT INTO `uczestnicy` (`id_uczestnika`, `imie`, `nazwisko`, `wiek`) VALUES (NULL, 'Tadeusz', 'Wysocki', '36')



SELECT kursy.nazwa, COUNT(DISTINCT kursy_uczestnicy.id_uczestnika) AS Zapisanych FROM kursy LEFT JOIN kursy_uczestnicy ON kursy.kod = kursy_uczestnicy.kod_kursu GROUP BY kursy.kod, kursy.nazwa;
