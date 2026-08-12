<?php
/** Home hero — centred opener over the circuit fabric. */
require_once __DIR__ . '/../includes/config.php';

/* Pre-split so the GSAP timeline can stagger words without runtime measuring. */
$heroLines = [
    ['grad' => false, 'words' => ['We', 'help', 'you', 'to', 'invent']],
    ['grad' => false, 'words' => ['the', 'future', 'by']],
    ['grad' => true,  'words' => ['Delivering', 'Innovations']],
];

$heroStats = [
    ['accent' => '#2563eb', 'label' => 'Clients We’ve Helped', 'value' => '2,098',  'unit' => '+', 'delta' => 'Since 2018'],
    ['accent' => '#0891b2', 'label' => 'People We’ve Placed',  'value' => '11,001', 'unit' => '+', 'delta' => 'Placements'],
    ['accent' => '#7c3aed', 'label' => 'Positions Available',  'value' => '1,600',  'unit' => '+', 'delta' => 'Open roles'],
    ['accent' => '#059669', 'label' => 'Countries Served',     'value' => '25',     'unit' => '+', 'delta' => 'Worldwide'],
];
?>
<section class="hero" data-hero aria-labelledby="hero-title">

<?php $heroVideo = !empty($HERO_VIDEO['mp4']) || !empty($HERO_VIDEO['webm']); ?>
<?php if ($heroVideo): ?>
  <div class="hero__video" aria-hidden="true">
    <video class="hero__video-el" data-hero-video muted loop playsinline preload="none"
           <?php if (!empty($HERO_VIDEO['poster'])): ?>poster="<?= e(media($HERO_VIDEO['poster'])) ?>"<?php endif; ?>>
      <?php if (!empty($HERO_VIDEO['webm'])): ?><source src="<?= e(media($HERO_VIDEO['webm'])) ?>" type="video/webm"><?php endif; ?>
      <?php if (!empty($HERO_VIDEO['mp4'])): ?><source src="<?= e(media($HERO_VIDEO['mp4'])) ?>" type="video/mp4"><?php endif; ?>
    </video>
    <span class="hero__veil"></span>
  </div>
<?php else: ?>
  <canvas class="hero__canvas" data-hero-canvas aria-hidden="true"></canvas>
<?php endif; ?>

  <div class="container hero__inner">
    <div class="hero__copy">

      <p class="hero__eyebrow">
        <b>Est. <?= e(SITE_FOUNDED) ?></b>
        Welcome To Arnex Solutions
      </p>

      <h1 class="hero__title" id="hero-title">
        <?php foreach ($heroLines as $line): ?>
          <span class="line">
            <?php foreach ($line['words'] as $word): ?>
              <span class="word<?= $line['grad'] ? ' grad-text' : '' ?>"><?= e($word) ?></span>
            <?php endforeach; ?>
          </span>
        <?php endforeach; ?>
      </h1>

      <div class="hero__actions">
        <a class="btn btn--primary btn--lg magnetic" href="#capabilities" data-cursor="Explore">
          <span class="btn__label">Discover More</span>
          <span class="btn__arrow" aria-hidden="true">
            <svg viewBox="0 0 16 16" fill="none"><path d="M8 3v10m0 0-4-4m4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
        </a>
        <a class="btn btn--ghost btn--lg magnetic" href="<?= e(url('contact')) ?>" data-cursor="Contact">
          <span class="btn__label">Contact Us</span>
          <span class="btn__arrow" aria-hidden="true">
            <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
        </a>
      </div>

      <!-- Ruled columns rather than cards: on paper the boxes were doing the
           work the numbers should be doing. -->
      <dl class="hero__stats">
        <?php foreach ($heroStats as $s): ?>
          <div class="hero__stat" style="--stat-accent: <?= e($s['accent']) ?>">
            <dt class="hero__stat-label"><?= e($s['label']) ?></dt>
            <dd class="hero__stat-value"><?= e($s['value']) ?><span class="hero__stat-unit"><?= e($s['unit']) ?></span></dd>
            <dd class="hero__stat-delta"><?= e($s['delta']) ?></dd>
          </div>
        <?php endforeach; ?>
      </dl>

    </div>
  </div>

  <div class="hero__scroll" aria-hidden="true">
    <span class="hero__scroll-label">Scroll</span>
    <span class="hero__scroll-track"></span>
  </div>
</section>

<!-- Capability marquee: a quiet transition out of the hero -->
<div class="section--soft" style="padding-block: clamp(1.6rem, 3vw, 2.4rem); border-block: 1px solid var(--line-faint); --marquee-bg: var(--bg-soft)">
  <div class="marquee" aria-hidden="true">
    <div class="marquee__track">
      <?php for ($pass = 0; $pass < 2; $pass++):
          foreach ($CAPABILITIES as $cap): ?>
            <span class="marquee__item"><?= raw($cap['name']) ?><span class="marquee__sep">◆</span></span>
      <?php endforeach; endfor; ?>
    </div>
  </div>
</div>
