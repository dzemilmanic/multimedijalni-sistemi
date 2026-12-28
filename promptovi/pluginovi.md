# Promptovi za pluginove

## Vježba 1 — MS Pozdravna poruka

```
Početnik sam i pravim WordPress plugin u lokalnom XAMPP okruženju.
Napravi plugin „MS Pozdravna poruka" u jednom PHP fajlu.
Folder je ms-poruka, a glavni fajl je ms-poruka.php.
Dodaj WordPress zaglavlje plugina i registruj shortcode [ms_poruka].
Kada ga dodam na stranicu, treba da prikaže poruku:
„Dobro došli na vježbe iz Multimedijalnih sistema!"
Daj puni sadržaj fajla. Objasni gdje se plugin prepoznaje,
gdje se registruje shortcode i zašto njegova funkcija vraća rezultat pomoću return.
```

Postavljanje na GitHub:

```
Treba da postavim svoj WordPress plugin na GitHub, na svoju granu koja se zove ajsab-plugin.

Podaci:
Radim na Mac-u (macOS), a WordPress pokrećem lokalno preko PHP servera (php -S localhost:8000).
Plugin je u folderu: ~/Sites/wordpress/wp-content/plugins/ms-poruka
U folderu je jedan fajl: ms-poruka.php
Screenshot kako izgleda plugin je sačuvan kao plugin.png.
Repozitorij je već kloniran u: ~/multimedijalni-sistemi
Grana ajsab-plugin već postoji na GitHub-u.
U repozitoriju plugin treba da bude u folderu ms-poruka (ms-poruka/ms-poruka.php i ms-poruka/plugin.png).

Daj mi komande za Terminal kojima ću pushati ovo na GitHub.
```

## Vježba 2 — MS Najnovije objave

```
Napravi samostalni WordPress plugin „MS Najnovije objave“.
Folder je ms-najnovije, a glavni fajl je ms-najnovije.php.

Registruj shortcode [ms_najnovije broj="3"]. Neka pomoću WP_Query
prikaže samo objavljene objave, od najnovije prema najstarijoj,
kao listu naslova s linkovima. Podrazumijevani broj je 3.
Ako je atribut neispravan ili izvan raspona 1–10, koristi 3.
Ako nema objavljenih objava, prikaži razumljivu poruku.

Daj puni PHP fajl, pravilno obradi vrijednosti pri ispisu
i vrati prethodno stanje objave nakon upita uz wp_reset_postdata().
Objasni gdje se čita atribut, gdje se izvršava upit i kako
se za svaku objavu dobija link.
```

## Vježba 3 — MS Obavještenje

```
Napravi WordPress plugin „MS Obavještenje“ u folderu
ms-obavjestenje, s glavnim fajlom ms-obavjestenje.php.

U administraciji dodaj stranicu Podešavanja → MS Obavještenje.
Na njoj treba da postoje dva polja: naslov i poruka. Postavke
mijenja korisnik s pravom manage_options. Za registraciju i
čuvanje koristi WordPress Settings API, register_setting()
i settings_fields(). Obradi naslov i poruku pri unosu.

Shortcode [ms_obavjestenje] čita sačuvane vrijednosti pomoću
get_option() i prikazuje ih kao obavještenje na javnoj stranici.
Ako je poruka prazna, shortcode vraća prazan rezultat.
Pravilno obradi naslov i poruku pri ispisu.

Daj puni sadržaj fajla. Objasni koji dio pravi stranicu
s podešavanjima, koji čuva vrijednosti i koji ih prikazuje.
```

## Promptovi za ispravke

Nije bilo potrebe za ispravkama; sva tri plugina su proradila iz prvog pokušaja.
