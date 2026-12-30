# Promptovi za projekat „Filmski festival“

## 1. Plugin „Program festivala“

```
Početnik sam i pravim WordPress plugin na Mac-u. WordPress radi lokalno
preko PHP servera na http://localhost:8000/wordpress.

Napravi plugin „Program festivala“ za festival kratkih filmova.
Folder je program-festivala, a glavni fajl je program-festivala.php.

Plugin treba da u administraciju doda meni Filmovi. Za svaki film
treba omogućiti unos:
- naslova i opisa,
- plakata kao istaknute slike,
- žanra (npr. dokumentarni, animirani, igrani) kao taksonomije,
- trajanja u minutima kao posebnog polja u meta boxu,
- videa koji se dodaje u sadržaj filma kroz WordPress editor.

Filmovi i žanrovi treba da imaju svoje javne adrese, da bi ih tema
kasnije mogla prikazati (program, stranica žanra, stranica filma).
Trajanje sačuvaj kao post meta, pravilno ga provjeri i obradi pri
unosu, i zaštiti čuvanje nonce-om i provjerom prava korisnika.

Daj puni sadržaj fajla. Na kraju jasno napiši:
- naziv tipa sadržaja (post type),
- naziv taksonomije za žanr,
- meta ključ za trajanje,
jer će mi trebati kad budem pravila temu.
Objasni i šta da uradim poslije aktivacije da adrese filmova rade.
```

Nazivi iz plugina:

| Šta | Naziv |
|---|---|
| Tip sadržaja | `pf_film` |
| Taksonomija za žanr | `pf_zanr` |
| Meta ključ za trajanje | `_pf_trajanje` |

## Evidencija testova — plugin

- Plugin aktiviran, meni Filmovi se pojavio.
- Permalinks podešeni na `/%postname%/` (sačuvano dva puta).
- Žanrovi: Dokumentarni, Animirani, Igrani.
- Uneseni filmovi:

| Film | Žanr | Trajanje | Plakat | Video |
|---|---|---|---|---|
| Zečja avantura | Animirani | 10 min | da | da (YouTube) |
| Grad koji ne spava | Dokumentarni | 18 min | da | da |
| Tragovi u snijegu | Dokumentarni | 22 min | da | ne |

- Nakon ponovnog otvaranja filmova žanr i trajanje ostaju sačuvani.
- Adrese `/filmovi/`, `/filmovi/<film>/` i `/zanr/<zanr>/` vraćaju stranicu (200).

## Promptovi za ispravke

Nije bilo potrebe za ispravkama.
