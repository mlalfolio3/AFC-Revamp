<?php
declare(strict_types=1);

require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/data.php';
require __DIR__ . '/includes/home-data.php';
require __DIR__ . '/includes/yotpo.php';

$yotpo = yotpo_site_reviews();
$pids = [];
foreach ($featured_products as $g) { foreach ($g['items'] as $it) { $pids[] = $it['pid'] ?? ''; } }
$ratings = yotpo_bottomlines($pids);

$page_title       = 'American Frame: Here for the Art';
$page_description = 'Custom picture frames made on demand. Museum-quality, made in the USA and trusted since 1973. Shop custom wood and metal frames, printing, mat board and DesignStudio™.';
$show_footer_press = true;  // "As featured in" + Room & Board live in the footer on every page.
$page_scripts = ['home'];
$body_class   = 'page-home';
$preload_image = 'images/home/Quick_Ship_-_Desktop_op.jpg';

require __DIR__ . '/partials/head.php';
?>
<main id="main" class="home">

  <!-- 1. Hero slideshow (full-bleed) -->
  <section class="hero" aria-roledescription="carousel" aria-label="Featured collections" data-hero data-layout="<?= e($hero_slides[0]['layout'] ?? 'light') ?>">
    <div class="hero__slides">
      <?php foreach ($hero_slides as $i => $slide): ?>
      <article class="hero__slide hero__slide--<?= e($slide['key']) ?> hero__slide--<?= e($slide['layout'] ?? 'light') ?><?= $i === 0 ? ' is-active' : '' ?>" data-layout="<?= e($slide['layout'] ?? 'light') ?>" role="group" aria-roledescription="slide"
               aria-label="<?= $i + 1 ?> of <?= count($hero_slides) ?>: <?= e($slide['label']) ?>" <?= $i === 0 ? '' : 'inert' ?> data-hero-slide>
        <picture class="hero__media">
          <?php if (!empty($slide['mobile'])): ?><source media="(max-width: 767px)" srcset="<?= e(asset($slide['mobile'][0])) ?>" width="<?= $slide['mobile'][1] ?>" height="<?= $slide['mobile'][2] ?>"><?php endif; ?>
          <img src="<?= e(asset($slide['desktop'][0])) ?>" width="<?= $slide['desktop'][1] ?>" height="<?= $slide['desktop'][2] ?>" alt="<?= e($slide['alt']) ?>"
               style="--pos: <?= e($slide['pos'] ?? '70% 50%') ?>; --mpos: <?= e($slide['mpos'] ?? '50% 50%') ?>" <?= $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?> decoding="async">
        </picture>
        <div class="container hero__content">
          <div class="hero__glass">
            <span class="stamp stamp--hero" aria-hidden="true">
              <svg class="stamp__ring" viewBox="0 0 120 120">
                <defs><path id="hero-stamp-<?= $i ?>" d="M60,60 m-46,0 a46,46 0 1,1 92,0 a46,46 0 1,1 -92,0"/></defs>
                <text><textPath href="#hero-stamp-<?= $i ?>" textLength="289">CUSTOM FRAMES · MADE IN THE USA · SINCE 1973 ·&#160;</textPath></text>
              </svg>
              <span class="stamp__core"><?= icon('frame') ?></span>
            </span>
            <?php if ($i === 0): ?>
            <h1 class="eyebrow hero__eyebrow"><?= e($slide['eyebrow']) ?></h1>
            <?php else: ?>
            <p class="eyebrow hero__eyebrow"><?= e($slide['eyebrow']) ?></p>
            <?php endif; ?>
            <p class="hero__title"><?php foreach ($slide['title'] as $line): ?><span class="hero__line"><span><?= e($line) ?></span></span><?php endforeach; ?></p>
            <?php if (!empty($slide['tagline'])): ?><p class="hero__tagline"><?= e($slide['tagline']) ?></p><?php endif; ?>
            <?php if (!empty($slide['points'])): ?>
            <ul class="hero__points">
              <?php foreach ($slide['points'] as $pt): ?><li><?= icon('check', 'icon icon--sm') ?><?= e($pt) ?></li><?php endforeach; ?>
            </ul>
            <?php endif; ?>
            <div class="btn-group">
              <?php foreach ($slide['ctas'] as $cta): ?>
              <a class="btn btn--<?= e($cta['style']) ?>" href="<?= e(store_url($cta['url'])) ?>"><?= e($cta['label']) ?></a>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>

    <div class="container hero__controls">
      <div class="hero__dots" role="group" aria-label="Choose a slide">
        <?php foreach ($hero_slides as $i => $slide): ?>
        <button class="hero__dot<?= $i === 0 ? ' is-active' : '' ?>" type="button" data-hero-goto="<?= $i ?>" aria-label="Show slide <?= $i + 1 ?>: <?= e($slide['label']) ?>"<?= $i === 0 ? ' aria-current="true"' : '' ?>><span></span></button>
        <?php endforeach; ?>
      </div>
      <span class="hero__count" aria-hidden="true"><span data-hero-count>01</span> / <?= sprintf('%02d', count($hero_slides)) ?></span>
      <div class="hero__arrows">
        <button class="hero__arrow" type="button" data-hero-prev aria-label="Previous slide"><?= icon('arrow-right', 'icon icon--sm hero__arrow-prev') ?></button>
        <button class="hero__arrow" type="button" data-hero-next aria-label="Next slide"><?= icon('arrow-right', 'icon icon--sm') ?></button>
      </div>
    </div>
  </section>

  <!-- 2. Brand marquee -->
  <section class="marquee" aria-label="Why American Frame">
    <?php
      $band = $marquee_items;
      if ($yotpo) { $band[] = 'Rated ' . number_format($yotpo['average'], 1) . ' / 5 by ' . number_format($yotpo['total']) . ' customers'; }
    ?>
    <div class="marquee__track">
      <?php for ($copy = 0; $copy < 2; $copy++): ?>
      <ul class="marquee__list"<?= $copy ? ' aria-hidden="true"' : '' ?>>
        <?php foreach ($band as $item): ?>
        <li><?= e($item) ?><?= icon('star', 'icon marquee__sep') ?></li>
        <?php endforeach; ?>
      </ul>
      <?php endfor; ?>
    </div>
  </section>

  <!-- 2b. DesignStudio: start with your art (right after the marquee) -->
  <section class="makeit" aria-labelledby="makeit-title">
    <div class="makeit__copy">
      <p class="eyebrow">Online Frame Designer</p>
      <img class="designstudio__logo makeit__logo" src="<?= e(asset('images/brand/DesignStudioLogo.gif')) ?>" width="586" height="90" alt="DesignStudio™" loading="lazy">
      <h2 class="section-title" id="makeit-title" data-split>Start with your art. See what’s possible.</h2>
      <p class="lead">Upload your artwork and explore complete framing concepts, coordinated around its color, proportion, and character. See it in your space before you buy.</p>
      <ol class="makeit__steps">
        <li><span>01</span>Upload your artwork</li>
        <li><span>02</span>Explore complete concepts</li>
        <li><span>03</span>Compare and choose</li>
      </ol>
      <div class="btn-group">
        <a class="btn btn--primary" href="<?= e(store_url('/designstudio')) ?>">Start Designing</a>
        <a class="text-link" href="<?= e(store_url('/pictureframeblog/american-frame-introduces-designstudio')) ?>">Learn More</a>
      </div>
    </div>
    <div class="makeit__stage">
      <video class="makeit__video" autoplay muted loop playsinline preload="metadata" width="900" height="900"
             poster="<?= e(asset('images/home/AF_DesignStudio_Module_Fallback_102926.jpg')) ?>"
             aria-label="DesignStudio preview: a photograph is framed in different frames and mats while mood and color cards appear." data-inview-video>
        <source src="<?= e(asset('video/designstudio.mp4')) ?>" type="video/mp4">
      </video>
    </div>
  </section>

  <!-- 3. Shop by frame style (same header + rail as "Customer favorites") -->
  <section class="styles" aria-labelledby="styles-title" data-rail>
    <div class="styles__main">
      <header class="section-head">
        <div>
          <p class="eyebrow">Custom Picture Frames</p>
          <h2 class="section-title" id="styles-title" data-split>Find the frame your art deserves</h2>
        </div>
        <a class="btn btn--secondary" href="<?= e(store_url('/picture-frames')) ?>">Shop All Frames</a>
      </header>
      <div class="rail rail--sides">
      <button class="rail__side rail__side--prev icon-btn icon-btn--round" type="button" data-rail-prev><?= icon('chevron-left') ?><span class="sr-only">Previous frames</span></button>
      <button class="rail__side rail__side--next icon-btn icon-btn--round" type="button" data-rail-next><?= icon('chevron-right') ?><span class="sr-only">Next frames</span></button>
      <ul class="rail__track" data-rail-track>
          <?php
            // Alternate custom frames and QuickShip kits so both actions show in the first view.
            $mix = [];
            $lists = array_map(fn($g) => array_map(fn($it) => $it + ['_tag' => $g['tag']], $g['items']), array_values($featured_products));
            for ($k = 0, $n = max(array_map('count', $lists)); $k < $n; $k++) { foreach ($lists as $l) { if (isset($l[$k])) { $mix[] = $l[$k]; } } }
          ?>
          <?php foreach ($mix as $p): $group = ['tag' => $p['_tag']]; $r = $ratings[$p['pid'] ?? ''] ?? null; $url = product_url($p['url']); ?>
          <li class="pcard">
            <a class="pcard__media" href="<?= e($url) ?>" tabindex="-1" aria-hidden="true">
              <img src="<?= e(asset('images/products/' . $p['image'])) ?>" alt="" width="560" height="560" loading="lazy" decoding="async">
              <span class="pcard__tag"><?= e($group['tag']) ?></span>
            </a>
            <div class="pcard__body">
              <span class="pcard__meta"><?= e($p['type']) ?></span>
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
                      data-product='<?= e(json_encode(['id' => $p['pid'], 'name' => $p['name'], 'url' => $url, 'image' => asset('images/products/' . $p['image']), 'price' => (float) $p['price'], 'options' => [['label' => 'Collection', 'value' => 'QuickShip']]], JSON_UNESCAPED_SLASHES)) ?>'>
                <span>Add to Cart</span> <?= icon('arrow-right', 'icon icon--sm') ?>
              </button>
              <?php else: ?>
              <a class="btn btn--primary btn--sm pcard__btn" href="<?= e(customize_url($p['url'])) ?>"><span>Customize</span> <?= icon('arrow-right', 'icon icon--sm') ?></a>
              <?php endif; ?>
            </div>
          </li>
          <?php endforeach; ?>
      </ul>
      </div>
    </div>
  </section>

  <!-- 6b. Promo duo: DesignStudio + Custom Frames -->
  <section class="promo-duo" aria-label="Design your frame">
    <article class="promo promo--studio" aria-labelledby="promo-studio-title">
      <div class="promo__panel">
        <p class="eyebrow">Design Studio</p>
        <h2 class="promo__title" id="promo-studio-title" data-split>See your art, framed.</h2>
        <p class="promo__text">Upload your image and see it in your space before you buy.</p>
        <div class="btn-group">
          <a class="btn btn--primary" href="<?= e(store_url('/designstudio')) ?>">Start Designing</a>
          <a class="btn btn--secondary" href="<?= e(store_url('/pictureframeblog/american-frame-introduces-designstudio')) ?>">Learn More</a>
        </div>
      </div>
      <div class="promo__media promo__media--wall" aria-hidden="true">
        <figure class="promo__frame">
          <span class="promo__mat"><img src="<?= e(asset('images/art/wildflowers.jpg')) ?>" alt="" width="238" height="318" loading="lazy" decoding="async"></span>
        </figure>
        <span class="promo__ledge"></span>
      </div>
    </article>

  </section>

  <!-- 7. Services showcase -->
  <section class="services" aria-labelledby="services-title" data-services>
    <div class="container services__inner">
      <div class="services__list-wrap">
        <p class="eyebrow">Printing &amp; Framing Services</p>
        <h2 class="services__title" id="services-title" data-split>Rather not DIY? We’ll take it from here.</h2>
        <ol class="services__list">
          <?php foreach ($services_showcase as $i => $sv): ?>
          <li class="svc<?= $i === 0 ? ' is-active' : '' ?>" data-svc="<?= $i ?>">
            <button class="svc__head" type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="svc-<?= e($sv['key']) ?>">
              <span class="svc__num"><?= sprintf('%02d', $i + 1) ?></span>
              <span class="svc__name"><?= e($sv['title']) ?></span>
              <span class="svc__toggle" aria-hidden="true"></span>
            </button>
            <div class="svc__body" id="svc-<?= e($sv['key']) ?>">
              <div class="svc__body-inner">
                <img class="svc__thumb" src="<?= e(asset($sv['image'])) ?>" alt="<?= e($sv['alt']) ?>" width="<?= $sv['w'] ?>" height="<?= $sv['h'] ?>" style="object-position: <?= e($sv['pos']) ?>" loading="lazy">
                <p><?= e($sv['text']) ?></p>
                <a class="link-arrow" href="<?= e(store_url($sv['url'])) ?>"><?= e($sv['cta']) ?> <?= icon('arrow-right', 'icon icon--sm') ?></a>
              </div>
            </div>
          </li>
          <?php endforeach; ?>
        </ol>
      </div>

      <div class="services__stage" aria-hidden="true">
        <?php foreach ($services_showcase as $i => $sv): ?>
        <a class="services__slide<?= $i === 0 ? ' is-active' : '' ?>" href="<?= e(store_url($sv['url'])) ?>" tabindex="-1" data-svc-slide="<?= $i ?>">
          <img src="<?= e(asset($sv['image'])) ?>" alt="" width="<?= $sv['w'] ?>" height="<?= $sv['h'] ?>" style="object-position: <?= e($sv['pos']) ?>" loading="lazy" decoding="async">
        </a>
        <?php endforeach; ?>
        <span class="services__count"><span data-svc-count>01</span> / <?= sprintf('%02d', count($services_showcase)) ?></span>
      </div>
    </div>
  </section>

  <!-- 7b. Split campaign banners -->
  <section class="campaigns" aria-label="Featured collections">
    <?php foreach ($spotlights as $i => $sp): ?>
    <article class="campaign campaign--<?= e($sp['key']) ?><?= $i % 2 ? ' campaign--flip' : '' ?>" aria-labelledby="campaign-<?= e($sp['key']) ?>">
      <a class="campaign__media" href="<?= e(store_url($sp['url'])) ?>" tabindex="-1" aria-hidden="true">
        <picture>
          <source media="(min-width: 1024px)" srcset="<?= e(asset($sp['wide'][0])) ?>" width="<?= $sp['wide'][1] ?>" height="<?= $sp['wide'][2] ?>">
          <img src="<?= e(asset($sp['image'])) ?>" alt="" width="<?= $sp['w'] ?>" height="<?= $sp['h'] ?>" style="--pos: <?= e($sp['pos']) ?>; --pos-wide: <?= e($sp['wide'][3]) ?>" loading="lazy" decoding="async">
        </picture>
      </a>
      <div class="campaign__panel">
        <p class="eyebrow"><?= e($sp['eyebrow']) ?></p>
        <h2 class="campaign__title" id="campaign-<?= e($sp['key']) ?>" data-split><?= e($sp['title']) ?></h2>
        <p class="campaign__text"><?= e($sp['text']) ?></p>
        <div class="btn-group">
          <a class="btn btn--primary" href="<?= e(store_url($sp['url'])) ?>"><?= e($sp['cta']) ?></a>
          <?php if (!empty($sp['note'])): ?><span class="campaign__note"><?= e($sp['note']) ?></span><?php endif; ?>
        </div>
      </div>
    </article>
    <?php endforeach; ?>
  </section>

  <!-- 7c. Values band -->
  <section class="values" aria-label="The American Frame promise">
    <ul class="values__list">
      <?php foreach ($values as $v): ?>
      <li>
        <a class="values__item" href="<?= e(store_url($v['url'])) ?>">
          <span class="values__icon"><?= icon($v['icon']) ?></span>
          <span class="values__body">
            <span class="values__title"><?= e($v['title']) ?></span>
            <span class="values__text"><?= e($v['text']) ?></span>
            <span class="values__cta"><?= e($v['cta']) ?> <?= icon('arrow-right', 'icon icon--sm') ?></span>
          </span>
        </a>
      </li>
      <?php endforeach; ?>
    </ul>
    </div>
  </section>

  <!-- 8. Customer reviews (Yotpo) -->
  <?php if ($yotpo): ?>
  <section class="section reviews" aria-labelledby="reviews-title" data-rail>
    <div class="container">
      <header class="section-head reviews__head">
        <div>
          <p class="eyebrow">Customer Reviews</p>
          <h2 class="section-title" id="reviews-title" data-split>Our happy customers</h2>
          <p class="reviews__summary">
            <?= rating_stars((float) $yotpo['average']) ?>
            <strong><?= e(number_format($yotpo['average'], 1)) ?> out of 5</strong>
            <span>based on <span data-count="<?= (int) $yotpo['total'] ?>"><?= e(number_format($yotpo['total'])) ?></span> reviews</span>
            <a class="link-arrow" href="<?= e(store_url('/customer-reviews')) ?>">Read all reviews <?= icon('arrow-right', 'icon icon--sm') ?></a>
          </p>
        </div>
        <div class="rail__nav">
          <button class="icon-btn icon-btn--round" type="button" data-rail-prev><?= icon('chevron-left') ?><span class="sr-only">Previous reviews</span></button>
          <button class="icon-btn icon-btn--round" type="button" data-rail-next><?= icon('chevron-right') ?><span class="sr-only">Next reviews</span></button>
        </div>
      </header>
    </div>
    <ul class="reviews__track" data-rail-track>
      <?php foreach ($yotpo['reviews'] as $r): ?>
      <li class="review-card">
        <figure>
          <?= rating_stars((float) $r['score'], 'Rated ' . (int) $r['score'] . ' out of 5') ?>
          <blockquote class="review-card__quote"><p>“<?= e($r['content']) ?>”</p></blockquote>
          <figcaption class="review-card__author">
            <span class="review-card__name"><?= e($r['name']) ?></span>
            <?php if ($r['verified']): ?><span class="review-card__verified"><?= icon('verified', 'icon icon--xs') ?>Verified Buyer</span><?php endif; ?>
            <?php if ($r['date']): ?><time class="review-card__date" datetime="<?= e($r['date']) ?>"><?= e(date('M j, Y', strtotime($r['date']))) ?></time><?php endif; ?>
          </figcaption>
        </figure>
      </li>
      <?php endforeach; ?>
    </ul>
  </section>
  <?php endif; ?>

  <!-- 9. Brand story + press -->
  <section class="story" aria-labelledby="story-title">
    <div class="container story__inner">
      <div class="story__media framed" style="--tex: url('<?= e(asset('images/swatches/black.jpg')) ?>')">
        <div class="framed__mat">
          <div class="framed__window">
            <img src="<?= e(asset('images/services/051A9346.jpg')) ?>" width="1000" height="1000" loading="lazy" decoding="async" data-parallax="0.12"
                 alt="A framer using a fitting tool to assemble a wood picture frame.">
          </div>
        </div>
      </div>
      <div class="story__copy">
        <p class="eyebrow">Custom Picture Frames, Crafted in Ohio Since 1973</p>
        <h2 class="story__title" id="story-title" data-split>Veteran-founded. Sister-owned. Family-operated.</h2>
        <p>For over 50 years, American Frame has been a trusted framing partner to artists, photographers, designers, collectors and galleries. From custom DIY frame kits to professional Print &amp; Frame services, we combine <strong>Premium Quality Materials, PrecisionCut™ Craftsmanship, and Personalized Service</strong> on every order.</p>
        <dl class="stats">
          <?php foreach ($brand_stats as $stat): ?>
          <div class="stats__item"><dt><?= e($stat['label']) ?></dt><dd<?= isset($stat['count']) ? ' data-count="' . (int) $stat['count'] . '" data-count-from="' . (int) ($stat['from'] ?? 0) . '"' : '' ?>><?= e($stat['value']) ?></dd></div>
          <?php endforeach; ?>
        </dl>
        <div class="btn-group">
          <a class="btn btn--primary" href="<?= e(store_url('/american-frame-story')) ?>">Our Story</a>
          <a class="link-arrow" href="<?= e(store_url('/brand-promise')) ?>">Our Brand Promise <?= icon('arrow-right', 'icon icon--sm') ?></a>
        </div>
      </div>
    </div>
  </section>

  <!-- 11. Journal: blog cards, equal 4-up grid -->
  <section class="section journal" id="stories" aria-labelledby="stories-title">
    <div class="container">
      <header class="section-head">
        <div>
          <p class="eyebrow">The American Frame Blog</p>
          <h2 class="section-title" id="stories-title" data-split>Ideas, artists &amp; stories</h2>
        </div>
        <a class="link-arrow" href="<?= e(store_url('/pictureframeblog')) ?>">Visit the blog <?= icon('arrow-right', 'icon icon--sm') ?></a>
      </header>
      <ul class="journal__grid">
        <?php foreach (array_slice($stories, 0, 4) as $st): ?>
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
    </div>
  </section>

</main>
<?php require __DIR__ . '/partials/foot.php'; ?>
