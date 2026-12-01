<?php
/**
 * Shopping cart page content. "More Choices" are the accessories the live cart suggests
 * (names, URLs, prices and Yotpo product IDs from americanframe.com accessory pages).
 * Cart lines themselves come from the mini cart (Magento quote in production).
 */

declare(strict_types=1);

$cart_more = [
    ['pid' => '4065', 'name' => 'Linen Hinge Tape Strip',            'url' => '/linen-hinge-tape-strip-fl533-15',          'image' => 'images/cart/fl533-15.jpg',   'price' => 1.00],
    ['pid' => '4068', 'name' => 'Self-Adhesive Linen Hinge Tape',    'url' => '/self-adhesive-linen-hinge-tape-fl533-1055', 'image' => 'images/cart/fl533-1055.jpg', 'price' => 34.15],
    ['pid' => '4035', 'name' => 'Fletcher SpringMate Spring Clip Tool', 'url' => '/fletcher-springmate-spring-clip-tool-f3060', 'image' => 'images/cart/f3060.jpg', 'price' => 26.00],
    ['pid' => '4011', 'name' => 'Acrylic Plexi-Glass Cleaning Kit',  'url' => '/acrylic-plexiglass-cleaning-kit-f2110',    'image' => 'images/cart/f2110.jpg',      'price' => 17.25],
    ['pid' => '3987', 'name' => 'Mat Board Eraser',                  'url' => '/mat-board-eraser-f2010',                   'image' => 'images/cart/f2010.jpg',      'price' => 1.85],
];

/**
 * Saved designs from the live cart (screenshot 29 Nov 2026), so the cart shows how
 * configured Print & Frame / DIY designs look. In Magento these come from the quote.
 */
$cart_designs = [
    [
        'id' => 'design-2', 'name' => 'Design 2', 'url' => '/designstudio', 'image' => 'images/cart/design-2.jpg', 'price' => 136.46, 'qty' => 1,
        'options' => [['label' => 'Service', 'value' => 'Print & Frame'], ['label' => 'Art Dimensions', 'value' => '10" x 15"']],
        'components' => [
            ['name' => 'Frame and Mount My Print', 'price' => 20.53, 'rows' => []],
            ['name' => 'DPPM230 - Moab Lasal Photo Matte (230 gsm) Digital Paper', 'price' => 18.21, 'rows' => [['Dimensions', '10" x 15"']]],
            ['name' => 'RC21 - Matte Black Nielsen 15 Metal Picture Frame', 'price' => 41.27, 'rows' => [['Dimensions', '13 3/4" x 18 3/4"']]],
            ['name' => '909-4 - Peterboro Grey Museum Mat Board', 'price' => 26.75, 'rows' => [['Dimensions', '13 3/4" x 18 3/4"'], ['Details', 'Bottom Mat, Rectangle Cut'], ['Mat Overlap', '1/8"'], ['Borders', 'Top: 2", Sides: 2", Bottom: 2"']]],
            ['name' => 'AAS - Standard Picture Framing Acrylic', 'price' => 17.45, 'rows' => [['Dimensions', '13 3/4" x 18 3/4"']]],
            ['name' => 'MTBSM - Kool Tack Standard Drymount Foam', 'price' => 12.25, 'rows' => [['Dimensions', '13 3/4" x 18 3/4"']]],
        ],
    ],
    [
        'id' => 'my-custom-design', 'name' => 'My Custom Design', 'url' => '/sophisticate-ii-city-grey-maple-wood-picture-frame', 'image' => 'images/cart/my-custom-design.jpg', 'price' => 170.99, 'qty' => 1,
        'options' => [['label' => 'Service', 'value' => 'DIY Custom Frame'], ['label' => 'Art Dimensions', 'value' => '5" x 5"']],
        'components' => [
            ['name' => 'HWE584MCG - Sophisticate II City Grey Maple Wood Picture Frame', 'price' => 144.98, 'rows' => [['Dimensions', '10 3/4" x 10 3/4"']]],
            ['name' => '900-4 - Peterboro Museum White Mat Board', 'price' => 10.70, 'rows' => [['Dimensions', '10 3/4" x 10 3/4"'], ['Details', 'Bottom Mat, Rectangle Cut'], ['Mat Overlap', '1/8"'], ['Borders', 'Top: 3", Sides: 3", Bottom: 3"']]],
            ['name' => 'AAS - Standard Picture Framing Acrylic', 'price' => 8.93, 'rows' => [['Dimensions', '10 3/4" x 10 3/4"']]],
            ['name' => 'MTBA - Archival Mounting Board', 'price' => 6.38, 'rows' => [['Dimensions', '10 3/4" x 10 3/4"']]],
        ],
    ],
];
