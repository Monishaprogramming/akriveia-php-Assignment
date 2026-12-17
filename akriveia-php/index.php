<?php session_start();
require 'functions.php';
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
require 'header.php'; ?>
<main>


<!-- =====================================
     LUXURY HOME PAGE
====================================== -->

<section id="home" class="hero luxury-hero">

    <!-- Background Image -->

    <div class="luxury-hero-bg">
        <?php asset('hero.jpg', 'Anthill Silverfields entrance'); ?>
    </div>

    <!-- Cinematic Overlay -->

    <div class="luxury-hero-overlay"></div>

    <!-- Decorative Corners -->

    <div class="hero-frame">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>

    <!-- Hero Content -->

    <div class="luxury-hero-content">

        <p class="hero-welcome">
            WELCOME TO ANTHILL SILVERFIELDS
        </p>

        <h1 class="luxury-hero-title">
            <span>Your Land.</span>
            <span>Your Legacy.</span>
        </h1>

        <div class="hero-gold-line"></div>

        <p class="hero-description">
            Premium plotted living, thoughtfully
            wrapped in nature.
        </p>

        <div class="hero-location">

            <i data-lucide="map-pin"></i>

            <span>
                Bellikere, off Varthur, Bangalore
            </span>

        </div>

        <!-- Hero Buttons -->

        <div class="luxury-hero-actions">

            <a href="#projects"
               class="hero-explore-btn">

                Explore Project

                <i data-lucide="arrow-right"></i>

            </a>

            <a href="#contact"
               class="hero-visit-btn"
               id="heroSiteVisit">

                <i data-lucide="calendar-days"></i>

                Book a Site Visit

                <i data-lucide="arrow-up-right"></i>

            </a>

        </div>

    </div>

    <!-- Transparent Floating Enquiry Card -->

    <section id="enquiry"
             class="enquiry luxury-enquiry">

        <div class="luxury-enquiry-heading">

            <span class="enquiry-small-title">
                BEGIN YOUR JOURNEY
            </span>

            <h2>Discover Your Future Address</h2>

        </div>

        <form action="contact.php"
              method="post">

            <?php formFields('enquiry'); ?>

        </form>

        <?php flash('enquiry'); ?>

    </section>

</section>



    <section class="section reveal project-overview" id="projects">

    <h1>Project Overview</h1>

    <p class="intro">
        Anthill Silverfields is a premium plotted community
        where modern living is seamlessly wrapped in nature.
        Nestled near Bellikere, it blends thoughtful planning,
        lush landscapes, and future-ready infrastructure to
        create a serene yet well-connected place to build
        your forever home.
    </p>

    <div class="cinematic-highlights">

        <!-- Background Image -->

        <div class="highlights-background">
            <?php asset('highlights.jpg', 'Aerial view of Silverfields'); ?>
        </div>

        <!-- Highlights Content -->

        <div class="highlights-content">

            <h2>Highlights</h2>

            <div class="highlights-grid">

                <?php foreach ([
                    [210, '', 'Premium Villas', 'house'],
                    [45, '%', 'Open Space', 'leaf'],
                    [15, '+', 'Amenities', 'sparkles'],
                    [12.65, '', 'Area Sanctuary', 'land-plot'],
                    [10, ' mins', 'From Varthur', 'route'],
                    [15, ' mins', 'From Sarjapur Metro', 'train-front']
                ] as $index => [$number, $suffix, $label, $icon]): ?>

                    <div class="highlight-card"
                         style="--card-delay: <?= $index * 100 ?>ms">

                        <i data-lucide="<?= e($icon) ?>"
                           class="highlight-icon"
                           aria-hidden="true"></i>

                        <strong class="highlight-counter"
                                data-target="<?= e($number) ?>"
                                data-suffix="<?= e($suffix) ?>">

                            <?= e($number . $suffix) ?>

                        </strong>

                        <span class="highlight-label">
                            <?= e($label) ?>
                        </span>

                        <span class="highlight-line"></span>

                    </div>

                <?php endforeach; ?>

            </div>

            <!-- Brochure Button -->

            <?php if (is_file(__DIR__ . '/assets/docs/brochure.pdf')): ?>

                <a class="btn highlight-brochure"
                   href="assets/docs/brochure.pdf" download>

                    <i data-lucide="download"></i>
                    Download Brochure

                </a>

            <?php else: ?>

                <a class="btn highlight-brochure" href="#enquiry">

                    <i data-lucide="file-text"></i>
                    Request Brochure

                </a>

            <?php endif; ?>

        </div>

    </div>

