<?php
require_once __DIR__ . '/includes/config.php';

$PAGE_ID    = 'privacy';
$PAGE_TITLE = 'Privacy Policy | ' . SITE_NAME;
$PAGE_DESC  = 'How Agile Tech Solutions collects, uses and protects personal information submitted through this website.';

include __DIR__ . '/includes/header.php';
?>
<section class="phero" data-phero style="padding-bottom:clamp(1.5rem,3vw,2.5rem)">
  <span class="phero__glow" aria-hidden="true"></span>
  <div class="container phero__inner">
    <div class="breadcrumb" data-phero-eyebrow>
      <a href="<?= e(url('home')) ?>">Home</a><span>/</span><span>Privacy Policy</span>
    </div>
    <h1 class="phero__title" style="font-size:clamp(2.2rem,5vw,4rem)">
      <span class="line"><span>Privacy Policy</span></span>
    </h1>
    <p class="phero__sub" data-phero-item>Last updated <?= e(date('F j, Y', strtotime('2026-01-15'))) ?>.</p>
  </div>
</section>

<section class="section section--flush-top">
  <div class="container container--narrow">
    <div class="prose" data-reveal="up">
      <p>This policy explains what personal information Agile Tech Solutions collects through this
      website, why we collect it, and the choices you have. We have tried to write it in plain
      language rather than legal boilerplate.</p>

      <h2>Information we collect</h2>
      <p>We only collect information you choose to give us:</p>
      <ul>
        <li><strong>Contact form submissions</strong> — your name, email address, phone number, company, the capability you selected and the content of your message.</li>
        <li><strong>Career applications</strong> — your name, contact details, the role you applied for, your résumé and any accompanying message.</li>
        <li><strong>Technical data</strong> — standard server logs including IP address and browser user agent, retained for security and diagnostics.</li>
      </ul>
      <p>This site does not use advertising cookies or third-party analytics trackers. A single
      session cookie is used to protect forms against cross-site request forgery.</p>

      <h2>How we use it</h2>
      <ul>
        <li>To respond to your enquiry and, where relevant, to scope a possible engagement.</li>
        <li>To assess job applications and communicate with candidates.</li>
        <li>To maintain the security and reliability of this website.</li>
      </ul>
      <p>We do not sell personal information, and we do not share it with third parties for
      marketing purposes.</p>

      <h2>Retention</h2>
      <p>Enquiry records are retained for 24 months. Job applications are retained for 12 months
      unless you ask us to remove them sooner, or you ask us to keep them on file for longer.
      Server logs are rotated within 90 days.</p>

      <h2>Your rights</h2>
      <p>You can ask us to provide a copy of the personal information we hold about you, correct
      it, or delete it. Write to <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a> and we
      will respond within 30 days.</p>

      <h2>Third-party embeds</h2>
      <p>The contact page embeds a Google Map. When that map loads, Google may set cookies and
      receive your IP address under its own privacy policy. Nothing else on this site loads
      third-party content that identifies you.</p>

      <h2>Security</h2>
      <p>Submitted data is transmitted over TLS and stored on access-controlled infrastructure.
      Uploaded résumés are stored outside the publicly served directory tree and are only
      accessible to our hiring team.</p>

      <h2>Contact</h2>
      <p><?= e(SITE_NAME) ?><br><?= nl2br(e(SITE_ADDRESS)) ?><br>
      <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></p>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
