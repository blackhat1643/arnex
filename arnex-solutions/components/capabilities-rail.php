<?php
/** Home — horizontally scrolling capability rail (vertical stack under 1024px). */
require_once __DIR__ . '/../includes/config.php';
?>
<section class="section rail" id="capabilities" data-rail aria-labelledby="rail-title">

  <div class="container">
    <div class="section-head section-head--split">
      <div>
        <p class="eyebrow eyebrow--line" data-reveal="up"><span class="eyebrow__dot"></span>Our Capabilities</p>
        <h2 class="section-head__title" id="rail-title" data-split="lines">
          Arnex Solutions is a one-stop IT solution and business.
        </h2>
      </div>
      <div class="section-head__aside">
        <p class="lead" data-reveal="up" data-delay="0.1"><?= e($CAPABILITIES_INTRO) ?></p>
        <a class="arrow-link" href="<?= e(url('services')) ?>" data-cursor="View all">
          <span>View all services</span>
          <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
      </div>
    </div>
  </div>

  <div class="rail__viewport">
    <div class="rail__track">
      <?php foreach ($CAPABILITIES as $cap): ?>
        <article class="rail-panel glow-card" style="--cap-accent: <?= e($cap['accent']) ?>" data-cursor="Explore">
          <span class="rail-panel__glow" aria-hidden="true"></span>
          <span class="rail-panel__mesh" aria-hidden="true"></span>

          <header class="rail-panel__top">
            <span class="rail-panel__num" aria-hidden="true"><?= e($cap['num']) ?></span>
            <span class="rail-panel__orbit" aria-hidden="true"><i class="<?= e($cap['icon']) ?>"></i></span>
          </header>

          <div class="rail-panel__body">
            <p class="rail-panel__meta"><?= e($cap['meta']) ?></p>
            <h3 class="rail-panel__title"><?= raw($cap['name']) ?></h3>
            <p class="rail-panel__lede"><?= e($cap['lede']) ?></p>
            <p class="rail-panel__desc"><?= raw($cap['body'][0]) ?></p>

            <div class="rail-panel__foot">
              <div class="rail-panel__stat">
                <span class="rail-panel__stat-value"><?= e($cap['stat']['value']) ?></span>
                <span class="rail-panel__stat-label"><?= e($cap['statShort']) ?></span>
              </div>
              <a class="rail-panel__go" href="<?= e(service_url($cap['slug'])) ?>"
                 aria-label="Read more about <?= e(plain($cap['name'])) ?>">
                <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>

      <!-- Closing panel: turns the rail into a call to action -->
      <article class="rail-panel" style="--cap-accent:#0891b2">
        <span class="rail-panel__glow" aria-hidden="true"></span>
        <span class="rail-panel__mesh" aria-hidden="true"></span>
        <header class="rail-panel__top">
          <span class="rail-panel__num" aria-hidden="true">→</span>
        </header>
        <div class="rail-panel__body">
          <h3 class="rail-panel__title">Not sure which one you need?</h3>
          <p class="rail-panel__lede">
            For the particular business problems you face, you need a specialized solution.
            Tell us the outcome and we will shape the rest.
          </p>
          <div class="rail-panel__foot" style="border-top:0;padding-top:0">
            <a class="btn btn--primary magnetic" href="<?= e(url('contact')) ?>" data-cursor="Talk">
              <span class="btn__label">Contact Now</span>
              <span class="btn__arrow" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </a>
          </div>
        </div>
      </article>
    </div>

    <div class="rail__progress" aria-hidden="true">
      <span class="rail__progress-hint">Scroll</span>
      <span class="rail__progress-track"><span class="rail__progress-fill"></span></span>
      <span class="rail__progress-hint"><?= count($CAPABILITIES) ?> capabilities</span>
    </div>
  </div>

</section>
