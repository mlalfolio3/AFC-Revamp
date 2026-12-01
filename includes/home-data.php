<?php
/**
 * Homepage content. Copy, product names and URLs are taken from www.americanframe.com
 * (homepage, category pages and their meta descriptions). Product cards intentionally
 * omit prices: custom frames are priced by size, and live pricing should come from Magento.
 */

declare(strict_types=1);

$featured_products = [
    'custom' => [
        'label' => 'Custom Frames',
        'tag'   => 'Cut to size',
        'cta'   => 'Customize',
        'url'   => '/picture-frames',
        'all'   => 'Shop all custom frames',
        'items' => [
            ['name' => 'Urban Sophisticate Ebony x Walnut',              'type' => 'Hardwoods ELITE', 'url' => '/urban-sophisticate-ebony-x-walnut',               'image' => 'hwe501wye_7.jpg', 'pid' => '6903'],
            ['name' => 'Allure Black & Gold Wood Picture Frame',         'type' => 'Wood',            'url' => '/allure-black-gold-wood-picture-frame',            'image' => '579239_7.jpg', 'pid' => '7102'],
            ['name' => 'Gibraltar Satin Black Ash Canvas Float Frame',   'type' => 'Canvas Float',    'url' => '/gibraltar-satin-black-ash-canvas-float-frame',    'image' => 'hwe875asb_7.jpg', 'pid' => '7174'],
            ['name' => 'Sophisticate II City Grey Maple Wood Picture Frame', 'type' => 'Hardwoods ELITE', 'url' => '/sophisticate-ii-city-grey-maple-wood-picture-frame', 'image' => 'hwe584mcg.jpg', 'pid' => '7171'],
            ['name' => 'Gloss Black Wide Gallery Frame',                 'type' => 'Wood',            'url' => '/gloss-black-wide-gallery-frame',                  'image' => '600648_7.jpg', 'pid' => '7086'],
            ['name' => 'Forme Rift Oak x Black Lip',                     'type' => 'Hardwoods ELITE', 'url' => '/forme-rift-oak-x-black-lip',                      'image' => 'hwe601rml_7angle.jpg', 'pid' => '6885'],
            ['name' => 'Matte Black Nielsen 11 Metal Picture Frame',     'type' => 'Metal',           'url' => '/matte-black-nielsen-11-metal-picture-frame-s21',  'image' => 's21_7angle.jpg', 'pid' => '909'],
            ['name' => 'Gallery Black Wood Picture Frame',               'type' => 'Wood',            'url' => '/gallery-black-wood-picture-frame',                'image' => 'l989_7angle.jpg', 'pid' => '720'],
            ['name' => 'American Hardwoods Natural Maple Gallery Frame', 'type' => 'Wood',          'url' => '/american-hardwoods-natural-maple-gallery-frame',  'image' => '206_7angle.jpg', 'pid' => '129'],
            ['name' => 'Black Medium Profile Wood Picture Frame',        'type' => 'Wood',            'url' => '/black-medium-profile-wood-picture-frame',         'image' => '8411_7angle.jpg', 'pid' => '303'],
        ],
    ],
    'quickship' => [
        'label' => 'QuickShip Kits',
        'tag'   => 'Ready to ship',
        'cta'   => 'Shop kit',
        'url'   => '/picture-frames/quickship',
        'all'   => 'Shop all QuickShip frames',
        'items' => [
            ['name' => '11x14 Walnut x Maple ELITE QuickShip Frame Kit', 'type' => '11x14 · ELITE',  'url' => '/11x14-walnut-x-maple-elite-quickship-frame-kit', 'image' => 'qs561wolm1114_blank.jpg', 'pid' => '6999', 'price' => 122.04],
            ['name' => '11x14 Ebony x Walnut ELITE QuickShip Frame Kit', 'type' => '11x14 · ELITE',  'url' => '/11x14-ebony-x-walnut-elite-quickship-frame-kit', 'image' => 'qs501wye1114_front.jpg', 'pid' => '6996', 'price' => 113.54],
            ['name' => '11x14 Deep Natural Walnut with Groove Frame Kit', 'type' => '11x14 · Wood',  'url' => '/11x14-deep-natural-walnut-with-groove-frame-kit', 'image' => 'rb51490_11x14_front.jpg', 'pid' => '6530', 'price' => 79.42],
            ['name' => '11x14 Matte White Gallery Frame Kit',            'type' => '11x14 · Wood',   'url' => '/11x14-matte-white-gallery-frame-kit',            'image' => 'l1192_11x14.jpg', 'pid' => '6515', 'price' => 41.52],
            ['name' => '8x10 Deep Matte Black Frame Kit',                'type' => '8x10 · Wood',    'url' => '/8x10-deep-matte-black-frame-kit',                'image' => '119630_rts.jpg', 'pid' => '5909', 'price' => 47.67],
            ['name' => '8x10 Oak Veneer Frame Kit',                      'type' => '8x10 · Wood',    'url' => '/8x10-oak-veneer-frame-kit',                      'image' => '364708_rts_8x10.jpg', 'pid' => '6103', 'price' => 47.67],
            ['name' => '11x14 Frosted Gold Metal Frame Kit - Set of 2',  'type' => '11x14 · Metal',  'url' => '/11x14-frosted-gold-metal-frame-kit-set-of-2',    'image' => '11x14_angle_qty_2.jpg', 'pid' => '5989', 'price' => 67.44],
            ['name' => '8x10 Black Metal Frame Kit',                     'type' => '8x10 · Metal',   'url' => '/8x10-black-metal-frame-kit',                     'image' => 'sp220_blank.jpg', 'pid' => '5035', 'price' => 27.06],
        ],
    ],
];