</section>

    

    <section class="section ruled plot-explorer-section" id="configurations">

    <p class="eyebrow">Configurations</p>

    <h2>Spaces that fit<br>your life plans</h2>

    <p class="plot-intro">
        Explore plot dimensions and find your perfect space.
    </p>

    <div class="plot-explorer">

        <div class="plot-layout">

            <!-- LEFT SIDE: Architectural Drawing -->

            <div class="plot-preview">

                <div class="plot-preview-header">
                    <span>ARCHITECTURAL PREVIEW</span>
                    <span id="plotNumber">01 / 04</span>
                </div>

                <svg id="plotDrawing"
                     viewBox="0 0 360 320"
                     role="img"
                     aria-label="Illustrative plot dimensions">
                </svg>

                <p class="plot-preview-note">
                    Illustrative plot layout · Dimensions in feet
                </p>

            </div>

            <!-- RIGHT SIDE: Plot Options -->

            <div class="plot-options">

                <?php foreach ([
                    [30, 40],
                    [30, 50],
                    [33, 40],
                    [40, 50]
                ] as $index => [$width, $length]): ?>

                    <button type="button"
                            class="plot-option <?= $index === 0 ? 'selected' : '' ?>"
                            data-width="<?= $width ?>"
                            data-length="<?= $length ?>"
                            data-index="<?= $index ?>"
                            aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>">

                        <i data-lucide="land-plot"
                           class="plot-option-icon"></i>

                        <div class="plot-option-info">

                            <small>
                                OPTION <?= sprintf('%02d', $index + 1) ?>
                            </small>

                            <strong>
                                <?= $width ?> × <?= $length ?> ft.
                            </strong>

                            <span>
                                <?= number_format($width * $length) ?> sq. ft.
                            </span>

                        </div>

                        <span class="plot-option-arrow">
                            <i data-lucide="chevron-right"></i>
                        </span>

                    </button>

                <?php endforeach; ?>

            </div>

        </div>

        <!-- Selected Configuration -->

        <div class="plot-selection-bar">

            <div class="plot-selected-info">

                <small>SELECTED PLOT CONFIGURATION</small>

                <strong id="selectedPlotArea">
                    1,200 sq. ft.
                </strong>

                <span id="selectedPlotDimension">
                    30 × 40 ft.
                </span>

            </div>

            <button type="button"
                    class="plot-price-btn"
                    id="openPricePopup">

                Get Price
                <i data-lucide="arrow-right"></i>

            </button>

        </div>

    </div>

</section>



    <section class="section ruled location-section" id="location">

    <h2>Location Advantages</h2>

        <div class="split location">
<div class="map-zoom premium-map">

    <?php asset('location.jpg', 'Location reference map'); ?>

    <span class="map-corner top-left"></span>
    <span class="map-corner top-right"></span>
    <span class="map-corner bottom-left"></span>
    <span class="map-corner bottom-right"></span>

    <div class="map-caption">
        <span>ANTHILL SILVERFIELDS</span>
        <small>Perfectly Connected Living</small>
    </div>

</div>

        <div class="location-list"><?php accordion([['Business Parks', 'Details to be confirmed.'], ['Shopping & Leisure', 'Details to be confirmed.'], ['Hospitals', 'Details to be confirmed.'], ['Education', 'Details to be confirmed.'], ['Connectivity', "Varthur - 10 Mins\nSarjapura - 10 Mins\nSarjapur Metro (Proposed) - 15 Mins\nWhitefield - 30 Mins\nCarmelaram Railway Station - 30 Mins"]], 4); ?></div>
        </div>
    </section>


    <section class="section green">
        <p class="eyebrow">Amenities</p>
        <h2>Under the greens of<br>Tranquissa and Serenia</h2>
        <p class="intro narrow">Thoughtfully curated open spaces designed for movement, connection, and quiet retreat — where leisure feels effortless and every moment extends beyond the walls of home.</p>
        <?php
