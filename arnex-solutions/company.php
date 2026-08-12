<?php
/**
 * Company — Arnex Solutions
 */

require_once __DIR__ . '/includes/config.php';

$PAGE_ID    = 'company';
$PAGE_TITLE = 'Company — Mission, Vision & Core Values | ' . SITE_NAME;
$PAGE_DESC  = 'Arnex Solutions LLC — our mission, vision and the core values that shape how we serve clients and support IT professionals. Founded 2018, Princeton, New Jersey.';

$PAGE_SCHEMA = [
    '@context'   => 'https://schema.org',
    '@type'      => 'AboutPage',
    'name'       => 'About ' . SITE_LEGAL,
    'url'        => SITE_URL . (CLEAN_URLS ? '/company' : '/company.php'),
    'mainEntity' => [
        '@type'        => 'Organization',
        'name'         => SITE_LEGAL,
        'foundingDate' => SITE_FOUNDED,
        'description'  => SITE_DESC,
    ],
];

$coopHeading = 'Are you interested in';
$coopAccent  = 'Cooperation?';

include __DIR__ . '/includes/header.php';
?>

<!-- ── Page hero ───────────────────────────────────────────────────────── -->
<section class="phero" data-phero>
  <span class="phero__glow" aria-hidden="true"></span>
  <div class="container phero__inner">
    <div class="breadcrumb" data-phero-eyebrow>
      <a href="<?= e(url('home')) ?>">Home</a><span>/</span><span>Company</span>
    </div>

    <h1 class="phero__title">
      <span class="line"><span>Arnex Solutions LLC</span></span>
    </h1>

    <p class="phero__sub" data-phero-item>
      To us, success is developing connections in which businesses and individuals bring out the
      best in one another. Discover what distinguishes Arnex Solutions from other organizations.
    </p>

  </div>
</section>

<!-- ── Who we are ──────────────────────────────────────────────────────── -->
<section class="section" id="who-we-are" aria-labelledby="who-title">
  <div class="container">
    <div class="editorial">
      <aside class="editorial__aside">
        <p class="eyebrow eyebrow--line" data-reveal="up"><span class="eyebrow__dot"></span>Who We Are</p>
        <h2 id="who-title" class="sr-only">Who we are</h2>
        <div class="editorial__marks" data-reveal="up" data-delay="0.1">
          <span class="tag">Est. <?= e(SITE_FOUNDED) ?></span>
          <span class="tag">Princeton, NJ</span>
          <span class="tag">Woodbridge, NJ</span>
        </div>

        <a class="arrow-link" href="<?= e(url('about')) ?>" data-reveal="up" data-delay="0.16" data-cursor="About">
          <span>Read our story</span>
          <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
      </aside>

      <div class="editorial__body">
        <p class="editorial__lead" data-split="lines"><?= e($HOME_INTRO['body'][0]) ?></p>
        <?php foreach (array_slice($HOME_INTRO['body'], 1) as $i => $para): ?>
          <p class="editorial__text" data-reveal="up" data-delay="<?= 0.06 + $i * 0.05 ?>"><?= e($para) ?></p>
        <?php endforeach; ?>

        <div class="card" style="padding:clamp(1.4rem,2.6vw,2rem);display:grid;gap:1rem;margin-top:.6rem" data-reveal="up" data-delay="0.16">
          <h3 style="font-size:clamp(1.15rem,1.8vw,1.4rem)"><?= e($HOME_INTRO['subheading']) ?></h3>
          <?php foreach ($HOME_INTRO['subbody'] as $para): ?>
            <p class="muted" style="font-size:.93rem"><?= e($para) ?></p>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── Mission & Vision ────────────────────────────────────────────────── -->
<section class="section section--soft" id="mission" aria-labelledby="mv-title">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow eyebrow--line" data-reveal="up"><span class="eyebrow__dot"></span>Mission &amp; Vision</p>
      <h2 class="section-head__title" id="mv-title" data-split="lines">What we are here to do.</h2>
    </div>

    <div class="mv">
      <article class="mv__panel glow-card" style="--mv-accent:#2563eb" data-reveal="up">
        <span class="mv__rings" aria-hidden="true"><span></span><span></span><span></span></span>
        <div style="display:grid;gap:1.1rem">
          <span class="mv__mark" aria-hidden="true"><i class="fa-solid fa-crosshairs"></i></span>
          <p class="mv__label">Our Mission</p>
        </div>
        <ul class="mv__list">
          <?php foreach ($MISSION as $item): ?><li><?= e($item) ?></li><?php endforeach; ?>
        </ul>
      </article>

      <article class="mv__panel glow-card" style="--mv-accent:#7c3aed" data-reveal="up" data-delay="0.1">
        <span class="mv__rings" aria-hidden="true"><span></span><span></span><span></span></span>
        <div style="display:grid;gap:1.1rem">
          <span class="mv__mark" aria-hidden="true"><i class="fa-solid fa-binoculars"></i></span>
          <p class="mv__label">Our Vision</p>
        </div>
        <p class="mv__text" style="font-size:1rem;color:var(--text-soft)"><?= e($VISION) ?></p>
      </article>
    </div>
  </div>
</section>

<?php
include __DIR__ . '/components/core-values.php';
include __DIR__ . '/components/stats.php';
include __DIR__ . '/components/why-arnex.php';
include __DIR__ . '/components/cooperation.php';
include __DIR__ . '/includes/footer.php';
