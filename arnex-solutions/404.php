<?php
require_once __DIR__ . '/includes/config.php';

http_response_code(404);

$PAGE_ID    = '404';
$PAGE_TITLE = 'Page not found | ' . SITE_NAME;
$PAGE_DESC  = 'The page you were looking for does not exist.';

include __DIR__ . '/includes/header.php';
?>
<section class="err">
  <div class="container" style="display:grid;justify-items:center;gap:1.6rem">
    <p class="err__code" aria-hidden="true">404</p>
    <h1 style="font-size:clamp(1.8rem,4vw,3rem);letter-spacing:-.04em;max-width:18ch">
      This route did not resolve.
    </h1>
    <p class="lead" style="max-width:52ch">
      The page you were looking for has moved, been renamed, or never existed.
      Here are the ones that definitely do.
    </p>
    <div style="display:flex;flex-wrap:wrap;gap:.8rem;justify-content:center">
      <?php foreach ($NAV as $item): ?>
        <a class="tag tag--plain" href="<?= e($item['href']) ?>" data-cursor="Go"><?= e($item['label']) ?></a>
      <?php endforeach; ?>
    </div>
    <a class="btn btn--primary btn--lg magnetic" href="<?= e(url('home')) ?>" data-cursor="Home" style="margin-top:.6rem">
      <span class="btn__label">Back to home</span>
      <span class="btn__arrow" aria-hidden="true">
        <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </span>
    </a>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
