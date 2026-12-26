<?php

return [
    'name' => 'Ehab Kamal Fayez',

    // Messages from the contact form are sent here.
    'email' => env('CONTACT_EMAIL', 'ehab.k.fayez@gmail.com'),

    // WhatsApp username, without the @. The link stays hidden until this is set, and no phone number is shown.
    'whatsapp' => env('WHATSAPP_USERNAME'),

    // A message with one of these goes to the Spam list. Lower case.
    'spam_words' => [
        'seo service', 'seo expert', 'seo agency', 'backlink', 'guest post', 'link building', 'domain authority', 'first page of google',
        'page 1 of google', 'rank your website', 'website traffic', 'casino', 'betting', 'viagra', 'cialis', 'porn', 'escort',
        'payday loan', 'business loan', 'forex', 'crypto invest', 'bitcoin invest', 'make money online', 'buy followers',
    ],

    'links' => [
        'LinkedIn' => 'https://www.linkedin.com/in/ehabkamalfayez',
        'GitHub' => 'https://github.com/ehabkamal98',
        'Upwork' => 'https://www.upwork.com/freelancers/~01c2545139dfd1b647',
    ],

    // Buildings that the 3D model knows how to draw (public/js/city.js).
    'buildings' => [
        'raya' => 'Office tower', 'drovox' => 'Taxi depot', 'cute' => 'School with a yard', 'jinni' => 'Market',
        'yozya' => 'Hotel', 'gym' => 'Sports hall', 'ehub' => 'Gated homes', 'rrs' => 'City hall',
        'eserve' => 'Workshop', 'bus' => 'Bus station', 'compass' => 'Glass tower', 'cal' => 'Clock tower',
        'majesty' => 'Classic school', 'transiic' => 'Warehouse', 'insta' => 'Apartments', 'multi' => 'Three shops',
    ],
];