$amenityGroups = [
    'Activities' => [
        "Children’s play areas",
        'Jogging & walking tracks',
        'Outdoor gym (Torque)',
        'Yoga deck',
        'Basketball court',
        'Skating rink'
    ],

    'Parks & Gardens' => [
        'Pet zones',
        'Multipurpose lawn',
        'Gazebo',
        'Amphitheatre (Ragaa)',
        'Plaza (Windchimes)',
        'Landscaped parks & gardens',
        'Water features & fountain',
        'Sensory garden',
        'Discovery garden',
        'Miyawaki forest',
        'Senior citizen park & seating areas',
        'Tree-lined wide internal roads'
    ]
];

$amenityIcons = [
    'Children’s play areas' => 'baby',
    'Jogging & walking tracks' => 'footprints',
    'Outdoor gym (Torque)' => 'dumbbell',
    'Yoga deck' => 'person-standing',
    'Basketball court' => 'basketball',
    'Skating rink' => 'bike',

    'Pet zones' => 'paw-print',
    'Multipurpose lawn' => 'grass',
    'Gazebo' => 'house',
    'Amphitheatre (Ragaa)' => 'theater',
    'Plaza (Windchimes)' => 'music',
    'Landscaped parks & gardens' => 'trees',
    'Water features & fountain' => 'waves',
    'Sensory garden' => 'flower-2',
    'Discovery garden' => 'sprout',
    'Miyawaki forest' => 'tree-pine',
    'Senior citizen park & seating areas' => 'armchair',
    'Tree-lined wide internal roads' => 'route'
];

// Use an available Lucide icon for the lawn
$amenityIcons['Multipurpose lawn'] = 'leaf';


?>

<?php foreach ($amenityGroups as $group => $items): ?>

    <div class="group-title">
        <span><?= e($group) ?></span>
    </div>

    <div class="amenities animated-amenities">

        <?php foreach ($items as $index => $item): ?>

            <div class="amenity-draw"
                 style="--draw-delay: <?= ($index % 6) * 150 ?>ms;">

                <div class="amenity-icon-wrap">

                    <i data-lucide="<?= e($amenityIcons[$item] ?? 'leaf') ?>"
                       class="draw-icon"
                       aria-hidden="true"></i>

                </div>

                <span class="amenity-name">
                    <?= e($item) ?>
                </span>

            </div>

        <?php endforeach; ?>

    </div>

<?php endforeach; ?>


    </section>


     <section class="section reveal master-plan-section" id="projects">
    <h2>The Master Plan</h2>
        <p class="intro narrow">A thoughtfully designed masterplan that balances architecture, landscape, and lifestyle in seamless harmony. Every pathway, green pocket, and shared space is intentionally placed to create flow, privacy, and a sense of belonging throughout the community.</p>

<div class="master-viewer" id="masterViewer">

    <!-- Toolbar -->
    <div class="master-toolbar">

        <div class="master-toolbar-title">
            <i data-lucide="map"></i>
            <span>Explore Master Plan</span>
        </div>

        <div class="master-controls">

            <button type="button" id="masterZoomOut"
                    title="Zoom Out" aria-label="Zoom Out">
                <i data-lucide="minus"></i>
            </button>

            <span id="masterZoomLevel" aria-live="polite">
                100%
            </span>

            <button type="button" id="masterZoomIn"
                    title="Zoom In" aria-label="Zoom In">
                <i data-lucide="plus"></i>
            </button>

            <button type="button" id="masterReset"
                    title="Reset" aria-label="Reset">
                <i data-lucide="rotate-ccw"></i>
            </button>

            <button type="button" id="masterFullscreen"
                    title="Full Screen" aria-label="Full Screen">
                <i data-lucide="maximize"></i>
            </button>

        </div>

    </div>

    <!-- Original Master Plan Image -->

    <div class="master-viewport" id="masterViewport">

        <?php asset('map2.jpg', 'Silverfields master plan'); ?>

    </div>

    <!-- Bottom Instructions -->

    <div class="master-viewer-bottom">

        <span>
            <i data-lucide="hand"></i>
            Zoom and drag to explore
        </span>

        <span>Anthill Silverfields</span>

    </div>