$brand_stats = [
    ['value' => '1973', 'label' => 'Founded in Ohio', 'count' => 1973, 'from' => 1900],
    ['value' => '50+',  'label' => 'Years framing art', 'count' => 50],
    ['value' => 'A+',   'label' => 'BBB rating'],
    ['value' => 'USA',  'label' => 'Made at home'],
];

$stories = [
    // Lead story. Copy is the post's own opening paragraph on americanframe.com/pictureframeblog.
    [
        'tag'     => 'Artist Profile',
        'title'   => 'November Featured Artist: Logan Cox',
        'excerpt' => 'For documentary and fine art photographer Logan Cox, compelling stories are often found in the details of ordinary moments.',
        'url'     => '/pictureframeblog/november-featured-artist-logan-cox',
        'image'   => 'images/home/November_2026_Featured_Artist_Logan_Cox_Blog.jpg', 'pos' => '50% 50%',
        'alt'     => 'Logan Cox’s black-and-white coastal photograph in a natural walnut frame.',
    ],
    [
        'tag'     => 'News',
        'title'   => 'American Frame Introduces DesignStudio™',
        'excerpt' => 'A new way to design custom picture frames online, inspired by your art and curated for you.',
        'url'     => '/pictureframeblog/american-frame-introduces-designstudio',
        'image'   => 'images/home/AF_DesignStudio_Module_Fallback_102926.jpg', 'pos' => '40% 50%',
        'alt'     => 'DesignStudio interface showing framing options for a painting.',
    ],
    [
        'tag'     => 'How-To',
        'title'   => 'How to Frame a Poster So It Looks Its Best for Years',
        'excerpt' => 'Framing is what turns a poster into something lasting. It protects the paper and gives it presence.',
        'url'     => '/pictureframeblog/how-to-frame-a-poster-so-it-looks-its-best-for-years',
        'image'   => 'images/blog/Poster_Blog_Header_Image_1_.jpg', 'pos' => '56% 50%',
        'alt'     => 'Three national park posters in colorful metal frames on a sunlit wall.',
    ],
    [
        'tag'     => 'Artist Profile',
        'title'   => 'October Featured Artist: Alene Nitzky',
        'excerpt' => 'A Colorado-based painter whose work is informed by a lifetime of movement through extraordinary landscapes.',
        'url'     => '/pictureframeblog/october-featured-artist-alene-nitzky',
        'image'   => 'images/blog/October_2026_Featured_Artist_Alene_Nitzky_Blog_Images.jpg', 'pos' => '100% 40%',
        'alt'     => 'Painter Alene Nitzky in her garden.',
    ],
    [
        'tag'     => 'Artist Profile',
        'title'   => 'September Featured Artist: Katie McAuley',
        'excerpt' => 'An artist and longtime member of the American Frame team whose creative practice informs the care she brings to every piece.',
        'url'     => '/pictureframeblog/september-featured-artist-katie-mcauley',
        'image'   => 'images/blog/September_2026_Featured_Artist_Katie_McAuley_Blog_Images.jpg', 'pos' => '100% 40%',
        'alt'     => 'Artist Katie McAuley holding a framed botanical print.',
    ],
];

