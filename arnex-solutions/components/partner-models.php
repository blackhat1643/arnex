<?php
/** Home — ways to partner, with an animated switcher. */
require_once __DIR__ . '/../includes/config.php';
?>
<section class="section section--soft" id="partner" data-switcher aria-labelledby="pm-title">
  <div class="container">

    <div class="section-head section-head--center">
      <p class="eyebrow" data-reveal="up"><span class="eyebrow__dot"></span>Ways To Partner</p>
      <h2 class="section-head__title" id="pm-title" data-split="lines">
        Three ways to work with us.
      </h2>
      <p class="lead" data-reveal="up" data-delay="0.1" style="max-width:56ch">
        Here are some of the different capacities of partnership that you can look at
        when you work with us.
      </p>
    </div>

    <div class="switch" role="tablist" aria-label="Partnership models" data-reveal="up" data-delay="0.14">
      <span class="switch__pill" aria-hidden="true"></span>
      <?php foreach ($PARTNER_MODELS as $i => $m): ?>
        <button class="switch__tab<?= $i === 0 ? ' is-active' : '' ?>" type="button" role="tab"
                id="pm-tab-<?= e($m['id']) ?>" aria-controls="pm-panel-<?= e($m['id']) ?>"
                aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" tabindex="<?= $i === 0 ? '0' : '-1' ?>"
                data-cursor="Select"><?= e($m['name']) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="switch__panels">
      <?php foreach ($PARTNER_MODELS as $i => $m): ?>
        <div class="switch__panel<?= $i === 0 ? ' is-active' : '' ?>"
             id="pm-panel-<?= e($m['id']) ?>" role="tabpanel"
             aria-labelledby="pm-tab-<?= e($m['id']) ?>" aria-hidden="<?= $i === 0 ? 'false' : 'true' ?>"
             style="--pm-accent: <?= e($m['accent']) ?>">

          <div class="switch__main">
            <p class="switch__tagline tag" data-switch-anim
               style="color: <?= e($m['accent']) ?>; border-color: color-mix(in srgb, <?= e($m['accent']) ?> 32%, transparent); background: color-mix(in srgb, <?= e($m['accent']) ?> 7%, #fff)"><?= e($m['tag']) ?></p>
            <h3 class="switch__name" data-switch-anim><?= e($m['name']) ?></h3>
            <p class="switch__lede" data-switch-anim><?= e($m['lede']) ?></p>
            <p class="switch__body" data-switch-anim><?= e($m['body']) ?></p>
            <ul class="switch__points" data-switch-anim>
              <?php foreach ($m['points'] as $point): ?>
                <li><i class="fa-solid fa-check" aria-hidden="true"></i><span><?= raw($point) ?></span></li>
              <?php endforeach; ?>
            </ul>
          </div>

          <aside class="switch__aside">
            <div class="switch__specs" data-switch-anim>
              <?php foreach ($m['specs'] as $key => $value): ?>
                <div class="switch__spec">
                  <span class="switch__spec-key"><?= e($key) ?></span>
                  <span class="switch__spec-value"><?= raw($value) ?></span>
                </div>
              <?php endforeach; ?>
            </div>

            <div class="switch__cta" data-switch-anim>
              <p class="switch__cta-text">
                Not sure which shape fits? Tell us the outcome and the constraints,
                and we will recommend one.
              </p>
              <a class="btn btn--primary btn--block magnetic"
                 href="<?= e(url('contact')) ?>?service=<?= e(rawurlencode($m['name'])) ?>" data-cursor="Start">
                <span class="btn__label"><?= e($m['cta']) ?></span>
                <span class="btn__arrow" aria-hidden="true">
                  <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
              </a>
            </div>
          </aside>

        </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>
