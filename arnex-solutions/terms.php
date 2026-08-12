<?php
require_once __DIR__ . '/includes/config.php';

$PAGE_ID    = 'terms';
$PAGE_TITLE = 'Terms & Conditions | ' . SITE_NAME;
$PAGE_DESC  = 'The terms that govern use of the Agile Tech Solutions website.';

include __DIR__ . '/includes/header.php';
?>
<section class="phero" data-phero style="padding-bottom:clamp(1.5rem,3vw,2.5rem)">
  <span class="phero__glow" aria-hidden="true"></span>
  <div class="container phero__inner">
    <div class="breadcrumb" data-phero-eyebrow>
      <a href="<?= e(url('home')) ?>">Home</a><span>/</span><span>Terms &amp; Conditions</span>
    </div>
    <h1 class="phero__title" style="font-size:clamp(2.2rem,5vw,4rem)">
      <span class="line"><span>Terms &amp; Conditions</span></span>
    </h1>
    <p class="phero__sub" data-phero-item>Last updated <?= e(date('F j, Y', strtotime('2026-01-15'))) ?>.</p>
  </div>
</section>

<section class="section section--flush-top">
  <div class="container container--narrow">
    <div class="prose" data-reveal="up">
      <p>These terms govern your use of this website. By browsing it you accept them. They do not
      govern any consulting engagement — that is covered by a separate written agreement.</p>

      <h2>Use of this site</h2>
      <p>You may view, download and print material from this site for your own reference or for
      internal evaluation of our services. You may not republish it, sell it, or present it as your
      own work without written permission.</p>

      <h2>Content accuracy</h2>
      <p>We keep the content here current and accurate to the best of our knowledge, but it is
      provided for general information. Statistics, benchmarks and case figures reflect specific
      engagements and are not a promise of comparable results. Nothing on this site constitutes
      professional advice for your particular situation.</p>

      <h2>Intellectual property</h2>
      <p>The Arnex Solutions name, logo, written content, diagrams and site design are owned by
      <?= e(SITE_NAME) ?> unless otherwise stated. Third-party trademarks referenced on this site
      belong to their respective owners.</p>

      <h2>Submissions</h2>
      <p>Information you send through our forms is handled under our
      <a href="<?= e(url('privacy')) ?>">privacy policy</a>. Do not send confidential or
      commercially sensitive material through a web form — if you need to share something
      sensitive, ask us and we will arrange a secure channel.</p>

      <h2>External links</h2>
      <p>We link to external sites where they are useful. We do not control them and are not
      responsible for their content or practices.</p>

      <h2>Limitation of liability</h2>
      <p>To the extent permitted by law, <?= e(SITE_NAME) ?> is not liable for indirect or
      consequential loss arising from use of this website or reliance on its content. Nothing here
      limits liability that cannot be limited by law.</p>

      <h2>Changes</h2>
      <p>We may update these terms. The revision date at the top of this page reflects the current
      version, and continued use of the site indicates acceptance.</p>

      <h2>Governing law</h2>
      <p>These terms are governed by the laws of the State of New Jersey, United States.</p>

      <h2>Contact</h2>
      <p>Questions about these terms: <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></p>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
