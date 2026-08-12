<?php
/** Home — case studies in the editorial row layout. */
require_once __DIR__ . '/../includes/config.php';
?>
<section class="section" id="case-studies" aria-labelledby="cs-title">
  <div class="container">

    <div class="section-head section-head--split">
      <div>
        <p class="eyebrow eyebrow--line" data-reveal="up"><span class="eyebrow__dot"></span>Our Case Studies</p>
        <h2 class="section-head__title" id="cs-title" data-split="lines">
          What the work looks like in practice.
        </h2>
      </div>
      <div class="section-head__aside">
        <p class="lead" data-reveal="up" data-delay="0.1">
          Each study walks through the problem, the approach we took, and what changed
          for the client afterwards.
        </p>
        <a class="arrow-link" href="<?= e(url('resources')) ?>" data-cursor="Resources">
          <span>View all resources</span>
          <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
      </div>
    </div>

    <div class="editorial-list" data-reveal-stagger data-stagger="0.09">
      <?php foreach ($CASE_STUDIES as $c): ?>
        <a class="erow" href="<?= e(media($c['file'])) ?>" style="--erow-accent: <?= e($c['accent']) ?>" data-cursor="Read">
          <span class="erow__num"><?= e($c['num']) ?></span>

          <span class="erow__main">
            <span class="erow__meta">
              <span class="erow__topic"><?= e($c['topic']) ?></span>
              <span class="erow__dot" aria-hidden="true"></span>
              <span>Case study</span>
              <span class="erow__dot" aria-hidden="true"></span>
              <span>PDF</span>
            </span>
            <span class="erow__title"><?= e($c['title']) ?></span>
            <span class="erow__excerpt"><?= e($c['body']) ?></span>
          </span>

          <span class="erow__thumb">
            <img src="<?= e(media($c['image'])) ?>" alt="" loading="lazy" decoding="async" width="340" height="255">
          </span>

          <span class="erow__go" aria-hidden="true">
            <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
        </a>
      <?php endforeach; ?>
    </div>

  </div>
</section>