</div>
    </section>


    <section class="section ruled social-section" id="clubhouse">

    <p class="eyebrow">Clubhouse</p>

    <h2>The Social</h2>

    <p class="intro">
        Your elegant clubhouse. Evenings here turn into effortless
        gatherings, where conversations flow over soft music,
        laughter glows under amber lights, and memories take root
        in every corner. A place that nurtures connections and
        lets you create your own circle of belonging.
    </p>

    <div class="social-gallery-wrapper">

        <div class="social-gallery" id="socialGallery">

            <?php foreach ([
                [
                    'badminton.png',
                    'Badminton Court',
                    'Play, compete and embrace an active lifestyle.',
                    'trophy'
                ],
                [
                    'gym.png',
                    'Gymnasium',
                    'Move, strengthen and make wellness a daily ritual.',
                    'dumbbell'
                ],
                [
                    'hall.png',
                    'Multipurpose Hall',
                    'Celebrate special moments in a welcoming space.',
                    'users'
                ]
            ] as $index => [$file, $label, $description, $icon]): ?>

                <button type="button"
                        class="social-card <?= $index === 0 ? 'active' : '' ?>"
                        data-index="<?= $index ?>"
                        aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>">

                    <?php asset($file, $label); ?>

                    <!-- Card Number -->

                    <span class="social-card-number">
                        <?= sprintf('%02d', $index + 1) ?>
                    </span>

                    <!-- Glass Content -->

                    <span class="social-card-content">

                        <span class="social-card-icon">
                            <i data-lucide="<?= e($icon) ?>"></i>
                        </span>

                        <strong><?= e($label) ?></strong>

                        <span class="social-card-description">
                            <span><?= e($description) ?></span>
                        </span>

                    </span>

                    <!-- Animated Progress Bar -->

                    <span class="social-progress">
                        <span></span>
                    </span>

                </button>

            <?php endforeach; ?>

        </div>

        <!-- Navigation Controls -->

        <div class="social-controls">

            <button type="button"
                    class="social-arrow"
                    id="socialPrev"
                    aria-label="Previous clubhouse image">

                <i data-lucide="arrow-left"></i>

            </button>

            <div class="social-dots">

                <?php for ($i = 0; $i < 3; $i++): ?>

                    <button type="button"
                            class="social-dot <?= $i === 0 ? 'active' : '' ?>"
                            data-slide="<?= $i ?>"
                            aria-label="Show clubhouse image <?= $i + 1 ?>"
                            aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>">
                    </button>

                <?php endfor; ?>

            </div>

            <button type="button"
                    class="social-arrow"
                    id="socialNext"
                    aria-label="Next clubhouse image">

                <i data-lucide="arrow-right"></i>

            </button>

        </div>

        <p class="social-gallery-caption">
            <span id="socialCount">01</span>
            / 03 — EXPLORE THE SOCIAL
        </p>

    </div>

