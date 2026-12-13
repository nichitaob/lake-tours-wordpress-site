# Malivâsla — Design Research & Visual Direction

Live reference audit performed in Chromium via Playwright (1440×900) on **2026-12-13** before defining the style guide and rebuilding the WordPress site.

**Core design concept:** *Quiet morning on Lake Arin* — deep forest green (`#0d332d`), warm morning-mist paper (`#f5f2ea`), soft lake-sand bands (`#ebe6da`), and a warm sunset-kayak orange accent (`#f4905c` / `#b8481b`). Editorial full-width photography, generous negative space, clear practical details, and calm motion that stays completely accessible for first-time paddlers.

---

## 1. Niche Visual References (B1–B5)

### B1. West Coast Tasmania — `https://westcoasttas.com.au/`
- **What we observed live:** Full-bleed misty-forest video hero (`WELCOME TO THE WEST COAST`) with high-contrast terracotta-orange accent, atmospheric landscape framing, and trip-planning sections with clear booking CTAs.
- **What we take:**
  - Single full-bleed atmospheric video loop in the hero with an immediate dark scrim for AA+ text legibility and a crisp WebP poster fallback.
  - Direct transition from editorial mood into practical trip-planning cards (difficulty, departure time, duration, price).
- **What we leave out:** Heavy fixed left icon rail, promotional top banner clutter, and multiple simultaneous `<video>` elements on the homepage (3–6 videos degrade mobile LCP).

### B2. Jizerské domky — `https://www.jizerskedomky.cz/`
- **What we observed live:** Deep forest-green (`#014840`) primary band paired with warm cream paper (`#f9f8f6`), terracotta-orange pill action (`#e87744`), expressive large serif headlines, minimal header, and only 10 images on the homepage.
- **What we take:**
  - The exact emotional palette harmony: deep forest green (`#0d332d`) alternating with warm mist paper (`#f5f2ea`) and warm orange CTAs (`#f4905c` with dark forest ink for 5.5:1 contrast).
  - Calm editorial rhythm with generous section padding and disciplined image budgets so mobile Lighthouse Performance stays ≥ 90.
- **What we leave out:** Paid commercial fonts (`Recoleta` / `GT Walsheim`) and missing `prefers-reduced-motion` handling. We host open-source `Brygada 1918` and `Manrope` variable WOFF2 files locally.

### B3. ROM Boats — `https://www.romboats.com/`
- **What we observed live:** Editorial watercraft presentation with structured specs and calm negative space, but the live site shows a dark splash preloader before client-side JS renders content (285 images loaded dynamically).
- **What we take:**
  - Clean tabular/grid presentation of watercraft & route specifications (departure time, duration, difficulty, minimum age, max group size, included gear) instead of dense walls of text.
- **What we leave out:** Splash preloaders, client-side-only rendering, and WebGL/3D scenes. All Malivâsla pages render semantic SSR WordPress HTML immediately to protect SEO migration and mobile LCP.

### B4. Outdoor Inns — `https://www.outdoorinns.com/`
- **What we observed live:** Ultra-concrete, jargon-free hero headline (`Cozy cabins in stunning countryside...`), deep forest text (`#003d29`) on light ground, single unmistakable `BOOK` button, and scannable listing cards below.
- **What we take:**
  - Concrete, customer-focused copy on every page (real departure times, EUR pricing, what to pack, what happens after submitting a request).
  - Listing card clarity: clean crop, route badge, concise metadata line, and thumb-friendly 1-column stacking at 375 px.
- **What we leave out:** Heavy Squarespace CSS/JS bundles and boxy rectangular buttons.

### B5. Secret Garden Stresa — `https://secretgardenstresa.com/`
- **What we observed live:** Lakeside boutique residence on Lake Maggiore with full-bleed serene hero, transparent overlay header (left wordmark, centered navigation links, right bordered `RESERVE` button), local serif typography (`Cormorant Garamond`, 132 px hero scale), and ultra-lean page weight.
- **What we take:**
  - Transparent overlay header over the home hero that transitions cleanly to solid warm paper on scroll and on interior pages.
  - Generous editorial serif display scale (`Brygada 1918`) paired with a clean geometric sans (`Manrope`) and direct booking anchors from every tour into the prefilled booking form.
- **What we leave out:** Single-page-only architecture and mixed-language text. Malivâsla keeps dedicated SEO-friendly English URLs for all 5 tours and supporting pages.

---

## 2. Motion & Smooth Scroll References (C1–C3)

### C1. Made With GSAP — `https://madewithgsap.com/`
- **What we take:** Clean `Lenis` + `ScrollTrigger` ticker synchronization (`lenis.on('scroll', ScrollTrigger.update)` + `gsap.ticker.add`), crisp card cascade reveals (`y: 28 -> 0`, `opacity: 0 -> 1`, `stagger: 0.08`, `duration: 0.65`, `ease: 'power2.out'`), and GPU-only hover transitions.
- **What we leave out:** Heavy multi-video showcases and animations that ignore reduced-motion preferences.

### C2. Lenis — `https://lenis.dev/`
- **What we take:** Smooth desktop wheel inertia (`duration: 1.05`, `smoothWheel: true`) while preserving native touch scrolling on mobile (`< 960px`), plus one meaningful pinned storytelling sequence on the homepage (the interactive Lake Arin illustrated route map).
- **What we leave out:** 3D WebGL backgrounds and scroll hijacking on touch screens.

### C3. GSAP — `https://gsap.com/`
- **What we take:** Word/line editorial headline reveals with `overflow: hidden` masking, subtle scrubbed image parallax (`yPercent: -6` to `6`), and strict `gsap.matchMedia()` scoping to `(prefers-reduced-motion: no-preference)`.
- **What we leave out:** Consecutive pinned sections or decorative bounce animations that slow down a booking flow.

---

## 3. Concrete Decisions Applied to Malivâsla

1. **Typography:** Local WOFF2 `Brygada 1918` (display serif, roman + italic) + `Manrope` (UI & body sans) on a fixed scale (`14 / 16 / 20 / 28 / 40 / 64` + responsive hero display).
2. **Palette:** Deep forest `#0d332d`, pine surface `#164740`, warm mist paper `#f5f2ea`, shore sand `#ebe6da`, crisp white `#ffffff`, warm kayak orange `#f4905c` (dark ink on pill, 5.5:1 AA) and burnt terracotta `#b8481b` (text accents on light ground, 5.4:1 AA).
3. **12-Column Editorial Grid:** Alternating full-bleed dark/light bands: Video Hero → Tour of the Day → 5 Tours Asymmetric Grid (6+6 over 4+4+4) → Deep Forest Why Us & Safety Stats → Pinned Illustrated Lake Arin Route Map → Season, Weather & Piers → Google Reviews Block → Gallery Mosaic → Private Events Split → FAQ Accordion → Lake Notes Newsletter → Multi-column Forest Footer.
4. **Local Assets & Licensing:** `gsap.min.js`, `ScrollTrigger.min.js` (Standard No-Charge GSAP License), and `lenis.min.js` (MIT License) loaded locally via `wp_enqueue_script` with `defer` — zero external CDNs.
