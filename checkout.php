<?php
declare(strict_types=1);

require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/data.php';
require __DIR__ . '/includes/checkout-data.php';

$page_title     = 'Checkout | American Frame';
$page_description = 'Secure checkout.';
$canonical_path = '/checkout/';
$page_styles    = ['cart', 'checkout'];
$page_scripts   = ['checkout'];
$body_class     = 'page-checkout';
$checkout_mode  = true;

require __DIR__ . '/partials/head.php';
?>
<main id="main" class="co" data-checkout data-threshold="<?= (int) ($site['free_shipping_threshold'] ?? 0) ?>">

  <p class="co-notice" data-co-free hidden><?= icon('check', 'icon icon--sm') ?><span>This cart qualifies for Free Ground Shipping. One discount per order. <a href="<?= e(store_url('/shippingdetails')) ?>">Click for details.</a></span></p>

  <nav class="co-steps" aria-label="Checkout progress">
    <ol>
      <li class="co-step is-current" data-co-step-ind="1">
        <button type="button" class="co-step__btn" data-co-goto="1" disabled>
          <span class="co-step__num"><span>1</span></span>
          <span class="co-step__text"><span class="co-step__kicker">Step 1</span><span class="co-step__label">Shipping</span></span>
        </button>
      </li>
      <li class="co-step" data-co-step-ind="2">
        <button type="button" class="co-step__btn" data-co-goto="2" disabled>
          <span class="co-step__num"><span>2</span></span>
          <span class="co-step__text"><span class="co-step__kicker">Step 2</span><span class="co-step__label">Review &amp; Payments</span></span>
        </button>
      </li>
    </ol>
    <span class="co-steps__bar" aria-hidden="true"><span data-co-progress></span></span>
  </nav>

  <div class="co-body">
    <div class="co-main">

      <!-- Step 1: Shipping -->
      <section class="co-panel" data-co-step="1" aria-labelledby="ship-title">
        <h1 class="co-h" id="ship-title">Shipping Address</h1>
        <div class="co-addresses" role="radiogroup" aria-labelledby="ship-title">
          <?php foreach ($checkout_addresses as $i => $a): ?>
          <label class="co-address">
            <input class="sr-only" type="radio" name="address" value="<?= e($a['id']) ?>"<?= $i === 0 ? ' checked' : '' ?> data-co-address='<?= e(json_encode($a, JSON_UNESCAPED_SLASHES)) ?>'>
            <span class="co-address__check" aria-hidden="true"><?= icon('check', 'icon') ?></span>
            <strong><?= e($a['name']) ?></strong>
            <?php if (!empty($a['company'])): ?><span><?= e($a['company']) ?></span><?php endif; ?>
            <?php foreach ($a['lines'] as $l): ?><span><?= e($l) ?></span><?php endforeach; ?>
            <span class="co-address__phone"><?= e($a['phone']) ?></span>
            <span class="co-address__cta"><?= $i === 0 ? 'Shipping here' : 'Ship here' ?></span>
          </label>
          <?php endforeach; ?>
          <button class="co-address co-address--new" type="button" aria-haspopup="dialog" aria-controls="co-new" data-co-new><?= icon('plus', 'icon') ?><span>New Address</span></button>
        </div>

        <dialog class="co-modal" id="co-new" aria-labelledby="co-new-title" data-co-modal>
          <form class="co-modal__box" method="dialog" data-co-new-form novalidate>
            <header class="co-modal__head">
              <h2 class="co-modal__title" id="co-new-title">Shipping Address</h2>
              <button class="icon-btn co-modal__close" type="button" data-co-new-cancel aria-label="Close"><?= icon('close') ?></button>
            </header>
            <div class="co-modal__body">
              <div class="co-grid">
                <label class="co-field"><span>First Name <i aria-hidden="true">*</i></span><input name="firstname" autocomplete="given-name" value="<?= e(explode(' ', $checkout_addresses[0]['name'])[0]) ?>" required></label>
                <label class="co-field"><span>Last Name <i aria-hidden="true">*</i></span><input name="lastname" autocomplete="family-name" value="<?= e(explode(' ', $checkout_addresses[0]['name'], 2)[1] ?? '') ?>" required></label>
                <label class="co-field co-field--wide"><span>Company</span><input name="company" autocomplete="organization"></label>
                <fieldset class="co-field co-field--wide co-street">
                  <legend>Street Address <i aria-hidden="true">*</i></legend>
                  <input name="street1" autocomplete="address-line1" aria-label="Street address line 1" required>
                  <input name="street2" autocomplete="address-line2" aria-label="Street address line 2">
                  <input name="street3" autocomplete="address-line3" aria-label="Street address line 3">
                </fieldset>
                <label class="co-field"><span>Country <i aria-hidden="true">*</i></span><select name="country" autocomplete="country-name" required><option>United States</option></select></label>
                <label class="co-field"><span>State/Province <i aria-hidden="true">*</i></span><select name="region" autocomplete="address-level1" required><option value="">Select a state</option><?php foreach ($checkout_regions as $r): ?><option><?= e($r) ?></option><?php endforeach; ?></select></label>
                <label class="co-field"><span>City <i aria-hidden="true">*</i></span><input name="city" autocomplete="address-level2" required></label>
                <label class="co-field"><span>Zip/Postal Code <i aria-hidden="true">*</i></span><input name="postcode" autocomplete="postal-code" inputmode="numeric" required></label>
                <label class="co-field co-field--wide"><span>Phone Number <i aria-hidden="true">*</i></span><input name="telephone" type="tel" autocomplete="tel" required></label>
              </div>
              <label class="co-check co-modal__save"><input type="checkbox" name="save" checked><span>Save in address book</span></label>
            </div>
            <footer class="co-modal__foot">
              <button class="text-link co-modal__cancel" type="button" data-co-new-cancel>Cancel</button>
              <button class="btn btn--primary" type="submit"><span>Ship Here</span> <?= icon('arrow-right', 'icon icon--sm') ?></button>
            </footer>
          </form>
        </dialog>

        <div class="co-whitelabel">
          <h2 class="co-h co-h--sm">White Label Shipping</h2>
          <label class="co-check"><input type="checkbox" name="white_label"><span>I’m a reseller. Please ship my order without American Frame branding.</span></label>
        </div>

        <h2 class="co-h">Shipping Methods</h2>
        <fieldset class="co-methods">
          <legend class="sr-only">Shipping method</legend>
          <?php foreach ($checkout_methods as $m): ?>
          <label class="co-method"<?= !empty($m['needs_free']) ? ' data-co-needs-free' : '' ?>>
            <input type="radio" name="method" value="<?= e($m['id']) ?>" data-price="<?= e((string) $m['price']) ?>" data-label="<?= e($m['name']) ?>" data-summary="<?= e($m['summary'] ?? $m['name']) ?>">
            <span class="co-method__price"><?= $m['price'] > 0 ? '$' . number_format($m['price'], 2) : 'Free' ?></span>
            <span class="co-method__name"><?= e($m['name']) ?></span>
            <span class="co-method__carrier"><?= e($m['carrier']) ?></span>
          </label>
          <?php endforeach; ?>
        </fieldset>
        <p class="co-error" role="alert" data-co-error hidden>Please choose a shipping method.</p>

        <div class="co-actions">
          <a class="text-link" href="<?= e(store_url('/checkout/cart/')) ?>">Back to Cart</a>
          <button class="btn btn--primary co-next" type="button" data-co-next><span>Next</span> <?= icon('arrow-right', 'icon icon--sm') ?></button>
        </div>
      </section>

      <!-- Step 2: Review & Payments (same sections as the live checkout) -->
      <section class="co-panel" data-co-step="2" aria-labelledby="pay-title" hidden>
        <h1 class="co-h" id="verify-title">Verify Your Address</h1>
        <div class="co-verify">
          <p>We were unable to validate your address.</p>
          <p class="co-verify__msg"><?= icon('info', 'icon icon--sm') ?>The address number is out of range</p>
          <p>If the address below is correct then you don’t need to do anything. To change your address, <button class="co-inline-link" type="button" data-co-back>click here</button>.</p>
          <address class="co-verify__addr" data-co-verify-addr></address>
        </div>

        <h2 class="co-h" id="pay-title">Payment Method</h2>
        <div class="co-pay">
          <label class="co-pay__opt">
            <input type="radio" name="payment" value="card" checked>
            <span class="co-pay__label">Credit Card</span>
          </label>
          <div class="co-card" data-co-card>
            <div class="co-card__col">
              <p class="co-card__heading">Card Details</p>
              <div class="co-cc">
                <label class="co-field co-cc__number"><span>Credit Card Number <i aria-hidden="true">*</i></span><input inputmode="numeric" autocomplete="cc-number" placeholder="4111 1111 1111 1111" required></label>
                <ul class="co-cc__types" aria-label="Accepted cards">
                  <?php foreach ([['AE', 'American Express'], ['VI', 'Visa'], ['MC', 'Mastercard'], ['DI', 'Discover']] as $cc): ?>
                  <li><img src="<?= e(asset('images/pay/' . $cc[0] . '.png')) ?>" alt="<?= e($cc[1]) ?>" width="48" height="48"></li>
                  <?php endforeach; ?>
                </ul>
                <label class="co-field co-cc__exp"><span>Expiration Date <i aria-hidden="true">*</i></span><input autocomplete="cc-exp" placeholder="MM/YY" required></label>
                <label class="co-field co-cc__cvv"><span>Card Verification Number <i aria-hidden="true">*</i></span><input inputmode="numeric" autocomplete="cc-csc" placeholder="123" required></label>
              </div>
              <label class="co-check"><input type="checkbox" checked><span>Save for later use.</span></label>
            </div>
            <div class="co-card__col co-card__col--billing">
              <p class="co-card__heading">Billing Address</p>
              <label class="co-check"><input type="checkbox" checked data-co-same><span>My billing and shipping address are the same</span></label>
              <address class="co-card__billing" data-co-billing></address>
            </div>
            <div class="co-card__foot">
              <p class="co-card__secure"><?= icon('lock', 'icon icon--sm') ?>Your payment details are encrypted and processed securely.</p>
              <a class="btn btn--primary co-next co-card__place" href="<?= e(AF_STORE_URL . '/checkout/') ?>"><span>Place Order</span> <?= icon('arrow-right', 'icon icon--sm') ?></a>
            </div>
          </div>
          <label class="co-pay__opt">
            <input type="radio" name="payment" value="google">
            <span class="co-pay__label">Google Pay</span>
            <img class="co-pay__mark co-pay__mark--gpay" src="<?= e(asset('images/pay/GooglePay_AcceptanceMark.svg')) ?>" alt="" width="56" height="32">
          </label>
          <label class="co-pay__opt">
            <input type="radio" name="payment" value="paypal">
            <span class="co-pay__label">PayPal</span>
            <img class="co-pay__mark" src="<?= e(asset('images/pay/paypal.png')) ?>" alt="" width="54" height="32">
          </label>
        </div>

        <div class="cart-extras co-codes">
          <form class="cart-code" action="<?= e(AF_STORE_URL . '/checkout/') ?>" method="get">
            <label class="cart-code__label" for="co-coupon">Apply Discount Code</label>
            <div class="cart-code__row"><input id="co-coupon" type="text" name="coupon_code" placeholder="Enter discount code" autocomplete="off"><button class="btn btn--primary btn--sm" type="submit">Apply</button></div>
          </form>
          <form class="cart-code" action="<?= e(AF_STORE_URL . '/checkout/') ?>" method="get">
            <label class="cart-code__label" for="co-gift">Apply Gift Card</label>
            <div class="cart-code__row"><input id="co-gift" type="text" name="giftcard_code" placeholder="Enter the gift card code" autocomplete="off"><button class="btn btn--primary btn--sm" type="submit">Apply</button></div>
            <button class="text-link cart-code__balance" type="submit" name="see_balance" value="1">See Balance</button>
          </form>
        </div>

        <div class="co-actions">
          <button class="text-link" type="button" data-co-back>Back to Shipping</button>
          <a class="btn btn--primary co-next" href="<?= e(AF_STORE_URL . '/checkout/') ?>" data-co-place-bottom hidden><span>Place Order</span> <?= icon('arrow-right', 'icon icon--sm') ?></a>
        </div>
      </section>
    </div>

    <!-- Order summary -->
    <div class="co-side">
      <aside class="cart-summary co-summary" aria-labelledby="sum-title">
        <h2 class="cart-summary__title" id="sum-title">Order Summary</h2>
        <dl class="cart-summary__rows">
          <div><dt>Cart Subtotal</dt><dd data-co-subtotal>$0.00</dd></div>
          <div><dt>Shipping<span class="co-sum-method" data-co-sum-method></span></dt><dd data-co-ship>Not yet calculated</dd></div>
        </dl>
        <div class="cart-summary__total"><span>Order Total</span><strong data-co-total>$0.00</strong></div>
        <label class="co-comments" data-co-only="2" hidden><span>Order Comments</span><textarea rows="3" name="order_comments" placeholder="Anything we should know about this order?"></textarea></label>
        <details class="co-items" open>
          <summary><span data-co-count>0 Items in Cart</span><?= icon('chevron-down', 'icon icon--sm') ?></summary>
          <ul class="co-items__list" data-co-items></ul>
        </details>
        <a class="text-link co-summary__edit" href="<?= e(store_url('/checkout/cart/')) ?>" data-co-only="1">Edit Cart</a>
      </aside>
      <div class="co-shipinfo" data-co-only="2" hidden>
        <div class="co-shipinfo__block">
          <div class="co-shipinfo__head"><h3>Ship To</h3><button class="text-link" type="button" data-co-back>Edit</button></div>
          <address data-co-shipto></address>
        </div>
        <div class="co-shipinfo__block">
          <div class="co-shipinfo__head"><h3>Shipping Method</h3><button class="text-link" type="button" data-co-back>Edit</button></div>
          <p data-co-shipmethod></p>
        </div>
      </div>
    </div>
  </div>
</main>
<?php require __DIR__ . '/partials/foot.php'; ?>
