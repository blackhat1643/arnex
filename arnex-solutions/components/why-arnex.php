<?php
/** Home / Careers — "Why work with Arnex?" split feature. */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/cap-diagram.php';

$whyHeading = $whyHeading ?? $WHY_ARNEX['heading'];
$whyBody    = $whyBody    ?? $WHY_ARNEX['body'];
?>
<section class="section section--soft" id="why-arnex" aria-labelledby="why-title">
  <div class="container">
    <div class="split split--reverse" style="--cap-accent:#7c3aed">

      <div class="split__copy">
        <p class="eyebrow eyebrow--line" data-reveal="up"><span class="eyebrow__dot"></span>Why Arnex</p>
        <h2 class="split__title" id="why-title" data-split="lines"><?= e($whyHeading) ?></h2>
        <?php foreach ($whyBody as $i => $para): ?>
          <p class="split__text" data-reveal="up" data-delay="<?= 0.06 + $i * 0.06 ?>"><?= e($para) ?></p>
        <?php endforeach; ?>
        <div class="split__actions" data-reveal="up" data-delay="0.2">
          <a class="btn btn--primary magnetic" href="<?= e(url('careers')) ?>" data-cursor="Careers">
            <span class="btn__label">Read More</span>
            <span class="btn__arrow" aria-hidden="true">
              <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
          </a>
        </div>
      </div>

      <div class="split__visual" data-reveal="scale" data-delay="0.06">
        <span class="split__visual-grid" aria-hidden="true"></span>
        <span class="split__visual-glow" aria-hidden="true"></span>
        <div class="split__diagram"><?php cap_diagram('why-arnex'); ?></div>
        <span class="split__chip split__chip--a" aria-hidden="true">Bright tech talent</span>
        <span class="split__chip split__chip--b" aria-hidden="true">Career partner</span>
        <span class="split__chip split__chip--c" aria-hidden="true">Consultative</span>
      </div>

    </div>
  </div>
</section>
