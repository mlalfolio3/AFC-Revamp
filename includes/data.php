<?php
/**
 * Site content sourced from www.americanframe.com (navigation, footer, contact, press).
 * Header mega menu, mobile drawer and footer all render from these arrays,
 * so a link only needs to be changed in one place.
 */

declare(strict_types=1);

$site = [
    'name'      => 'American Frame',
    'tagline'   => 'Here for the Art.',
    'phone'     => '(800) 537-0944',
    'phone_raw' => '+18005370944',
    'promo'     => [
        'text' => 'Black Friday + Cyber Monday',
        'sub'  => 'FREE Shipping $99+*',
        'url'  => '/shippingdetails',
    ],
    'shipping_note' => 'Most orders ship in 3-4 business days',
    // Mini cart free-shipping progress bar (matches the current "FREE Shipping $99+*" promo). Set to 0 to hide.
    'free_shipping_threshold' => 99,
    'hubspot' => [
        'portal_id' => '5367928',
        'form_id'   => '0904b30c-088f-4a3f-8d3e-9eb5dd60a299',
    ],
    // Search-as-you-type: same Adobe Live Search service and settings the live store uses
    // (Icon_LiveSearchOverride::search_as_you_type.phtml). In Magento, keep the stock
    // LiveSearchAutocomplete widget and just apply the .search-suggest styles.
    'live_search' => [
        'endpoint'       => 'https://catalog-service.adobe.io/graphql',
        'environment_id' => '86a736f3-0561-4abb-9f20-9e816016e79a',
        'website_code'   => 'base',
        'store_code'     => 'main_website_store',
        'store_view'     => 'default',
        'customer_group' => 'b6589fc6ab0dc82cf12099d1c2d40ab994e8410c',
        'page_size'      => 8,
        'min_length'     => 3,
    ],
];

/**
 * Primary navigation.
 * - 'columns' renders a mega menu; each column has a heading link + child links.
 * - 'feature' renders an image card inside the mega menu.
 */
