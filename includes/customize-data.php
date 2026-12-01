<?php
/**
 * Frame customizer content: step names, options and SKUs follow the live American Frame
 * customizer (screenshots 30 Nov 2026). Mat colours are sampled from the live swatch grid.
 *
 * Pricing is a PROTOTYPE estimate calibrated to real line prices seen in the live cart /
 * review step (e.g. 10 3/4" x 10 3/4": 900-4 mat $10.70, AAS $8.93, MTBA $6.38;
 * HWE ELITE hardwood $144.98). In Magento every price comes from the configurator service.
 */

declare(strict_types=1);

$cz_services = [
    ['id' => 'diy',   'title' => 'DIY Custom Frame', 'kit' => 'My Custom Frame Kit',
     'text' => 'Design your frame as a ‘frame only’ or complete kit for easy assembly in your home or studio.'],
    ['id' => 'print', 'title' => 'Print & Frame', 'kit' => 'Print & Frame',
     'text' => 'Upload a file for us to print and design your custom frame. Receive it ready to hang, or choose to frame it yourself.'],
];

$cz_mat_styles = [
    ['id' => 'single', 'label' => 'Single Mat'],
    ['id' => 'double', 'label' => 'Double Mat'],
    ['id' => 'none',   'label' => 'No Mat'],
];

$cz_cuts = [
    ['id' => 'nocut', 'label' => 'No Cut'],
    ['id' => 'rect',  'label' => 'Rectangle'],
    ['id' => 'round', 'label' => 'Round'],
];

/* Glazing and mounting: SKUs and names exactly as the live step lists them.
   'f' = price factor relative to the standard option (prototype estimate). */
$cz_acrylics = [
    ['sku' => 'AAS',    'name' => 'Standard Acrylic',       'line' => 'Standard Picture Framing Acrylic', 'f' => 1.0,  'info' => 'Clear, shatter-resistant acrylic. Lighter and safer than glass.'],
    ['sku' => 'AAUV',   'name' => 'UV Acrylic',             'line' => 'UV Acrylic',                       'f' => 1.6,  'info' => 'Filters most UV light to help protect art from fading.'],
    ['sku' => 'AATVOM', 'name' => 'Optium Museum Acrylic',  'line' => 'Optium Museum Acrylic',            'f' => 4.2,  'info' => 'Anti-reflective, UV-filtering, anti-static museum glazing.'],
    ['sku' => 'AAUVNG', 'name' => 'UV Non-Glare Acrylic',   'line' => 'UV Non-Glare Acrylic',             'f' => 2.0,  'info' => 'UV protection with a matte surface that reduces glare.'],
    ['sku' => 'AANG',   'name' => 'Non-Glare Acrylic',      'line' => 'Non-Glare Acrylic',                'f' => 1.35, 'info' => 'Matte surface that reduces glare and reflections.'],
    ['sku' => 'none',   'name' => 'None',                   'line' => '',                                 'f' => 0,    'info' => ''],
];
$cz_mounts = [
    ['sku' => 'MTBA',  'name' => 'Archival Mounting Board',                 'f' => 1.0,  'info' => 'Acid-free backing board for a flat, archival mount.'],
    ['sku' => 'MTBPP', 'name' => 'Peterboro Preserve Mounting Board',       'f' => 1.25, 'info' => 'Conservation-grade backing board.'],
    ['sku' => 'MTBAB', 'name' => 'Archival Mounting Board (Black)',         'f' => 1.1,  'info' => 'Acid-free black backing board.'],
    ['sku' => 'MTBAR', 'name' => 'Acid Free Heat Activated Mounting Board', 'f' => 1.5,  'info' => 'Heat-activated adhesive for a permanent, flat mount.'],
    ['sku' => 'none',  'name' => 'None',                                    'f' => 0,    'info' => ''],
];

/* Mat swatches sampled from the live "Select a Color" grid. The two Peterboro boards are
   real SKUs from live orders; the others show their colour only until the catalogue is wired. */
