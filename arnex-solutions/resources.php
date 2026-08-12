<?php
/**
 * Resources — case studies
 */

require_once __DIR__ . '/includes/config.php';

$PAGE_ID    = 'resources';
$PAGE_TITLE = 'Resources — Case Studies | ' . SITE_NAME;
$PAGE_DESC  = 'Case studies from Arnex Solutions covering data management architecture, business intelligence optimization and agile transformation.';

$PAGE_SCHEMA = [
    '@context'        => 'https://schema.org',
    '@type'           => 'ItemList',
    'name'            => 'Arnex Solutions case studies',
    'itemListElement' => array_map(static function (array $c, int $i): array {
        return [
            '@type'    => 'ListItem',
            'position' => $i + 1,
            'item'     => ['@type' => 'Article', 'name' => $c['title'], 'abstract' => $c['body']],
        ];
    }, $CASE_STUDIES, array_keys($CASE_STUDIES)),
];

$coopHeading = 'Are you interested in';
$coopAccent  = 'Cooperation?';

include __DIR__ . '/includes/header.php';
?>

<section class="phero" data-phero>
  <span class="phero__glow" aria-hidden="true"></span>
  <div class="container phero__inner">
    <div class="breadcrumb" data-phero-eyebrow>
      <a href="<?= e(url('home')) ?>">Home</a><span>/</span><span>Resources</span>
    </div>

    <h1 class="phero__title">
      <span class="line"><span>Our</span></span>
      <span class="line"><span class="grad-text">Case Studies</span></span>
    </h1>

    <p class="phero__sub" data-phero-item>
      Field notes from delivery. Each study walks through the problem, the approach we took, and
      what changed for the client afterwards.
    </p>

  </div>
</section>

<section class="section section--flush-top" id="case-studies" aria-labelledby="cases-title">
  <div class="container">
    <div class="section-head section-head--split">
      <div>
        <p class="eyebrow eyebrow--line" data-reveal="up"><span class="eyebrow__dot"></span>Our Case Studies</p>
        <h2 class="section-head__title" id="cases-title" data-split="lines">What the work looks like in practice.</h2>
      </div>
      <div class="section-head__aside">
        <div class="filters" data-filter-group role="group" aria-label="Filter case studies by topic" data-reveal="up" data-delay="0.1">
          <?php foreach ($RESOURCE_FILTERS as $i => $filter): ?>
            <button class="filter<?= $i === 0 ? ' is-active' : '' ?>" type="button"
                    data-filter="<?= e($filter) ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>"
                    data-cursor="Filter"><?= e($filter) ?></button>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="cases" data-filter-target data-reveal-stagger data-stagger="0.08">
      <?php foreach ($CASE_STUDIES as $c): ?>
        <article class="case glow-card" data-category="<?= e($c['topic']) ?>" style="--case-accent: <?= e($c['accent']) ?>">
          <a class="case__media" href="<?= e(media($c['file'])) ?>" aria-label="Download case study: <?= e($c['title']) ?>" data-cursor="Download">
            <img src="<?= e(media($c['image'])) ?>" alt="" loading="lazy" decoding="async" width="640" height="400">
            <span class="case__topic tag tag--accent" style="color: <?= e($c['accent']) ?>; border-color: color-mix(in srgb, <?= e($c['accent']) ?> 30%, transparent); background: color-mix(in srgb, <?= e($c['accent']) ?> 8%, #fff)"><?= e($c['topic']) ?></span>
          </a>
          <div class="case__body">
            <p class="case__num"><?= e($c['num']) ?></p>
            <h3 class="case__title"><?= e($c['title']) ?></h3>
            <p class="case__text"><?= e($c['body']) ?></p>
            <div class="case__foot">
              <a class="arrow-link" href="<?= e(media($c['file'])) ?>" data-cursor="Download">
                <span>Read case study</span>
                <svg viewBox="0 0 16 16" fill="none"><path d="M8 2v9m0 0-4-4m4 4 4-4M3 14h10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </a>
              <span class="case__file"><i class="fa-regular fa-file-pdf" aria-hidden="true"></i>PDF</span>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <p class="muted" data-filter-empty hidden style="text-align:center;padding-block:3rem">
      No case studies in this topic yet — try another filter.
    </p>
  </div>
</section>

<?php
include __DIR__ . '/components/hub.php';
include __DIR__ . '/components/cooperation.php';
include __DIR__ . '/includes/footer.php';
