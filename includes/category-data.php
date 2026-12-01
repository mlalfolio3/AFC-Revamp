<?php
/**
 * Category (product listing) content for American Hardwoods ELITE.
 * Products, order, prices, Yotpo product IDs and filter counts are taken from
 * https://www.americanframe.com/picture-frames/american-hardwoods-elite (36 per page).
 * In Magento this comes from the category's product collection + layered navigation.
 */

declare(strict_types=1);

$category = [
    'name'  => 'American Hardwoods ELITE',
    'url'   => '/picture-frames/american-hardwoods-elite',
    'crumbs'=> [['label' => 'Home', 'url' => '/'], ['label' => 'Picture Frames', 'url' => '/picture-frames']],
    'tagline' => 'Luxury custom framing, redefined.',
    'intro' => [
        'Step into our most exclusive collection yet. Five handcrafted profiles, 16 two-toned finishes, and a level of quality reserved for the most discerning eyes. Each frame is created in collaboration with a third-generation team of American woodworkers, using the finest cuts of oak, maple, cherry, and walnut.',
        'Every surface is hand-sanded and every finish meticulously hand-applied, revealing a depth and smoothness that speaks to true craftsmanship. The result is a frame that engages the senses: the polished feel of its surface, the natural variations in tone and texture, and the quiet assurance of its structure.',
        'This is artistry you can see and feel, framing elevated to an experience. This is your invitation to experience framing at the highest level.',
    ],
    'image' => ['images/home/2026_ELITE_Holiday_Slider_-_Mobile_2.jpg', 900, 1266],
    'video' => ['id' => 'K1pJvlBiNmw', 'title' => 'Introducing American Frame’s American Hardwoods ELITE Collection', 'poster' => 'images/plp/elite-video.jpg'],
    'sort'  => [['value' => 'position', 'label' => 'Featured'], ['value' => 'name', 'label' => 'Product Name'], ['value' => 'price', 'label' => 'Price']],
];

