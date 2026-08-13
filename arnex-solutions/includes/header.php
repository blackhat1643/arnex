<?php
/**
 * Document head, preloader, transition layer and global decorative layers.
 *
 * Pages define $PAGE_ID, $PAGE_TITLE, $PAGE_DESC (and optionally $PAGE_SCHEMA,
 * $BODY_CLASS) before including this file.
 */

require_once __DIR__ . '/config.php';

$PAGE_ID    = $PAGE_ID    ?? 'home';
$PAGE_TITLE = $PAGE_TITLE ?? SITE_NAME;
$PAGE_DESC  = $PAGE_DESC  ?? SITE_DESC;
$BODY_CLASS = $BODY_CLASS ?? '';
/* Derived from $PAGE_ID, but overridable: the service pages all share the
   'services' id and would otherwise canonicalise to /services, i.e. ask search
   engines to drop the seven pages in favour of the index. */
$PAGE_URL   = $PAGE_URL
    ?? SITE_URL . ($PAGE_ID === 'home' ? '/' : (CLEAN_URLS ? '/' . $PAGE_ID : '/' . $PAGE_ID . '.php'));
$OG_IMAGE   = SITE_URL . media('images/og-image.svg');

$ORG_SCHEMA = [
    '@context'    => 'https://schema.org',
    '@type'       => 'ProfessionalService',
    'name'        => SITE_NAME,
    'url'         => SITE_URL . '/',
    'description' => SITE_DESC,
    'logo'        => SITE_URL . media('images/logo-mark.svg'),
    'image'       => $OG_IMAGE,
    'telephone'   => SITE_PHONE,
    'email'       => SITE_EMAIL,
    'priceRange'  => '$$$',
    'foundingDate' => SITE_FOUNDED,
    'address'     => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => '5 Independence Way, Suite 223',
        'addressLocality' => 'Princeton',
        'addressRegion'   => 'NJ',
        'postalCode'      => '08540',
        'addressCountry'  => 'US',
    ],
    'geo' => [
        '@type'     => 'GeoCoordinates',
        'latitude'  => SITE_LAT,
        'longitude' => SITE_LNG,
    ],
    'areaServed' => 'Worldwide',
    'sameAs'     => array_map(static fn (array $s): string => $s['href'], $SOCIALS),
];
?>
<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#ffffff">
<meta name="color-scheme" content="light">

<title><?= e($PAGE_TITLE) ?></title>
<meta name="description" content="<?= e($PAGE_DESC) ?>">
<link rel="canonical" href="<?= e($PAGE_URL) ?>">
<meta name="author" content="<?= e(SITE_NAME) ?>">
<meta name="robots" content="index, follow, max-image-preview:large">

<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
<meta property="og:title" content="<?= e($PAGE_TITLE) ?>">
<meta property="og:description" content="<?= e($PAGE_DESC) ?>">
<meta property="og:url" content="<?= e($PAGE_URL) ?>">
<meta property="og:image" content="<?= e($OG_IMAGE) ?>">
<meta property="og:image:alt" content="<?= e(SITE_NAME) ?> — <?= e(SITE_TAGLINE) ?>">
<meta property="og:locale" content="en_US">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($PAGE_TITLE) ?>">
<meta name="twitter:description" content="<?= e($PAGE_DESC) ?>">
<meta name="twitter:image" content="<?= e($OG_IMAGE) ?>">

<link rel="icon" type="image/svg+xml" href="<?= e(media('images/favicon.svg')) ?>">
<link rel="apple-touch-icon" href="<?= e(media('images/logo-mark.svg')) ?>">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/animations.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/responsive.css')) ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" media="print" onload="this.media='all'">
<noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"></noscript>

<script type="application/ld+json"><?= json_encode($ORG_SCHEMA, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php if (!empty($PAGE_SCHEMA)): ?>
<script type="application/ld+json"><?= json_encode($PAGE_SCHEMA, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endif; ?>

<script>
  document.documentElement.classList.remove('no-js');
  document.documentElement.classList.add('js');
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.documentElement.classList.add('reduced-motion');
  }
  if (window.matchMedia('(hover: hover) and (pointer: fine)').matches && window.innerWidth > 1024) {
    document.documentElement.classList.add('has-cursor');
  }
</script>
</head>

<body class="page-<?= e($PAGE_ID) ?> <?= e($BODY_CLASS) ?>" data-page="<?= e($PAGE_ID) ?>">

<a class="skip-link" href="#main">Skip to main content</a>

<!-- Preloader -->
<div class="preloader" id="preloader" aria-hidden="true">
  <div class="preloader__inner">
    <div class="preloader__mark">
      <span class="preloader__word">ARNEX</span>
      <span class="preloader__word">SOLUTIONS</span>
    </div>
    <div class="preloader__bar"><span class="preloader__fill"></span></div>
    <div class="preloader__count"><span data-preload-count>0</span><i>%</i></div>
  </div>
</div>

<!-- Page transition curtain -->
<div class="transition" id="transition" aria-hidden="true">
  <div class="transition__panel"></div>
  <div class="transition__logo">ARNEX</div>
</div>

<!-- Global ambience -->
<div class="ambience" aria-hidden="true">
  <div class="ambience__grid"></div>
  <div class="ambience__orb ambience__orb--a"></div>
  <div class="ambience__orb ambience__orb--b"></div>
  <div class="ambience__noise"></div>
  <div class="ambience__vignette"></div>
</div>

<!-- Custom cursor -->
<div class="cursor" id="cursor" aria-hidden="true">
  <div class="cursor__dot"></div>
  <div class="cursor__ring"><span class="cursor__label"></span></div>
</div>

<!-- Scroll progress -->
<div class="scroll-progress" aria-hidden="true"><span></span></div>

<?php include __DIR__ . '/navbar.php'; ?>

<main id="main" class="main">