</section>


    <section class="section ruled" id="eco-earth">

    <p class="eco-eyebrow">ROOTED IN RESPONSIBILITY</p>

    <h2>Homes that honour tomorrow</h2>

    <p class="intro">
        Every detail is designed with care for the earth,
        so your home feels as good for the planet as it does
        for you. Built on a foundation of responsibility,
        Silverfields ensures that tomorrow is nurtured
        while you enjoy today.
    </p>

    <div class="earth-experience" data-mode="all">

        <!-- ABOVE THE EARTH -->
        <div class="earth-surface">

            <?php asset('Aerial_2_final.jpg', 'Green infrastructure'); ?>

            <div class="earth-shade"></div>

            <div class="earth-surface-label">
                <i data-lucide="leaf"></i>
                <span>ABOVE THE EARTH</span>
            </div>

            <!-- Rain Animation -->
            <div class="eco-rain" aria-hidden="true">
                <?php for ($i = 0; $i < 30; $i++): ?>
                    <span style="
                        --x: <?= ($i * 37) % 100 ?>%;
                        --delay: <?= ($i % 10) * 0.18 ?>s;
                        --speed: <?= 0.8 + ($i % 5) * 0.2 ?>s;
                    "></span>
                <?php endfor; ?>
            </div>

            <div class="earth-surface-copy">
                <h3>Living in Harmony with Nature</h3>
                <p>Beautiful above. Responsible beneath.</p>
            </div>

        </div>

        <!-- GROUND DIVIDER -->
        <div class="earth-divider">
            <span></span>
            <div>
                <i data-lucide="layers"></i>
                BELOW THE EARTH
            </div>
            <span></span>
        </div>

        <!-- UNDERGROUND INFRASTRUCTURE -->
        <div class="earth-underground">

            <svg viewBox="0 0 1000 210"
                 xmlns="http://www.w3.org/2000/svg"
                 role="img"
                 aria-label="Conceptual rainwater harvesting and underground utilities illustration">

                <defs>

                    <linearGradient id="ecoSoil"
                                    x1="0" y1="0"
                                    x2="0" y2="1">
                        <stop offset="0%" stop-color="#85765e"/>
                        <stop offset="100%" stop-color="#514b3e"/>
                    </linearGradient>

                    <linearGradient id="ecoWater"
                                    x1="0" y1="0"
                                    x2="0" y2="1">
                        <stop offset="0%" stop-color="#a4d7df"/>
                        <stop offset="100%" stop-color="#548d9e"/>
                    </linearGradient>

                    <pattern id="ecoSoilTexture"
                             width="65" height="45"
                             patternUnits="userSpaceOnUse">
                        <circle cx="12" cy="15" r="2"
                                fill="#ffffff" opacity=".08"/>
                        <circle cx="42" cy="32" r="3"
                                fill="#ffffff" opacity=".06"/>
                    </pattern>

                </defs>

                <!-- Soil Layers -->

                <rect width="1000" height="210"
                      fill="url(#ecoSoil)"/>

                <rect width="1000" height="210"
                      fill="url(#ecoSoilTexture)"/>

                <path d="M0 30 Q250 55 500 30 T1000 30"
                      fill="none"
                      stroke="#c6b79a"
                      stroke-width="2"
                      opacity=".3"/>

                <path d="M0 160 Q250 135 500 160 T1000 160"
                      fill="none"
                      stroke="#c6b79a"
                      stroke-width="2"
                      opacity=".2"/>

                <!-- WATER HARVESTING SYSTEM -->

                <g class="eco-water-system">

                    <!-- Collection Pipe -->

                    <path d="M100 0 V45 H240 V75"
                          fill="none"
                          stroke="#b8c8c4"
                          stroke-width="14"
                          stroke-linejoin="round"/>

                    <path class="eco-water-flow"
                          d="M100 0 V45 H240 V75"
                          fill="none"
                          stroke="#8ce2ef"
                          stroke-width="5"/>

                    <!-- Water Storage Tank -->

                    <rect x="120" y="75"
                          width="240" height="85"
                          rx="15"
                          fill="#536e70"
                          stroke="#c7d7d2"
                          stroke-width="3"/>

                    <!-- Animated Water -->

                    <path class="eco-water-wave"
                          d="M132 110
                             Q160 100 188 110
                             T244 110
                             T300 110
                             T348 110
                             V148 H132 Z"
                          fill="url(#ecoWater)"/>

                    <!-- Distribution Pipe -->

                    <path d="M360 120 H440 V0"
                          fill="none"
                          stroke="#b8c8c4"
                          stroke-width="14"
                          stroke-linejoin="round"/>

                    <path class="eco-water-flow"
                          d="M360 120 H440 V0"
                          fill="none"
                          stroke="#8ce2ef"
                          stroke-width="5"/>

                    <text x="240" y="137"
                          fill="#ffffff"
                          font-size="14"
                          text-anchor="middle">
                        WATER STORAGE
                    </text>

                    <text x="250" y="190"
                          fill="#e1f4f5"
                          font-size="15"
                          letter-spacing="1"
                          text-anchor="middle">
                        RAINWATER HARVESTING
                    </text>

                </g>

                <!-- UNDERGROUND UTILITIES -->

                <g class="eco-utility-system">

                    <!-- Outer Pipelines -->

                    <path d="M540 65 H900 V0"
                          fill="none"
                          stroke="#414b44"
                          stroke-width="16"
                          stroke-linejoin="round"/>

                    <path d="M540 105 H820 V0"
                          fill="none"
                          stroke="#414b44"
                          stroke-width="16"
                          stroke-linejoin="round"/>

                    <path d="M540 145 H740 V0"
                          fill="none"
                          stroke="#414b44"
                          stroke-width="16"
                          stroke-linejoin="round"/>

                    <!-- Animated Utility Lines -->

                    <path class="eco-utility-flow"
                          d="M540 65 H900 V0"
                          fill="none"
                          stroke="#efd18c"
                          stroke-width="4"/>

                    <path class="eco-utility-flow"
                          d="M540 105 H820 V0"
                          fill="none"
                          stroke="#a4d5ce"
                          stroke-width="4"/>

                    <path class="eco-utility-flow"
                          d="M540 145 H740 V0"
                          fill="none"
                          stroke="#dcae93"
                          stroke-width="4"/>

                    <circle cx="540" cy="65" r="7"
                            fill="#efd18c"/>

                    <circle cx="540" cy="105" r="7"
                            fill="#a4d5ce"/>

                    <circle cx="540" cy="145" r="7"
                            fill="#dcae93"/>

                    <text x="750" y="190"
                          fill="#f4eee1"
                          font-size="15"
                          letter-spacing="1"
                          text-anchor="middle">
                        UNDERGROUND UTILITIES
                    </text>

                </g>

            </svg>

        </div>

        <!-- INTERACTIVE CONTROLS -->

        <div class="earth-controls">

            <button type="button"
                    class="earth-option active"
                    data-earth-mode="all"
                    aria-pressed="true">

                <i data-lucide="layers"></i>
                Complete View

            </button>

            <button type="button"
                    class="earth-option"
                    data-earth-mode="water"
                    aria-pressed="false">

                <i data-lucide="droplets"></i>
                Water Conservation

            </button>

            <button type="button"
                    class="earth-option"
                    data-earth-mode="utility"
                    aria-pressed="false">

                <i data-lucide="cable"></i>
                Underground Utilities

            </button>

        </div>

        <p class="earth-description" aria-live="polite">
            Explore sustainable living above and below the earth.
        </p>

        <p class="earth-disclaimer">
            Conceptual infrastructure illustration
        </p>

    </div>

