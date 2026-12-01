<?php
/**
 * Static export for GitHub Pages.
 *
 *   php tools/build-static.php            → writes the site to docs/
 *   php tools/build-static.php some/dir   → writes it somewhere else
 *
 * Each PHP page is rendered once (in its own PHP process, because every page declares the
 * same helper functions) with AF_STATIC defined. In that mode includes/config.php makes all
 * page links relative "*.html" and all asset paths relative "assets/…", so the export works
 * from any folder, including a GitHub Pages project URL such as /AFG-Revamp/.
 * Loops, includes, data files and the Yotpo review cache are all resolved at build time;
 * the output needs no PHP, Node.js or server.
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root  = dirname(__DIR__);
$out   = $argv[1] ?? $root . '/docs';
$out   = rtrim(str_starts_with($out, '/') ? $out : getcwd() . '/' . $out, '/');
$pages = ['index', 'category', 'product', 'customize', 'cart', 'checkout'];

/* 1. Start clean (only ever inside the project, and never the project root itself). */
if (realpath(dirname($out)) === false || !str_starts_with(realpath(dirname($out)) . '/', $root . '/') || $out === $root) {
    fwrite(STDERR, "Refusing to write outside the project or over its root: $out\n");
    exit(1);
}
if (is_dir($out)) {
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($out, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($it as $f) { $f->isDir() ? rmdir($f->getPathname()) : unlink($f->getPathname()); }
} else {
    mkdir($out, 0775, true);
}

/* 2. Render every page to HTML. */
$errors = 0;
foreach ($pages as $page) {
    $code = sprintf(
        'define("AF_STATIC", true); $_SERVER["SCRIPT_NAME"] = "/%1$s.php"; $_SERVER["REQUEST_URI"] = "/%1$s.html"; chdir(%2$s); require %3$s;',
        $page, var_export($root, true), var_export("$root/$page.php", true)
    );
    $cmd  = escapeshellarg(PHP_BINARY) . ' -d display_errors=stderr -d error_reporting=E_ALL -r ' . escapeshellarg($code);
    $proc = proc_open($cmd, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
    $html = stream_get_contents($pipes[1]);
    $err  = stream_get_contents($pipes[2]);
    $exit = proc_close($proc);

    if ($exit !== 0 || trim($err) !== '' || trim($html) === '') {
        fwrite(STDERR, "✗ $page.php failed (exit $exit)\n$err\n");
        $errors++;
        continue;
    }
    // Safety net: nothing in the export may still point at a PHP page or this machine's folder.
    if (preg_match_all('#(?:href|src|action)="[^"]*\.php[^"]*"|/AFC-Revamp/#', $html, $m)) {
        fwrite(STDERR, "✗ $page.html still has server paths: " . implode(', ', array_unique($m[0])) . "\n");
        $errors++;
    }
    file_put_contents("$out/$page.html", $html);
    printf("✓ %-15s %6.1f KB\n", "$page.html", strlen($html) / 1024);
}

/* 3. Copy assets (CSS, JS, images, video) unchanged. */
$copied = 0;
$src = "$root/assets";
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($src, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::SELF_FIRST);
foreach ($it as $f) {
    $dest = "$out/assets/" . substr($f->getPathname(), strlen($src) + 1);
    if ($f->isDir()) { @mkdir($dest, 0775, true); continue; }
    copy($f->getPathname(), $dest);
    $copied++;
}
echo "✓ assets/          $copied files\n";

/* 4. GitHub Pages: serve files as-is (no Jekyll processing). */
file_put_contents("$out/.nojekyll", '');
echo "✓ .nojekyll\n";

if ($errors) {
    fwrite(STDERR, "\n$errors problem(s); see above.\n");
    exit(1);
}
echo "\nDone: $out\n";
