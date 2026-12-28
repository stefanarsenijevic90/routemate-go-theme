# RoutemateGO Coming Soon – block tema v1.0.1

Privremena Coming Soon tema. Bez page buildera, bez JS-a na frontu, jedan CSS fajl + Geist (self-hosted, variable woff2).

## Instalacija
Appearance → Themes → Add New → Upload → `routemate-go-coming-soon.zip` → Activate.

Na aktivaciji tema sama:
- napravi stranicu **Coming Soon** sa zaključanim sadržajem (ako je već nema),
- postavi je kao početnu (Settings → Reading → Static page).

## Šta writer (uloga Editor) može
Pages → Coming Soon → klik na tekst i izmena: logo, oznaka "Coming soon", naslov, opis, tekst i link dugmeta, potpis u dnu.
- Da sakrije dugme / oznaku / opis: obriše ceo tekst tog elementa (prazan element se ne prikazuje).
- Ne može da dodaje, briše ili pomera blokove, menja boje, veličine ni CSS. Ako to ipak pokuša preko API-ja, snimanje se odbija.
Admin (edit_theme_options) ima pun editor.

## Coming soon režim
Neulogovani posetioci sa bilo koje URL adrese idu (302) na početnu. Izuzeci: početna, robots.txt, sitemap, Privacy Policy stranica.
Isključivanje: `add_filter( 'rmg_coming_soon_redirect', '__return_false' );`

## Dizajn (Figma: RoutemateGO 1.0)
- Font: Geist, rampa H1 72/80 · H2 60/72 · H3 48/60 · H4 36/44 · Paragraph L 18/28 · Subtitle 20/28 · Caption M 12/16. Naslov: 36 → 48 → 60 → 72 po breakpointima (600/900/1200).
- Boje: #111111 primary, #4b4b4b secondary, #727272 tertiary, #f3f3f3 / #e8e8e8 pozadine, #00000033 border, #10b978 success, #fbbf24 warning.
- Dugmad: Large 64px (mobilni Medium 56px), radius 999, Geist Medium 16.
- Pozadina: stilizovana mapa (SVG) + zelene tačke lokacija, po uzoru na splash ekran.

## Shop (v2.0.0)

Traži WordPress 7.1+ i aktivan WooCommerce. Testirano na WP 7.1 sa poslednjim WooCommerce-om; Stripe nije testiran.

- Coming Soon početna je nepromenjena. Ulogovani korisnici vide shop, posetioci se i dalje preusmeravaju na Coming Soon.
- Header, footer, product page: `inc/shop.php`, `assets/css/shop.css`, `assets/js/shop.js`.
- Kartice paketa: globalni atribut **Starter package** (slug `starter-package`). Paket bez cene je zasivljen.
- „How it works“ je polje *Description* proizvoda (numerisana lista). Kratak opis je tekst ispod naslova.
- Tamni header preko tamne sekcije: sekciji dodaj CSS klasu `rm-dark`. Za stranicu koja uvek ima tamni header u templejtu zameni deo `header` sa `header-dark`.
- Boje iz Figme: `tools/SYNC.md`.
- Pre lansiranja: ugasiti preusmerenje (filter `rmg_coming_soon_redirect`), popuniti linkove za Facebook/Instagram, povezati newsletter (trenutno isključen).
- Shop arhiva, korpa, checkout i nalog imaju samo osnovni stil (dizajn još ne postoji ili nije urađen do kraja).
