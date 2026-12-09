<?php

return [
    'site_name' => 'Maya Sree Fashion',

    'default_title' => 'Maya Sree Fashion | Premium Ethnic Wear, Sarees & Designer Blouses',
    'default_description' => 'Discover timeless ethnic elegance at Maya Sree Fashion. Shop curated designer blouses, handloom sarees, bridal wear, and festive collections crafted with precision.',
    'default_keywords' => 'Maya Sree Fashion, ethnic wear, designer blouses, silk sarees, bridal wear, festive fashion, Indian ethnic wear',
    'default_image' => '/asset/profile/logo.png',

    'sitemap_cache_ttl' => env('SEO_SITEMAP_CACHE_TTL', 3600),

    /*
     * Query parameters stripped when computing canonical URLs
     * to prevent duplicate URLs from marketing/tracking links.
     */
    'tracking_params' => [
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_term',
        'utm_content',
        'utm_id',
        'fbclid',
        'gclid',
        'msclkid',
        'igshid',
        '_ga',
        'ref',
        'source',
    ],

    /*
     * Permanent 301 redirects for legacy, alias, or duplicate paths.
     */
    'redirects' => [
        '/sign-in' => '/login',
        '/home' => '/',
        '/index' => '/',
        '/catalog' => '/shop',
        '/products' => '/shop',
        '/about' => '/about-us',
        '/contact' => '/contact-us',
        '/privacy' => '/privacy-policy',
        '/terms' => '/terms-conditions',
        '/refund' => '/refund-policy',
        '/shipping' => '/shipping-policy',
        '/faqs' => '/faq',
        '/admin/stock-overview' => '/admin/inventory',
        '/admin/stock-entry' => '/admin/inventory',
    ],

    /*
     * Indexable static SPA routes and their default SEO metadata.
     */
    'pages' => [
        '/' => [
            'title' => 'Maya Sree Fashion | Premium Ethnic Wear, Sarees & Designer Blouses',
            'description' => 'Discover timeless ethnic elegance at Maya Sree Fashion. Shop curated designer blouses, handloom sarees, bridal wear, and festive collections crafted with precision.',
            'robots' => 'index, follow',
            'og_type' => 'website',
            'changefreq' => 'daily',
            'priority' => '1.0',
        ],
        '/shop' => [
            'title' => 'Shop Ethnic Wear, Sarees & Designer Blouses | Maya Sree Fashion',
            'description' => 'Browse our complete collection of designer blouses, silk sarees, and festive ethnic wear. Filter by category, occasion, and price at Maya Sree Fashion.',
            'robots' => 'index, follow',
            'og_type' => 'website',
            'changefreq' => 'daily',
            'priority' => '0.9',
        ],
        '/about-us' => [
            'title' => 'About Us | Heritage & Craftsmanship | Maya Sree Fashion',
            'description' => 'Learn about Maya Sree Fashion — our heritage, artisan craftsmanship, and commitment to bringing premium modern ethnic fashion to women and families.',
            'robots' => 'index, follow',
            'og_type' => 'website',
            'changefreq' => 'monthly',
            'priority' => '0.6',
        ],
        '/contact-us' => [
            'title' => 'Contact Us | Store Branches & Support | Maya Sree Fashion',
            'description' => 'Get in touch with Maya Sree Fashion for order support, bridal styling, wholesale inquiries, and store branch locations.',
            'robots' => 'index, follow',
            'og_type' => 'website',
            'changefreq' => 'monthly',
            'priority' => '0.6',
        ],
        '/faq' => [
            'title' => 'Frequently Asked Questions | Maya Sree Fashion',
            'description' => 'Find answers to common questions about sizing, orders, shipping, returns, and custom ethnic wear at Maya Sree Fashion.',
            'robots' => 'index, follow',
            'og_type' => 'website',
            'changefreq' => 'monthly',
            'priority' => '0.5',
        ],
        '/shipping-policy' => [
            'title' => 'Shipping Policy | Maya Sree Fashion',
            'description' => 'Read Maya Sree Fashion shipping timelines, domestic & express delivery charges, and order tracking information.',
            'robots' => 'index, follow',
            'og_type' => 'website',
            'changefreq' => 'monthly',
            'priority' => '0.4',
        ],
        '/refund-policy' => [
            'title' => 'Return & Refund Policy | Maya Sree Fashion',
            'description' => 'Review our hassle-free return, exchange, and refund policy for online purchases at Maya Sree Fashion.',
            'robots' => 'index, follow',
            'og_type' => 'website',
            'changefreq' => 'monthly',
            'priority' => '0.4',
        ],
        '/privacy-policy' => [
            'title' => 'Privacy Policy | Maya Sree Fashion',
            'description' => 'Learn how Maya Sree Fashion collects, protects, and uses your personal information securely.',
            'robots' => 'index, follow',
            'og_type' => 'website',
            'changefreq' => 'monthly',
            'priority' => '0.4',
        ],
        '/terms-conditions' => [
            'title' => 'Terms & Conditions | Maya Sree Fashion',
            'description' => 'Read the terms and conditions governing the use of the Maya Sree Fashion online store.',
            'robots' => 'index, follow',
            'og_type' => 'website',
            'changefreq' => 'monthly',
            'priority' => '0.4',
        ],
    ],

    /*
     * Non-indexable SPA routes (valid routes that must return HTTP 200 for the SPA,
     * but instruct search engines not to index them).
     */
    'noindex_pages' => [
        '/cart' => 'Shopping Bag | Maya Sree Fashion',
        '/checkout' => 'Secure Checkout | Maya Sree Fashion',
        '/my-account' => 'My Account | Maya Sree Fashion',
        '/login' => 'Sign In | Maya Sree Fashion',
    ],

    /*
     * Disallowed paths for robots.txt
     */
    'robots_disallow' => [
        '/admin',
        '/api',
        '/cart',
        '/checkout',
        '/my-account',
        '/login',
        '/sign-in',
        '/*?*utm_',
        '/*?*fbclid=',
        '/*?*gclid=',
        '/*?*search=',
    ],
];
