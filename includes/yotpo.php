<?php
/**
 * Yotpo site reviews for the homepage carousel.
 *
 * Reads American Frame's public Yotpo widget endpoint (the same data the storefront widget uses),
 * keeps the most useful reviews, and caches the result on disk so the homepage never waits on Yotpo.
 * If Yotpo is unreachable and there is no cache, it returns null and the section is not rendered.
 */

declare(strict_types=1);

const YOTPO_APP_KEY   = 'ITRxVMmMYGY0HYMad7rYPHTgWMTuIUpCgF8wb9pv'; // public store key (from the live site)
const YOTPO_CACHE_TTL = 6 * 3600;                                  // seconds
const YOTPO_MAX_CARDS = 12;

/**
 * @return array{average: float, total: int, reviews: list<array{name: string, score: int, title: string, content: string, date: string, verified: bool}>}|null
 */
function yotpo_site_reviews(): ?array
{
    $cacheFile = yotpo_cache_dir() . '/yotpo-site-reviews.json';
    $cached = is_readable($cacheFile) ? json_decode((string) file_get_contents($cacheFile), true) : null;

    if (is_array($cached) && (time() - (int) ($cached['fetched_at'] ?? 0)) < YOTPO_CACHE_TTL) {
        return $cached['data'];
    }

    $fresh = yotpo_fetch();
    if ($fresh !== null) {
        @file_put_contents($cacheFile, json_encode(['fetched_at' => time(), 'data' => $fresh]), LOCK_EX);
        return $fresh;
    }

    // Yotpo unavailable: serve stale cache rather than nothing.
    return is_array($cached) ? $cached['data'] : null;
}

function yotpo_fetch(): ?array
{
    $url = 'https://api-cdn.yotpo.com/v1/widget/' . rawurlencode(YOTPO_APP_KEY)
         . '/products/yotpo_site_reviews/reviews.json?per_page=100&page=1&sort=date&direction=desc';

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 2,
        CURLOPT_TIMEOUT        => 4,
        CURLOPT_HTTPHEADER     => ['Accept: application/json'],
    ]);
    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);

    if ($body === false || $status !== 200) {
        return null;
    }

    $json = json_decode((string) $body, true);
    $response = $json['response'] ?? null;
    if (!is_array($response) || empty($response['reviews'])) {
        return null;
    }

    $reviews = [];
    foreach ($response['reviews'] as $r) {
        $content = yotpo_clean((string) ($r['content'] ?? ''));
        // Feature verified 5-star reviews with enough substance to read well on a card.
        if ((int) ($r['score'] ?? 0) < 5 || empty($r['verified_buyer']) || mb_strlen($content) < 70) {
            continue;
        }
        $reviews[] = [
            'name'     => yotpo_name((string) ($r['user']['display_name'] ?? 'Verified Buyer')),
            'score'    => (int) $r['score'],
            'title'    => yotpo_clean((string) ($r['title'] ?? '')),
            'content'  => $content,
            'date'     => substr((string) ($r['created_at'] ?? ''), 0, 10),
            'verified' => true,
        ];
        if (count($reviews) >= YOTPO_MAX_CARDS) {
            break;
        }
    }

    if (!$reviews) {
        return null;
    }

    return [
        'average' => round((float) ($response['bottomline']['average_score'] ?? 0), 2),
        'total'   => (int) ($response['bottomline']['total_review'] ?? 0),
        'reviews' => $reviews,
    ];
}

/** Decode entities, strip tags and collapse whitespace (output is escaped again at render time). */
function yotpo_clean(string $text): string
{
    $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return trim((string) preg_replace('/\s+/u', ' ', $text));
}

/** "ROBERT W." -> "Robert W." */
function yotpo_name(string $name): string
{
    $name = yotpo_clean($name);
    return $name === mb_strtoupper($name) ? mb_convert_case(mb_strtolower($name), MB_CASE_TITLE) : $name;
}

function yotpo_cache_dir(): string
{
    $dir = dirname(__DIR__) . '/var/cache';
    if (!is_dir($dir)) {
        @mkdir($dir, 02775, true);
    }
    return is_writable($dir) ? $dir : sys_get_temp_dir();
}

/** Star rating: grey base layer with a gold layer clipped to the rating (supports fractions, e.g. 4.76). */
function rating_stars(float $rating, ?string $label = null): string
{
    $pct = max(0, min(100, $rating / 5 * 100));
    $stars = str_repeat(icon('star'), 5);
    $a11y = $label !== null ? ' role="img" aria-label="' . e($label) . '"' : ' aria-hidden="true"';
    return '<span class="stars"' . $a11y . '><span class="stars__base">' . $stars . '</span>'
         . '<span class="stars__fill" style="width:' . round($pct, 2) . '%">' . $stars . '</span></span>';
}

/**
 * Per-product rating ("bottomline") for product cards: average score + review count.
 * Uses the same public widget endpoint as the product page stars, keyed by Magento product ID.
 * Cached on disk with the site reviews; returns [] for products Yotpo has no reviews for.
 *
 * @param list<string|int> $ids
 * @return array<string, array{average: float, total: int}>
 */
