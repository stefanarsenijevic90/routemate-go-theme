# Changelog

## 3.14.4
- 404 stranica se vidi i preko preview linka i kad si prijavljen (ranije samo kad je sajt javan).

## 3.14.3
- 404 stranica kao ekran „Payment failed“ (dizajner), sa drugom ikonicom i tekstom.

## 3.14.2
- Checkout: kvačica za uslove poravnata sa tekstom.
- Kad je sajt javan, nepostojeća adresa prikazuje „Page not found“ umesto Coming Soon.

## 3.14.1
- Komentari isključeni svuda (recenzije proizvoda ostaju po WooCommerce podešavanju).
- Footer na telefonu: pravni linkovi u mreži 2×2.
- Pravne stranice: razmak posle liste.

## 3.14.0
- Redni brojevi porudžbina od 1001, za porudžbine napravljene dok je „Sajt je javan“.

## 3.13.0
- Pravne stranice (Terms, Returns, Shipping, nova Privacy) se prave kao draft; linkovi u footeru se vide kad su objavljene.
- Checkout: obavezna saglasnost sa uslovima (kad je Terms objavljen).
- Settings → Reading: „Sajt je javan“ gasi Coming Soon.
- Stranica proizvoda do 767 px: bez strelica na slici (lista se prstom).
- „Fast 2 day shipping“ → „Fast shipping“ (usklađeno sa Shipping Policy).

## 3.12.2
- Potvrda porudžbine: nova rezervna slika uređaja.

## 3.12.1
- Potvrda porudžbine: nove slike uređaja za vozila i ljubimce.

## 3.12.0
- Galerija proizvoda po v241: slike iz WooCommerce Product gallery, sa thumbnail-ovima i alt tekstovima.
- Senke uređaja na /home/ prilagođene novim slikama.

## 3.11.0
- Cloudflare Turnstile za prijavu, registraciju, reset lozinke, promenu mejla i wp-login.php (ključevi u wp-config.php).

## 3.10.0
- Panel: tab „Subscriptions“ (samo vizuelno, prazno stanje).
- Ograničenje slanja mejlova i po primaocu, ne samo po IP adresi.

## 3.9.4
- Razmak slova -0.2px za text style 24px/28px 600.

## 3.9.3
- Stranica plaćanja porudžbine (order-pay) u rasporedu checkout-a.
- Panel: fokus u prozorima, klik sa strane ne zatvara prozor, sivi hover na poljima, poruke o uspehu kao kratko obaveštenje.

## 2.6.0
- Potvrda porudžbine: nova animacija iz dizajnerovog fajla (uređaji staju jedan po jedan).

## 2.5.1
- Popup „Your included plan“ (39:8999), pozicije orbite i mere „Order details“ po Figmi; detalji porudžbine na stranici naloga.
- Potvrda porudžbine: animacija uređaja (kupljeni staju napred).
- "Order details" po dizajnu (184:12289): prozor na potvrdi i stranica porudžbine u nalogu.

## 2.4.2
- Checkout na telefonu: Apple Pay i Google Pay jedan pored drugog, kao u dizajnu.

## 2.4.1
- Apple Pay / Google Pay dugmad zaobljena po dizajnu.

## 2.4.0
- Checkout po Figmi (34:2302), sa Stripe poljima u stilu dizajna; "Order confirmed", "Payment failed" i prozor "Order details".
- Stranice sa malo sadržaja (potvrda, neuspela uplata, obične stranice, prazna kategorija) pune ekran i sadržaj je centriran po vertikali.

## 2.3.3
- Korpa se osvežava bez reload-a (količina, brisanje, promo kod); nema poruke "Cart updated". Promo kod: obaveštenje po dizajnu.
- Ispravka: posle uploada teme više ne ostaje stari CSS u kešu.

## 2.3.2
- Stranica proizvoda: umesto zelene poruke popup "Added to cart" po dizajnu.
- Prazna korpa: sadržaj centriran po vertikali između headera i footera.
- Korpa: Apple Pay / Google Pay (Stripe) ispod dugmeta Checkout.
- Broj na ikoni korpe u headeru više nije crven, nego plav (odstupanje od Figme, po dogovoru).

## 2.3.1
- Stranice sa malo sadržaja (npr. prazna korpa) pune ekran do footera: 100svh minus header, uz 100vh kao rezervu.

## 2.3.0
- Korpa i prazna korpa po Figmi (34:2303, 39:7139). Stranica Cart sada koristi [rmg_cart] iz teme.

## 2.2.1
- Polje "Tekst na kartici" premešteno u Product data → Advanced (tab General je skriven kod proizvoda sa varijacijama).

## 2.2.0
- Shop i kategorije po Figmi 39:11754: grid i list prikaz, "View details" vodi na proizvod, baner paketa. Quick view nije urađen.
- Novo polje proizvoda "Tekst na kartici" (General); prazno = prva rečenica kratkog opisa.

## 2.1.2
- Contact Forms opet otvara listu formi (tema je usput postavljala formu kao "trenutnu").
- Editor Contact stranice izgleda kao sajt: header, forma, footer. Menja se samo tekst.

## 2.1.1
- Header po komponenti 36:2982: Products meni sa karticama, mobilni meni, hover linija, boja značke korpe.
- Footer: 8 kartica plaćanja iz dizajna (proveriti pre javnog puštanja shopa).
- Header, footer i sadržaj: širine 1120 (≤1279) i 800 (≤1023) po Figmi; razmaci u meniju i kod linije.
- Footer: visina reda sa karticama, raspored na tabletu. Mobilne ikone 20px. Chevron i label poruke.

## 2.1.0
- Contact stranica: šablon `page-contact.html`, pattern "Contact (all sections)" (zaključana struktura), draft stranica `contact`.
- Contact Form 7 forma "RouteMate GO Contact" sa Flamingo podešavanjima; dva HTML mejla (`inc/mail/`), PNG logo.
- Header: aktivna stranica plavim slovima, meni uz desnu stranu, linija pre ikona (Figma 188:12569).
