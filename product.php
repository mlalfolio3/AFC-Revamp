<?php
declare(strict_types=1);

require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/data.php';
require __DIR__ . '/includes/category-data.php';
require __DIR__ . '/includes/product-data.php';
require __DIR__ . '/includes/home-data.php';
require __DIR__ . '/includes/yotpo.php';

$reviews = yotpo_product_reviews($product['pid']);
$byPid = array_column($category_products, null, 'pid');
$similar = array_values(array_filter(array_map(fn ($id) => $byPid[$id] ?? null, $product['similar'])));
$more = array_values(array_filter($category_products, fn ($p) => !in_array($p['pid'], array_merge($product['similar'], [$product['pid']]), true) && !isset($p['price'])));
$more = array_slice($more, 0, 8);
$ratings = yotpo_bottomlines(array_column(array_merge($similar, $more), 'pid'));

$page_title       = $product['name'] . ' Wood Picture Frame | American Frame';
$page_description = $product['summary'];
$canonical_path   = $product['url'];
$page_styles      = ['category', 'product'];
$page_scripts     = ['category', 'product'];
$body_class       = 'page-product';
$preload_image    = $product['gallery'][0][0];

$sampleJson = json_encode(['id' => $product['sample']['id'], 'name' => $product['sample']['name'], 'url' => AF_STORE_URL . $product['url'], 'image' => asset($product['gallery'][1][0]), 'price' => $product['sample']['price'], 'options' => [['label' => 'Type', 'value' => 'Corner Sample']]], JSON_UNESCAPED_SLASHES);

/** Product card (same markup as the listing page). */
function pdp_card(array $p, ?array $r): void { $url = product_url($p['url']); ?>
  <li class="pcard">
    <a class="pcard__media" href="<?= e($url) ?>" tabindex="-1" aria-hidden="true">
      <img src="<?= e(asset($p['image'])) ?>" alt="" width="700" height="700" loading="lazy" decoding="async">
      <span class="pcard__tag"><?= e($p['tag']) ?></span>
    </a>
    <div class="pcard__body">
      <a class="pcard__name" href="<?= e($url) ?>"><?= e($p['name']) ?></a>
      <?php if ($r): ?>
      <a class="pcard__rating" href="<?= e($url) ?>#reviews"><?= rating_stars((float) $r['average'], 'Rated ' . number_format($r['average'], 1) . ' out of 5') ?><span><?= e(number_format($r['average'], 1)) ?> (<?= (int) $r['total'] ?>)</span></a>
      <?php else: ?>
      <a class="pcard__rating pcard__rating--empty" href="<?= e($url) ?>#reviews"><span class="stars stars--outline" role="img" aria-label="No reviews yet"><?= str_repeat(icon('star-outline'), 5) ?></span><span>0</span></a>
      <?php endif; ?>
    </div>
    <div class="pcard__actions">
      <a class="btn btn--primary btn--sm pcard__btn" href="<?= e($url) ?>"><span>Customize</span> <?= icon('arrow-right', 'icon icon--sm') ?></a>
    </div>
  </li>
<?php }

