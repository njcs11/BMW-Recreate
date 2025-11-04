<?php
// config.php - central site settings and data
return (object)[
    // site
    'siteName' => 'BMW Group',
    'year' => date('Y'),

    // contact
    'phone' => '+1 (800) BMW-HELP',
    'email' => 'support@bmwgroup.com',

    // branding / colors 
    'primaryAccent' => 'blue-600',
    'accentHex' => '#2563eb', 

    // nav links (label => href)
    'nav' => [
        'Home' => '#home',
        'Vehicles' => '#vehicles',
        'Innovation' => '#innovation',
        'About' => '#about',
        'Contact' => '#contact',
    ],

    // images 
    'images' => (object)[
        'hero' => 'https://i.pinimg.com/1200x/57/2a/bc/572abcdcec2d3c3fa550022f0e7a732f.jpg',
        'about' => 'https://www.bmw-m.com/content/dam/bmw/marketBMW_M/www_bmw-m_com/fastlane/motorsport/2025/bmw-m-motorsport-customer-portal-teaser-01-16x9.jpg?imwidth=1440',
        'innovation' => 'https://www.bmwgroup.com/content/grpw/websites/bmwgroup_com/en/_jcr_content/main/container_layout_1528608713/columncontrol_copy/columncontrolparsys/image_copy.coreimg.82.1920.jpeg/1756907095555/innovation-teaser-1280x1280.jpeg'
    ],

    // footer links
    'footerLinks' => [
        'Downloadcenter' => '#',
        'Contact' => '#contact',
        'Sitemap' => '#',
        'Legal disclaimer' => '#',
        'Cookies' => '#',
        'Imprint' => '#',
        'Data Protection' => '#',
    ],
];
