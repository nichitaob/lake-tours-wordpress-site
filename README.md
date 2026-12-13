# Malivâsla · Lake Tours

An English-only WordPress redesign for a fictional tour operator on Lake Arin. Hello Elementor and Elementor Free render 15 pages and two journal posts. The mounted plugin handles the shared layout, booking requests, consent and legacy URLs.

[Open in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/nichitaob/lake-tours-wordpress-site/main/blueprint-web.json) · [Open the visual guide](https://nichitaob.github.io/lake-tours-wordpress-site/design/index.html)

Playground starts a fresh WordPress instance in your browser. Use a sample address such as `group@example.com` to try a booking request. Email delivery is simulated.

## Screenshots

| Home | Tour page | Booking form |
| --- | --- | --- |
| ![Home page on desktop](docs/screenshots/home-desktop.jpg) | ![Beginner kayak tour on mobile](docs/screenshots/tour-mobile.jpg) | ![Booking form on desktop](docs/screenshots/form-desktop.jpg) |

The five guided tours cost €13–€23 per person. A private event costs €130 for up to eight guests. These are sample prices in EUR. The reviews page shows an example Google review layout without ratings or testimonials.

## Run

With Node 24 and npm, run `npm ci` followed by `npm start`. Wait for the ready message, then open [the site](http://127.0.0.1:9415/). Playground downloads WordPress, the theme and the builder. The database resets on restart. The local admin login is `admin` / `password`.

In a second terminal, run `npm test` for the HTTP and browser checks or `npm run screens` to refresh the captures. The checks cover all 17 English URLs, metadata, ten 301 redirects, video playback, form validation, a local booking request and consent. Screenshots cover the home page, beginner tour and prefilled booking form at desktop, tablet and mobile widths. Both scripts use installed Chrome. Set `BROWSER=msedge` for Edge.

## Editing

The blueprint runs `mal/seed.php` on a fresh instance. Pages use Elementor HTML widgets. Edit the seed and [tour data](mal/tours.php) for persistent changes. Restart Playground to rebuild the site. The page excerpt supplies the meta description. Compare [old paths](seo/old-urls.txt) with [redirects](mal/redirects.json) and the [runtime sitemap](http://127.0.0.1:9415/wp-sitemap.xml).

Use a sample address such as group@example.com. Open **Booking requests** in WordPress to see saved requests. Notifications are captured locally and tracking IDs are inert. No seats are reserved. See [integration notes](docs/integrations.md), the [style guide](design/index.html) and [photo sources](mal/assets/credits.txt). The five silent MP4s are photo sequences.