</section>



    <section class="section green cinematic-about" id="about">

    <!-- Background Image -->
    <div class="about-background" aria-hidden="true">
        <?php asset('Aerial_2_final.jpg', ''); ?>
    </div>

    <!-- Transparent Overlay -->
    <div class="about-shade"></div>

    <!-- Animated Border -->
    <div class="about-frame" aria-hidden="true"></div>

    <!-- Main Content -->
    <div class="about-content">

        <p class="eyebrow">About Us</p>

        <h2>Where passion<br>drives delivery</h2>

        <!-- Transparent Glass Panel -->
        <div class="about-glass">

            <p class="intro">
                AntHill is a Bangalore-based real estate
                development firm established in 2016, rooted
                in a five-decade legacy of civil engineering
                expertise. With a strong understanding of the
                city’s evolving landscape, land dynamics,
                and regulatory frameworks, AntHill specializes
                in premium-plotted developments that integrate
                thoughtful design, functional planning,
                and long-term value.
            </p>

            <div class="about-divider"></div>

            <p class="intro" id="story">
                The company draws inspiration from its
                namesake- the anthill- symbolizing collective
                strength, resilience, and purposeful
                construction. These values guide our approach
                to development: grounded, collaborative,
                and impact-driven.
            </p>

        </div>

        <!-- Company Legacy -->
        <div class="about-legacy">

            <div class="legacy-item">

                <i data-lucide="landmark"></i>

                <div>
                    <strong>2016</strong>
                    <span>Established</span>
                </div>

            </div>

            <div class="legacy-separator"></div>

            <div class="legacy-item">

                <i data-lucide="drafting-compass"></i>

                <div>
                    <strong>5 Decades</strong>
                    <span>Engineering Legacy</span>
                </div>

            </div>

        </div>

    </div>

</section>


<section class="section luxury-faq" id="faq">

    <h2 class="normal-case">FAQs</h2>

    <p class="intro faq-intro">
        Everything you need to know about Silverfields.
    </p>

    <div class="luxury-faq-list">

        <?php
        $faqItems = [
            [
                'Where is Anthill Silverfields located?',
                'Anthill Silverfields is located at Bellikere, off Varthur',
                'map-pin'
            ],
            [
                'What approvals does the project have?',
                'Please contact the project team for confirmed approval details.',
                'shield-check'
            ],
            [
                'What are the available plot sizes?',
                'Please request the latest plot availability.',
                'ruler'
            ],
            [
                'What are the amenities offered?',
                'See the amenities section above.',
                'trees'
            ],
            [
                'How can I book a plot?',
                'Use the enquiry form to request booking information.',
                'calendar-check'
            ]
        ];

        foreach ($faqItems as $index => [$question, $answer, $icon]):
        ?>

        <details class="luxury-faq-item"
                 name="silverfields-faq"
                 <?= $index === 0 ? 'open' : '' ?>>

            <summary class="faq-question">

                <span class="faq-number">
                    <?= str_pad($index + 1, 2, '0', STR_PAD_LEFT) ?>
                </span>

                <span class="faq-separator"></span>

                <span class="faq-icon">
                    <i data-lucide="<?= e($icon) ?>"></i>
                </span>

                <span class="faq-question-text">
                    <?= e($question) ?>
                </span>

                <span class="faq-toggle"></span>

            </summary>

            <div class="faq-native-answer">

                <p><?= e($answer) ?></p>

            </div>

        </details>

        <?php endforeach; ?>

    </div>