function yotpo_bottomlines(array $ids): array
{
    $ids = array_values(array_unique(array_map('strval', array_filter($ids))));
    if (!$ids) {
        return [];
    }
    $cacheFile = yotpo_cache_dir() . '/yotpo-bottomlines.json';
    $cached = is_readable($cacheFile) ? json_decode((string) file_get_contents($cacheFile), true) : null;
    $fresh = is_array($cached) && (time() - (int) ($cached['fetched_at'] ?? 0)) < YOTPO_CACHE_TTL;
    $data = is_array($cached['data'] ?? null) ? $cached['data'] : [];

    $missing = $fresh ? array_diff($ids, array_keys($data)) : $ids;
    if ($missing) {
        $mh = curl_multi_init();
        $handles = [];
        foreach ($missing as $id) {
            $ch = curl_init('https://api-cdn.yotpo.com/v1/widget/' . rawurlencode(YOTPO_APP_KEY)
                . '/products/' . rawurlencode($id) . '/reviews.json?per_page=1&page=1');
            curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 2, CURLOPT_TIMEOUT => 4,
                CURLOPT_HTTPHEADER => ['Accept: application/json']]);
            curl_multi_add_handle($mh, $ch);
            $handles[$id] = $ch;
        }
        do { $status = curl_multi_exec($mh, $running); if ($running) { curl_multi_select($mh, 0.5); } } while ($running && $status === CURLM_OK);
        $got = false;
        foreach ($handles as $id => $ch) {
            $body = curl_multi_getcontent($ch);
            if ((int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE) === 200 && $body) {
                $bl = json_decode($body, true)['response']['bottomline'] ?? null;
                if (is_array($bl)) {
                    $data[$id] = ['average' => round((float) ($bl['average_score'] ?? 0), 1), 'total' => (int) ($bl['total_review'] ?? 0)];
                    $got = true;
                }
            }
            curl_multi_remove_handle($mh, $ch);
            curl_close($ch);
        }
        curl_multi_close($mh);
        if ($got) {
            @file_put_contents($cacheFile, json_encode(['fetched_at' => time(), 'data' => $data]), LOCK_EX);
        }
    }
    $out = [];
    foreach ($ids as $id) {
        if (!empty($data[$id]['total'])) {
            $out[$id] = $data[$id];
        }
    }
    return $out;
}

/**
 * Reviews for one product page (bottomline, star distribution, latest reviews incl. store replies).
 * Same public widget endpoint as the product page; cached per product.
 *
 * @return array{average: float, total: int, distribution: array<int,int>, reviews: list<array>}|null
 */
function yotpo_product_reviews(string $pid, int $limit = 10): ?array
{
    $cacheFile = yotpo_cache_dir() . '/yotpo-product-' . preg_replace('/\D/', '', $pid) . '.json';
    $cached = is_readable($cacheFile) ? json_decode((string) file_get_contents($cacheFile), true) : null;
    if (is_array($cached) && (time() - (int) ($cached['fetched_at'] ?? 0)) < YOTPO_CACHE_TTL) {
        return $cached['data'];
    }
    $ch = curl_init('https://api-cdn.yotpo.com/v1/widget/' . rawurlencode(YOTPO_APP_KEY) . '/products/' . rawurlencode($pid) . '/reviews.json?per_page=' . $limit . '&page=1&sort=date&direction=desc');
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 2, CURLOPT_TIMEOUT => 4, CURLOPT_HTTPHEADER => ['Accept: application/json']]);
    $body = curl_exec($ch);
    $ok = $body !== false && (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE) === 200;
    curl_close($ch);
    $r = $ok ? (json_decode((string) $body, true)['response'] ?? null) : null;
    if (!is_array($r)) {
        return is_array($cached) ? $cached['data'] : null;
    }
    $bl = $r['bottomline'] ?? [];
    $dist = [];
    for ($i = 5; $i >= 1; $i--) { $dist[$i] = (int) ($bl['star_distribution'][(string) $i] ?? 0); }
    $reviews = [];
    foreach ($r['reviews'] ?? [] as $x) {
        $reviews[] = [
            'name'     => yotpo_name((string) ($x['user']['display_name'] ?? 'Verified Buyer')),
            'score'    => (int) ($x['score'] ?? 0),
            'title'    => yotpo_clean((string) ($x['title'] ?? '')),
            'content'  => yotpo_clean((string) ($x['content'] ?? '')),
            'date'     => substr((string) ($x['created_at'] ?? ''), 0, 10),
            'verified' => !empty($x['verified_buyer']),
            'reply'    => !empty($x['comment']['content']) ? yotpo_clean((string) $x['comment']['content']) : '',
            'up'       => (int) ($x['votes_up'] ?? 0),
            'down'     => (int) ($x['votes_down'] ?? 0),
        ];
    }
    $data = ['average' => round((float) ($bl['average_score'] ?? 0), 1), 'total' => (int) ($bl['total_review'] ?? 0), 'distribution' => $dist, 'reviews' => $reviews];
    @file_put_contents($cacheFile, json_encode(['fetched_at' => time(), 'data' => $data]), LOCK_EX);
    return $data;
}
