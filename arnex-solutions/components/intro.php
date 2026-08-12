<?php
/** Home — "Who we are" with an interactive node network and counting stats. */
require_once __DIR__ . '/../includes/config.php';

$core  = ['x' => 50, 'y' => 52, 'label' => 'Arnex Solutions'];
$count = count($ABOUT_NODES);
?>
<section class="section about" id="about" aria-labelledby="about-title">
  <div class="container">

    <div class="about__grid">

      <div class="about__copy">
        <p class="eyebrow eyebrow--line" data-reveal="up"><span class="eyebrow__dot"></span><?= e($HOME_INTRO['eyebrow']) ?></p>

        <h2 class="about__title" id="about-title" data-split="lines">
          Innovators, collaborators, and connections comprise Arnex Solutions.
        </h2>

        <div class="about__body">
          <p class="lead" data-reveal="up" data-delay="0.1"><?= e($HOME_INTRO['body'][0]) ?></p>
          <p data-reveal="up" data-delay="0.16"><?= e($HOME_INTRO['body'][2]) ?></p>
        </div>

        <div style="display:flex;flex-wrap:wrap;gap:.8rem;margin-top:.3rem" data-reveal="up" data-delay="0.22">
          <a class="btn btn--ghost magnetic" href="<?= e(url('company')) ?>" data-cursor="Company">
            <span class="btn__label">More about the company</span>
            <span class="btn__arrow" aria-hidden="true">
              <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
          </a>
        </div>
      </div>

      <div class="about__visual" data-nodenet>
        <div class="node-net">
          <span class="node-net__halo" aria-hidden="true"></span>

          <svg class="node-net__svg" aria-hidden="true" focusable="false">
            <defs>
              <linearGradient id="netGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%"   stop-color="#06B6D4"/>
                <stop offset="50%"  stop-color="#2563EB"/>
                <stop offset="100%" stop-color="#7C3AED"/>
              </linearGradient>
            </defs>

            <?php foreach ($ABOUT_NODES as $node): ?>
              <line class="node-net__line"
                    x1="<?= $core['x'] ?>%" y1="<?= $core['y'] ?>%"
                    x2="<?= $node['x'] ?>%" y2="<?= $node['y'] ?>%"/>
            <?php endforeach; ?>

            <?php foreach ($ABOUT_NODES as $i => $node):
                $next = $ABOUT_NODES[($i + 1) % $count]; ?>
              <line class="node-net__line" style="opacity:.3"
                    x1="<?= $node['x'] ?>%" y1="<?= $node['y'] ?>%"
                    x2="<?= $next['x'] ?>%" y2="<?= $next['y'] ?>%"/>
            <?php endforeach; ?>
          </svg>

          <?php foreach ($ABOUT_NODES as $node): ?>
            <div class="node" style="left: <?= $node['x'] ?>%; top: <?= $node['y'] ?>%">
              <span class="node__dot"></span>
              <span class="node__label"><?= e($node['label']) ?></span>
            </div>
          <?php endforeach; ?>

          <div class="node node--core" style="left: <?= $core['x'] ?>%; top: <?= $core['y'] ?>%">
            <span class="node__dot"></span>
            <span class="node__label"><?= e($core['label']) ?></span>
          </div>
        </div>
      </div>

    </div>

    <dl class="stats" data-reveal-stagger data-stagger="0.09" style="margin-top:clamp(3rem,6vw,5rem)">
      <?php foreach ($STATS as $stat): ?>
        <div class="stat">
          <dt class="stat__label"><?= e($stat['label']) ?></dt>
          <dd class="stat__value">
            <span class="counter" data-counter="<?= (int) $stat['value'] ?>" data-format="thousands">0</span><?= e($stat['suffix']) ?>
          </dd>
        </div>
      <?php endforeach; ?>
    </dl>

  </div>
</section>