</section>




    <section class="section contact journey-contact" id="contact">

    <h2>Your sanctuary,<br>your story</h2>

    <p class="intro narrow">
        Anthill Silverfields is where legacy meets luxury,
        where modern comforts are wrapped in nature’s embrace,
        and where every home becomes a timeless sanctuary.
        Your future wrapped in bliss.
    </p>

    <div class="journey-layout">

        <!-- LEFT SIDE - EXISTING MAP -->

        <div class="journey-map-card">

            <div class="map-zoom premium-map journey-map">

                <?php asset('location.jpg', 'Contact reference map'); ?>

                <span class="map-corner top-left"></span>
                <span class="map-corner top-right"></span>
                <span class="map-corner bottom-left"></span>
                <span class="map-corner bottom-right"></span>

                <div class="map-caption">
                    <span>ANTHILL SILVERFIELDS</span>
                    <small>Discover Your New Address</small>
                </div>

            </div>

            <div class="journey-map-info">

                <div class="journey-location-icon">
                    <i data-lucide="map-pin"></i>
                </div>

                <div class="journey-address">
                    <strong>Anthill Silverfields</strong>
                    <span>Bellikere, off Varthur</span>
                </div>

                <a href="https://www.google.com/maps/search/?api=1&query=Anthill+Silverfields+Bellikere"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="journey-direction"
                   aria-label="Find Anthill Silverfields on Google Maps">

                    <i data-lucide="navigation"></i>

                </a>

            </div>

        </div>

        <!-- RIGHT SIDE - CONTACT FORM -->

        <div class="journey-form-card">

            <?php
            $visitActive = isset($_SESSION['flash']['site_visit']);
            ?>

            <div class="journey-tabs"
                 role="tablist"
                 aria-label="Contact options">

                <button type="button"
                        id="enquiry-tab"
                        class="journey-tab <?= !$visitActive ? 'active' : '' ?>"
                        data-panel="journey-enquiry"
                        role="tab"
                        aria-controls="journey-enquiry"
                        aria-selected="<?= !$visitActive ? 'true' : 'false' ?>"
                        tabindex="<?= !$visitActive ? '0' : '-1' ?>">

                    <i data-lucide="message-square"></i>
                    Enquiry

                </button>

                <button type="button"
                        id="visit-tab"
                        class="journey-tab <?= $visitActive ? 'active' : '' ?>"
                        data-panel="journey-visit"
                        role="tab"
                        aria-controls="journey-visit"
                        aria-selected="<?= $visitActive ? 'true' : 'false' ?>"
                        tabindex="<?= $visitActive ? '0' : '-1' ?>">

                    <i data-lucide="calendar-days"></i>
                    Site Visit

                </button>

            </div>

            <!-- ENQUIRY PANEL -->

            <div class="journey-panel <?= !$visitActive ? 'active' : '' ?>"
                 id="journey-enquiry"
                 role="tabpanel"
                 aria-labelledby="enquiry-tab"
                 <?= $visitActive ? 'hidden' : '' ?>>

                <h3>Let's Connect</h3>

                <p class="journey-subtitle">
                    Your dream home begins with a conversation.
                </p>

                <form class="contact-form journey-form"
                      action="contact.php"
                      method="post">

                    <?php journeyFormFields('contact'); ?>

                </form>

                <?php flash('contact'); ?>

            </div>

            <!-- SITE VISIT PANEL -->

            <div class="journey-panel <?= $visitActive ? 'active' : '' ?>"
                 id="journey-visit"
                 role="tabpanel"
                 aria-labelledby="visit-tab"
                 <?= !$visitActive ? 'hidden' : '' ?>>

                <h3>Schedule Your Visit</h3>

                <p class="journey-subtitle">
                    Experience Silverfields in person.
                </p>

                <form class="contact-form journey-form"
                      action="contact.php"
                      method="post">

                    <?php journeyFormFields('site_visit'); ?>

                </form>

                <?php flash('site_visit'); ?>

            </div>

        </div>

    </div>

</section>


</main><?php require 'footer.php'; ?>