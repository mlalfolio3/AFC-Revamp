<?php
/**
 * American Frame – Phase 1 revamp (Header, Footer, Homepage)
 * Global configuration + small view helpers.
 */

declare(strict_types=1);

/** Live store origin. All navigation targets resolve against it so existing URLs stay intact. */
const AF_STORE_URL = 'https://www.americanframe.com';

/** Asset cache-busting version. Bump when CSS/JS changes. */
const AF_ASSET_VERSION = '11.10.2';

/**
 * Static build (tools/build-static.php defines AF_STATIC): pages link to each other as
 * relative "*.html" files so the export runs from any folder, e.g. GitHub Pages /AFG-Revamp/.
 * Served by PHP (AF_STATIC undefined), everything works exactly as before.
 */
function is_static_build(): bool
{
    return defined('AF_STATIC') && AF_STATIC;
}

/** URL of one of this prototype's pages: page('cart') → "/AFC-Revamp/cart.php" (PHP) or "cart.html" (static). */
function page(string $name, string $suffix = ''): string
{
    if ($name === 'index') {
        return (is_static_build() ? 'index.html' : base_path()) . $suffix;
    }
    return base_path() . $name . (is_static_build() ? '.html' : '.php') . $suffix;
}

/** Escape output for HTML. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/** Resolve a store path (e.g. "/picture-frames") to an absolute live URL. External/absolute URLs pass through. */
function store_url(string $path = '/'): string
{
    if (preg_match('#^(https?:)?//|^mailto:|^tel:|^\##i', $path)) {
        return $path;
    }
    // Pages built in this prototype open locally; everything else goes to the live store.
    $local = [
        ''                                         => 'index',
        'picture-frames/american-hardwoods-elite' => 'category',
        'forme-walnut-x-black-lip'                => 'product',
        'checkout/cart'                           => 'cart',
        'checkout'                                => 'checkout',
    ];
    $key = trim((string) parse_url($path, PHP_URL_PATH), '/');
    if (array_key_exists($key, $local) && parse_url($path, PHP_URL_QUERY) === null) {
        $frag = parse_url($path, PHP_URL_FRAGMENT);
        return page($local[$key], $frag ? '#' . $frag : '');
    }
    return AF_STORE_URL . '/' . ltrim($path, '/');
}

/**
 * Main-menu links (desktop mega menu + mobile drawer). While only the listing page is built,
 * every menu link opens it so the client can click through; switch back to store_url() later.
 */
function nav_url(string $path): string
{
    return page('category');
}

/**
 * Product links in every product grid/card. The prototype has a single product page,
 * so all products open product.php; in Magento this is the product's own URL.
 */
function product_url(string $path): string
{
    return page('product');
}

/** Customize buttons open the frame customizer (prototype: one product). */
function customize_url(string $path): string
{
    return page('customize');
}

/** URL path of this project's root (e.g. "/AFC-Revamp/"), so asset URLs work from HTML, CSS variables and JS alike. */
function base_path(): string
{
    static $base = null;
    if (is_static_build()) {
        return '';   // static export: every page sits in the site root, so paths stay relative
    }
    if ($base === null) {
        $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        $base = ($dir === '.' || $dir === '/') ? '/' : rtrim($dir, '/') . '/';
    }
    return $base;
}

/** Asset URL (root-relative under PHP, relative in the static export). */
function asset(string $path): string
{
    return base_path() . 'assets/' . ltrim($path, '/');
}

/** Inline an icon from the SVG sprite rendered in partials/icons.php. */
function icon(string $name, string $class = 'icon'): string
{
    return '<svg class="' . e($class) . '" aria-hidden="true" focusable="false"><use href="#i-' . e($name) . '"></use></svg>';
}

/** True when an external link should open in a new tab. */
function is_external(string $url): bool
{
    return (bool) preg_match('#^https?://#i', $url) && !str_starts_with($url, AF_STORE_URL);
}

/** Render target/rel attributes for external links. */
function link_attrs(string $url): string
{
    return is_external($url) ? ' target="_blank" rel="noopener"' : '';
}