/** Hero slideshow: the three live campaign banners from americanframe.com. */
/**
 * Hero slides. 'layout' picks one of three treatments (see "Hero v9" in home.css):
 *   light – dark copy over a clear, light room photo
 *   split – dark panel with copy on the left, photo on the right
 *   dark  – photo darkened on the left, white copy with a checklist
 */
$hero_slides = [
    [
        'key' => 'craft', 'layout' => 'light', 'pos' => '18% 50%', 'mpos' => '58% 88%', 'label' => 'Custom Frames',
        'eyebrow' => 'Custom Picture Frames Made On Demand',
        'title' => ['Crafted for', 'your art.'],
        'tagline' => 'Premium materials. PrecisionCut™ craftsmanship. Museum-quality frames, made in the USA since 1973.',
        'ctas' => [['label' => 'Find My Frame', 'url' => '/picture-frames', 'style' => 'primary'], ['label' => 'Start Designing', 'url' => '/designstudio', 'style' => 'secondary']],
        'desktop' => ['images/home/Quick_Ship_-_Desktop_op.jpg', 1920, 674],
        'mobile'  => ['images/home/Quick_Ship_-_Mobile_op.jpg', 700, 985],
        'alt' => 'Framed artworks of peacocks, horses and wildflowers leaning against a white wall on a wood floor.',
    ],
    [
        'key' => 'gallery', 'layout' => 'light', 'pos' => '60% 30%', 'mpos' => '62% 40%', 'label' => 'Gallery Walls',
        'eyebrow' => 'Designed by Room & Board. Crafted by American Frame.',
        'title' => ['Gallery walls,', 'made simple.'],
        'points' => ['Choose your layout', 'Make it yours', 'Hang with confidence'],
        'ctas' => [['label' => 'Shop Frame Sets', 'url' => '/gallery-walls', 'style' => 'primary'], ['label' => 'How It Works', 'url' => '/gallery-walls', 'style' => 'secondary']],
        'desktop' => ['images/gallery/Gallery_Walls_Hero_Image_Resize.jpg', 1500, 1017],
        'alt' => 'Living room with a gallery wall of black frames above a charcoal sofa.',
    ],
    [
        'key' => 'holiday', 'layout' => 'light', 'pos' => '0% 50%', 'mpos' => '50% 100%', 'label' => 'Black Friday + Cyber Monday',
        'eyebrow' => 'Black Friday + Cyber Monday',
        'title' => ['FREE Shipping', 'on $99+.'],
        'tagline' => 'Custom picture frames, made on demand and shipped from Ohio.',
        'ctas' => [['label' => 'Shop Picture Frames', 'url' => '/picture-frames', 'style' => 'primary'], ['label' => 'Shipping Details', 'url' => '/shippingdetails', 'style' => 'secondary']],
        'desktop' => ['images/home/Holiday_2026_Hero.jpg', 1270, 674],
        'mobile'  => ['images/home/Holiday_2026_Mobile_2.jpg', 700, 975],
        'alt' => 'A misty forest watercolor in a red frame with a white mat on a light wall.',
    ],
];

/** Scrolling brand band (replaces the static trust strip). */
$marquee_items = [
    'Museum-Quality', 'Made in the USA', 'Trusted Since 1973', 'PrecisionCut™ Craftsmanship',
    'Most orders ship in 3-4 business days', 'Veteran-founded · Sister-owned · Family-operated',
];

/**
 * "Try it on" frame preview. Finishes are real products; textures are cropped from their product photos.
 * Artworks are cropped from American Frame's own campaign imagery.
 */