$category_products = [
    ['pos' => 1, 'pid' => '7174', 'name' => 'Gibraltar Satin Black Ash Canvas Float Frame', 'url' => '/gibraltar-satin-black-ash-canvas-float-frame', 'image' => 'images/plp/hwe875asb_7.jpg', 'type' => 'Canvas Float', 'tag' => 'New'],
    ['pos' => 2, 'pid' => '7171', 'name' => 'Sophisticate II City Grey Maple Wood Picture Frame', 'url' => '/sophisticate-ii-city-grey-maple-wood-picture-frame', 'image' => 'images/plp/hwe584mcg.jpg', 'type' => 'Hardwoods ELITE', 'tag' => 'New'],
    ['pos' => 3, 'pid' => '7168', 'name' => 'Sophisticate II Whitewash Ash Wood Picture Frame', 'url' => '/sophisticate-ii-whitewash-ash-wood-picture-frame', 'image' => 'images/plp/hwe584aww.jpg', 'type' => 'Hardwoods ELITE', 'tag' => 'New'],
    ['pos' => 4, 'pid' => '6888', 'name' => 'Forme Ash x Black Lip', 'url' => '/forme-ash-x-black-lip', 'image' => 'images/plp/hwe601acl_7angle.jpg', 'type' => 'Hardwoods ELITE', 'tag' => 'New'],
    ['pos' => 5, 'pid' => '6891', 'name' => 'Forme Walnut x Black Lip', 'url' => '/forme-walnut-x-black-lip', 'image' => 'images/plp/hwe601wml_7angle.jpg', 'type' => 'Hardwoods ELITE', 'tag' => 'New'],
    ['pos' => 6, 'pid' => '6885', 'name' => 'Forme Rift Oak x Black Lip', 'url' => '/forme-rift-oak-x-black-lip', 'image' => 'images/plp/hwe601rml_7angle.jpg', 'type' => 'Hardwoods ELITE', 'tag' => 'New'],
    ['pos' => 7, 'pid' => '6918', 'name' => 'Sophisticate Cherry x Maple', 'url' => '/sophisticate-cherry-x-maple', 'image' => 'images/plp/hwe660cclm_7.jpg', 'type' => 'Hardwoods ELITE', 'tag' => 'New'],
    ['pos' => 8, 'pid' => '6915', 'name' => 'Sophisticate Ebonized Walnut x Maple', 'url' => '/sophisticate-ebonized-walnut-x-maple', 'image' => 'images/plp/hwe660wewm_7.jpg', 'type' => 'Hardwoods ELITE', 'tag' => 'New'],
    ['pos' => 9, 'pid' => '6861', 'name' => 'Sophisticate Walnut x Maple', 'url' => '/sophisticate-walnut-x-maple', 'image' => 'images/plp/hwe660wclm_7.jpg', 'type' => 'Hardwoods ELITE', 'tag' => 'New'],
    ['pos' => 10, 'pid' => '6930', 'name' => 'Urban Sophisticate Maple x White', 'url' => '/urban-sophisticate-maple-x-white', 'image' => 'images/plp/hwe501mxw_7.jpg', 'type' => 'Hardwoods ELITE', 'tag' => 'New'],
    ['pos' => 11, 'pid' => '7002', 'name' => '11x14 Maple x White ELITE QuickShip Frame Kit', 'url' => '/11x14-maple-x-white-elite-quickship-frame-kit', 'image' => 'images/plp/qs501mxw1114_blank.jpg', 'type' => 'QuickShip Kit', 'tag' => 'Ready to Ship', 'price' => 113.54],
    ['pos' => 12, 'pid' => '6909', 'name' => 'Urban Sophisticate Walnut x Maple', 'url' => '/urban-sophisticate-walnut-x-maple', 'image' => 'images/plp/hwe561wolm_7.jpg', 'type' => 'Hardwoods ELITE', 'tag' => 'New'],
    ['pos' => 13, 'pid' => '6999', 'name' => '11x14 Walnut x Maple ELITE QuickShip Frame Kit', 'url' => '/11x14-walnut-x-maple-elite-quickship-frame-kit', 'image' => 'images/plp/qs561wolm1114_blank.jpg', 'type' => 'QuickShip Kit', 'tag' => 'Ready to Ship', 'price' => 122.04],
    ['pos' => 14, 'pid' => '6906', 'name' => 'Urban Sophisticate Maple x Black', 'url' => '/urban-sophisticate-maple-x-black', 'image' => 'images/plp/hwe501mxb_7.jpg', 'type' => 'Hardwoods ELITE', 'tag' => 'New'],
    ['pos' => 15, 'pid' => '6993', 'name' => '11x14 Maple x Black ELITE QuickShip Frame Kit', 'url' => '/11x14-maple-x-black-elite-quickship-frame-kit', 'image' => 'images/plp/qs501mxb1114_front.jpg', 'type' => 'QuickShip Kit', 'tag' => 'Ready to Ship', 'price' => 113.54],
    ['pos' => 16, 'pid' => '6903', 'name' => 'Urban Sophisticate Ebony x Walnut', 'url' => '/urban-sophisticate-ebony-x-walnut', 'image' => 'images/plp/hwe501wye_7.jpg', 'type' => 'Hardwoods ELITE', 'tag' => 'New'],
    ['pos' => 17, 'pid' => '6996', 'name' => '11x14 Ebony x Walnut ELITE QuickShip Frame Kit', 'url' => '/11x14-ebony-x-walnut-elite-quickship-frame-kit', 'image' => 'images/plp/qs501wye1114_front.jpg', 'type' => 'QuickShip Kit', 'tag' => 'Ready to Ship', 'price' => 113.54],
    ['pos' => 18, 'pid' => '6879', 'name' => 'Gibraltar Maple x Black Canvas Float', 'url' => '/gibraltar-maple-x-black-shelf', 'image' => 'images/plp/hwe875mcl_7.jpg', 'type' => 'Canvas Float', 'tag' => 'New'],
    ['pos' => 19, 'pid' => '6876', 'name' => 'Gibraltar Rift Oak x Black Canvas Float', 'url' => '/gibraltar-rift-oak-x-black-shelf', 'image' => 'images/plp/hwe875r2_7.jpg', 'type' => 'Canvas Float', 'tag' => 'New'],
    ['pos' => 20, 'pid' => '6873', 'name' => 'Gibraltar Walnut x Black Canvas Float', 'url' => '/gibraltar-walnut-x-black-shelf', 'image' => 'images/plp/hwe875wml_7.jpg', 'type' => 'Canvas Float', 'tag' => 'New'],
    ['pos' => 21, 'pid' => '6897', 'name' => 'Gibraltar Petite Black Ash x Black Canvas Float', 'url' => '/gibraltar-petite-black-ash-x-black-shelf', 'image' => 'images/plp/hwe572asb_7.jpg', 'type' => 'Canvas Float', 'tag' => 'New'],
    ['pos' => 22, 'pid' => '6894', 'name' => 'Gibraltar Petite Walnut x Black Canvas Float', 'url' => '/gibraltar-petite-walnut-x-black-shelf', 'image' => 'images/plp/hwe572wml_7.jpg', 'type' => 'Canvas Float', 'tag' => 'New'],
    ['pos' => 23, 'pid' => '6882', 'name' => 'Gibraltar Petite Ash x Black Canvas Float', 'url' => '/gibraltar-petite-ash-x-black-shelf', 'image' => 'images/plp/hwe572acl_7.jpg', 'type' => 'Canvas Float', 'tag' => 'New'],
];

