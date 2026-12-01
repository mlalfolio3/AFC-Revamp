# American Frame – Revamp, Phase 1 (Header, Footer, Homepage)

A front-end redesign of the americanframe.com header, footer, and homepage. It uses
plain PHP partials, vanilla CSS, and vanilla JS, with no build step and no packages, so it can be ported
straight into the Magento 2 theme (`HumanElement/americanframe_default`).

**Run:** served by local Apache at `http://localhost/AFC-Revamp/`, or run `php -S localhost:8080` in this folder.

## Structure

```
index.php                 Homepage (sections 1–11)
includes/config.php       Store URL, helpers: e(), store_url(), asset(), icon()
includes/data.php         Navigation, footer columns, legal and social links, contact, HubSpot IDs
includes/home-data.php    Homepage content: categories, featured products, services, stories
includes/yotpo.php        Yotpo site reviews: fetch, filter, cache, star-rating helper
var/cache/                Runtime cache (not web-accessible)
partials/head.php|foot.php  Document shell and asset includes
partials/header.php       Announcement bar, sticky header, mega menu, search panel, mobile drawer
partials/footer.php       Newsletter, link columns, press and partner band, legal bar, payments
partials/icons.php        Inline SVG sprite (replaces the Font Awesome icon font)
assets/css/               base.css (tokens and components) · header.css · footer.css · home.css
assets/js/main.js         Header, drawers, footer and homepage interactions (no dependencies)
assets/js/minicart.js     Mini cart rendering and API
assets/js/home.js         Homepage only: hero slideshow, "Try it on" frame preview, scroll motion, counters, parallax, tilt
assets/images/art/        Sample artworks for the frame preview (cropped from AF campaign imagery)
assets/images/swatches/   Frame-finish textures (cropped from the real product photos)
assets/images/            Original American Frame assets taken from the live site
```

## Content sources
Every link, label, product, image, and piece of body copy comes from www.americanframe.com: the homepage,
the category pages, and their meta descriptions. Links resolve against `AF_STORE_URL`, so every existing
destination stays the same. The header mega menu, the mobile drawer, and the footer all render from
`includes/data.php`.

## Porting notes (Magento)
- **Mini cart:** `assets/js/minicart.js` renders the slide-out cart (`#minicart` in `partials/header.php`) and keeps the header count in sync.
  - In Magento, subscribe to `customer-data` `cart` and call `AFMiniCart.fromMagento(cart)`. Then listen for the `minicart:change` event on `#minicart` and post quantity updates and removals to the sidecar endpoints (`/checkout/sidebar/updateItemQty`, `/checkout/sidebar/removeItem`).
  - Preview with sample QuickShip items at `?minicart=demo`. The prices are a snapshot from 25 Nov 2026, and the demo data is only output on that URL.
  - The free-shipping bar threshold is `$site['free_shipping_threshold']` (currently $99). Set it to `0` to hide the bar.
- **Yotpo reviews:** `includes/yotpo.php` reads the store's public Yotpo site-reviews feed (the same app key as the live widget). It keeps up to 12 verified 5-star reviews with real substance and caches them in `var/cache/` for 6 hours. If Yotpo is down, it serves the stale cache. If there's no cache either, the section is simply not rendered.
  - The rating summary (average and total) comes from Yotpo's bottom line.
  - In Magento, keep the same markup and move the fetch into a block with Magento's cache. Alternatively, the Yotpo widget instance (`1050865`) can stay for the full review experience on `/customer-reviews`.
- **Homepage motion (`home.js`):**
  - The hero slideshow auto-advances when each tab's CSS progress bar ends. It pauses on hover or focus, when the browser tab is hidden, or via the pause button. Inactive slides are `inert`, and swipe works on touch screens.
  - "Try it on" uses native radio inputs, so it works with a keyboard and a screen reader. Each finish links to its real product page, and the finishes and artworks live in `$framelab` in `includes/home-data.php`.
  - Scroll effects: headings reveal word by word, images unveil, numbers count up (`data-count`), images move with parallax (`data-parallax`) and category cards tilt.
  - With `prefers-reduced-motion`, there's no autoplay, no reveals and a static marquee.
