<?php
declare(strict_types=1);

require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/data.php';
require __DIR__ . '/includes/category-data.php';
require __DIR__ . '/includes/yotpo.php';

$ratings = yotpo_bottomlines(array_column($category_products, 'pid'));

$page_title       = 'American Hardwoods ELITE Picture Frames | American Frame';
$page_description = 'Luxury custom framing, redefined. Five handcrafted profiles and 16 two-toned finishes in solid oak, maple, cherry and walnut, made in the USA.';
$canonical_path   = $category['url'];
$page_styles      = ['category'];
$page_scripts     = ['category'];
$body_class       = 'page-category';
$show_footer_press = true;
$show_footer_cta   = true;

$count = count($category_products);
$cat_url = store_url($category['url']);

require __DIR__ . '/partials/head.php';
?>
<main id="main" class="plp">

  <!-- 1. Category header: breadcrumb + title + intro (left), campaign photo (right) -->
  <section class="plp-hero" aria-labelledby="plp-title">
    <div class="plp-hero__copy">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <ol>
          <?php foreach ($category['crumbs'] as $c): ?>
          <li><a href="<?= e(store_url($c['url'])) ?>"><?= e($c['label']) ?></a></li>
          <?php endforeach; ?>
          <li aria-current="page"><?= e($category['name']) ?></li>
        </ol>
      </nav>
      <h1 class="section-title plp-hero__title" id="plp-title"><?= e($category['name']) ?></h1>
      <p class="plp-hero__tagline"><?= e($category['tagline']) ?></p>
      <div class="plp-hero__intro" id="plp-intro" data-readmore>
        <?php foreach ($category['intro'] as $para): ?><p><?= e($para) ?></p><?php endforeach; ?>
      </div>
      <button class="text-link plp-hero__more" type="button" aria-expanded="false" aria-controls="plp-intro" data-readmore-toggle>Read More</button>
    </div>
    <div class="plp-hero__media">
      <img src="<?= e(asset($category['image'][0])) ?>" width="<?= $category['image'][1] ?>" height="<?= $category['image'][2] ?>"
           alt="Eiffel Tower photograph in a Hardwoods ELITE frame leaning against a panelled wall." fetchpriority="high" decoding="async">
    </div>
  </section>

  <!-- 2. Listing: filters (left) + toolbar and grid -->
  <section class="plp-body" aria-label="Products" data-plp data-filter-layout="sidebar">
    <div class="plp-body__inner">

      <aside class="plp-filters" id="plp-filters" aria-label="Filter products" data-plp-filters>
        <div class="plp-filters__head">
          <p class="plp-filters__title">Filter by</p>
          <button class="icon-btn plp-filters__close" type="button" data-plp-filters-close><?= icon('close') ?><span class="sr-only">Close filters</span></button>
        </div>
        <?php foreach ($category_filters as $i => $f): ?>
        <details class="plp-filter"<?= $i === 0 ? ' open' : '' ?>>
          <summary class="plp-filter__title"><?= e($f['title']) ?><?= icon('chevron-down', 'icon icon--sm') ?></summary>
          <?php $limit = 5; $extra = empty($f['swatches']) && count($f['options']) > $limit; $fid = 'flt-' . $i; ?>
          <ul class="plp-filter__options<?= !empty($f['swatches']) ? ' plp-filter__options--swatches' : '' ?>" id="<?= e($fid) ?>">
            <?php foreach ($f['options'] as $k => $o): ?>
            <li<?= $extra && $k >= $limit ? ' class="is-extra" hidden' : '' ?>>
              <a class="plp-option" href="<?= e(store_url($o['url'] ?? $category['url'])) ?>" rel="nofollow">
                <?php if (!empty($f['swatches'])): ?>
                <span class="plp-option__swatch" style="--swatch: <?= e($o['swatch']) ?>"></span>
                <?php else: ?>
                <span class="plp-option__box" aria-hidden="true"></span>
                <?php endif; ?>
                <span class="plp-option__label"><?= e($o['label']) ?></span>
                <?php if ($o['count'] !== null): ?><span class="plp-option__count"><?= (int) $o['count'] ?></span><?php endif; ?>
              </a>
            </li>
            <?php endforeach; ?>
          </ul>
          <?php if ($extra): ?>
          <button class="plp-filter__more" type="button" aria-expanded="false" aria-controls="<?= e($fid) ?>" data-filter-more data-more="View more (<?= count($f['options']) - $limit ?>)" data-less="View less">
            <span>View more (<?= count($f['options']) - $limit ?>)</span><?= icon('plus', 'icon icon--xs plp-filter__more-plus') ?><?= icon('minus', 'icon icon--xs plp-filter__more-minus') ?>
          </button>
          <?php endif; ?>
        </details>
        <?php endforeach; ?>
        <div class="plp-filters__help">
          <p class="plp-filters__help-title">Need help choosing?</p>
          <a href="tel:<?= e($site['phone_raw']) ?>"><?= icon('phone', 'icon icon--xs') ?><?= e($site['phone']) ?></a>
        </div>
      </aside>
      <div class="plp-filters__scrim" data-plp-filters-close></div>

      <div class="plp-main">
        <div class="plp-toolbar">
          <button class="btn btn--secondary btn--sm plp-toolbar__filter" type="button" aria-controls="plp-filters" aria-expanded="false" data-plp-filters-open>Filters</button>
          <p class="plp-toolbar__count"><strong data-plp-count><?= $count ?></strong> items</p>
          <div class="plp-layout" role="group" aria-label="Filter layout">
            <span class="plp-layout__label">Filters</span>
            <button type="button" class="is-active" data-plp-layout="sidebar" aria-pressed="true">Left</button>
            <button type="button" data-plp-layout="flyout" aria-pressed="false">Flyout</button>
          </div>
          <label class="plp-sort">
            <span>Sort by</span>
            <select data-plp-sort>
              <?php foreach ($category['sort'] as $s): ?><option value="<?= e($s['value']) ?>"><?= e($s['label']) ?></option><?php endforeach; ?>
            </select>
            <?= icon('chevron-down', 'icon icon--sm') ?>
          </label>
          <div class="plp-view" role="group" aria-label="Products per row">
            <button type="button" class="is-active" data-plp-cols="3" aria-pressed="true"><span class="sr-only">3 per row</span><span class="plp-view__icon plp-view__icon--3"></span></button>
            <button type="button" data-plp-cols="4" aria-pressed="false"><span class="sr-only">4 per row</span><span class="plp-view__icon plp-view__icon--4"></span></button>
          </div>
        </div>

        <ul class="plp-grid" data-plp-grid>
          <?php foreach ($category_products as $p): $r = $ratings[$p['pid']] ?? null; $url = product_url($p['url']); ?>
          <li class="pcard" data-pos="<?= (int) $p['pos'] ?>" data-name="<?= e(strtolower($p['name'])) ?>" data-price="<?= isset($p['price']) ? e((string) $p['price']) : '' ?>">
            <a class="pcard__media" href="<?= e($url) ?>" tabindex="-1" aria-hidden="true">
              <img src="<?= e(asset($p['image'])) ?>" alt="" width="700" height="700" loading="lazy" decoding="async">
              <span class="pcard__tag"><?= e($p['tag']) ?></span>
            </a>
            <div class="pcard__body">
              <a class="pcard__name" href="<?= e($url) ?>"><?= e($p['name']) ?></a>
              <?php if ($r): ?>
              <a class="pcard__rating" href="<?= e($url) ?>#yotpo-reviews">
                <?= rating_stars((float) $r['average'], 'Rated ' . number_format($r['average'], 1) . ' out of 5') ?>
                <span><?= e(number_format($r['average'], 1)) ?> (<?= (int) $r['total'] ?>)</span>
              </a>
              <?php else: ?>
              <a class="pcard__rating pcard__rating--empty" href="<?= e($url) ?>#yotpo-reviews">
                <span class="stars stars--outline" role="img" aria-label="No reviews yet"><?= str_repeat(icon('star-outline'), 5) ?></span>
                <span>0</span>
              </a>
              <?php endif; ?>
            </div>
            <div class="pcard__actions">
              <?php if (isset($p['price'])): ?>
              <button class="btn btn--primary btn--sm pcard__btn" type="button" data-add-to-cart
                      data-product='<?= e(json_encode(['id' => $p['pid'], 'name' => $p['name'], 'url' => $url, 'image' => asset($p['image']), 'price' => (float) $p['price'], 'options' => [['label' => 'Collection', 'value' => 'QuickShip']]], JSON_UNESCAPED_SLASHES)) ?>'>
                <span>Add to Cart</span> <?= icon('arrow-right', 'icon icon--sm') ?>
              </button>
              <?php else: ?>
              <a class="btn btn--primary btn--sm pcard__btn" href="<?= e(customize_url($p['url'])) ?>"><span>Customize</span> <?= icon('arrow-right', 'icon icon--sm') ?></a>
              <?php endif; ?>
            </div>
          </li>
          <?php endforeach; ?>
        </ul>

        <p class="plp-end">Showing all <?= $count ?> items</p>
      </div>
    </div>
  </section>

  <!-- 3. Collection video (loads YouTube only when played) -->
  <section class="plp-video" aria-labelledby="plp-video-title">
    <div class="plp-video__copy">
      <p class="eyebrow">Meet the Collection</p>
      <h2 class="section-title" id="plp-video-title"><?= e($category['video']['title']) ?></h2>
      <p class="lead">Handcrafted by a third-generation team of American woodworkers, hand-sanded and hand-finished.</p>
      <a class="btn btn--primary" href="<?= e(store_url('/picture-frames')) ?>">Shop All Frames</a>
    </div>
    <div class="plp-video__frame" data-yt="<?= e($category['video']['id']) ?>" data-yt-title="<?= e($category['video']['title']) ?>">
      <img src="<?= e(asset($category['video']['poster'])) ?>" width="1280" height="720" alt="" loading="lazy" decoding="async">
      <button class="plp-video__play" type="button" aria-label="Play video: <?= e($category['video']['title']) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></button>
    </div>
  </section>

</main>
<?php require __DIR__ . '/partials/foot.php'; ?>