/** Layered navigation (option labels + item counts from the live category). Links go to the store's filtered URLs. */
$category_filters = [
    [
        'title' => 'Art Type',
        'options' => [
            ['label' => 'Canvas Painting', 'count' => 23, 'url' => '/picture-frames/american-hardwoods-elite?art_type=18222'],
            ['label' => 'Collage', 'count' => 12, 'url' => '/picture-frames/american-hardwoods-elite?art_type=18400'],
            ['label' => 'Document', 'count' => 16, 'url' => '/picture-frames/american-hardwoods-elite?art_type=18225'],
            ['label' => 'Drawing', 'count' => 16, 'url' => '/picture-frames/american-hardwoods-elite?art_type=18228'],
            ['label' => 'Mirror', 'count' => 13, 'url' => '/picture-frames/american-hardwoods-elite?art_type=18231'],
            ['label' => 'Painting', 'count' => 16, 'url' => '/picture-frames/american-hardwoods-elite?art_type=18234'],
            ['label' => 'Photograph', 'count' => 16, 'url' => '/picture-frames/american-hardwoods-elite?art_type=18237'],
            ['label' => 'Poster', 'count' => 16, 'url' => '/picture-frames/american-hardwoods-elite?art_type=18240'],
            ['label' => 'Print', 'count' => 16, 'url' => '/picture-frames/american-hardwoods-elite?art_type=18243'],
            ['label' => 'Watercolor', 'count' => 16, 'url' => '/picture-frames/american-hardwoods-elite?art_type=18246'],
        ],
    ],
    [
        'title' => 'Wood or Metal',
        'options' => [
            ['label' => 'Wood', 'count' => 23, 'url' => '/picture-frames/american-hardwoods-elite?frame_material_filter=18117'],
        ],
    ],
    [
        'title' => 'Collection',
        'options' => [
            ['label' => 'Canvas', 'count' => 6, 'url' => '/picture-frames/american-hardwoods-elite?frame_collection=18300'],
            ['label' => 'American Hardwoods', 'count' => 23, 'url' => '/picture-frames/american-hardwoods-elite?frame_collection=18315'],
            ['label' => 'American Hardwoods ELITE', 'count' => 23, 'url' => '/picture-frames/american-hardwoods-elite?frame_collection=18318'],
        ],
    ],
    [
        'title' => 'Color',
        'swatches' => true,
        'options' => [
            ['label' => 'Black', 'count' => null, 'swatch' => '#1f1d1d', 'url' => '/picture-frames/american-hardwoods-elite?color=16932'],
            ['label' => 'Dark Wood', 'count' => null, 'swatch' => '#815438', 'url' => '/picture-frames/american-hardwoods-elite?color=18252'],
            ['label' => 'Light Wood', 'count' => null, 'swatch' => '#e9cdab', 'url' => '/picture-frames/american-hardwoods-elite?color=18255'],
            ['label' => 'White', 'count' => null, 'swatch' => '#ffffff', 'url' => '/picture-frames/american-hardwoods-elite?color=17328'],
        ],
    ],
    [
        'title' => 'Style',
        'options' => [
            ['label' => 'Modern', 'count' => 20, 'url' => '/picture-frames/american-hardwoods-elite?frame_style=18171'],
            ['label' => 'Gallery', 'count' => 20, 'url' => '/picture-frames/american-hardwoods-elite?frame_style=18174'],
            ['label' => 'Rustic', 'count' => 9, 'url' => '/picture-frames/american-hardwoods-elite?frame_style=18189'],
            ['label' => 'Eclectic', 'count' => 6, 'url' => '/picture-frames/american-hardwoods-elite?frame_style=18177'],
        ],
    ],
    [
        'title' => 'Texture',
        'options' => [
            ['label' => 'Matte', 'count' => 18, 'url' => '/picture-frames/american-hardwoods-elite?frame_texture=18207'],
            ['label' => 'Smooth', 'count' => 20, 'url' => '/picture-frames/american-hardwoods-elite?frame_texture=18213'],
            ['label' => 'Weathered', 'count' => 3, 'url' => '/picture-frames/american-hardwoods-elite?frame_texture=18216'],
            ['label' => 'Wood Grain', 'count' => 23, 'url' => '/picture-frames/american-hardwoods-elite?frame_texture=18219'],
        ],
    ],
    [
        'title' => 'Profile',
        'options' => [
            ['label' => 'Float Frame', 'count' => 6, 'url' => '/picture-frames/american-hardwoods-elite?frame_shape=18159'],
            ['label' => 'Squared Edge', 'count' => 23, 'url' => '/picture-frames/american-hardwoods-elite?frame_shape=18165'],
        ],
    ],
    [
        'title' => 'Width',
        'options' => [
            ['label' => 'Under 1/2"', 'count' => 3, 'url' => '/picture-frames/american-hardwoods-elite?frame_width=18258'],
            ['label' => '1/2" - 1"', 'count' => 17, 'url' => '/picture-frames/american-hardwoods-elite?frame_width=18261'],
            ['label' => '1" - 1 1/2"', 'count' => 3, 'url' => '/picture-frames/american-hardwoods-elite?frame_width=18264'],
        ],
    ],
    [
        'title' => 'Height',
        'options' => [
            ['label' => '1 1/2" - 2"', 'count' => 13, 'url' => '/picture-frames/american-hardwoods-elite?frame_height=18147'],
            ['label' => '2"+', 'count' => 10, 'url' => '/picture-frames/american-hardwoods-elite?frame_height=18150'],
        ],
    ],
    [
        'title' => 'Canvas Float',
        'options' => [
            ['label' => '1/2" - 1"', 'count' => 2, 'url' => '/picture-frames/american-hardwoods-elite?float_frame_depth=18090'],
            ['label' => '1" - 1 1/4"', 'count' => 3, 'url' => '/picture-frames/american-hardwoods-elite?float_frame_depth=18093'],
            ['label' => '2"+', 'count' => 4, 'url' => '/picture-frames/american-hardwoods-elite?float_frame_depth=18099'],
        ],
    ],
];
