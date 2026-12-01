<?php
/** @var array $site @var array $navigation */
$popular_searches = [
    ['label' => 'Custom Wood Frames',  'url' => '/picture-frames/wood-picture-frames'],
    ['label' => 'Custom Metal Frames', 'url' => '/picture-frames/metal-picture-frames'],
    ['label' => 'Canvas Frames',       'url' => '/picture-frames/canvas-frames'],
    ['label' => 'Mat Board',           'url' => '/accessories/mat-board'],
    ['label' => 'Acrylic',             'url' => '/accessories/acrylic-plexi-glass'],
    ['label' => 'QuickShip Frames',    'url' => '/picture-frames/quickship'],
];
?>
<a class="skip-link" href="#main">Skip to content</a>

<?php if (!empty($checkout_mode)): ?>
<!-- Checkout header: logo + reassurance only (no navigation), like the live checkout -->
<header class="checkout-header">
  <div class="container checkout-header__bar">
    <a class="site-header__logo" href="<?= e(store_url('/')) ?>" aria-label="American Frame – Home">
      <img src="<?= e(asset('images/brand/af-logo-2x.png')) ?>" alt="American Frame – Here for the Art" width="340" height="84">
    </a>
    <p class="checkout-header__secure"><?= icon($minimal_icon ?? 'lock', 'icon icon--sm') ?><span><?= e($minimal_note ?? 'Secure Checkout') ?></span></p>
    <a class="checkout-header__help" href="tel:<?= e($site['phone_raw']) ?>"><?= icon('phone', 'icon icon--sm') ?><span>Need help? <?= e($site['phone']) ?></span></a>
  </div>
</header>
<?php else: ?>
<!-- Announcement bar -->
<div class="announcement" role="region" aria-label="Store announcements">
  <div class="container announcement__inner">
    <a class="announcement__promo" href="<?= e(store_url($site['promo']['url'])) ?>">
      <strong><?= e($site['promo']['text']) ?></strong>
      <span class="announcement__divider" aria-hidden="true"></span>
      <span><?= e($site['promo']['sub']) ?></span>
    </a>
    <ul class="announcement__links">
      <li><a href="<?= e(store_url('/pictureframeblog')) ?>">Blog</a></li>
      <li><a href="<?= e(store_url('/contact-us')) ?>">Contact Us</a></li>
      <li><a href="tel:<?= e($site['phone_raw']) ?>"><?= icon('phone', 'icon icon--sm') ?><?= e($site['phone']) ?></a></li>
    </ul>
  </div>
</div>

