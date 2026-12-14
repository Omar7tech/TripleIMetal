<?php

/**
 * Company details shared across the site (header, footer, contact page).
 *
 * @return array{
 *     email: string,
 *     address: string,
 *     phones: list<array{label: string, number: string, href: string}>,
 *     whatsapp: string,
 *     navigation: list<array{label: string, route: string}>
 * }
 */
return [
    'email' => 'tripleimetal@gmail.com',

    'address' => '4069 Hollister Rd, Houston, TX 77080',

    'phones' => [
        ['label' => 'Office', 'number' => '+1 713-935-5115', 'href' => 'tel:+17139355115'],
        ['label' => 'Mobile & WhatsApp', 'number' => '+1 713-935-5076', 'href' => 'tel:+17139355076'],
    ],

    'whatsapp' => 'https://wa.me/17139355076',

    'navigation' => [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'About', 'route' => 'about'],
        ['label' => 'Services', 'route' => 'services'],
        ['label' => 'Projects', 'route' => 'projects'],
        ['label' => 'Contact', 'route' => 'contact'],
    ],
];