require __DIR__ . '/partials/head.php';
?>
<main id="main" class="pdp">

  <nav class="breadcrumb pdp__crumbs" aria-label="Breadcrumb">
    <ol>
      <?php foreach ($product['crumbs'] as $c): ?><li><a href="<?= e(store_url($c['url'])) ?>"><?= e($c['label']) ?></a></li><?php endforeach; ?>
      <li aria-current="page"><?= e($product['name']) ?></li>
    </ol>
  </nav>

  <!-- 1. Gallery + buy box -->
  <section class="pdp-top" aria-labelledby="pdp-title">
    <div class="pdp-gallery" data-gallery>
      <div class="pdp-gallery__thumbs" role="tablist" aria-label="Product images">
        <?php foreach ($product['gallery'] as $i => $g): ?>
        <button class="pdp-gallery__thumb<?= $i === 0 ? ' is-active' : '' ?>" type="button" role="tab" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="pdp-stage" data-gallery-thumb="<?= $i ?>">
          <img src="<?= e(asset($g[0])) ?>" alt="" width="120" height="120" loading="lazy"><span class="sr-only">Image <?= $i + 1 ?></span>
        </button>
        <?php endforeach; ?>
      </div>
      <div class="pdp-gallery__stage" id="pdp-stage" role="tabpanel">
        <?php foreach ($product['gallery'] as $i => $g): ?>
        <figure class="pdp-gallery__slide<?= $i === 0 ? ' is-active' : '' ?>" data-gallery-slide <?= $i === 0 ? '' : 'hidden' ?>>
          <img src="<?= e(asset($g[0])) ?>" alt="<?= e($g[1]) ?>" width="1200" height="1200" <?= $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?> decoding="async">
        </figure>
        <?php endforeach; ?>
        <span class="pcard__tag pdp-gallery__tag"><?= e($product['badge']) ?></span>
        <button class="pdp-gallery__nav pdp-gallery__nav--prev" type="button" data-gallery-prev><?= icon('chevron-left') ?><span class="sr-only">Previous image</span></button>
        <button class="pdp-gallery__nav pdp-gallery__nav--next" type="button" data-gallery-next><?= icon('chevron-right') ?><span class="sr-only">Next image</span></button>
        <span class="pdp-gallery__count"><span data-gallery-count>1</span> / <?= count($product['gallery']) ?></span>
      </div>
    </div>

    <div class="pdp-buy">
      <p class="pdp-sku"><span class="pdp-sku__label">SKU:</span><span class="pdp-sku__value"><?= e($product['sku']) ?></span></p>
      <h1 class="section-title pdp-buy__title" id="pdp-title"><?= e($product['name']) ?></h1>
      <?php if ($reviews && $reviews['total']): ?>
      <a class="pdp-buy__rating" href="#reviews"><?= rating_stars($reviews['average'], 'Rated ' . number_format($reviews['average'], 1) . ' out of 5') ?><span><?= e(number_format($reviews['average'], 1)) ?> · <?= (int) $reviews['total'] ?> review<?= $reviews['total'] === 1 ? '' : 's' ?></span></a>
      <?php endif; ?>
      <p class="pdp-buy__summary"><?= e($product['summary']) ?></p>


      <div class="pdp-buy__meta">
        <span class="pdp-stock"><span class="pdp-stock__dot" aria-hidden="true"></span><?= e($product['stock']) ?></span>
      </div>

      <div class="pdp-dims">
        <p class="pdp-dims__label">Profile dimensions</p>
        <dl class="pdp-dims__list">
          <?php foreach ($product['dimensions'] as $d): ?><div><dt title="<?= e($d[1]) ?>"><?= e($d[0]) ?><span class="sr-only"> (<?= e($d[1]) ?>)</span></dt><dd><?= e($d[2]) ?></dd></div><?php endforeach; ?>
        </dl>
      </div>

      <!-- Product information: same tabs and content as before, now above Customize -->
      <div class="pdp-info pdp-info--buy" aria-labelledby="info-title" data-pdp-tabs>
        <p class="pdp-info__title" id="info-title">Product information</p>
        <div class="pdp-info__tabs" role="tablist">
          <button class="pdp-info__tab" type="button" role="tab" id="tab-details" aria-controls="panel-details" aria-selected="true">Details</button>
          <button class="pdp-info__tab" type="button" role="tab" id="tab-more" aria-controls="panel-more" aria-selected="false" tabindex="-1">More Information</button>
        </div>

        <div class="pdp-info__panel" role="tabpanel" id="panel-details" aria-labelledby="tab-details">
          <div class="pdp-info__grid">
            <div>
              <h2 class="pdp-info__h">Product Description</h2>
              <p><?= e($product['description']) ?></p>
              <h3 class="pdp-info__h">Designed For</h3>
              <p><?= e($product['designed_for']) ?></p>
            </div>
            <div>
              <h3 class="pdp-info__h">Product Overview</h3>
              <ul class="pdp-checks"><?php foreach ($product['overview'] as $o): ?><li><?= icon('check', 'icon icon--sm') ?><?= e($o) ?></li><?php endforeach; ?></ul>
            </div>
          </div>
        </div>

        <div class="pdp-info__panel" role="tabpanel" id="panel-more" aria-labelledby="tab-more" hidden>
          <dl class="pdp-more">
            <div class="pdp-more__row">
              <dt>Profile Dimensions</dt>
              <dd>
                <div class="pdp-more__dims">
                  <ul><?php foreach ($product['dimensions'] as $d): ?><li><span><?= e($d[1]) ?></span><strong><?= e($d[2]) ?></strong></li><?php endforeach; ?></ul>
                  <img src="<?= e(asset($product['gallery'][4][0])) ?>" alt="<?= e($product['gallery'][4][1]) ?>" width="1200" height="1200" loading="lazy">
                </div>
              </dd>
            </div>
            <div class="pdp-more__row">
              <dt>Additional Company Details</dt>
              <dd><ul class="pdp-checks"><?php foreach ($product['details'] as $o): ?><li><?= icon('check', 'icon icon--sm') ?><?= e($o) ?></li><?php endforeach; ?></ul></dd>
            </div>
          </dl>
        </div>
      </div>

      <div class="pdp-buy__actions">
        <a class="btn btn--primary pdp-buy__cta" href="<?= e(customize_url($product['url'])) ?>"><span>Customize This Frame</span> <?= icon('arrow-right', 'icon icon--sm') ?></a>
        <button class="btn btn--secondary pdp-buy__cta" type="button" data-add-to-cart data-product='<?= e($sampleJson) ?>'><span>Buy Corner Sample · $<?= e(number_format($product['sample']['price'], 2)) ?></span> <?= icon('arrow-right', 'icon icon--sm') ?></button>
      </div>

      <ul class="pdp-assure">
        <li><?= icon('truck', 'icon icon--sm') ?>Most orders ship within 4 business days</li>
        <li><?= icon('ruler', 'icon icon--sm') ?>PrecisionCut™ to your exact size</li>
        <li><?= icon('flag', 'icon icon--sm') ?>100% responsibly sourced and American made</li>
      </ul>
      <a class="pdp-buy__compare" href="<?= e(store_url('/catalog/product_compare/')) ?>"><?= icon('compare', 'icon icon--sm') ?><span>Add to Compare</span></a>
    </div>

    <!-- Mobile: fixed action bar while the main buttons are off screen -->
    <div class="pdp-sticky" data-pdp-sticky aria-hidden="true">
      <a class="btn btn--primary pdp-sticky__cta" href="<?= e(customize_url($product['url'])) ?>" tabindex="-1"><span>Customize This Frame</span> <?= icon('arrow-right', 'icon icon--sm') ?></a>
      <button class="btn btn--secondary pdp-sticky__sample" type="button" tabindex="-1" data-pdp-sticky-sample>Sample · $<?= e(number_format($product['sample']['price'], 2)) ?></button>
    </div>
  </section>


  <!-- 3. Reviews: same parts and order as the live Yotpo widget (tabs, summary, distribution,
       filter + sort, review items with store reply and helpful votes) – restyled only. -->
  <?php if ($reviews): ?>
  <section class="pdp-reviews yotpo-like" id="reviews" aria-labelledby="reviews-title">
    <header class="section-head pdp-sec-head">
      <div>
        <p class="eyebrow">Customer Reviews</p>
        <h2 class="section-title" id="reviews-title">What our customers say</h2>
      </div>
    </header>
    <div class="yl-tabs" role="tablist">
      <button class="yl-tab is-active" type="button" role="tab" aria-selected="true">Reviews</button>
      <a class="yl-tab" href="<?= e(AF_STORE_URL . $product['url']) ?>#yotpo-reviews">Q&amp;A</a>
    </div>

    <div class="yl-summary">
      <div class="yl-score">
        <strong><?= e(rtrim(rtrim(number_format($reviews['average'], 1), '0'), '.')) ?></strong>
        <div><?= rating_stars($reviews['average'], 'Rated ' . number_format($reviews['average'], 1) . ' out of 5') ?><span>Based on <?= (int) $reviews['total'] ?> review<?= $reviews['total'] === 1 ? '' : 's' ?></span></div>
      </div>
      <ul class="yl-dist">
        <?php foreach ($reviews['distribution'] as $star => $n): $pct = $reviews['total'] ? round($n / $reviews['total'] * 100) : 0; ?>
        <li><span><?= $star ?> <?= icon('star', 'icon icon--xs') ?></span><span class="yl-bar"><span style="width: <?= $pct ?>%"></span></span><span><?= $n ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="yl-tools">
      <label class="yl-select"><span class="sr-only">Filter by rating</span>
        <select data-yl-filter><option value="">Rating</option><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>"><?= $i ?> star<?= $i > 1 ? 's' : '' ?></option><?php endfor; ?></select><?= icon('chevron-down', 'icon icon--sm') ?>
      </label>
      <label class="yl-sort">Sort by:
        <select data-yl-sort><option value="recent">Most recent</option><option value="rating">Highest rating</option><option value="helpful">Most helpful</option></select><?= icon('chevron-down', 'icon icon--xs') ?>
      </label>
    </div>

    <ul class="yl-list" data-yl-list>
      <?php foreach ($reviews['reviews'] as $r): ?>
      <li class="yl-review" data-score="<?= (int) $r['score'] ?>" data-date="<?= e($r['date']) ?>" data-up="<?= (int) $r['up'] ?>">
        <div class="yl-review__user">
          <span class="yl-avatar" aria-hidden="true"><?= e(mb_substr($r['name'], 0, 1)) ?><?php if ($r['verified']): ?><span class="yl-avatar__badge"><?= icon('check', 'icon') ?></span><?php endif; ?></span>
          <span class="yl-review__name"><?= e($r['name']) ?><?php if ($r['verified']): ?><span class="yl-review__verified">Verified Buyer</span><?php endif; ?></span>
        </div>
        <div class="yl-review__main">
          <div class="yl-review__head">
            <?= rating_stars((float) $r['score'], 'Rated ' . $r['score'] . ' out of 5') ?>
            <p class="yl-review__title"><?= e($r['title']) ?></p>
            <?php if ($r['date']): ?><time class="yl-review__date" datetime="<?= e($r['date']) ?>"><?= e(date('m/d/y', strtotime($r['date']))) ?></time><?php endif; ?>
          </div>
          <p class="yl-review__text"><?= e($r['content']) ?></p>
          <?php if ($r['reply']): ?>
          <div class="yl-reply"><p class="yl-reply__name">American Frame</p><p><?= e($r['reply']) ?></p></div>
          <?php endif; ?>
          <div class="yl-helpful">Was this review helpful?
            <button type="button" aria-label="Yes, helpful"><?= icon('thumb-up', 'icon icon--xs') ?><span><?= (int) $r['up'] ?></span></button>
            <button type="button" aria-label="No, not helpful"><?= icon('thumb-down', 'icon icon--xs') ?><span><?= (int) $r['down'] ?></span></button>
          </div>
        </div>
      </li>
      <?php endforeach; ?>
    </ul>
  </section>
  <?php endif; ?>

  <!-- 3b. Related posts -->
  <?php if (!empty($product['posts'])): ?>
  <?php
    // Product's own related post(s) first, then recent blog posts: same cards as the homepage journal.
    $related_posts = array_map(fn ($post) => [
        'title' => $post['title'], 'excerpt' => $post['text'], 'url' => $post['url'], 'image' => $post['image'],
        'alt' => $post['alt'], 'tag' => 'News', 'pos' => '50% 50%',
    ], $product['posts']);
    foreach ($stories as $st) {
        if (count($related_posts) >= 4) break;
        if (!in_array($st['url'], array_column($related_posts, 'url'), true)) $related_posts[] = $st;
    }
  ?>
  <section class="pdp-posts journal" aria-labelledby="posts-title">
    <header class="section-head">
      <div>
        <p class="eyebrow">From the Blog</p>
        <h2 class="section-title" id="posts-title">Related posts</h2>
      </div>
      <a class="link-arrow" href="<?= e(store_url('/pictureframeblog')) ?>">Visit the blog <?= icon('arrow-right', 'icon icon--sm') ?></a>
    </header>
    <ul class="journal__grid">
      <?php foreach ($related_posts as $st): ?>
      <li class="jcard">
        <a class="jcard__link" href="<?= e(store_url($st['url'])) ?>">
          <span class="jcard__media">
            <img src="<?= e(asset($st['image'])) ?>" alt="<?= e($st['alt']) ?>" style="object-position: <?= e($st['pos']) ?>; transform-origin: <?= e($st['pos']) ?>" loading="lazy" decoding="async">
            <span class="jcard__tag"><?= e($st['tag']) ?></span>
          </span>
          <span class="jcard__body">
            <span class="jcard__title"><?= e($st['title']) ?></span>
            <span class="jcard__excerpt"><?= e($st['excerpt']) ?></span>
            <span class="link-arrow">Read the story <?= icon('arrow-right', 'icon icon--sm') ?></span>
          </span>
        </a>
      </li>
      <?php endforeach; ?>
    </ul>
  </section>
  <?php endif; ?>

  <!-- 4. Similar styles / more from the collection -->
  <section class="pdp-related" aria-labelledby="similar-title">
    <header class="section-head">
      <div>
        <p class="eyebrow">Hardwoods ELITE</p>
        <h2 class="section-title" id="similar-title">Similar styles, more colors</h2>
      </div>
    </header>
    <ul class="plp-grid pdp-related__grid">
      <?php foreach (array_merge($similar, array_slice($more, 0, 5 - count($similar))) as $p) { pdp_card($p, $ratings[$p['pid']] ?? null); } ?>
    </ul>
  </section>

</main>
<?php require __DIR__ . '/partials/foot.php'; ?>
