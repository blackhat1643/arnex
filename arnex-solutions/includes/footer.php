<?php
/** Site footer + global script loading. */
require_once __DIR__ . '/config.php';

$footerCols = [
    'Company' => [
        ['label' => 'Home',        'href' => url('home')],
        ['label' => 'About Us',    'href' => url('about')],
        ['label' => 'How We Work', 'href' => url('about') . '#how-we-work'],
        ['label' => 'Company',     'href' => url('company')],
        ['label' => 'Our Mission', 'href' => url('company') . '#mission'],
        ['label' => 'Core Values', 'href' => url('company') . '#core-values'],
        ['label' => 'Careers',     'href' => url('careers')],
    ],
    'Services' => array_map(
        static fn (array $c): array => ['label' => plain($c['short']), 'href' => service_url($c['slug'])],
        array_slice($CAPABILITIES, 0, 7)
    ),
    'Resources' => [
        ['label' => 'Case Studies',      'href' => url('resources')],
        ['label' => 'Open Positions',    'href' => url('careers') . '#positions'],
        ['label' => 'Submit Your Résumé','href' => url('careers') . '#apply'],
    ],
    'Contact' => [
        ['label' => 'Contact Us',  'href' => url('contact')],
        ['label' => SITE_EMAIL,    'href' => 'mailto:' . SITE_EMAIL],
        ['label' => SITE_PHONE,    'href' => 'tel:' . SITE_PHONE_LINK],
        ['label' => 'Princeton, NJ',  'href' => url('contact') . '#offices'],
        ['label' => 'Woodbridge, NJ', 'href' => url('contact') . '#offices'],
    ],
];
?>
</main>

<footer class="footer" id="footer">
  <div class="footer__aurora" aria-hidden="true">
    <span class="footer__beam footer__beam--a"></span>
    <span class="footer__beam footer__beam--b"></span>
    <span class="footer__grid"></span>
  </div>

  <div class="container footer__inner">

    <div class="footer__top">
      <div class="footer__brand">
        <a class="brand brand--footer" href="<?= e(url('home')) ?>" aria-label="<?= e(SITE_NAME) ?> — home">
          <span class="brand__mark"><?php arnex_mark('foot'); ?></span>
          <span class="brand__type">
            <span class="brand__name">Arnex</span>
            <span class="brand__sub">Solutions</span>
          </span>
        </a>
        <p class="footer__tagline">Delivering Innovations Since <?= e(SITE_FOUNDED) ?></p>
        <p class="footer__blurb">
          A one-stop IT solution and business partner. We bring together bright tech and design
          talent, global leaders in business, and cutting-edge start-ups.
        </p>

        <div class="footer__socials">
          <?php foreach ($SOCIALS as $s): ?>
            <a class="footer__social" href="<?= e($s['href']) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e($s['label']) ?>" data-cursor="Open">
              <i class="<?= e($s['icon']) ?>" aria-hidden="true"></i>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <nav class="footer__nav" aria-label="Footer">
        <?php foreach ($footerCols as $heading => $links): ?>
          <div class="footer__col">
            <h3 class="footer__heading"><?= e($heading) ?></h3>
            <ul class="footer__list">
              <?php foreach ($links as $l): ?>
                <li><a class="footer__link link-underline" href="<?= e($l['href']) ?>"><?= e($l['label']) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endforeach; ?>
      </nav>
    </div>

    <div class="footer__wordmark" aria-hidden="true">
      <span data-footer-wordmark>ARNEX SOLUTIONS</span>
    </div>

    <div class="footer__bottom">
      <p class="footer__copy">© <?= date('Y') ?> Arnex Solution, All Rights Reserved.</p>
      <div class="footer__legal">
        <a class="link-underline" href="<?= e(url('privacy')) ?>">Privacy Policy</a>
        <a class="link-underline" href="<?= e(url('terms')) ?>">Terms &amp; Conditions</a>
        <button class="footer__top-btn" type="button" data-scroll-top>
          Back to top
          <span aria-hidden="true"><svg viewBox="0 0 16 16" fill="none"><path d="M8 13V3m0 0L4 7m4-4 4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
        </button>
      </div>
    </div>

  </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollToPlugin.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/lenis@1.1.13/dist/lenis.min.js" defer></script>

<script src="<?= e(asset('js/hero-gl.js')) ?>" defer></script>
<script src="<?= e(asset('js/cursor.js')) ?>" defer></script>
<script src="<?= e(asset('js/animations.js')) ?>" defer></script>
<script src="<?= e(asset('js/main.js')) ?>" defer></script>
</body>
</html>
