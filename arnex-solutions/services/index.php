<?php
/**
 * Services — hub. Replaces the old single Capabilities page: each service now
 * has a page of its own under this directory, and this lists them.
 *
 *   1  Hero
 *   2  Explore our services — cards through to each service page
 *   3  Ready to partner — CTA
 */

require_once __DIR__ . '/../includes/config.php';

$PAGE_ID    = 'services';
$PAGE_TITLE = 'Services — Agile, Data, Salesforce, PMO, Mobile, Security & SAS Clinical | ' . SITE_NAME;
$PAGE_DESC  = 'Seven services from Arnex Solutions: Agile Transformation, Data & Analytics, Salesforce CRM, PMO Suite, Application & Mobile Development, Cyber Security and SAS Clinical.';

$PAGE_SCHEMA = [
    '@context'        => 'https://schema.org',
    '@type'           => 'ItemList',
    'name'            => 'Arnex Solutions services',
    'itemListElement' => array_map(static function (array $c, int $i): array {
        return [
            '@type'    => 'ListItem',
            'position' => $i + 1,
            'url'      => SITE_URL . service_url($c['slug']),
            'item'     => [
                '@type'       => 'Service',
                'name'        => plain($c['name']),
                'description' => plain($c['lede']),
                'url'         => SITE_URL . service_url($c['slug']),
                'provider'    => ['@type' => 'Organization', 'name' => SITE_NAME],
            ],
        ];
    }, $CAPABILITIES, array_keys($CAPABILITIES)),
];

$coopHeading = 'Ready to partner with';
$coopAccent  = SITE_NAME . '?';

include __DIR__ . '/../includes/header.php';
?>

<!-- ── 1 · Hero ────────────────────────────────────────────────────────── -->
<section class="phero" data-phero>
  <span class="phero__glow" aria-hidden="true"></span>
  <div class="container phero__inner">
    <div class="breadcrumb" data-phero-eyebrow>
      <a href="<?= e(url('home')) ?>">Home</a><span>/</span><span>Services</span>
    </div>

    <h1 class="phero__title">
      <span class="line"><span>A one-stop IT solution</span></span>
      <span class="line"><span class="grad-text">and business partner.</span></span>
    </h1>

    <p class="phero__sub" data-phero-item><?= e($CAPABILITIES_INTRO) ?></p>
  </div>
</section>

<!-- ── 2 · Explore our services ────────────────────────────────────────── -->
<section class="section" id="services" aria-labelledby="services-title">
  <div class="container">

    <div class="section-head section-head--split">
      <div>
        <p class="eyebrow eyebrow--line" data-reveal="up"><span class="eyebrow__dot"></span>Explore Our Services</p>
        <h2 class="section-head__title" id="services-title" data-split="lines">
          Seven services, one accountable team.
        </h2>
      </div>
      <div class="section-head__aside">
        <p class="lead" data-reveal="up" data-delay="0.1">
          Every service has its own page — what it covers, how we approach it, and
          who to talk to about it.
        </p>
      </div>
    </div>

    <div class="caps" data-reveal-stagger data-stagger="0.07">
      <?php foreach ($CAPABILITIES as $cap): ?>
        <a class="cap-card" href="<?= e(service_url($cap['slug'])) ?>"
           style="--cap-accent: <?= e($cap['accent']) ?>" data-cursor="Open">
          <div class="cap-card__top">
            <span class="cap-card__icon" aria-hidden="true"><i class="<?= e($cap['icon']) ?>"></i></span>
            <span class="cap-card__num" aria-hidden="true"><?= e($cap['num']) ?></span>
          </div>

          <p class="cap-card__meta"><?= e($cap['meta']) ?></p>
          <h3 class="cap-card__title"><?= raw($cap['name']) ?></h3>
          <p class="cap-card__text"><?= raw($cap['lede']) ?></p>

          <span class="cap-card__foot">
            <span class="cap-card__go" aria-hidden="true">
              <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
          </span>
        </a>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<?php
/* ── 3 · Ready to partner ─────────────────────────────────────────────── */
include __DIR__ . '/../components/cooperation.php';
include __DIR__ . '/../includes/footer.php';