$framelab = [
    'art' => [
        ['key' => 'mountain',    'label' => 'Mountain photograph', 'image' => 'images/art/mountain.jpg',    'w' => 244, 'h' => 315],
        ['key' => 'peacocks',    'label' => 'Peacock print',       'image' => 'images/art/peacocks.jpg',    'w' => 260, 'h' => 324],
        ['key' => 'wildflowers', 'label' => 'Wildflower painting', 'image' => 'images/art/wildflowers.jpg', 'w' => 238, 'h' => 318],
        ['key' => 'coastline',   'label' => 'Coastal photograph',  'image' => 'images/art/coastline.jpg',   'w' => 456, 'h' => 304],
    ],
    'frames' => [
        ['key' => 'black',        'name' => 'Gallery Black Wood Picture Frame',            'short' => 'Gallery Black',      'url' => '/gallery-black-wood-picture-frame',               'color' => '#2b2a29', 'width' => 26],
        ['key' => 'ebony-walnut', 'name' => 'Urban Sophisticate Ebony x Walnut',           'short' => 'Ebony x Walnut',     'url' => '/urban-sophisticate-ebony-x-walnut',              'color' => '#6f5147', 'width' => 30],
        ['key' => 'coffee',       'name' => 'Harmony Coffee Wood Picture Frame',           'short' => 'Harmony Coffee',     'url' => '/harmony-coffee-wood-picture-frame',              'color' => '#28221c', 'width' => 30],
        ['key' => 'pecan',        'name' => 'Harmony Pecan Wood Picture Frame',            'short' => 'Harmony Pecan',      'url' => '/harmony-pecan-wood-picture-frame',               'color' => '#4a3924', 'width' => 30],
        ['key' => 'maple',        'name' => 'American Hardwoods Natural Maple Gallery Frame', 'short' => 'Natural Maple',   'url' => '/american-hardwoods-natural-maple-gallery-frame', 'color' => '#c08e72', 'width' => 24],
        ['key' => 'black-gold',   'name' => 'Allure Black & Gold Wood Picture Frame',      'short' => 'Allure Black & Gold', 'url' => '/allure-black-gold-wood-picture-frame',          'color' => '#242428', 'width' => 38, 'lip' => '#c5a04f', 'flat' => true],
        ['key' => 'white',        'name' => 'Gloss White Gallery Frame',                   'short' => 'Gloss White',        'url' => '/gloss-white-gallery-frame',                      'color' => '#f2f2f0', 'width' => 24],
        ['key' => 'chrome',       'name' => 'Gloss Chrome Wide Gallery Frame',             'short' => 'Gloss Chrome',       'url' => '/gloss-chrome-wide-gallery-frame',                'color' => '#c7c7c7', 'width' => 30],
    ],
    'mats' => [
        ['key' => 'none',      'label' => 'No mat',    'color' => 'transparent'],
        ['key' => 'white',     'label' => 'White',     'color' => '#fbfaf6'],
        ['key' => 'off-white', 'label' => 'Off-white', 'color' => '#efe8d8'],
        ['key' => 'black',     'label' => 'Black',     'color' => '#1f1d1d'],
    ],
];

/** "Shop by frame" row: real frame corners with giant outline words behind (replaces the category grid). */
$frame_styles = [
    ['title' => 'Custom Wood Frames',   'type' => 'Wood',            'tag' => 'Cut to size',   'url' => '/picture-frames/wood-picture-frames',      'image' => 'images/products/206_7angle.jpg',          'alt' => 'Natural maple wood frame corner'],
    ['title' => 'Custom Metal Frames',  'type' => 'Metal',           'tag' => 'Cut to size',   'url' => '/picture-frames/metal-picture-frames',     'image' => 'images/products/s21_7angle.jpg',          'alt' => 'Matte black Nielsen metal frame corner'],
    ['title' => 'Custom Canvas Frames', 'type' => 'Canvas Float',    'tag' => 'Cut to size',   'url' => '/picture-frames/canvas-frames',            'image' => 'images/products/hwe875asb_7.jpg',         'alt' => 'Satin black ash canvas float frame corner'],
    ['title' => 'Hardwoods ELITE',      'type' => 'Solid Hardwood',  'tag' => 'Premium',       'url' => '/picture-frames/american-hardwoods-elite', 'image' => 'images/products/hwe601rml_7angle.jpg',    'alt' => 'Forme rift oak hardwood frame corner with black lip'],
    ['title' => 'QuickShip Frames',     'type' => 'Ready-made',      'tag' => 'Ships fast',    'url' => '/picture-frames/quickship',                'image' => 'images/products/qs561wolm1114_blank.jpg', 'alt' => 'Natural maple ready-made QuickShip frame'],
    ['title' => 'New & Trending',       'type' => 'Latest styles',   'tag' => 'New',           'url' => '/picture-frames/new-and-trending',         'image' => 'images/products/8411_7angle.jpg',         'alt' => 'Gloss black wood frame corner'],
    ['title' => 'Sale',                 'type' => 'Clearance',       'tag' => 'Sale',          'url' => '/picture-frames/clearance',                'image' => 'images/products/l989_7angle.jpg',         'alt' => 'Black wood frame corner with natural lip'],
];

