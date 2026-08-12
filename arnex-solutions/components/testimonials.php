<?php
/** Home — client responses. */
require_once __DIR__ . '/../includes/config.php';

$initials = static function (string $name): string {
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $out = '';
    foreach (array_slice($parts, 0, 2) as $p) { $out .= mb_strtoupper(mb_substr($p, 0, 1)); }
    return $out;
};
?>
<section class="section" id="testimonials" aria-labelledby="quotes-title">
  <div class="container">

    <div class="section-head section-head--center">
      <p class="eyebrow" data-reveal="up"><span class="eyebrow__dot"></span>What Our Customers Say</p>
      <h2 class="section-head__title" id="quotes-title" data-split="lines">
        Customer response
      </h2>
    </div>

    <div class="quotes" data-reveal-stagger data-stagger="0.09">
      <?php foreach ($TESTIMONIALS as $t): ?>
        <figure class="quote">
          <span class="quote__mark" aria-hidden="true">&ldquo;</span>
          <blockquote class="quote__text"><?= e($t['quote']) ?></blockquote>
          <figcaption class="quote__foot">
            <span class="quote__avatar" aria-hidden="true"><?= e($initials($t['name'])) ?></span>
            <span>
              <span class="quote__name"><?= e($t['name']) ?></span><br>
              <span class="quote__role"><?= e($t['role']) ?></span>
            </span>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>

  </div>
</section>
