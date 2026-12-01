<?php
/** @var string $page_title @var string $page_description */
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <script>document.documentElement.classList.add('js');</script>
  <meta name="color-scheme" content="light">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page_title) ?></title>
  <meta name="description" content="<?= e($page_description) ?>">
  <meta name="theme-color" content="#ffffff">
  <link rel="icon" type="image/x-icon" href="<?= e(store_url('/media/favicon/stores/1/favicon.ico')) ?>">
  <link rel="canonical" href="<?= e(AF_STORE_URL . '/' . ltrim($canonical_path ?? '/', '/')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <!-- Google Fonts only: Montserrat (UI/body) + Roboto Slab (headings). No paid fonts or icon fonts. -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300..700&family=Roboto+Slab:wght@300..600&display=swap">
  <?php if (!empty($preload_image)): ?><link rel="preload" as="image" href="<?= e(asset($preload_image)) ?>"><?php endif; ?>
  <?php foreach (array_merge(['base', 'header', 'footer', 'home'], $page_styles ?? []) as $sheet): ?>
  <link rel="stylesheet" href="<?= e(asset("css/{$sheet}.css")) ?>?v=<?= AF_ASSET_VERSION ?>">
  <?php endforeach; ?>
  <script src="<?= e(asset('js/main.js')) ?>?v=<?= AF_ASSET_VERSION ?>" defer></script>
  <script src="<?= e(asset('js/minicart.js')) ?>?v=<?= AF_ASSET_VERSION ?>" defer></script>
  <?php foreach ($page_scripts ?? [] as $script): ?>
  <script src="<?= e(asset("js/{$script}.js")) ?>?v=<?= AF_ASSET_VERSION ?>" defer></script>
  <?php endforeach; ?>
</head>
<body class="<?= e($body_class ?? '') ?>">
<?php require __DIR__ . '/icons.php'; ?>
<?php require __DIR__ . '/header.php'; ?>