$navigation = [
    [
        'label' => 'Picture Frames',
        'url'   => '/picture-frames',
        'columns' => [
            [
                'title' => 'Shop Custom Frames',
                'url'   => '/picture-frames',
                'tiles' => true, // rendered as picture tiles (real frame-corner product shots)
                'links' => [
                    ['label' => 'Custom Wood Frames',   'url' => '/picture-frames/wood-picture-frames',      'image' => 'images/products/206_7angle.jpg'],
                    ['label' => 'Custom Metal Frames',  'url' => '/picture-frames/metal-picture-frames',     'image' => 'images/products/s21_7angle.jpg'],
                    ['label' => 'Hardwoods ELITE',      'url' => '/picture-frames/american-hardwoods-elite', 'image' => 'images/products/hwe501wye_7.jpg'],
                    ['label' => 'Custom Canvas Frames', 'url' => '/picture-frames/canvas-frames',            'image' => 'images/products/hwe875asb_7.jpg'],
                ],
            ],
            [
                'title' => 'Ready When You Are',
                'url'   => '/picture-frames/quickship',
                'links' => [
                    ['label' => 'QuickShip Frames', 'url' => '/picture-frames/quickship'],
                    ['label' => 'New & Trending',   'url' => '/picture-frames/new-and-trending'],
                    ['label' => 'Gallery Walls',    'url' => '/gallery-walls'],
                    ['label' => 'Gift Cards',       'url' => '/picture-frames/gift-cards'],
                    ['label' => 'Sale',             'url' => '/picture-frames/clearance'],
                ],
            ],
        ],
        'feature' => [
            'image' => 'images/home/2026_ELITE_Holiday_Slider_-_Mobile_2.jpg',
            'alt'   => 'Black-and-white Eiffel Tower photograph in a Hardwoods ELITE frame with a black front and natural wood sides.',
            'eyebrow' => 'Hardwoods ELITE',
            'title' => 'Showcase Your Taste.',
            'cta'   => 'Explore Elite',
            'url'   => '/picture-frames/american-hardwoods-elite',
        ],
    ],
    [
        'label' => 'Printing',
        'url'   => '/print',
        'dropdown' => true,   // small links-only dropdown under the item (no full-width panel, no banners)
        'columns' => [
            [
                'title' => 'Printing',
                'url'   => '/print',
                'links' => [
                    ['label' => 'Print & Frame', 'url' => '/print'],
                    ['label' => 'Print Only',    'url' => '/print/print-only'],
                    ['label' => 'Resources',     'url' => '/print/resources'],
                    ['label' => 'FAQ - Printing', 'url' => '/printing-faq'],
                ],
            ],
        ],
    ],
    [
        'label' => 'DesignStudio',
        'url'   => '/designstudio',
        'badge' => 'New',
    ],
    [
        'label' => 'Accessories',
        'url'   => '/accessories',
        'columns' => [
            [
                'title' => 'Shop Accessories',
                'url'   => '/accessories',
                'tiles' => 'photo', // category photos from the live store
                'links' => [
                    ['label' => 'Acrylic',          'url' => '/accessories/acrylic-plexi-glass', 'image' => 'images/categories/acrylic.jpg'],
                    ['label' => 'Mat Board',        'url' => '/accessories/mat-board',           'image' => 'images/categories/mat-board.jpg'],
                    ['label' => 'Mounting Board',   'url' => '/accessories/mounting-board',      'image' => 'images/categories/mounting-board.jpg'],
                    ['label' => 'Hardware',         'url' => '/accessories/hardware',            'image' => 'images/categories/hardware.jpg'],
                    ['label' => 'Spacers',          'url' => '/accessories/spacers',             'image' => 'images/categories/picture-frame-spacers.jpg'],
                    ['label' => 'Protection',       'url' => '/accessories/protection',          'image' => 'images/categories/protection.jpg'],
                    ['label' => 'Art Show Kits',    'url' => '/accessories/art-show-kits',       'image' => 'images/categories/art-show-kits.jpg'],
                    ['label' => 'Gift Cards',       'url' => '/picture-frames/gift-cards',       'image' => 'images/categories/American_Frame_Gift_Card_2_250ppi_.jpg'],
                ],
            ],
            [
                'title' => 'Popular',
                'url'   => '/accessories',
                'links' => [
                    ['label' => 'Custom Cut Acrylic',         'url' => '/accessories/acrylic-plexi-glass/custom-cut-acrylic'],
                    ['label' => 'Pre Cut Acrylic',            'url' => '/accessories/acrylic-plexi-glass/pre-cut-acrylic'],
                    ['label' => 'Mat Color',                  'url' => '/accessories/mat-board/mat-color'],
                    ['label' => 'Mat Type',                   'url' => '/accessories/mat-board/mat-type'],
                    ['label' => 'Mat Thickness',              'url' => '/accessories/mat-board/mat-thickness'],
                    ['label' => 'Pre Cut Mat Board',          'url' => '/accessories/mat-board/pre-cut-mat-board'],
                    ['label' => 'Sample Packs',               'url' => '/accessories/mat-board/sample-packs'],
                    ['label' => 'Fitting and Cleaning Tools', 'url' => '/accessories/fitting-and-cleaning-tools'],
                    ['label' => 'Mounting & Adhesives',       'url' => '/accessories/mounting-adhesives'],
                ],
            ],
        ],
        'feature' => [
            'image' => 'images/categories/mat-board.jpg',
            'alt'   => 'Fan of mat board samples in warm neutral colors.',
            'eyebrow' => 'Mat Board',
            'title' => 'The visual transition from art to frame.',
            'cta'   => 'Shop Mat Board',
            'url'   => '/accessories/mat-board',
        ],
    ],
    [
        'label' => 'Resources',
        'url'   => '/resources',
        'columns' => [
            [
                'title' => 'Services',
                'url'   => '/resources/services',
                'links' => [
                    ['label' => 'Pro Services',      'url' => '/resources/services/pro-services'],
                    ['label' => 'Send in your Art',  'url' => '/resources/services/send-in-your-art'],
                    ['label' => 'Art Reproduction',  'url' => '/resources/services/art-reproduction'],
                    ['label' => 'Museum Services',   'url' => '/resources/services/museum-services'],
                    ['label' => 'DesignStudio™',     'url' => '/resources/services/designstudio', 'badge' => 'New'],
                ],
            ],
            [
                'title' => 'How-To',
                'url'   => '/resources/how-to',
                'links' => [
                    ['label' => 'Frame Assembly Instructions', 'url' => '/resources/how-to/assembly-instructions'],
                    ['label' => 'Glossary of Terms',           'url' => '/resources/how-to/glossary-of-terms'],
                    ['label' => 'Video Library',               'url' => '/resources/how-to/video-library'],
                    ['label' => 'Measuring Art',               'url' => '/resources/how-to/measuring-art'],
                    ['label' => 'Blog',                        'url' => '/pictureframeblog'],
                ],
            ],
        ],
        'feature' => [
            'image' => 'images/home/November_2026_Featured_Artist_Logan_Cox_Blog.jpg',
            'alt'   => 'Framed black-and-white photograph by featured artist Logan Cox.',
            'eyebrow' => 'Featured Artist',
            'title' => 'Photographer Logan Cox',
            'cta'   => 'Read the Story',
            'url'   => '/pictureframeblog/november-featured-artist-logan-cox',
        ],
    ],
    [
        'label' => 'Sale',
        'url'   => '/picture-frames/clearance',
        'highlight' => true,
    ],
];

