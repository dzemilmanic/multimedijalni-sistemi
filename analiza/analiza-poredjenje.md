# Poređenje tema: Car Dealer WDA i mirela-tema-ai

Vežba iz predmeta Multimedijalni sistemi, grana `mirela-tema`.

- **Car Dealer WDA** (verzija 1.0.5, autor WpDevArt) je originalna tema sa wordpress.org.
- **mirela-tema-ai** (verzija 1.0.0) je tema koju je generisao AI na osnovu screenshotova početne strane originalne teme.

Postupak:
1. Originalna tema je instalirana i aktivirana, a zatim su napravljeni screenshotovi početne strane.
2. Na osnovu screenshotova napravljen je spisak funkcionalnosti koje se vide.
3. Na osnovu tog spiska generisan je kod nove teme.
4. Nova tema je instalirana, pa su obe teme poređene po izgledu i po kodu.

---

## 1. Vizuelno poređenje početne strane

Obe teme su poređene sa istim sadržajem. U novu temu nisu ubačene fotografije automobila.

### Isto

| Deo strane | Šta se poklapa |
|---|---|
| Font | Alegreya u obe teme |
| Gornja traka | Telefon i email levo, 7 ikonica društvenih mreža u kvadratićima desno |
| Header | Naziv sajta crvenom bojom sa razmakom između slova, meni, lupa za pretragu, dugme sa crvenim okvirom |
| Hero, raspored | Tri dela sa dijagonalnim ivicama pod istim uglom |
| Hero, tekst | Zlatni kurziv, beli naslov, crveni podnaslov, opis, dva dugmeta (okvir + puno) |
| Naslov sekcije | Mali natpis, veliki naslov i tanka linija ispod |
| Poziv na akciju | Pola-pola: slika levo, sivo polje desno sa naslovom, tekstom i dugmetom |
| Kartica članka | Zlatni naslov, datum, izvod, link sa strelicom |
| Footer | Prelaz u obliku slova „V” iz crne u sivu, centriran tekst autorskih prava |

### Razlike

| Deo strane | Car Dealer WDA | mirela-tema-ai |
|---|---|---|
| Fotografije | Automobili sa strane, fotografija u sredini, slika u CTA sekciji | Tamni prelivi dok se slike ne ubace u Customizeru |
| Jezik | Engleski („Get consult”, „Read more”) | Srpski („Zakaži konsultacije”, „Pročitaj više”) |
| Ikonice mreža | Obrisne (outline) | Pune |
| Header pri skrolovanju | Nije sticky | Sticky (može da se isključi) |
| Format datuma | „8 decembra, 2026” | „8. decembra 2026.” (format iz podešavanja WordPressa) |
| Tekst u CTA bloku | Uži | Širi, ide skoro do desne ivice |
| Footer tekst | „All rights reserved. Car Dealer WDA Powered by WordPress.” | „© 2026 Multimedijalni sistemi. Sva prava zadržana. Tema: Mirela Tema AI · Pokreće WordPress” |

---

## 2. Količina koda

| | Car Dealer WDA | mirela-tema-ai |
|---|---|---|
| Ukupno fajlova | 130 | 23 |
| PHP | 63 fajla, ~9.800 linija | 20 fajlova, ~1.200 linija |
| CSS | 11 fajlova, ~13.500 linija (od toga ~6.400 Font Awesome) | 1 fajl, ~770 linija |
| JavaScript | 3 fajla, ~330 linija | 1 fajl, ~100 linija |
| Slike | 44 (demo slike i sličice za izbor rasporeda) | 1 (`screenshot.png`) |
| Fontovi u temi | 8 (Font Awesome) | 0 (inline SVG ikonice) |
| Opcije u Customizeru | 346 | 40 |
| Veličina | 3,8 MB | 0,75 MB (od toga ~0,6 MB je `screenshot.png`) |

Original ima oko 8 puta više PHP koda i oko 9 puta više opcija. Najveći deo te razlike nije u onome što se vidi na početnoj strani. Pravi ga:
- WooCommerce podrška;
- desetine opcija za boje i veličine slova;
- više rasporeda headera i footera;
- admin strana „Getting Started” i reklame za premium verziju.

---

## 3. Organizacija koda

### Car Dealer WDA

```
inc/
  admin/                 podrazumevane vrednosti (1.628 linija), sanitizacija
  customizer/
    sections/            12 fajlova, po jedan za svaku grupu opcija
    custom-controls.php  sopstvene kontrole (izbor rasporeda sličicom)
    js/, css/            skripta i stil za sam Customizer
  front-end/             breadcrumbs, fontovi, walker menija, WooCommerce
  block-patterns/        1 blok-pattern (Call to Action)
  getting-started/       admin strana i obaveštenje sa preporukama pluginova
assets/css/admin/wpdevart-theme-styles.php   PHP koji generiše CSS iz opcija
template-parts/
  header/                3 rasporeda headera + gornja traka
  footer/                6 rasporeda footera
  partials/              2 varijante banera, CTA, članci, pretraga, Woo kategorije
  content/, sidebar/
```