/** Services showcase (interactive list + image stage). Copy from the live service pages. */
$services_showcase = [
    [
        'key' => 'print', 'title' => 'Print & Frame', 'tag' => 'Printing',
        'text' => 'Upload your digital files for high-quality photography and art printing, then frame it in one order, ready to hang.',
        'cta' => 'Start printing', 'url' => '/print',
        'image' => 'images/gallery/Profile_Mixed_Grid_Frame_Set_of_6_Resize.jpg', 'w' => 1000, 'h' => 1228, 'pos' => '50% 35%',
        'alt' => 'A grid of six framed prints hanging as a gallery wall.',
    ],
    [
        'key' => 'send', 'title' => 'Send in your Art', 'tag' => 'Full-service framing',
        'text' => 'Have work to frame and would rather not DIY? Ship it to us and our framers will handle the rest.',
        'cta' => 'How it works', 'url' => '/resources/services/send-in-your-art',
        'image' => 'images/services/Send_in_your_art_1.jpg', 'w' => 800, 'h' => 800, 'pos' => '50% 50%',
        'alt' => 'Rolled artwork sliding out of a shipping tube.',
    ],
    [
        'key' => 'repro', 'title' => 'Art Reproduction', 'tag' => 'Exhibit & resale',
        'text' => 'We photograph your artwork and print it for exhibit or resale, in volume or on-demand.',
        'cta' => 'Learn more', 'url' => '/resources/services/art-reproduction',
        'image' => 'images/services/Reproduction.jpg', 'w' => 800, 'h' => 800, 'pos' => '50% 50%',
        'alt' => 'Professional DSLR camera used for art reproduction.',
    ],
    [
        'key' => 'museum', 'title' => 'Museum Services', 'tag' => 'Since 1973',
        'text' => 'American Frame has been helping museums present fine art since 1973. Superior materials. Precise fit. Every exhibit is important.',
        'cta' => 'Explore museum services', 'url' => '/resources/services/museum-services',
        'image' => 'images/services/museum-gallery.jpg', 'w' => 1800, 'h' => 614, 'pos' => '50% 50%',
        'alt' => 'Bright museum gallery with framed paintings on white walls.',
    ],
];
/** Split campaign banners (photo + panel with real products). These campaigns also rotate in the hero. */
$spotlights = [
    [
        'key' => 'elite', 'ghost' => 'Elite',
        'eyebrow' => 'American Hardwoods ELITE', 'title' => 'Showcase Your Taste.',
        'text' => 'Premium wood picture frames crafted from solid American hardwoods for gallery-worthy presentation. Customizable sizes and finishes.',
        'cta' => 'Explore Elite', 'url' => '/picture-frames/american-hardwoods-elite',
        'image' => 'images/home/2026_ELITE_Holiday_Slider_-_Mobile_2.jpg', 'w' => 900, 'h' => 1266, 'pos' => '50% 62%',
        'wide' => ['images/home/2026_ELITE_Holiday_Slider_-_Desktop.jpg', 2400, 844, '62% 50%'],
        'alt' => 'Eiffel Tower photograph in a Hardwoods ELITE frame leaning against a panelled wall.',
        'products' => [
            ['name' => 'Urban Sophisticate Ebony x Walnut', 'url' => '/urban-sophisticate-ebony-x-walnut', 'image' => 'hwe501wye_7.jpg', 'pid' => '6903'],
            ['name' => 'Forme Rift Oak x Black Lip', 'url' => '/forme-rift-oak-x-black-lip', 'image' => 'hwe601rml_7angle.jpg', 'pid' => '6885'],
            ['name' => 'Gibraltar Satin Black Ash Canvas Float Frame', 'url' => '/gibraltar-satin-black-ash-canvas-float-frame', 'image' => 'hwe875asb_7.jpg', 'pid' => '7174'],
        ],
    ],
];
/** Values band. */
$values = [
    ['icon' => 'flag',  'title' => 'Made in the USA',   'text' => 'Custom picture frames, crafted in Ohio since 1973 by a veteran-founded, family-operated team.', 'url' => '/american-frame-story', 'cta' => 'Our Story'],
    ['icon' => 'truck', 'title' => 'Ships in 3-4 Days', 'text' => 'Most orders ship in 3-4 business days, with same-day shipping available on select frames.', 'url' => '/same-day-shipping-for-custom-picture-frames', 'cta' => 'Shipping Details'],
    ['icon' => 'award', 'title' => 'Museum-Quality',    'text' => 'Premium materials, PrecisionCut™ craftsmanship and personalized service on every order.', 'url' => '/brand-promise', 'cta' => 'Brand Promise'],
];

