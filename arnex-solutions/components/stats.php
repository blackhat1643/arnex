<?php
/** Shared counting statistics band. */
require_once __DIR__ . '/../includes/config.php';
?>
<section class="section section--tight" aria-label="Arnex Solutions by the numbers">
  <div class="container">
    <dl class="stats" data-reveal-stagger data-stagger="0.09">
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
