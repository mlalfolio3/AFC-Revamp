<?php
declare(strict_types=1);

require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/data.php';
require __DIR__ . '/includes/category-data.php';
require __DIR__ . '/includes/product-data.php';
require __DIR__ . '/includes/customize-data.php';

$page_title       = 'Customize ' . $product['name'] . ' | American Frame';
$page_description = 'Design your custom ' . $product['name'] . ' frame: art size, mats, glazing and mounting.';
$canonical_path   = $product['url'];
$page_styles      = ['checkout', 'customize'];
$page_scripts     = ['customize'];
$body_class       = 'page-customize';
$checkout_mode    = true;
$minimal_icon     = 'pencil';
$minimal_note     = 'Frame Designer';

$frame_w = 1.0;   // moulding width (W) from the product's profile dimensions
foreach ($product['dimensions'] as $d) {
    if ($d[0] === 'W') { $frame_w = (float) trim($d[2], '"'); }
}
$config = [
    'product' => ['name' => $product['name'], 'sku' => $product['sku'], 'width' => $frame_w, 'url' => base_path() . 'product.php', 'line' => $product['name'] . ' Wood Picture Frame'],
    'frames' => array_map(fn ($f) => $f + ['thumb' => asset($f['image'])], $cz_frames), 'framePid' => $product['pid'],
    'services' => $cz_services, 'acrylics' => $cz_acrylics, 'mounts' => $cz_mounts, 'mats' => $cz_mats, 'rates' => $cz_rates,
    'cartUrl' => base_path() . 'cart.php?added=1', 'listUrl' => base_path() . 'category.php',
];
$fractions = ['0' => '0', '0.125' => '1/8', '0.25' => '1/4', '0.375' => '3/8', '0.5' => '1/2', '0.625' => '5/8', '0.75' => '3/4', '0.875' => '7/8'];

/** Whole-inch + fraction pair of selects. */
function cz_size(string $name, int $min, int $max, int $value, string $label): void
{
    global $fractions; ?>
  <div class="cz-size" role="group" aria-label="<?= e($label) ?>">
    <select name="<?= e($name) ?>_in" aria-label="<?= e($label) ?> inches" data-cz-input>
      <?php for ($i = $min; $i <= $max; $i++): ?><option value="<?= $i ?>"<?= $i === $value ? ' selected' : '' ?>><?= $i ?></option><?php endfor; ?>
    </select>
    <select name="<?= e($name) ?>_fr" aria-label="<?= e($label) ?> fraction" data-cz-input>
      <?php foreach ($fractions as $v => $t): ?><option value="<?= e((string) $v) ?>"><?= e($t) ?></option><?php endforeach; ?>
    </select>
    <span class="cz-size__unit">Inches</span>
  </div>
<?php }

/** Small "i" help bubble. */
function cz_info(string $text): string
{
    return $text === '' ? '' : '<span class="cz-info" tabindex="0" role="note" aria-label="' . e($text) . '">' . icon('info', 'icon icon--xs') . '<span class="cz-info__tip">' . e($text) . '</span></span>';
}

