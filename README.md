# Bryggeri1 – Egenutvecklat WordPress-tema

Ett responsivt, egenutvecklat WordPress-tema framtaget för det fiktiva företaget **Bryggeri1 Kafferosteri AB** i Sundsvall som en del av kursen _Webbutveckling för WordPress_ vid Mittuniversitetet (MIUN).

**Live-demo:** [https://studenter.miun.se/~rugr2500/writeable/](https://studenter.miun.se/~rugr2500/writeable/)

---

## Funktioner och teknisk uppbyggnad

- **Egenutvecklat tema från grunden** utan startteman eller sidbyggare, strukturerat enligt WordPress mallhierarki och kodstandard.
- **Dynamiska menyer** registrerade via `register_nav_menus()` (`main-menu`) i `functions.php`.
- **Anpassningsbar headerbild** via `add_theme_support( 'custom-header' )` med automatisk reservbild (`hero.gif`) på startsidan.
- **Utvalda bilder & titeltagg** via `add_theme_support( 'post-thumbnails' )` och `add_theme_support( 'title-tag' )`.
- **Widget-area i sidfoten** (`footer-widget-1`) registrerad via `register_sidebar()` för öppettider och kontaktinformation.
- **Anpassade sidmallar:**
  - `front-page.php` – Startsida med hero-sektion och produktkort för utvalda rostningar.
  - `index.php` – Nyhetsarkiv med kortrutnät, utvalda bilder, publiceringsdatum och utdrag.
  - `single.php` – Enskild nyhetsartikel med fullständig brödtext, utvald bild och tillbakalänk.
  - `page-om-oss.php` – Företagspresentation, medarbetarkort samt ett inbyggt HTML/PHP-kontaktformulär med bekräftelsemeddelande.
  - `page.php` – Standardsidmall för undersidor (t.ex. _Vårt kaffe_ och _Redovisning av AI-verktyg_).
- **Tillägg (Plugins) på publik server:**
  - _The SEO Framework_ – Hantering av meta-titlar och meta-beskrivningar.
  - _Koko Analytics_ – Integritetsvänlig besöksstatistik direkt i `wp-admin`.

---

## Filstruktur

```text
bryggeri1/
├── images/
│   ├── EL.webp
│   ├── JB.webp
│   ├── SH.webp
│   ├── favicon.png
│   ├── hero.gif
│   └── logo.webp
├── footer.php
├── front-page.php
├── functions.php
├── header.php
├── index.php
├── page-om-oss.php
├── page.php
├── README.md
├── single.php
└── style.css
```

## Författare

Utvecklat av rugr2500 – Mittuniversitetet, 2026.
