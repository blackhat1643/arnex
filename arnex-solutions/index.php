<?php
/**
 * Home — Arnex Solutions
 */

require_once __DIR__ . '/includes/config.php';

$PAGE_ID    = 'home';
$PAGE_TITLE = SITE_NAME . ' — ' . SITE_TAGLINE;
$PAGE_DESC  = SITE_DESC;

$PAGE_SCHEMA = [
    '@context'  => 'https://schema.org',
    '@type'     => 'WebSite',
    'name'      => SITE_NAME,
    'url'       => SITE_URL . '/',
    'publisher' => ['@type' => 'Organization', 'name' => SITE_NAME],
];

include __DIR__ . '/includes/header.php';
include __DIR__ . '/components/hero.php';
include __DIR__ . '/components/intro.php';
include __DIR__ . '/components/capabilities-rail.php';
include __DIR__ . '/components/hub.php';
include __DIR__ . '/components/core-values.php';
include __DIR__ . '/components/partner-models.php';
include __DIR__ . '/components/why-arnex.php';
include __DIR__ . '/components/case-studies.php';
include __DIR__ . '/components/testimonials.php';
include __DIR__ . '/components/cooperation.php';
include __DIR__ . '/includes/footer.php';