require __DIR__ . '/partials/head.php';
?>
<main id="main" class="cz" data-cz>
  <script type="application/json" id="cz-config"><?= json_encode($config, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>

  <!-- Left: the frame on a wall, size facts, frame picker -->
  <section class="cz-stage" aria-label="Your design">
    <div class="cz-wall">
      <div class="cz-preview" data-cz-preview aria-hidden="true">
        <div class="cz-frame" data-cz-frame>
          <div class="cz-mat" data-cz-mat>
            <div class="cz-mat2" data-cz-mat2>
              <div class="cz-window" data-cz-window><img alt="" data-cz-art hidden></div>
            </div>
          </div>
        </div>
      </div>
      <!-- Kit + price under the preview -->
      <div class="cz-price">
        <div class="cz-price__main">
          <div>
            <span class="cz-price__kit" data-cz-kit>My Custom Frame Kit</span>
            <details class="cz-price__details">
              <summary>Size details <span class="cz-price__toggle" aria-hidden="true"></span></summary>
              <dl class="cz-summary__dims" data-cz-dims></dl>
            </details>
          </div>
          <strong class="cz-price__total" data-cz-total>$0.00</strong>
        </div>
      </div>
    </div>
    <!-- Change frame: corners of every customizable frame -->
      <div class="cz-frames" aria-labelledby="cz-frames-title">
        <div class="cz-frames__head">
          <p class="cz-frames__title" id="cz-frames-title">Change Frame <span class="cz-frames__count"><?= count($cz_frames) ?> frames</span></p>
          <p class="cz-frames__current" data-cz-frame-name><?= e($product['name']) ?></p>
        </div>
        <div class="cz-frames__rail">
          <button class="cz-frames__arrow" type="button" data-cz-frames-scroll="-1" aria-label="Previous frames"><?= icon('chevron-left', 'icon icon--sm') ?></button>
          <ul class="cz-frames__list" role="radiogroup" aria-labelledby="cz-frames-title" data-cz-frames>
            <?php foreach ($cz_frames as $f): ?>
            <li>
              <button class="cz-frames__item<?= $f['pid'] === $product['pid'] ? ' is-active' : '' ?>" type="button" role="radio" aria-checked="<?= $f['pid'] === $product['pid'] ? 'true' : 'false' ?>" data-cz-pick="<?= e($f['pid']) ?>" title="<?= e($f['name']) ?>">
                <span class="cz-frames__thumb"><img src="<?= e(asset($f['image'])) ?>" alt="" width="160" height="160" loading="lazy" decoding="async"></span>
                <span class="cz-frames__name"><?= e(preg_replace('/ (Wood Picture Frame|Canvas Float Frame|Canvas Float)$/', '', $f['name'])) ?></span>
              </button>
            </li>
            <?php endforeach; ?>
          </ul>
          <button class="cz-frames__arrow" type="button" data-cz-frames-scroll="1" aria-label="More frames"><?= icon('chevron-right', 'icon icon--sm') ?></button>
        </div>
      </div>

  </section>

  <!-- Right: steps -->
  <section class="cz-panel" aria-labelledby="cz-title">
    <header class="cz-panel__head">
      <div class="cz-panel__product">
        <p class="cz-panel__eyebrow"><span data-cz-sku-line>SKU: <?= e($product['sku']) ?></span></p>
        <h1 class="cz-panel__name" id="cz-title" data-cz-name><?= e($product['name']) ?></h1>
      </div>
      <a class="cz-panel__close" href="<?= e(base_path() . 'product.php') ?>" aria-label="Close customizer and return to the product"><?= icon('close') ?></a>
    </header>

    <nav class="cz-steps" aria-label="Customization steps">
      <div class="cz-steps__top">
        <p class="cz-steps__count"><strong data-cz-step-n>01</strong><span>/ <span data-cz-step-t>07</span></span><em data-cz-step-name>Service</em></p>
        <button class="cz-steps__menu-btn" type="button" aria-expanded="false" aria-controls="cz-menu" data-cz-menu-btn>All steps <?= icon('chevron-down', 'icon icon--xs') ?></button>
      </div>
      <ol class="cz-seg" data-cz-seg aria-hidden="true"></ol>
      <div class="cz-menu" id="cz-menu" data-cz-menu hidden>
        <ol class="cz-menu__list" data-cz-chips></ol>
      </div>
    </nav>

    <form class="cz-body" data-cz-form novalidate onsubmit="return false">

      <!-- 1. Service -->
      <fieldset class="cz-step" data-step="service" data-label="Service" data-next="Art Size">
        <legend class="cz-h">Select Your Service</legend>
        <div class="cz-cards">
          <?php foreach ($cz_services as $i => $sv): ?>
          <label class="cz-card">
            <input type="radio" name="service" value="<?= e($sv['id']) ?>"<?= $i === 0 ? ' checked' : '' ?> data-cz-input>
            <span class="cz-card__title"><?= e($sv['title']) ?></span>
            <span class="cz-card__text"><?= e($sv['text']) ?></span>
          </label>
          <?php if ($sv['id'] === 'diy'): ?>
          <div class="cz-sub" data-cz-show="service=diy">
            <p class="cz-label">Upload Preview Image</p>
            <label class="cz-radio"><input type="radio" name="preview" value="no" checked data-cz-input><span>No, I will design my frame without a preview.</span></label>
            <label class="cz-radio"><input type="radio" name="preview" value="yes" data-cz-input><span>Yes, I would like to preview my image in my frame as I design.</span></label>
          </div>
          <?php endif; ?>
          <?php endforeach; ?>
        </div>
        <div class="cz-upload" data-cz-show="upload">
          <p class="cz-label" data-cz-upload-label>Upload your image</p>
          <label class="cz-drop">
            <input type="file" accept="image/*" data-cz-file>
            <?= icon('plus', 'icon') ?>
            <span><strong>Choose an image</strong> or drag it here</span>
            <small>JPG or PNG. For Print &amp; Frame, use your full-resolution file.</small>
          </label>
          <p class="cz-upload__name" data-cz-file-name hidden></p>
        </div>
      </fieldset>

      <!-- 2. Art size -->
      <fieldset class="cz-step" data-step="size" data-label="Art Size" data-next="Choose Mat Board Style" hidden>
        <legend class="cz-h">Art Size <?= cz_info('Measure the visible artwork (or print) you want to frame, in inches.') ?></legend>
        <p class="cz-label">Width</p>
        <?php cz_size('w', 1, 60, 5, 'Width'); ?>
        <p class="cz-label">Height</p>
        <?php cz_size('h', 1, 60, 5, 'Height'); ?>
      </fieldset>

      <!-- 3. Mat style -->
      <fieldset class="cz-step" data-step="style" data-label="Mat Board Style" data-next="Choose Bottom Mat Board Color" hidden>
        <legend class="cz-h">Choose Mat Board Style</legend>
        <div class="cz-tiles">
          <?php foreach ($cz_mat_styles as $i => $ms): ?>
          <label class="cz-tile">
            <input class="sr-only" type="radio" name="style" value="<?= e($ms['id']) ?>"<?= $i === 0 ? ' checked' : '' ?> data-cz-input>
            <span class="cz-tile__art cz-tile__art--<?= e($ms['id']) ?>" aria-hidden="true"><i></i><b></b></span>
            <span class="cz-tile__label"><?= e($ms['label']) ?></span>
          </label>
          <?php endforeach; ?>
        </div>
      </fieldset>

      <!-- 4. Mat colours (top mat only for Double Mat) -->
      <?php foreach (['top' => 'Top', 'bottom' => 'Bottom'] as $layer => $Layer): ?>
      <fieldset class="cz-step" data-step="color-<?= $layer ?>" data-label="<?= $Layer ?> Mat Board Color" data-next="<?= $layer === 'top' ? 'Choose Bottom Mat Board Color' : 'Choose Bottom Mat Board Cut & Offset' ?>" hidden>
        <legend class="cz-h">Choose <?= $Layer ?> Mat Board Color</legend>
        <div class="cz-filters">
          <select aria-label="Filter by color family" data-cz-family>
            <option value="">Filter by Color Family</option>
            <?php foreach ($cz_families as $f): ?><option><?= e($f) ?></option><?php endforeach; ?>
          </select>
          <select aria-label="Filter by thickness" data-cz-ply>
            <option value="">Filter by Thickness</option><option>4-ply</option><option>8-ply</option>
          </select>
        </div>
        <p class="cz-label">Select a Color <span class="cz-label__value" data-cz-mat-name="<?= $layer ?>"></span></p>
        <div class="cz-swatches" role="radiogroup" aria-label="<?= $Layer ?> mat color">
          <?php foreach ($cz_mats as $i => $m): ?>
          <label class="cz-swatch" data-family="<?= e($m['family']) ?>" data-ply="<?= e($m['ply']) ?>" title="<?= e(($m['sku'] ? $m['sku'] . ' – ' : '') . $m['name']) ?>">
            <input class="sr-only" type="radio" name="mat_<?= $layer ?>" value="<?= e($m['id']) ?>"<?= ($layer === 'bottom' ? $i === 0 : $i === 72) ? ' checked' : '' ?> data-cz-input>
            <span style="--sw: <?= e($m['hex']) ?>"></span>
          </label>
          <?php endforeach; ?>
        </div>
        <p class="cz-empty" data-cz-none hidden>No mat boards match these filters.</p>
        <div class="cz-or"><span>Or</span></div>
        <div class="cz-sku">
          <label class="cz-label" for="sku-<?= $layer ?>">Know your Mat SKU?</label>
          <div class="cz-sku__row">
            <input id="sku-<?= $layer ?>" type="text" placeholder="Enter SKU here" autocomplete="off" data-cz-sku="<?= $layer ?>">
            <button class="btn btn--primary btn--sm" type="button" data-cz-find="<?= $layer ?>">Find</button>
          </div>
          <p class="cz-sku__msg" role="status" data-cz-sku-msg="<?= $layer ?>"></p>
        </div>
      </fieldset>
      <?php endforeach; ?>

      <!-- 5. Cut & offset -->
      <fieldset class="cz-step" data-step="cut" data-label="Bottom Mat Board Cut & Offset" data-next="Glazing and Mounting" hidden>
        <legend class="cz-h">Choose Bottom Mat Board Cut &amp; Offset</legend>
        <p class="cz-label">Choose Mat Board Cut Shape</p>
        <div class="cz-tiles">
          <?php foreach ($cz_cuts as $c): ?>
          <label class="cz-tile">
            <input class="sr-only" type="radio" name="cut" value="<?= e($c['id']) ?>"<?= $c['id'] === 'rect' ? ' checked' : '' ?> data-cz-input>
            <span class="cz-tile__art cz-tile__art--cut-<?= e($c['id']) ?>" aria-hidden="true"><i></i></span>
            <span class="cz-tile__label"><?= e($c['label']) ?></span>
          </label>
          <?php endforeach; ?>
        </div>
        <div data-cz-show="cut!=nocut">
          <p class="cz-label">Choose Mat Overlap <?= cz_info('How far the mat overlaps the edge of your art on each side, so it stays in place.') ?></p>
          <div class="cz-inline">
            <label class="cz-radio"><input type="radio" name="overlap" value="0" data-cz-input><span>0"</span></label>
            <label class="cz-radio"><input type="radio" name="overlap" value="0.125" checked data-cz-input><span>1/8"</span></label>
          </div>
        </div>
        <p class="cz-label">Select Mat Border Width <?= cz_info('The visible width of mat around the opening.') ?></p>
        <label class="cz-radio"><input type="radio" name="borders" value="equal" checked data-cz-input><span>Make all borders equal</span></label>
        <div class="cz-sub" data-cz-show="borders=equal"><?php cz_size('b', 0, 8, 3, 'Border'); ?></div>
        <label class="cz-radio"><input type="radio" name="borders" value="custom" data-cz-input><span>Customize Mat Borders</span></label>
        <div class="cz-sub cz-borders" data-cz-show="borders=custom">
          <p class="cz-label">Top</p><?php cz_size('bt', 0, 8, 3, 'Top border'); ?>
          <p class="cz-label">Sides</p><?php cz_size('bs', 0, 8, 3, 'Side borders'); ?>
          <p class="cz-label">Bottom</p><?php cz_size('bb', 0, 8, 3, 'Bottom border'); ?>
        </div>
      </fieldset>

      <!-- 6. Glazing and mounting -->
      <fieldset class="cz-step" data-step="glazing" data-label="Glazing and Mounting" data-next="Review" hidden>
        <legend class="cz-h">Glazing and Mounting</legend>
        <p class="cz-label cz-label--lg">Choose Acrylic (Plexi-glass)</p>
        <div class="cz-list">
          <?php foreach ($cz_acrylics as $i => $a): ?>
          <label class="cz-option">
            <input type="radio" name="acrylic" value="<?= e($a['sku']) ?>"<?= $i === 0 ? ' checked' : '' ?> data-cz-input>
            <span class="cz-option__name"><?= $a['sku'] === 'none' ? 'None' : '<b>' . e($a['sku']) . '</b> ' . e($a['name']) ?></span>
            <?= cz_info($a['info']) ?>
            <span class="cz-option__price" data-cz-price="acrylic:<?= e($a['sku']) ?>"></span>
          </label>
          <?php endforeach; ?>
        </div>
        <p class="cz-label cz-label--lg">Choose Mounting Board</p>
        <div class="cz-list">
          <?php foreach ($cz_mounts as $i => $mt): ?>
          <label class="cz-option">
            <input type="radio" name="mount" value="<?= e($mt['sku']) ?>"<?= $i === 0 ? ' checked' : '' ?> data-cz-input>
            <span class="cz-option__name"><?= $mt['sku'] === 'none' ? 'None' : '<b>' . e($mt['sku']) . '</b> ' . e($mt['name']) ?></span>
            <?= cz_info($mt['info']) ?>
            <span class="cz-option__price" data-cz-price="mount:<?= e($mt['sku']) ?>"></span>
          </label>
          <?php endforeach; ?>
        </div>
      </fieldset>

      <!-- 7. Review -->
      <fieldset class="cz-step" data-step="review" data-label="Review" hidden>
        <legend class="cz-h">Review</legend>
        <p class="cz-label cz-label--lg">Item summary</p>
        <dl class="cz-review" data-cz-review></dl>
        <label class="cz-field">
          <span>Name Your Design (Optional)</span>
          <input type="text" name="design_name" value="My Custom Design" maxlength="60" data-cz-input>
        </label>
        <div class="cz-buy">
          <label class="cz-field cz-field--qty"><span>Qty</span>
            <span class="qty" role="group">
              <button class="qty__btn" type="button" data-cz-qty="-1" aria-label="Decrease quantity"><?= icon('minus', 'icon icon--xs') ?></button>
              <input class="qty__input" type="number" name="qty" min="1" max="99" value="1" inputmode="numeric" data-cz-input>
              <button class="qty__btn" type="button" data-cz-qty="1" aria-label="Increase quantity"><?= icon('plus', 'icon icon--xs') ?></button>
            </span>
          </label>
          <strong class="cz-buy__total" data-cz-total>$0.00</strong>
        </div>
        <button class="btn btn--primary cz-buy__add" type="button" data-cz-add><span>Add to Cart</span> <?= icon('arrow-right', 'icon icon--sm') ?></button>
        <button class="btn btn--secondary cz-buy__save" type="button" data-cz-save><span>Save Design, Change Frame</span> <?= icon('arrow-right', 'icon icon--sm') ?></button>
        <p class="cz-saved" role="status" data-cz-saved hidden></p>
      </fieldset>
    </form>

    <footer class="cz-panel__foot">
      <button class="btn btn--secondary cz-back" type="button" data-cz-back><?= icon('arrow-left', 'icon icon--sm') ?> <span>Back</span></button>
      <button class="btn btn--primary cz-next" type="button" data-cz-next><span data-cz-next-label>Next: Art Size</span> <?= icon('arrow-right', 'icon icon--sm') ?></button>
    </footer>
  </section>
</main>
<?php require __DIR__ . '/partials/foot.php'; ?>
