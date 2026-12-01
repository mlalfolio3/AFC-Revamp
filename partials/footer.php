<?php
/** @var array $site @var array $footer_columns @var array $legal_links @var array $social_links */
$press_logos = [
    ['file' => 'the-strategist.png',          'alt' => 'The Strategist',       'w' => 183, 'h' => 45],
    ['file' => 'architectural-digest_op.png', 'alt' => 'Architectural Digest', 'w' => 91,  'h' => 53],
    ['file' => 'martha-stewart-logo-2.png',   'alt' => 'Martha Stewart',       'w' => 139, 'h' => 53],
    ['file' => 'tma-new.png',                 'alt' => 'Toledo Museum of Art', 'w' => 151, 'h' => 53],
];
?>
<?php if (!empty($checkout_mode)): ?>
<footer class="checkout-footer">
  <div class="container checkout-footer__inner">
    <p>© <?= date('Y') ?> American Frame Corporation. All Rights Reserved.</p>
    <ul><?php foreach ($legal_links as $link): ?><li><a href="<?= e(store_url($link['url'])) ?>"><?= e($link['label']) ?></a></li><?php endforeach; ?></ul>
  </div>
</footer>
<?php else: ?>
<footer class="site-footer">
  <div class="container">

    <!-- Statement + newsletter -->
    <section class="footer-cta" aria-labelledby="newsletter-title">
      <div class="footer-cta__copy">
        <p class="footer-cta__kicker">Here for the Art.</p>
        <h2 class="footer-cta__title" id="newsletter-title">Subscribe and save on your next frame.</h2>
        <p class="footer-cta__text">Framing ideas, featured artists and the latest offers from American Frame, delivered to your inbox.</p>
      </div>
      <form class="newsletter" data-newsletter
            data-portal="<?= e($site['hubspot']['portal_id']) ?>"
            data-form="<?= e($site['hubspot']['form_id']) ?>"
            novalidate>
        <div class="newsletter__field">
          <label class="sr-only" for="newsletter-email">Email address</label>
          <?= icon('mail', 'icon newsletter__icon') ?>
          <input id="newsletter-email" type="email" name="email" placeholder="Your email address" autocomplete="email" required>
          <button class="newsletter__submit" type="submit"><span>Subscribe</span><?= icon('arrow-right', 'icon icon--sm') ?></button>
        </div>
        <p class="newsletter__status" role="status" aria-live="polite" data-newsletter-status></p>
      </form>
    </section>

    <!-- Brand + link columns -->
    <div class="footer-main">
      <div class="footer-brand">
        <a href="<?= e(store_url('/')) ?>" class="footer-brand__logo" aria-label="American Frame – Home">
          <img src="<?= e(asset('images/brand/af-logo-2x.png')) ?>" alt="American Frame – Here for the Art" width="340" height="84" loading="lazy">
        </a>
        <p class="footer-brand__text">Custom picture frames, crafted in Ohio since 1973. Veteran-founded. Sister-owned. Family-operated.</p>
        <ul class="footer-brand__contact">
          <li><a href="tel:<?= e($site['phone_raw']) ?>"><?= icon('phone', 'icon icon--sm') ?><?= e($site['phone']) ?></a></li>
          <li><a href="<?= e(store_url('/contact-us')) ?>"><?= icon('mail', 'icon icon--sm') ?>Contact Us</a></li>
        </ul>
      </div>

      <?php foreach ($footer_columns as $col): ?>
      <details class="footer-col" data-footer-col>
        <summary class="footer-col__title"><?= e($col['title']) ?><?= icon('chevron-down', 'icon icon--sm') ?></summary>
        <ul class="footer-col__links">
          <?php foreach ($col['links'] as $link): ?>
          <li><a href="<?= e(store_url($link['url'])) ?>"<?= link_attrs(store_url($link['url'])) ?>><?= e($link['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </details>
      <?php endforeach; ?>
    </div>

    <?php if ($show_footer_press ?? true): ?>
    <!-- Press + partner -->
    <div class="footer-press">
      <div class="footer-press__group footer-press__group--press">
        <p class="footer-press__label">As featured in</p>
        <ul class="footer-press__logos">
          <?php foreach ($press_logos as $logo): ?>
          <li><img src="<?= e(asset('images/press/' . $logo['file'])) ?>" alt="<?= e($logo['alt']) ?>" width="<?= $logo['w'] ?>" height="<?= $logo['h'] ?>" loading="lazy"></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="footer-press__group footer-press__group--partner">
        <p class="footer-press__label">Gallery Wall Partner</p>
        <a class="footer-press__partner" href="<?= e(store_url('/gallery-walls')) ?>"><img src="<?= e(asset('images/press/R_B_Logo_PNG_White_op.png')) ?>" alt="Room &amp; Board" width="220" height="35" loading="lazy"></a>
      </div>
    </div>
    <?php endif; ?>

    <!-- Social + legal -->
    <div class="footer-bottom">
      <ul class="social" aria-label="American Frame on social media">
        <?php foreach ($social_links as $s): ?>
        <li><a class="social__link" href="<?= e($s['url']) ?>" target="_blank" rel="noopener"><?= icon($s['icon']) ?><span class="sr-only"><?= e($s['label']) ?> (opens in a new tab)</span></a></li>
        <?php endforeach; ?>
      </ul>
      <ul class="footer-bottom__links">
        <?php foreach ($legal_links as $link): ?>
        <li><a href="<?= e(store_url($link['url'])) ?>"><?= e($link['label']) ?></a></li>
        <?php endforeach; ?>
        <li><button type="button" class="link-btn" data-cookie-settings>Cookie Settings</button></li>
      </ul>
      <div class="footer-bottom__trust">
        <ul class="payments" aria-label="We accept">
          <?php foreach ([['visa', 'Visa'], ['mastercard', 'Mastercard'], ['amex', 'American Express'], ['discover', 'Discover'], ['paypal', 'PayPal'], ['applepay', 'Apple Pay'], ['googlepay', 'Google Pay']] as $pm): ?>
          <li class="payments__item" title="<?= e($pm[1]) ?>"><?= icon('pay-' . $pm[0]) ?><span class="sr-only"><?= e($pm[1]) ?></span></li>
          <?php endforeach; ?>
        </ul>
        <img class="footer-bottom__bbb" src="<?= e(asset('images/brand/seal-for-372_op.png')) ?>" alt="BBB Accredited Business, BBB Rating A+" width="300" height="68" loading="lazy">
      </div>
      <p class="footer-bottom__copy">© <?= date('Y') ?> American Frame Corporation. All Rights Reserved.</p>
    </div>
  </div>

  <span class="footer-wordmark" aria-hidden="true">American Frame</span>
</footer>

<!-- Back to top (appears after scrolling) -->
<a class="to-top" href="#main" data-to-top aria-label="Back to top">
  <span class="to-top__mat" aria-hidden="true">
    <span class="to-top__window"><span class="to-top__fill"></span><?= icon('arrow-up', 'icon icon--sm to-top__icon') ?></span>
  </span>
  <span class="to-top__label" aria-hidden="true">Top</span>
</a>
<?php endif; ?>
