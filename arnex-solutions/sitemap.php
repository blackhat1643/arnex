<?php
/** Dynamic sitemap so URLs stay in sync with the routing mode. */
require_once __DIR__ . '/includes/config.php';

header('Content-Type: application/xml; charset=UTF-8');

$pages = [
    ['home',      '1.0', 'weekly'],
    ['services',  '0.9', 'monthly'],
    ['about',     '0.8', 'monthly'],
    ['company',   '0.8', 'monthly'],
    ['careers',   '0.9', 'weekly'],
    ['resources', '0.8', 'monthly'],
    ['contact',   '0.7', 'monthly'],
    ['privacy',   '0.3', 'yearly'],
    ['terms',     '0.3', 'yearly'],
];

/* Each service has its own page now, so each gets its own entry. */
foreach ($CAPABILITIES as $cap) {
    $pages[] = ['services/' . $cap['slug'], '0.8', 'monthly'];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($pages as [$page, $priority, $freq]):
    $loc = SITE_URL . url($page); ?>
  <url>
    <loc><?= e($loc) ?></loc>
    <lastmod><?= date('Y-m-d') ?></lastmod>
    <changefreq><?= $freq ?></changefreq>
    <priority><?= $priority ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
