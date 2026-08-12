<?php
/** Floating navigation with a capabilities mega-menu + full-screen mobile overlay. */
require_once __DIR__ . '/config.php';

/** Inline brand mark — id suffix keeps gradients unique per instance. */
function arnex_mark(string $id = 'nav'): void { ?>
  <svg viewBox="0 0 40 40" fill="none" focusable="false" aria-hidden="true">
    <defs>
      <linearGradient id="arnexGrad<?= e($id) ?>" x1="4" y1="4" x2="36" y2="36" gradientUnits="userSpaceOnUse">
        <stop stop-color="#06B6D4"/><stop offset=".5" stop-color="#2563EB"/><stop offset="1" stop-color="#7C3AED"/>
      </linearGradient>
    </defs>
    <rect x="1" y="1" width="38" height="38" rx="11" fill="url(#arnexGrad<?= e($id) ?>)"/>
    <path d="M20 10 L29.5 30h-5.1L20 20.2 15.6 30h-5.1L20 10Z" fill="#fff"/>
    <circle cx="20" cy="27.2" r="3" fill="url(#arnexGrad<?= e($id) ?>)" stroke="#fff" stroke-width="1.6"/>
  </svg>
<?php }
?>
<header class="nav" id="nav" data-nav>
  <div class="nav__inner">

    <a class="brand" href="<?= e(url('home')) ?>" data-cursor="Home" aria-label="<?= e(SITE_NAME) ?> — home">
      <span class="brand__mark"><?php arnex_mark('nav'); ?></span>
      <span class="brand__type">
        <span class="brand__name">Arnex</span>
        <span class="brand__sub">Solutions</span>
      </span>
    </a>

    <nav class="nav__links" aria-label="Primary">
      <span class="nav__indicator" data-nav-indicator aria-hidden="true"></span>

      <?php foreach ($NAV as $item):
          $hasChildren = !empty($item['children']); ?>
        <div class="nav__item<?= $hasChildren ? ' has-panel' : '' ?>" <?= $hasChildren ? 'data-nav-dropdown' : '' ?>>
          <a class="nav__link<?= is_active($item['id']) ? ' is-active' : '' ?>"
             href="<?= e($item['href']) ?>"
             data-nav-link="<?= e($item['id']) ?>"
             <?= $hasChildren ? 'aria-expanded="false" aria-haspopup="true"' : '' ?>
             <?= is_active($item['id']) ? 'aria-current="page"' : '' ?>>
            <span class="nav__link-text" data-text="<?= e($item['label']) ?>"><?= e($item['label']) ?></span>
            <?php if ($hasChildren): ?>
              <svg class="nav__caret" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                <path d="M4 6l4 4 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            <?php endif; ?>
          </a>

          <?php if ($hasChildren): ?>
            <div class="nav__panel" role="group" aria-label="<?= e($item['label']) ?>">
              <div class="nav__panel-grid">
                <?php foreach ($item['children'] as $child): ?>
                  <a class="nav__panel-link" href="<?= e($child['href']) ?>"
                     style="--cap-accent: <?= e($child['accent']) ?>" data-cursor="Open">
                    <span class="nav__panel-icon" aria-hidden="true"><i class="<?= e($child['icon']) ?>"></i></span>
                    <span class="nav__panel-text">
                      <span class="nav__panel-name"><?= raw($child['label']) ?></span>
                      <span class="nav__panel-meta"><?= e($child['meta']) ?></span>
                    </span>
                  </a>
                <?php endforeach; ?>
              </div>
              <div class="nav__panel-foot">
                <span>One-stop IT solution &amp; business partner</span>
                <a class="arrow-link" href="<?= e(url('services')) ?>">
                  <span>View all</span>
                  <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
              </div>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </nav>

    <div class="nav__actions">
      <a class="btn btn--primary btn--sm magnetic" href="<?= e(url('contact')) ?>" data-cursor="Talk">
        <span class="btn__label">Contact Now</span>
        <span class="btn__arrow" aria-hidden="true">
          <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </span>
      </a>

      <button class="nav__toggle" id="navToggle" type="button"
              aria-expanded="false" aria-controls="navOverlay" aria-label="Open menu">
        <span class="nav__toggle-bars" aria-hidden="true"><i></i><i></i></span>
      </button>
    </div>
  </div>
</header>

<!-- Full-screen mobile / tablet navigation -->
<div class="navmenu" id="navOverlay" role="dialog" aria-modal="true" aria-label="Site menu" hidden>
  <div class="navmenu__bg" aria-hidden="true">
    <span class="navmenu__glow navmenu__glow--a"></span>
    <span class="navmenu__glow navmenu__glow--b"></span>
    <span class="navmenu__grid"></span>
  </div>

  <div class="navmenu__inner">
    <p class="eyebrow navmenu__eyebrow"><span class="eyebrow__dot"></span>Navigation</p>

    <nav class="navmenu__links" aria-label="Mobile">
      <?php foreach ($NAV as $i => $item): ?>
        <a class="navmenu__link<?= is_active($item['id']) ? ' is-active' : '' ?>" href="<?= e($item['href']) ?>">
          <span class="navmenu__num"><?= e(str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)) ?></span>
          <span class="navmenu__mask"><span class="navmenu__text"><?= e($item['label']) ?></span></span>
          <span class="navmenu__chev" aria-hidden="true"><svg viewBox="0 0 16 16" fill="none"><path d="M3 13 13 3m0 0H5m8 0v8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
        </a>

        <?php if (!empty($item['children'])): ?>
          <div class="navmenu__subgrid">
            <?php foreach ($item['children'] as $child): ?>
              <a class="navmenu__sublink" href="<?= e($child['href']) ?>" style="--cap-accent: <?= e($child['accent']) ?>">
                <i class="<?= e($child['icon']) ?>" aria-hidden="true"></i><?= raw($child['label']) ?>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>

    <div class="navmenu__foot">
      <div class="navmenu__contact">
        <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a>
        <a href="tel:<?= e(SITE_PHONE_LINK) ?>"><?= e(SITE_PHONE) ?></a>
      </div>
      <div class="navmenu__socials">
        <?php foreach ($SOCIALS as $s): ?>
          <a href="<?= e($s['href']) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e($s['label']) ?>">
            <i class="<?= e($s['icon']) ?>" aria-hidden="true"></i>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