$footer_columns = [
    [
        'title' => 'Shop',
        'links' => [
            ['label' => 'Picture Frames', 'url' => '/picture-frames'],
            ['label' => 'Printing',       'url' => '/print'],
            ['label' => 'DesignStudio™',  'url' => '/designstudio'],
            ['label' => 'Accessories',    'url' => '/accessories'],
            ['label' => 'QuickShip Frames', 'url' => '/picture-frames/quickship'],
            ['label' => 'Gallery Walls',  'url' => '/gallery-walls'],
            ['label' => 'Sale',           'url' => '/picture-frames/clearance'],
        ],
    ],
    [
        'title' => 'Support',
        'links' => [
            ['label' => 'Contact Us',           'url' => '/contact-us'],
            ['label' => 'Check Order Status',   'url' => '/sales/guest/form'],
            ['label' => 'Help Center',          'url' => 'https://learn.americanframe.com/hc'],
            ['label' => 'FAQ',                  'url' => '/faq'],
            ['label' => 'FAQ - Printing',       'url' => '/printing-faq'],
            ['label' => 'Returns & Exchanges',  'url' => '/returns-and-exchanges'],
            ['label' => 'Shipping & Deadlines', 'url' => '/shippingdetails'],
        ],
    ],
    [
        'title' => 'About',
        'links' => [
            ['label' => 'About Us',             'url' => '/about-us'],
            ['label' => 'American Frame Story', 'url' => '/american-frame-story'],
            ['label' => 'Brand Promise',        'url' => '/brand-promise'],
            ['label' => 'Careers',              'url' => '/careers'],
            ['label' => 'Press',                'url' => '/press'],
            ['label' => 'Reviews',              'url' => '/customer-reviews'],
            ['label' => 'Featured Artists',     'url' => '/featured-artists'],
        ],
    ],
    [
        'title' => 'Resources',
        'links' => [
            ['label' => 'Gift Cards',            'url' => '/picture-frames/gift-cards'],
            ['label' => 'Assembly Instructions', 'url' => '/resources/assembly-instructions'],
            ['label' => 'Blog',                  'url' => '/pictureframeblog'],
            ['label' => 'Glossary of Terms',     'url' => '/resources/glossary-of-terms'],
            ['label' => 'DIY Framing Guide',     'url' => '/a-simple-guide-for-custom-framing'],
            ['label' => 'Same-Day Shipping',     'url' => '/same-day-shipping-for-custom-picture-frames'],
            ['label' => 'Artist Discounts',      'url' => 'https://learn.americanframe.com/alliance-discount'],
        ],
    ],
];

