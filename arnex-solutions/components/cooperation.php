<?php
/** Closing call to action. Included on every page. */
require_once __DIR__ . '/../includes/config.php';

$coopHeading = $coopHeading ?? 'Are you interested in';
$coopAccent  = $coopAccent  ?? 'Cooperation?';
$coopSub     = $coopSub     ?? 'Tell us what you are trying to build, hire for, or fix. We will point you at the right capability — and the right people — within one business day.';
?>
<section class="section" aria-labelledby="coop-title">
  <div class="container">
    <div class="coop">
      <canvas class="coop__canvas" data-cta-canvas aria-hidden="true"></canvas>
      <span class="coop__glow" aria-hidden="true"></span>
      <span class="coop__grid" aria-hidden="true"></span>

      <p class="eyebrow" data-reveal="up"><span class="eyebrow__dot"></span>Let’s Talk</p>

      <h2 class="coop__title" id="coop-title" data-split="lines">
        <?= e($coopHeading) ?> <span class="grad-text"><?= e($coopAccent) ?></span>
      </h2>

      <p class="coop__sub" data-reveal="up" data-delay="0.12"><?= e($coopSub) ?></p>

      <div class="coop__actions" data-reveal="up" data-delay="0.18">
        <a class="btn btn--primary btn--lg magnetic" href="<?= e(url('contact')) ?>" data-cursor="Contact">
          <span class="btn__label"><?= e($COOPERATION['button']) ?></span>
          <span class="btn__arrow" aria-hidden="true">
            <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
        </a>
        <a class="btn btn--ghost btn--lg magnetic" href="<?= e(url('services')) ?>" data-cursor="Explore">
          <span class="btn__label">Explore Services</span>
          <span class="btn__arrow" aria-hidden="true">
            <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
        </a>
      </div>

      <div class="coop__foot" data-reveal="fade" data-delay="0.24">
        <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a>
        <a href="tel:<?= e(SITE_PHONE_LINK) ?>"><?= e(SITE_PHONE) ?></a>
        <span>Princeton · Woodbridge, NJ</span>
      </div>
    </div>
  </div>
</section>