$cz_mats = [];
$rows = [
    // [hex, family]
    ['#f7f4ee','White'],['#f5f0e4','White'],['#f6f3e3','White'],['#f7f2ea','White'],['#f4f1ea','White'],['#f1efed','White'],['#efeeec','Grey'],['#f0efed','Grey'],['#f2f1f2','White'],['#f3f3f4','White'],['#f4f4f5','White'],['#eeeef6','White'],['#f2efe4','White'],['#efebdc','Cream'],['#f3ead4','Cream'],
    ['#f6ead6','Cream'],['#f5ecd5','Cream'],['#ddc6a8','Brown'],['#86703f','Brown'],['#fad46e','Yellow'],['#f8c26c','Yellow'],['#f6ad35','Orange'],['#d88743','Orange'],['#e8d6b6','Cream'],['#f4e2c0','Cream'],['#bcaf9f','Brown'],['#c9ac90','Brown'],['#cfb184','Brown'],['#a27a5b','Brown'],['#9b8371','Brown'],
    ['#968c7c','Brown'],['#7f6450','Brown'],['#655546','Brown'],['#564b46','Brown'],['#c48356','Orange'],['#ad5c47','Red'],['#a65f4a','Red'],['#7d4f37','Brown'],['#b13a39','Red'],['#c34446','Red'],['#a2423e','Red'],['#7f4352','Purple'],['#6e4446','Purple'],['#5f4e7a','Purple'],['#414451','Blue'],
    ['#434771','Blue'],['#46597e','Blue'],['#355587','Blue'],['#56677c','Blue'],['#3ea6a3','Green'],['#939599','Grey'],['#9cb0bf','Blue'],['#bdc6cb','Blue'],['#8a9b79','Green'],['#5f6343','Green'],['#5d6b4f','Green'],['#4c5c4c','Green'],['#45504c','Green'],['#d9d4cd','Grey'],['#cbcdd0','Grey'],
    ['#d0ccc6','Grey'],['#bbb2a8','Grey'],['#a39c92','Grey'],['#8a8276','Grey'],['#8a8a76','Grey'],['#7c7873','Grey'],['#6b6e70','Grey'],['#626265','Grey'],['#535352','Grey'],['#4b4a49','Grey'],['#434242','Grey'],['#3d3d3d','Black'],['#383736','Black'],['#1c1c1d','Black'],['#f4efe1','Cream'],
    ['#f3f0e9','White'],['#eeedeb','White'],['#f6f4e4','Cream'],['#eceae6','Grey'],['#f5f1e6','White'],['#f7f3ec','White'],['#fcf7e7','Cream'],['#efedec','Grey'],['#f0eff0','White'],['#f6e9d2','Cream'],['#dcd5bd','Cream'],['#a9a6a0','Grey'],['#4f4e4d','Black'],['#1a1a1a','Black'],['#f2f1f3','White'],
    ['#3f3d3d','Black'],
];
foreach ($rows as $i => [$hex, $family]) {
    $cz_mats[] = ['id' => 'm' . $i, 'hex' => $hex, 'family' => $family, 'ply' => $i % 5 === 3 ? '8-ply' : '4-ply', 'sku' => '', 'name' => $family . ' mat board'];
}
// Real boards from live orders
$cz_mats[0] = ['id' => 'm0', 'hex' => '#f7f4ee', 'family' => 'White', 'ply' => '4-ply', 'sku' => '900-4', 'name' => 'Peterboro Museum White Mat Board'];
$cz_mats[51] = ['id' => 'm51', 'hex' => '#939599', 'family' => 'Grey', 'ply' => '4-ply', 'sku' => '909-4', 'name' => 'Peterboro Grey Museum Mat Board'];

$cz_families = ['White', 'Cream', 'Grey', 'Black', 'Brown', 'Red', 'Orange', 'Yellow', 'Green', 'Blue', 'Purple'];

/* Price model (prototype). Rates per square inch / united inch of the frame's inside size. */
$cz_rates = [
    'frame_per_ui'  => 3.3716,   // HWE ELITE hardwood: $144.98 for 43 united inches
    'mat_per_sqin'  => 0.0926,   // 900-4: $10.70 for 10 3/4" x 10 3/4"
    'acrylic_base'  => 2.01, 'acrylic_per_sqin' => 0.0599,   // AAS: $8.93 @ 115.6 sq in, $17.45 @ 257.8 sq in
    'mount_per_sqin'=> 0.0552,   // MTBA: $6.38 for 10 3/4" x 10 3/4"
    'paper_per_sqin'=> 0.1214,   // DPPM230: $18.21 for 10" x 15"
    'mount_print_per_ui' => 0.3158, // Frame and Mount My Print: $20.53 for 65 united inches
    'rabbet'        => 0.25,     // frame overlap onto the artwork package, each side
];

/* Frames for the "Change frame" strip: the custom (non-QuickShip) frames from the listing page.
   SKU comes from the product image name where it follows the HWE pattern; preview colours are
   derived from the finish named in the title ("Outer x Lip"). */
function cz_wood(string $finish): array
{
    $f = strtolower($finish);
    $map = [
        'ebon' => ['#2b2624', '#151211'], 'satin black' => ['#1f1d1c', '#0f0e0e'], 'black ash' => ['#262322', '#121110'], 'black' => ['#1d1b1a', '#0e0d0d'],
        'whitewash' => ['#e9e3d8', '#d4ccbf'], 'white' => ['#f2efe9', '#dedad2'], 'city grey' => ['#8d8781', '#6d6762'],
        'cherry' => ['#8a4a30', '#6b3420'], 'walnut' => ['#6e4a31', '#4a3020'], 'rift oak' => ['#b48a5a', '#94703f'],
        'maple' => ['#d9b98d', '#c19f70'], 'ash' => ['#d2bc97', '#b9a27b'],
    ];
    foreach ($map as $k => $c) { if (str_contains($f, $k)) return $c; }
    return ['#6e4a31', '#4a3020'];
}
$cz_frames = [];
foreach ($category_products as $cp) {
    if (isset($cp['price'])) continue;   // QuickShip kits are fixed-size, not customizable
    $parts = array_map('trim', explode(' x ', preg_replace('/ (Wood Picture Frame|Canvas Float( Frame)?)$/', '', $cp['name'])));
    $outer = $parts[0]; $lip = $parts[1] ?? $parts[0];
    preg_match('/(hwe\d+[a-z]+)(?=[_.])/', basename($cp['image']), $m);
    $wood = cz_wood($outer); $lipc = cz_wood($lip);
    $cz_frames[] = [
        'pid' => $cp['pid'], 'name' => $cp['name'], 'image' => $cp['image'], 'sku' => isset($m[1]) ? strtoupper($m[1]) : '',
        'float' => str_contains($cp['name'], 'Canvas Float'), 'w1' => $wood[0], 'w2' => $wood[1], 'lip' => count($parts) > 1 ? $lipc[1] : 'rgba(0,0,0,.35)',
    ];
}