$legal_links = [
    ['label' => 'Privacy Policy',          'url' => '/privacy-policy'],
    ['label' => 'Accessibility Statement', 'url' => '/accessibility-statement'],
    ['label' => 'Terms of Use',            'url' => '/terms-of-use'],
    ['label' => 'Do Not Sell or Share My Information', 'url' => '/do-not-sell-or-share-my-personal-information'],
];

$social_links = [
    ['label' => 'Facebook',  'icon' => 'facebook',  'url' => 'https://facebook.com/americanframe'],
    ['label' => 'Instagram', 'icon' => 'instagram', 'url' => 'https://www.instagram.com/americanframe'],
    ['label' => 'Pinterest', 'icon' => 'pinterest', 'url' => 'https://pinterest.com/americanframe/'],
    ['label' => 'YouTube',   'icon' => 'youtube',   'url' => 'https://www.youtube.com/americanframe'],
    ['label' => 'X (Twitter)', 'icon' => 'x',       'url' => 'https://twitter.com/americanframe'],
    ['label' => 'LinkedIn',  'icon' => 'linkedin',  'url' => 'https://www.linkedin.com/company/american-frame-corp-'],
];

/**
 * Preview-only mini cart contents, loaded when the page is opened with ?minicart=demo.
 * Real QuickShip kits; prices are a snapshot of the live QuickShip listing (25 Nov 2026).
 * In Magento the mini cart is fed by customer-data instead (see AFMiniCart.fromMagento in assets/js/minicart.js).
 */
$minicart_demo = [
    [
        'id' => 'rb51490-11x14', 'qty' => 1, 'price' => 79.42,
        'name' => '11x14 Deep Natural Walnut with Groove Frame Kit',
        'url' => '/11x14-deep-natural-walnut-with-groove-frame-kit',
        'image' => 'images/products/rb51490_11x14_front.jpg',
        'options' => [['label' => 'Size', 'value' => '11x14'], ['label' => 'Collection', 'value' => 'QuickShip']],
    ],
    [
        'id' => 'l1192-11x14', 'qty' => 1, 'price' => 41.52,
        'name' => '11x14 Matte White Gallery Frame Kit',
        'url' => '/11x14-matte-white-gallery-frame-kit',
        'image' => 'images/products/l1192_11x14.jpg',
        'options' => [['label' => 'Size', 'value' => '11x14'], ['label' => 'Collection', 'value' => 'QuickShip']],
    ],
    [
        'id' => 'my-custom-design', 'qty' => 1, 'price' => 170.99,
        'name' => 'My Custom Design',
        'url' => '/sophisticate-ii-city-grey-maple-wood-picture-frame',
        'image' => 'images/cart/my-custom-design.jpg',
        'options' => [['label' => 'Service', 'value' => 'DIY Custom Frame'], ['label' => 'Art Dimensions', 'value' => '5" x 5"']],
        'components' => [
            ['name' => 'HWE584MCG - Sophisticate II City Grey Maple Wood Picture Frame', 'price' => 144.98, 'rows' => [['Dimensions', '10 3/4" x 10 3/4"']]],
            ['name' => '900-4 - Peterboro Museum White Mat Board', 'price' => 10.70, 'rows' => [['Dimensions', '10 3/4" x 10 3/4"'], ['Borders', 'Top: 3", Sides: 3", Bottom: 3"']]],
            ['name' => 'AAS - Standard Picture Framing Acrylic', 'price' => 8.93, 'rows' => [['Dimensions', '10 3/4" x 10 3/4"']]],
            ['name' => 'MTBA - Archival Mounting Board', 'price' => 6.38, 'rows' => [['Dimensions', '10 3/4" x 10 3/4"']]],
        ],
    ],
];
