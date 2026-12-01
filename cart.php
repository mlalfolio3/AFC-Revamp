<?php
declare(strict_types=1);

require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/data.php';
require __DIR__ . '/includes/cart-data.php';
require __DIR__ . '/includes/yotpo.php';

$ratings = yotpo_bottomlines(array_column($cart_more, 'pid'));

$page_title     = 'Shopping Cart | American Frame';
$page_description = 'Review the items in your American Frame cart.';
$canonical_path = '/checkout/cart/';
$page_styles    = ['category', 'cart'];
$page_scripts   = ['category', 'cart'];
$body_class     = 'page-cart';
$show_footer_cta = false;

require __DIR__ . '/partials/head.php';
?>
<main id="main" class="cart-page" data-cart-page data-threshold="<?= (int) ($site['free_shipping_threshold'] ?? 0) ?>">

  <section class="cart-head">
    <nav class="breadcrumb" aria-label="Breadcrumb"><ol><li><a href="<?= e(store_url('/')) ?>">Home</a></li><li aria-current="page">Shopping Cart</li></ol></nav>
    <h1 class="section-title cart-head__title">Shopping Cart <span class="cart-head__count" data-cart-count></span></h1>
    <p class="cart-notice" role="status" data-cart-notice hidden><?= icon('check', 'icon icon--sm') ?><span>Product was successfully added to the cart.</span></p>
  </section>

  <section class="cart-body" aria-label="Cart">
    <div class="cart-lines">
      <div class="cart-table__head" aria-hidden="true">
        <span>Item</span><span>Price</span><span>Qty</span><span>Amount</span>
      </div>
      <ul class="cart-list" data-cart-list></ul>

      <div class="cart-empty" data-cart-empty hidden>
        <span class="minicart__empty-icon"><?= icon('bag') ?></span>
        <p class="cart-empty__title">Your cart is empty</p>
        <p class="cart-empty__text">Find the right frame for your art, cut to size and made in the USA.</p>
        <a class="btn btn--primary" href="<?= e(store_url('/picture-frames')) ?>">Shop Picture Frames <?= icon('arrow-right', 'icon icon--sm') ?></a>
      </div>

      <div class="cart-extras" data-cart-extras>
        <form class="cart-code" action="<?= e(AF_STORE_URL . '/checkout/cart/') ?>" method="get">
          <label class="cart-code__label" for="coupon">Apply Discount Code</label>
          <div class="cart-code__row">
            <input id="coupon" type="text" name="coupon_code" placeholder="Enter discount code" autocomplete="off">
            <button class="btn btn--primary btn--sm" type="submit">Apply</button>
          </div>
        </form>
        <form class="cart-code" action="<?= e(AF_STORE_URL . '/checkout/cart/') ?>" method="get">
          <label class="cart-code__label" for="giftcard">Gift Cards</label>
          <div class="cart-code__row">
            <input id="giftcard" type="text" name="giftcard_code" placeholder="Enter gift card code" autocomplete="off">
            <button class="btn btn--primary btn--sm" type="submit">Apply</button>
          </div>
        </form>
      </div>
    </div>

    <aside class="cart-summary" aria-labelledby="summary-title">
      <h2 class="cart-summary__title" id="summary-title">Summary</h2>
      <div class="cart-summary__ship" data-cart-ship>
        <p data-cart-ship-text></p>
        <div class="cart-summary__progress"><span data-cart-ship-bar></span></div>
      </div>
      <dl class="cart-summary__rows">
        <div><dt>Subtotal</dt><dd data-cart-subtotal>$0.00</dd></div>
        <div><dt>Shipping</dt><dd>Calculated at checkout</dd></div>
        <div><dt>Tax</dt><dd>Calculated at checkout</dd></div>
      </dl>
      <details class="cart-extra cart-extra--plain">
        <summary>Estimate Shipping and Tax <?= icon('chevron-down', 'icon icon--sm') ?></summary>
        <p class="cart-summary__note">Enter your destination at checkout to get a shipping estimate.</p>
      </details>
      <div class="cart-summary__total"><span>Order Total</span><strong data-cart-total>$0.00</strong></div>
      <p class="cart-summary__note"><?= icon('truck', 'icon icon--sm') ?>Most orders ship in 3-4 business days</p>
      <a class="btn btn--primary cart-summary__checkout" href="<?= e(store_url('/checkout/')) ?>" data-cart-checkout><span>Proceed to Checkout</span> <?= icon('arrow-right', 'icon icon--sm') ?></a>
      <ul class="payments cart-summary__pay" aria-label="We accept">
        <?php foreach ([['visa', 'Visa'], ['mastercard', 'Mastercard'], ['amex', 'American Express'], ['discover', 'Discover'], ['paypal', 'PayPal'], ['applepay', 'Apple Pay'], ['googlepay', 'Google Pay']] as $pm): ?>
        <li class="payments__item" title="<?= e($pm[1]) ?>"><?= icon('pay-' . $pm[0]) ?><span class="sr-only"><?= e($pm[1]) ?></span></li>
        <?php endforeach; ?>
      </ul>
    </aside>
  </section>

  <!-- More choices (accessories the live cart recommends) -->
  <section class="cart-more" aria-labelledby="more-title">
    <header class="section-head">
      <div>
        <p class="eyebrow">Finish the Job</p>
        <h2 class="section-title" id="more-title">More choices</h2>
      </div>
    </header>
    <ul class="plp-grid cart-more__grid">
      <?php foreach ($cart_more as $p): $r = $ratings[$p['pid']] ?? null; $url = product_url($p['url']); ?>
      <li class="pcard">
        <a class="pcard__media" href="<?= e($url) ?>" tabindex="-1" aria-hidden="true"><img src="<?= e(asset($p['image'])) ?>" alt="" width="400" height="400" loading="lazy" decoding="async"></a>
        <div class="pcard__body">
          <a class="pcard__name" href="<?= e($url) ?>"><?= e($p['name']) ?></a>
          <?php if ($r): ?>
          <a class="pcard__rating" href="<?= e($url) ?>#yotpo-reviews"><?= rating_stars((float) $r['average'], 'Rated ' . number_format($r['average'], 1) . ' out of 5') ?><span><?= e(number_format($r['average'], 1)) ?> (<?= (int) $r['total'] ?>)</span></a>
          <?php else: ?>
          <a class="pcard__rating pcard__rating--empty" href="<?= e($url) ?>#yotpo-reviews"><span class="stars stars--outline" role="img" aria-label="No reviews yet"><?= str_repeat(icon('star-outline'), 5) ?></span><span>0</span></a>
          <?php endif; ?>
          <span class="pcard__price">$<?= e(number_format($p['price'], 2)) ?></span>
        </div>
        <div class="pcard__actions">
          <button class="btn btn--primary btn--sm pcard__btn" type="button" data-add-to-cart data-stay
                  data-product='<?= e(json_encode(['id' => $p['pid'], 'name' => $p['name'], 'url' => $url, 'image' => asset($p['image']), 'price' => $p['price'], 'options' => []], JSON_UNESCAPED_SLASHES)) ?>'>
            <span>Add to Cart</span> <?= icon('arrow-right', 'icon icon--sm') ?>
          </button>
        </div>
      </li>
      <?php endforeach; ?>
    </ul>
  </section>

  <?php
    $seed = array_map(function ($d) { $d['url'] = store_url($d['url']); $d['image'] = asset($d['image']); return $d; }, $cart_designs);
  ?>
  <script type="application/json" id="cart-seed"><?= json_encode($seed, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>

  <template id="cart-line-tpl">
    <li class="cart-line">
      <a class="cart-line__media" data-f="link"><img alt="" width="160" height="160" data-f="image"></a>
      <div class="cart-line__info">
        <a class="cart-line__name" data-f="name"></a>
        <dl class="item-options" data-f="opts"></dl>
        <details class="cart-parts" data-f="partsbox">
          <summary><span>Design details</span><?= icon('chevron-down', 'icon icon--sm') ?></summary>
          <dl class="child-items" data-f="parts"></dl>
        </details>
        <div class="cart-line__actions">
          <a class="cart-line__link" data-f="edit">Edit</a>
          <a class="cart-line__link" data-f="wish">Move to Wishlist</a>
          <button class="cart-line__link" type="button" data-act="remove">Remove</button>
        </div>
      </div>
      <span class="cart-line__price" data-f="price"></span>
      <div class="qty cart-line__qty" role="group">
        <button class="qty__btn" type="button" data-act="dec" aria-label="Decrease quantity"><?= icon('minus', 'icon icon--xs') ?></button>
        <input class="qty__input" type="number" min="1" max="99" inputmode="numeric" data-f="qty">
        <button class="qty__btn" type="button" data-act="inc" aria-label="Increase quantity"><?= icon('plus', 'icon icon--xs') ?></button>
      </div>
      <span class="cart-line__amount" data-f="amount"></span>
    </li>
  </template>
</main>
<?php require __DIR__ . '/partials/foot.php'; ?>
