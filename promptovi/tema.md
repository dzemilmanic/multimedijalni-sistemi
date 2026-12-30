# Promptovi za temu „Filmski festival“

## 1. Tema

```
Plugin „Program festivala“ radi. Sada napravi novu WordPress temu
„Filmski festival“ u folderu filmski-festival, koja prikazuje podatke iz plugina.

Nazivi iz plugina:
- tip sadržaja: pf_film (arhiva na /filmovi/)
- taksonomija za žanr: pf_zanr (adrese /zanr/<naziv>/)
- meta ključ za trajanje u minutima: _pf_trajanje
- plakat je istaknuta slika (featured image)
- video je u sadržaju filma, dodat kroz blok editor

Tema treba da ima ove prikaze:
1. Početna stranica (front-page.php): naziv festivala, kratak uvod
   i dugme „Pogledaj program“ koje vodi na /filmovi/.
2. Program festivala (archive-pf_film.php): kartice s plakatom,
   naslovom, žanrom i trajanjem. Klik na karticu otvara stranicu filma.
   Iznad kartica prikaži linkove do svih žanrova.
3. Stranica žanra (taxonomy-pf_zanr.php): iste kartice, samo filmovi
   iz odabranog žanra, uz naziv žanra i linkove do ostalih žanrova.
4. Stranica filma (single-pf_film.php): naslov, plakat, žanr, trajanje,
   opis i video ako je dodat.

Na širokom ekranu kartice idu u tri kolone, a na uskom u jednu.
Film bez plakata treba da zadrži čitljiv naslov i ispravan link.
Film bez trajanja ili žanra ne smije prikazati grešku ni prazne oznake.

Pravilno obradi sve vrijednosti pri ispisu. Daj puni sadržaj svakog
fajla (style.css, functions.php, header.php, footer.php, index.php
i fajlovi za prikaze iznad). Objasni koji fajl WordPress koristi
za koji prikaz.
```

## Evidencija testova — tema

| # | Provjera | Rezultat | Screenshot |
|---|---|---|---|
| 1 | Početna: naziv festivala, uvod, dugme „Pogledaj program“ | OK | `screenshots/tema-1-pocetna.png` |
| 2 | Program: linkovi do žanrova, kartice u tri kolone | OK | `screenshots/tema-2-program.png` |
| 3 | Žanr Dokumentarni: samo dva dokumentarna filma | OK | `screenshots/tema-3-zanr-dokumentarni.png` |
| 4 | Film s videom: naslov, plakat, žanr, trajanje, opis, YouTube video | OK | `screenshots/tema-4-film-s-videom.png` |
| 5 | Film bez videa: prikaz bez praznog prostora i greške | OK | `screenshots/tema-5-film-bez-videa.png` |
| 6 | Program na uskom ekranu (iPhone): kartice u jednoj koloni | OK | `screenshots/tema-6-program-uzak-ekran.png` |

## Promptovi za ispravke

Nije bilo potrebe za ispravkama.
