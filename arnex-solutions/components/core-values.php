<?php
/** Home / Company — scroll-driven core values with a building circular system. */
require_once __DIR__ . '/../includes/config.php';

$cx = 100; $cy = 100; $r = 76;
$points = [];
foreach ($CORE_VALUES as $i => $v) {
    $angle = deg2rad(-90 + $i * (360 / count($CORE_VALUES)));
    $points[] = ['x' => round($cx + $r * cos($angle), 2), 'y' => round($cy + $r * sin($angle), 2)];
}
?>
<section class="section" id="core-values" data-story aria-labelledby="story-title">
  <div class="container">

    <div class="section-head">
      <p class="eyebrow eyebrow--line" data-reveal="up"><span class="eyebrow__dot"></span>Core Values</p>
      <h2 class="section-head__title" id="story-title" data-split="lines">
        The principles we align the organization around.
      </h2>
    </div>

    <div class="story__layout">

      <div class="story__sticky">
        <div class="story__system" aria-hidden="true">
          <svg viewBox="0 0 200 200" focusable="false">
            <defs>
              <linearGradient id="storyGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%"   stop-color="#06B6D4"/>
                <stop offset="55%"  stop-color="#2563EB"/>
                <stop offset="100%" stop-color="#7C3AED"/>
              </linearGradient>
            </defs>

            <g transform="rotate(-90 100 100)">
              <circle class="story__ring-bg" cx="<?= $cx ?>" cy="<?= $cy ?>" r="<?= $r ?>"/>
              <circle class="story__ring-fg" cx="<?= $cx ?>" cy="<?= $cy ?>" r="<?= $r ?>"/>
            </g>

            <circle class="story__ring-bg" cx="<?= $cx ?>" cy="<?= $cy ?>" r="<?= $r - 22 ?>" style="opacity:.6"/>
            <circle class="story__ring-bg" cx="<?= $cx ?>" cy="<?= $cy ?>" r="<?= $r + 16 ?>" stroke-dasharray="2 6" style="opacity:.5"/>

            <?php foreach ($points as $p): ?>
              <line class="story__spoke" x1="<?= $cx ?>" y1="<?= $cy ?>" x2="<?= $p['x'] ?>" y2="<?= $p['y'] ?>"/>
            <?php endforeach; ?>

            <?php foreach ($points as $p): ?>
              <g class="story__point">
                <circle cx="<?= $p['x'] ?>" cy="<?= $p['y'] ?>" r="4" fill="url(#storyGrad)"/>
                <circle cx="<?= $p['x'] ?>" cy="<?= $p['y'] ?>" r="11" fill="#fff" fill-opacity=".85"
                        stroke="url(#storyGrad)" stroke-width="1" style="opacity:.45"/>
                <circle cx="<?= $p['x'] ?>" cy="<?= $p['y'] ?>" r="4" fill="url(#storyGrad)"/>
              </g>
            <?php endforeach; ?>
          </svg>

          <div class="story__core">
            <span class="story__core-value" data-story-count>01</span>
            <span class="story__core-text">of 0<?= count($CORE_VALUES) ?> values</span>
          </div>
        </div>

        <p class="muted" style="max-width:36ch;font-size:.92rem;text-align:center"><?= e($CORE_VALUES_INTRO) ?></p>
      </div>

      <div class="story__steps">
        <?php foreach ($CORE_VALUES as $v): ?>
          <article class="story__step glow-card" style="--val-accent: <?= e($v['accent']) ?>">
            <div class="story__step-index">
              <span class="story__step-num"><?= e($v['num']) ?></span>
              <span class="story__step-icon" aria-hidden="true"><i class="<?= e($v['icon']) ?>"></i></span>
            </div>
            <div class="story__step-body">
              <h3 class="story__step-title"><?= e($v['title']) ?></h3>
              <p class="story__step-text"><?= e($v['body']) ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

    </div>
  </div>
</section>