<!-- Site header -->
<header class="site-header" data-header>
  <div class="container site-header__bar">
    <button class="icon-btn site-header__menu-btn" type="button" data-drawer-open aria-controls="mobile-nav" aria-haspopup="dialog" aria-expanded="false">
      <?= icon('menu') ?><span class="sr-only">Open menu</span>
    </button>

    <a class="site-header__logo" href="<?= e(store_url('/')) ?>" aria-label="American Frame – Home">
      <img src="<?= e(asset('images/brand/af-logo-2x.png')) ?>" alt="American Frame – Here for the Art" width="340" height="84">
    </a>

    <nav class="primary-nav" aria-label="Main">
      <ul class="primary-nav__list">
        <?php foreach ($navigation as $i => $item):
          $has_mega = !empty($item['columns']);
          $mega_id  = 'mega-' . $i;
          $is_dropdown = $has_mega && !empty($item['dropdown']);
          $classes  = 'primary-nav__item' . ($has_mega ? ' has-mega' : '') . ($is_dropdown ? ' has-dropdown' : '') . (!empty($item['highlight']) ? ' is-highlight' : '');
        ?>
        <li class="<?= $classes ?>" <?= $has_mega ? 'data-mega' : '' ?>>
          <a class="primary-nav__link" href="<?= e(nav_url($item['url'])) ?>">
            <?= e($item['label']) ?>
            <?php if (!empty($item['badge'])): ?><span class="badge"><?= e($item['badge']) ?></span><?php endif; ?>
          </a>
          <?php if ($has_mega): ?>
          <button class="primary-nav__toggle" type="button" aria-expanded="false" aria-controls="<?= $mega_id ?>">
            <?= icon('chevron-down', 'icon icon--xs') ?><span class="sr-only"><?= e($item['label']) ?> menu</span>
          </button>
          <?php if ($is_dropdown): ?>
          <div class="mega mega--dropdown" id="<?= $mega_id ?>">
            <ul class="mega__links">
              <?php foreach ($item['columns'] as $col): foreach ($col['links'] as $link): ?>
              <li><a href="<?= e(nav_url($link['url'])) ?>"<?= link_attrs(nav_url($link['url'])) ?>><span class="mega__link-label"><?= e($link['label']) ?></span></a></li>
              <?php endforeach; endforeach; ?>
            </ul>
          </div>
          <?php else: ?>
          <div class="mega" id="<?= $mega_id ?>">
            <?php $features = array_values(array_filter([$item['feature'] ?? null, $item['feature2'] ?? null])); ?>
            <div class="container mega__inner mega__inner--f<?= count($features) ?>">
              <div class="mega__columns">
                <?php foreach ($item['columns'] as $col): $tiles = !empty($col['tiles']); ?>
                <div class="mega__col<?= $tiles ? ' mega__col--tiles' : '' ?><?= ($col['tiles'] ?? '') === 'photo' ? ' mega__col--photos' : '' ?>">
                  <a class="mega__title" href="<?= e(nav_url($col['url'])) ?>"><?= e($col['title']) ?></a>
                  <ul class="mega__links<?= $tiles ? ' mega__tiles' : '' ?>">
                    <?php foreach ($col['links'] as $link): ?>
                    <li>
                      <a href="<?= e(nav_url($link['url'])) ?>"<?= link_attrs(nav_url($link['url'])) ?>>
                        <?php if ($tiles && !empty($link['image'])): ?><span class="mega__tile-media"><img src="<?= e(asset($link['image'])) ?>" alt="" width="560" height="560" loading="lazy" decoding="async"></span><?php endif; ?>
                        <span class="mega__link-label"><?= e($link['label']) ?><?php if (!empty($link['badge'])): ?> <span class="badge"><?= e($link['badge']) ?></span><?php endif; ?></span>
                      </a>
                    </li>
                    <?php endforeach; ?>
                  </ul>
                </div>
                <?php endforeach; ?>
              </div>
              <?php foreach ($features as $f): ?>
              <a class="mega__feature" href="<?= e(nav_url($f['url'])) ?>">
                <span class="mega__feature-media"><img src="<?= e(asset($f['image'])) ?>" alt="<?= e($f['alt']) ?>" loading="lazy" decoding="async"></span>
                <span class="mega__feature-body">
                  <span class="eyebrow"><?= e($f['eyebrow']) ?></span>
                  <span class="mega__feature-title"><?= e($f['title']) ?></span>
                  <span class="link-arrow"><?= e($f['cta']) ?> <?= icon('arrow-right', 'icon icon--sm') ?></span>
                </span>
              </a>
              <?php endforeach; ?>
            </div>
            <div class="mega__bar">
              <div class="container mega__bar-inner">
                <a class="mega__all" href="<?= e(nav_url($item['url'])) ?>">Shop All <?= e($item['label']) ?> <?= icon('arrow-right', 'icon icon--sm') ?></a>
                <p class="mega__help">
                  Need help choosing? <a href="tel:<?= e($site['phone_raw']) ?>"><?= icon('phone', 'icon icon--xs') ?><?= e($site['phone']) ?></a>
                </p>
              </div>
            </div>
          </div>
          <?php endif; ?>
          <?php endif; ?>
        </li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="site-header__actions">
      <button class="icon-btn" type="button" data-search-toggle aria-controls="header-search" aria-expanded="false">
        <?= icon('search') ?><span class="sr-only">Search</span>
      </button>
      <div class="account-menu" data-account-menu>
        <a class="icon-btn site-header__account" href="<?= e(store_url('/customer/account/')) ?>" aria-haspopup="true" aria-expanded="false" aria-controls="account-dropdown" data-account-toggle>
          <?= icon('user') ?><span class="sr-only">My Account</span>
        </a>
        <div class="account-dropdown" id="account-dropdown" data-account-dropdown>
          <p class="account-dropdown__title">Welcome to American Frame</p>
          <p class="account-dropdown__text">Sign in to track orders, reorder and save your designs.</p>
          <a class="btn btn--primary account-dropdown__btn" href="<?= e(store_url('/customer/account/login/')) ?>">Sign In</a>
          <a class="btn btn--secondary account-dropdown__btn" href="<?= e(store_url('/customer/account/create/')) ?>">Create an Account</a>
          <ul class="account-dropdown__links">
            <li><a href="<?= e(store_url('/sales/guest/form')) ?>"><?= icon('truck', 'icon icon--sm') ?>Check Order Status</a></li>
            <li><a href="<?= e(store_url('/customer/account/forgotpassword/')) ?>"><?= icon('user', 'icon icon--sm') ?>Forgot Password</a></li>
          </ul>
        </div>
      </div>
      <a class="icon-btn site-header__cart" href="<?= e(store_url('/checkout/cart/')) ?>" data-drawer-open aria-controls="minicart" aria-haspopup="dialog" aria-expanded="false">
        <?= icon('bag') ?>
        <span class="cart-count" data-cart-count aria-hidden="true">0</span>
        <span class="sr-only">My Cart, <span data-cart-count-label>0</span> items</span>
      </a>
    </div>
  </div>

  <span class="scroll-progress" aria-hidden="true" data-scroll-progress></span>

  <!-- Search panel -->
  <div class="header-search" id="header-search" hidden>
    <div class="container header-search__inner">
      <?php $ls = $site['live_search']; ?>
      <form class="search-form" action="<?= e(store_url('/catalogsearch/result/')) ?>" method="get" role="search"
            data-live-search="<?= e(json_encode($ls, JSON_UNESCAPED_SLASHES)) ?>">
        <label class="sr-only" for="header-search-input">Search entire store</label>
        <input class="search-form__input" id="header-search-input" type="search" name="q" placeholder="Search frames, mats, acrylic, printing…" autocomplete="off" required
               role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="search-suggest">
        <button class="search-form__close" type="button" data-search-close><?= icon('close') ?><span class="sr-only">Close search</span></button>
        <button class="search-form__submit" type="submit"><?= icon('search') ?><span class="sr-only">Search</span></button>
      </form>
      <!-- Search-as-you-type results (filled by main.js) -->
      <div class="search-suggest" id="search-suggest" hidden data-search-suggest>
        <ul class="search-suggest__list" role="listbox" aria-label="Product suggestions" data-search-results></ul>
        <p class="search-suggest__empty" data-search-empty hidden></p>
        <a class="search-suggest__all" href="<?= e(store_url('/catalogsearch/result/')) ?>" data-search-all>View all</a>
      </div>
      <?php
      // Offline fallback: real products already on the page, used only if Live Search can't be reached.
      $search_fallback = [];
      foreach (($featured_products ?? []) as $group) {
          foreach ($group['items'] as $it) {
              $search_fallback[] = ['name' => $it['name'], 'url' => store_url($it['url']), 'image' => asset('images/products/' . $it['image'])];
          }
      }
      if ($search_fallback): ?>
      <script type="application/json" data-search-fallback><?= json_encode($search_fallback, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
      <?php endif; ?>
    </div>
  </div>
</header>
<?php endif; ?>

<!-- Mobile navigation drawer -->
<div class="drawer" id="mobile-nav" data-drawer aria-hidden="true">
  <div class="drawer__overlay" data-drawer-close></div>
  <div class="drawer__panel" role="dialog" aria-modal="true" aria-label="Main menu">
    <div class="drawer__head">
      <img src="<?= e(asset('images/brand/af-logo-2x.png')) ?>" alt="American Frame" width="340" height="84" class="drawer__logo">
      <button class="icon-btn" type="button" data-drawer-close><?= icon('close') ?><span class="sr-only">Close menu</span></button>
    </div>

    <form class="search-form search-form--drawer" action="<?= e(store_url('/catalogsearch/result/')) ?>" method="get" role="search">
      <label class="sr-only" for="drawer-search-input">Search entire store</label>
      <?= icon('search', 'icon search-form__icon') ?>
      <input class="search-form__input" id="drawer-search-input" type="search" name="q" placeholder="Search the store" required>
    </form>

    <nav class="drawer__nav" aria-label="Mobile">
      <ul>
        <?php foreach ($navigation as $i => $item): ?>
        <li class="drawer__item<?= !empty($item['highlight']) ? ' is-highlight' : '' ?>">
          <?php if (!empty($item['columns'])): ?>
          <details class="drawer__group">
            <summary><?= e($item['label']) ?><?= icon('chevron-down', 'icon icon--sm') ?></summary>
            <div class="drawer__sub">
              <a class="drawer__all" href="<?= e(nav_url($item['url'])) ?>">Shop all <?= e($item['label']) ?></a>
              <?php foreach ($item['columns'] as $col): ?>
              <p class="drawer__sub-title"><a href="<?= e(nav_url($col['url'])) ?>"><?= e($col['title']) ?></a></p>
              <ul>
                <?php foreach ($col['links'] as $link): ?>
                <li><a href="<?= e(nav_url($link['url'])) ?>"><?= e($link['label']) ?></a></li>
                <?php endforeach; ?>
              </ul>
              <?php endforeach; ?>
            </div>
          </details>
          <?php else: ?>
          <a class="drawer__link" href="<?= e(nav_url($item['url'])) ?>"><?= e($item['label']) ?><?php if (!empty($item['badge'])): ?> <span class="badge"><?= e($item['badge']) ?></span><?php endif; ?></a>
          <?php endif; ?>
        </li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <ul class="drawer__utility">
      <li><a href="<?= e(store_url('/customer/account/')) ?>"><?= icon('user', 'icon icon--sm') ?>My Account</a></li>
      <li><a href="<?= e(store_url('/sales/guest/form')) ?>"><?= icon('truck', 'icon icon--sm') ?>Check Order Status</a></li>
      <li><a href="<?= e(store_url('/contact-us')) ?>"><?= icon('mail', 'icon icon--sm') ?>Contact Us</a></li>
      <li><a href="tel:<?= e($site['phone_raw']) ?>"><?= icon('phone', 'icon icon--sm') ?><?= e($site['phone']) ?></a></li>
    </ul>
  </div>
</div>

<!-- Mini cart drawer -->
<div class="drawer drawer--right minicart" id="minicart" data-drawer data-minicart aria-hidden="true"
     data-free-shipping="<?= e((string) ($site['free_shipping_threshold'] ?? 0)) ?>">
  <div class="drawer__overlay" data-drawer-close></div>
  <div class="drawer__panel minicart__panel" role="dialog" aria-modal="true" aria-labelledby="minicart-title">
    <div class="minicart__head">
      <h2 class="minicart__title" id="minicart-title">Your Cart <span class="minicart__count" data-minicart-count>(0)</span></h2>
      <button class="icon-btn" type="button" data-drawer-close><?= icon('close') ?><span class="sr-only">Close cart</span></button>
    </div>

    <div class="minicart__shipping" data-minicart-shipping hidden>
      <p class="minicart__shipping-text" data-minicart-shipping-text></p>
      <div class="minicart__progress" role="progressbar" aria-label="Progress toward free shipping" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" data-minicart-progress>
        <span class="minicart__progress-bar" data-minicart-progress-bar></span>
      </div>
    </div>

    <div class="minicart__body">
      <ul class="minicart__items" data-minicart-items aria-label="Items in your cart"></ul>

      <div class="minicart__empty" data-minicart-empty>
        <span class="minicart__empty-icon"><?= icon('bag') ?></span>
        <p class="minicart__empty-title">Your cart is empty</p>
        <p class="minicart__empty-text">Find the right frame for your art, cut to size and made in the USA.</p>
        <a class="btn btn--primary" href="<?= e(store_url('/picture-frames')) ?>">Shop Picture Frames</a>
      </div>
    </div>

    <div class="minicart__foot" data-minicart-foot hidden>
      <div class="minicart__subtotal"><span>Subtotal</span><strong data-minicart-subtotal>$0.00</strong></div>
      <p class="minicart__note">Shipping and taxes calculated at checkout.</p>
      <a class="btn btn--primary minicart__checkout" href="<?= e(store_url('/checkout/')) ?>"><span>Checkout</span> <?= icon('arrow-right', 'icon icon--sm') ?></a>
      <a class="btn btn--secondary minicart__viewcart" href="<?= e(store_url('/checkout/cart/')) ?>"><span>View Cart</span> <?= icon('arrow-right', 'icon icon--sm') ?></a>
    </div>

    <p class="sr-only" role="status" aria-live="polite" data-minicart-status></p>
  </div>

  <template id="minicart-item-template">
    <li class="minicart-item">
      <a class="minicart-item__media" data-field="link" tabindex="-1" aria-hidden="true"><img data-field="image" alt="" width="120" height="120" loading="lazy"></a>
      <div class="minicart-item__body">
        <a class="minicart-item__name" data-field="name"></a>
        <dl class="item-options" data-field="options"></dl>
        <details class="minicart-parts" data-field="partsbox">
          <summary><span>See details</span><?= icon('chevron-down', 'icon icon--sm') ?></summary>
          <dl class="child-items" data-field="parts"></dl>
        </details>
        <div class="minicart-item__actions">
          <div class="qty" role="group" data-field="qty-group">
            <button class="qty__btn" type="button" data-action="dec"><?= icon('minus', 'icon icon--xs') ?><span class="sr-only">Decrease quantity</span></button>
            <input class="qty__input" type="number" min="1" max="99" inputmode="numeric" data-field="qty">
            <button class="qty__btn" type="button" data-action="inc"><?= icon('plus', 'icon icon--xs') ?><span class="sr-only">Increase quantity</span></button>
          </div>
          <span class="minicart-item__price" data-field="price"></span>
        </div>
        <div class="minicart-item__links">
          <a class="minicart-item__link" data-field="edit">Edit</a>
          <button class="minicart-item__link" type="button" data-action="remove">Remove</button>
        </div>
      </div>
    </li>
  </template>
</div>
<?php if ((($_GET['minicart'] ?? '') === 'demo' || is_static_build()) && !empty($minicart_demo)):
  $demo = array_map(fn ($i) => ['url' => store_url($i['url']), 'image' => asset($i['image'])] + $i, $minicart_demo); ?>
<script type="application/json" id="minicart-demo"<?= is_static_build() ? ' data-when-query="minicart=demo"' : '' ?>><?= json_encode($demo, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES) ?></script>
<?php endif; ?>