### mirela-tema-ai

```
inc/
  customizer.php         sve opcije u jednom nizu, registruju se u petlji
  template-tags.php      pomoćne funkcije (ikonice, kontakt, naslov sekcije, meta)
template-parts/
  front/                 hero, CTA, najnoviji članci
  content-card.php, content-none.php, page-header.php
assets/js/main.js
style.css                ceo CSS na jednom mestu
```

### Razlike u pristupu

| Tema | Car Dealer WDA | mirela-tema-ai |
|---|---|---|
| Opcije u Customizeru | Za svaku opciju poseban `add_setting` i `add_control` poziv (346 puta) | Jedan niz od 40 opcija koji se registruje u petlji. Nova opcija je jedan red, ali nema prilagođenih kontrola |
| CSS iz opcija | Poseban PHP fajl generiše CSS za skoro svaki element | CSS promenljive menjaju samo dve boje |
| JavaScript | jQuery | Čist JavaScript, bez biblioteka |
| Ikonice | Ceo Font Awesome (CSS + 8 fontova, ~1,2 MB) | 12 SVG ikonica direktno u PHP-u |
| Prefiks funkcija | `wpdevart_car_dealer_wda_` | `mirela_` |

---

## 4. Funkcionalnosti

### Imaju obe teme

- Gornja traka sa telefonom, emailom i istih 7 društvenih mreža
- Header sa logom, menijem, dugmetom i iskačućom pretragom
- Mobilni meni
- Hero sa dva dugmeta, CTA sekcija i najnoviji članci, sve podesivo u Customizeru
- Footer widgeti, bočna traka, komentari, 404 i stranica pretrage
- Skip link i poštovanje podešavanja „manje animacija” u sistemu

### Ima Car Dealer WDA, a mirela-tema-ai nema

| Funkcionalnost | Napomena |
|---|---|
| WooCommerce podrška | Prodavnica, korpa i nalog u headeru, „shop by category”, posebna bočna traka, 64 opcije |
| Rotirajući podnaslov u baneru | Do 4 teksta koji se smenjuju. Sa screenshotova se nije videlo, pa nije ni generisano |
| 4 slike + pozadina u baneru, 2 varijante banera | U novoj temi 3 slike i jedna varijanta |
| 3 rasporeda headera, 6 rasporeda footera, rasporedi gornje trake | U novoj temi po jedan |
| Bočna traka levo, desno ili bez nje | U novoj temi samo desno, i to samo na članku |
| Izbor Google fontova i veličina slova za tekst i naslove H1–H6 | U novoj temi fiksiran Alegreya |
| Boja i preliv za skoro svaki element | U novoj temi samo 2 boje |
| Breadcrumbs (putanja stranice) | Nema |
| Dugme „nazad na vrh” | Nema |
| Podmeni na mobilnom sa dugmetom za otvaranje | U novoj temi su podmeniji na mobilnom uvek otvoreni |
| Fokus zaključan unutar pretrage pri kretanju tasterom Tab | U novoj temi se pretraga zatvara na Esc, ali Tab može izaći iz nje |
| Opcije za blog, pretragu, članak, stranicu, 404, komentare i paginaciju | Nema |
| Blok-pattern „Call to Action” za editor | Nema |
| Admin strana „Getting Started” i reklame za premium | Nema, namerno |
| Demo slike u temi | Nema |

### Ima mirela-tema-ai, a Car Dealer WDA nema

| Funkcionalnost | Napomena |
|---|---|
| Sticky header sa senkom (može da se isključi) | U originalu postoji samo neiskorišćena opcija u skripti mobilnog menija |
| Animacija sekcija pri skrolovanju | Original animira samo tekst u baneru |
| Svi tekstovi na srpskom | Original je na engleskom, a folder `languages` mu je prazan |
| Lokacija za meni u footeru | Original ima samo glavni meni |
| Uključivanje i isključivanje hero sekcije | Original može da isključi CTA i članke, ali ne i baner |
| Bez jQuery-ja i Font Awesome-a | Manje fajlova za učitavanje |

---

## 5. Zaključak

Nova tema pokriva ono što se vidi na početnoj strani originala, i to izgleda gotovo isto kao original. Najveća vizuelna razlika su fotografije, koje se ubacuju u Customizeru.

Original je kompletan proizvod za objavljivanje. Ima mnogo više opcija, više rasporeda, WooCommerce i izbor fontova, ali zato ima oko 8 puta više koda i oko 5 puta veću veličinu.

Nova tema ima kraći kod koji je lakše čitati, ali manje mogućnosti. Rotirajući podnaslov u baneru jedina je funkcionalnost početne strane koju AI nije mogao da prepozna, jer se sa statičnih screenshotova ne vidi.
