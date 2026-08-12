<?php
/** Home / Resources — capability hub: a list that drives one large stage. */
require_once __DIR__ . '/../includes/config.php';
?>
<section class="section section--soft" id="hub" data-hub aria-labelledby="hub-title">
  <div class="container">

    <div class="section-head section-head--split">
      <div>
        <p class="eyebrow eyebrow--line" data-reveal="up"><span class="eyebrow__dot"></span>One Partner</p>
        <h2 class="section-head__title" id="hub-title" data-split="lines">
          Everything under one roof.
        </h2>
      </div>
      <div class="section-head__aside">
        <p class="lead" data-reveal="up" data-delay="0.1">
          An experienced group of project managers, architects, and developers work with Arnex —
          so a single relationship covers strategy, build, security and clinical delivery.
        </p>
      </div>
    </div>

    <div class="hub__layout">

      <div class="hub__list" role="tablist" aria-label="Capabilities" data-reveal="up">
        <?php foreach ($CAPABILITIES as $i => $cap): ?>
          <button class="hub__item<?= $i === 0 ? ' is-active' : '' ?>"
                  type="button" role="tab"
                  id="hub-tab-<?= e($cap['slug']) ?>"
                  aria-controls="hub-panel-<?= e($cap['slug']) ?>"
                  aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
                  style="--cap-accent: <?= e($cap['accent']) ?>"
                  data-cursor="View">
            <span class="hub__icon" aria-hidden="true"><i class="<?= e($cap['icon']) ?>"></i></span>
            <span class="hub__text">
              <span class="hub__name"><?= raw($cap['name']) ?></span>
              <span class="hub__meta"><?= e($cap['meta']) ?></span>
            </span>
            <span class="hub__arrow" aria-hidden="true">
              <svg viewBox="0 0 16 16" fill="none"><path d="M3 13 13 3m0 0H5m8 0v8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
          </button>
        <?php endforeach; ?>
      </div>

      <div class="hub__stage" data-reveal="scale" data-delay="0.08">
        <?php foreach ($CAPABILITIES as $i => $cap): ?>
          <div class="hub__scene<?= $i === 0 ? ' is-active' : '' ?>"
               id="hub-panel-<?= e($cap['slug']) ?>" role="tabpanel"
               aria-labelledby="hub-tab-<?= e($cap['slug']) ?>"
               style="--cap-accent: <?= e($cap['accent']) ?>">
            <span class="hub__scene-bg" aria-hidden="true"></span>
            <span class="hub__scene-grid" aria-hidden="true"></span>
            <span class="hub__scene-shape" aria-hidden="true"></span>

            <div class="hub__scene-inner">
              <span class="hub__scene-mark" data-hub-anim aria-hidden="true"><i class="<?= e($cap['icon']) ?>"></i></span>

              <div style="display:grid;gap:.9rem">
                <p class="hub__scene-meta" data-hub-anim><?= e($cap['meta']) ?></p>
                <h3 class="hub__scene-title" data-hub-anim><?= raw($cap['name']) ?></h3>
                <p class="hub__scene-body" data-hub-anim><?= e($cap['lede']) ?></p>
                <p class="hub__scene-text" data-hub-anim><?= raw($cap['body'][0]) ?></p>
                <div class="hub__scene-tags" data-hub-anim>
                  <?php foreach (($cap['nodes'] ?? []) as $item): ?>
                    <span class="tag"><?= e($item) ?></span>
                  <?php endforeach; ?>
                </div>
              </div>

              <div class="hub__scene-foot" data-hub-anim>
                <div class="hub__scene-stat">
                  <span class="hub__scene-stat-value"><?= e($cap['stat']['value']) ?></span>
                  <span class="hub__scene-stat-label"><?= e($cap['statShort']) ?></span>
                </div>
                <a class="arrow-link hub__scene-link" href="<?= e(service_url($cap['slug'])) ?>" data-cursor="Open">
                  <span>Explore <?= raw($cap['short']) ?></span>
                  <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

    </div>
  </div>
</section>
