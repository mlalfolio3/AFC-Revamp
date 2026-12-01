<?php
/**
 * Checkout content. Saved addresses and shipping rates are the ones shown on the live
 * checkout (screenshot 30 Nov 2026); in Magento they come from the customer account and
 * the carrier rate request for the current quote.
 */

declare(strict_types=1);

$checkout_addresses = [
    ['id' => 'a1', 'name' => 'Muhammad Bilal', 'company' => 'Folio3', 'lines' => ['4060 Oak Way Omaha, NE 68164', 'Omaha, Nebraska 68164', 'United States'], 'phone' => '402-498-7104'],
    ['id' => 'a2', 'name' => 'Muhammad Bilal', 'lines' => ['4646 Mount Tabor New York, NY 10005', 'New York, New York 10005', 'United States'], 'phone' => '914-510-6600'],
];

$checkout_methods = [
    ['id' => 'free',      'price' => 0.00,   'name' => 'Free Shipping',     'carrier' => 'Free Ground Shipping', 'needs_free' => true, 'summary' => 'Free Ground Shipping'],
    ['id' => 'ground',    'price' => 46.88,  'name' => 'Ground',            'carrier' => 'FedEx', 'summary' => 'FedEx - Ground'],
    ['id' => '2day',      'price' => 123.34, 'name' => '2 Day',             'carrier' => 'FedEx', 'summary' => 'FedEx - 2 Day'],
    ['id' => 'overnight', 'price' => 170.94, 'name' => 'Standard Overnight', 'carrier' => 'FedEx', 'summary' => 'FedEx - Standard Overnight'],
    ['id' => 'pickup',    'price' => 0.00,   'name' => 'Pickup order upon completion at 400 Tomahawk Drive, Maumee, Ohio.', 'carrier' => 'Customer Pickup (Maumee Ohio)', 'summary' => 'Customer Pickup (Maumee Ohio)'],
];

$checkout_payments = [
    ['id' => 'card',   'label' => 'Credit or Debit Card', 'icons' => ['visa', 'mastercard', 'amex', 'discover']],
    ['id' => 'paypal', 'label' => 'PayPal',               'icons' => ['paypal']],
    ['id' => 'apple',  'label' => 'Apple Pay',            'icons' => ['applepay']],
    ['id' => 'google', 'label' => 'Google Pay',           'icons' => ['googlepay']],
];

$checkout_regions = ['Alabama', 'Alaska', 'Arizona', 'Arkansas', 'California', 'Colorado', 'Connecticut', 'Delaware', 'District of Columbia', 'Florida', 'Georgia', 'Hawaii', 'Idaho', 'Illinois', 'Indiana', 'Iowa', 'Kansas', 'Kentucky', 'Louisiana', 'Maine', 'Maryland', 'Massachusetts', 'Michigan', 'Minnesota', 'Mississippi', 'Missouri', 'Montana', 'Nebraska', 'Nevada', 'New Hampshire', 'New Jersey', 'New Mexico', 'New York', 'North Carolina', 'North Dakota', 'Ohio', 'Oklahoma', 'Oregon', 'Pennsylvania', 'Rhode Island', 'South Carolina', 'South Dakota', 'Tennessee', 'Texas', 'Utah', 'Vermont', 'Virginia', 'Washington', 'West Virginia', 'Wisconsin', 'Wyoming'];