- **Layout layer (v3):** this adds Gold Leaf wash colour blocks (`--wash` in `base.css`), outlined "ghost" display words, two-up spotlight banners, a tinted values band, and a navy services showcase (hover, focus or tap a service to wipe in its image). The hero has "shop the look" cards, a Yotpo rating line, previous and next arrows and pointer parallax. The rotating stamp comes from the `stamp()` helper in `config.php`. The content for these sections is `$hero_slides`, `$frame_styles`, `$services_showcase`, `$spotlights` and `$values` in `includes/home-data.php`.
- **Visual system:** colours are tokens in `base.css`, with light and dark themes. A theme toggle sits in the header, the choice is saved in `localStorage`, and the OS preference is used until the visitor chooses. There are two light surfaces, white (`--paper`) and a light warm grey (`--wash`, #f8f7f5), which alternate section by section. Soft black (`--dark`) is used for the announcement bar, the marquee and the footer. There is no gold accent: the accents are Watercolor blue (`--brand`, `--brand-text`) and ink. All text passes WCAG AA in both themes. The fonts are Google Fonts only (Montserrat and Roboto Slab), and the icons are an inline SVG sprite with no icon font or paid kit. The layout is fluid and full-width, with gutters set by `--gutter`.
- **Header on scroll:** the header hides while you scroll down and reappears when you scroll up (never while a menu, the search panel or a drawer is open). A gold progress line shows how far down the page you are.
- **Drawers:** any `[data-drawer-open][aria-controls="<id>"]` opens the matching `[data-drawer]`. The mobile menu and the mini cart share this controller, which also exposes `AFDrawer.open(id)` and `AFDrawer.close(id)`.
- **Search:** posts `q` to `/catalogsearch/result/`. To add autocomplete, attach the existing `quickSearch` widget to `#header-search-input`.
- **Newsletter:** submits to the same HubSpot form (portal `5367928`) through the HubSpot Forms v3 API.
- **Cookie Settings:** calls `OneTrust.ToggleInfoDisplay()` when OneTrust is present.
- **Style guide:** this build follows the client's *AF DesignStudio Stylesheet* (Sept 2026). The design variables live in `assets/css/base.css` (`:root`).
  - Type: Roboto Slab for H1 (Semibold 36/44) and H2 (Regular 21/27). Gotham for H3–H5 and body text (Large 16/24, Body 14/21, Small 12/19). Montserrat stands in for Gotham until the licensed font is loaded.
  - Colors: Canvas, Chalk, Primer, Graphite and Umbra for neutrals. Watercolor `#137DAE`, Paint Cup `#3B636B`, Camera Shutter `#FF603B` and Gold Leaf `#C5A04F` as accents. The PDF labels the four accent colors `#438581`, which is a mistake in the PDF, so these values were sampled from the swatches themselves.
  - Buttons are square: Primary (Umbra), Secondary (outlined), Small and Tag. Selection Buttons are used for the product tabs.
  - Deliberate deviations: the hero and banner titles are larger than H1 (60px max, close to the live site's 48/64). Sale links use a darker Camera Shutter (`#C93D1B`), because the original fails text contrast on white.
- **Product cards:** they show no prices on purpose. Custom frames are priced by size, so live prices should come from the catalog.
- **Logos:** `af-logo-2x.png` and `af-logo-white.png` are transparent, retina versions made from the store logo.

## Static export (GitHub Pages)

The client preview is published as plain HTML/CSS/JS in `docs/`. It needs no PHP, Node.js or server,
and all links and asset paths are relative, so it works from any folder (for example
`https://<user>.github.io/AFG-Revamp/`).

**Rebuild after any change** (PHP is only needed for this step):

```
php tools/build-static.php
```

This renders `index`, `category`, `product`, `customize`, `cart` and `checkout` to `docs/*.html`,
copies `assets/` into `docs/assets/`, and adds `docs/.nojekyll`. The build fails if any page
errors or still contains a `.php` link or a local server path. Commit `docs/` together with the source change.

How it works: the build renders each page with `AF_STATIC` defined. In that mode `includes/config.php`
returns relative paths (`base_path()` is empty), `page('cart')` gives `cart.html` instead of `cart.php`,
and the header always includes the mini cart sample items, which `minicart.js` shows only on
`?minicart=demo`. All PHP loops, includes, data files and the Yotpo review cache are resolved at
build time. Served by PHP, the site behaves exactly as before.

What stays front-end only in the preview: the cart, mini cart and saved designs live in the browser
(`localStorage`). Search, coupon and gift card forms, and every link not built in this prototype, go to
www.americanframe.com. The newsletter posts to HubSpot as before.

**Publish on GitHub Pages:**
1. Commit and push the project, including `docs/`, to GitHub.
2. In the repository open **Settings → Pages**.
3. Under **Build and deployment** choose **Source: Deploy from a branch**, **Branch: `main`**, folder **`/docs`**, then **Save**.
4. After a minute the site is live at `https://<user>.github.io/<repository>/` (`index.html` is the homepage).
