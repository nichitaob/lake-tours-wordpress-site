# Malivâsla — Lake Arin Kayak & Boat Tours

<table>
  <tr>
    <td width="76%" valign="top">
      <img src="docs/screenshots/home-hero-desktop.jpg" alt="Malivâsla homepage desktop hero" width="100%">
    </td>
    <td width="24%" valign="top">
      <img src="docs/screenshots/home-hero-mobile.jpg" alt="Malivâsla homepage mobile hero at 375 px" width="100%">
    </td>
  </tr>
</table>

[Open in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/nichitaob/lake-tours-wordpress-site/main/blueprint-web.json) ? [Open the visual guide](https://nichitaob.github.io/lake-tours-wordpress-site/design/index.html)

An editorial WordPress redesign for **Malivâsla**, a guided kayak and wooden rowing boat operator on Lake Arin (May–September). Built around a *quiet morning on the lake* visual system—deep forest green, warm mist paper, sunset-kayak orange accents, local variable typography, an illustrated SVG lake map, and subtle GSAP + Lenis motion—while preserving full SEO migration discipline and consent-gated conversion tracking.

## What it solves

- **Books in under a minute on mobile:** Visitors pick a tour, adjust group size with live EUR pricing, and submit a prefilled booking request straight from their phone without friction.
- **Tracks real booking value responsibly:** Google Analytics 4 (`generate_lead`) and Google Ads conversion events fire only after explicit visitor consent, letting the operator see which campaigns bring bookings.
- **Protects search rankings during a redesign:** Ten legacy URLs forward via permanent `301` redirects to clean English routes, backed by unique titles, meta descriptions, `robots.txt`, and `/wp-sitemap.xml`.
- **Turns every route into its own sales page:** Each of the five tours (€13–€23 per person; private charter €130 flat for up to eight guests) includes its own route map, itinerary, packing list, weather policy, slideshow, and live price calculator.

## Main Booking Flow

![Interactive booking flow from homepage and Lake Arin map to confirmed booking request](docs/booking-flow.gif)

## Key Screens

<table>
  <tr>
    <td width="50%" valign="top">
      <strong>Individual Tour Page (Sunset Boat Tour)</strong><br>
      <img src="docs/screenshots/tour-desktop.jpg" alt="Sunset Boat Tour detail page with route map and live estimator" width="100%">
    </td>
    <td width="50%" valign="top">
      <strong>Prefilled Booking Request &amp; Pier Guide</strong><br>
      <img src="docs/screenshots/form-desktop.jpg" alt="Prefilled booking request form with live total and pier directions" width="100%">
    </td>
  </tr>
  <tr>
    <td width="50%" valign="top">
      <strong>Filterable Photo Gallery</strong><br>
      <img src="docs/screenshots/gallery-desktop.jpg" alt="Filterable Lake Arin photo gallery with lightbox viewer" width="100%">
    </td>
    <td width="50%" valign="top">
      <strong>About, Guides &amp; Safety Standards</strong><br>
      <img src="docs/screenshots/about-desktop.jpg" alt="About Malivâsla guides and safety equipment section" width="100%">
    </td>
  </tr>
</table>

<details>
<summary>Full homepage &amp; mobile captures</summary>
<br>
<img src="docs/screenshots/home-desktop.jpg" alt="Full desktop homepage" width="72%">
<img src="docs/screenshots/home-mobile.jpg" alt="Full mobile homepage" width="24%">
</details>

## Tech Stack

- **CMS & Builder:** WordPress (PHP 8.3), Hello Elementor, Elementor Free (15 pages + 2 journal posts seeded automatically via `blueprint.json`).
- **Custom Plugin (`mal/`):** Shared editorial layout, custom `mal_request` booking post type with server-side validation, 10 exact `301` redirects (`mal/redirects.json`), `/wp-sitemap.xml`, `/robots.txt`, consent-gated GA4/Ads snippet, and public GET page caching.
- **Typography & Media:** Locally hosted variable WOFF2 fonts (`Brygada 1918` roman + italic, `Manrope`) with `font-display: swap`; responsive WebP imagery (`srcset`) with full [Unsplash credits](mal/assets/credits.txt); lightweight silent hero MP4 loop.
- **Motion:** Locally bundled `gsap.min.js`, `ScrollTrigger.min.js`, and `lenis.min.js` loaded with `defer`, strictly wrapped in `gsap.matchMedia('(prefers-reduced-motion: no-preference)')` with native touch scrolling preserved on mobile.
- **Quality & Audits:** Mobile Lighthouse verified at **96 Performance / 100 Accessibility / 100 Best Practices / 100 SEO** on `/` (and **98 / 100 / 100 / 100** on `/sunset-boat-tour/`). Automated HTTP, SEO, redirect, validation, video, and consent checks via Playwright (`scripts/check.mjs`).

## Run Locally

Requires **Node 24+** and Chrome (or Edge via `BROWSER=msedge`):

```bash
npm ci
npm start
```

Wait for `Ready! WordPress is running on http://127.0.0.1:9415`, then open the populated homepage directly:

- **Live local site:** `http://127.0.0.1:9415/` (`blueprint.json` sets `"landingPage": "/"`, seeding all 17 English pages, menus, tours, and assets automatically)
- **WordPress admin:** `http://127.0.0.1:9415/wp-admin/` (`admin` / `password`) — open **Booking requests** to inspect submitted requests.

In a second terminal:

```bash
npm test          # Verifies all 17 URLs, metadata, 10 301 redirects, 5 videos, 8 invalid POST checks, gallery, consent & booking flow
npm run screens   # Refreshes desktop, tablet, and mobile screenshots in docs/screenshots/
```

## Live Preview (WordPress Playground)

Playground opens the populated homepage in a fresh WordPress instance. Use a fictional email such as `guest@example.test` to try the booking form. The request is saved in that instance and email delivery is simulated.

## Design System & Handoff

- **Design research:** [design/README.md](design/README.md)
- **Style guide & tokens:** [design/index.html](design/index.html) · [design/tokens.json](design/tokens.json)
- **Staging & production handoff:** [docs/integrations.md](docs/integrations.md) (Google Places API review connection, GA4/Ads IDs, mail recipient configuration, and URL redirect map `seo/old-urls.txt`).
- **Reviews note:** The `/reviews/` page displays an honest `Example review layout` template for Google Business Profile integration without fabricated guest testimonials.
