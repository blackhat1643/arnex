<?php
/**
 * Contact — Arnex Solutions
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/handlers/forms.php';

handle_contact_form();

$flash  = flash_get('contact');
$errors = $flash['errors'] ?? [];
$old    = $flash['old'] ?? [];

/* Deep links from the capability sections pre-select the topic. */
$preselect       = isset($_GET['service']) ? (string) $_GET['service'] : '';
$selectedService = $old['service'] ?? $preselect;

$val    = static fn (string $key): string => e($old[$key] ?? '');
$hasErr = static fn (string $key): string => isset($errors[$key]) ? ' has-error' : '';

$PAGE_ID    = 'contact';
$PAGE_TITLE = 'Contact Us | ' . SITE_NAME;
$PAGE_DESC  = 'Talk to Arnex Solutions. Offices in Princeton and Woodbridge, New Jersey. Call +1 732-837-3456 or email info@arnexsolution.com.';

$PAGE_SCHEMA = [
    '@context' => 'https://schema.org',
    '@type'    => 'ContactPage',
    'name'     => 'Contact ' . SITE_NAME,
    'url'      => SITE_URL . (CLEAN_URLS ? '/contact' : '/contact.php'),
];

include __DIR__ . '/includes/header.php';
?>

<!-- ── Page hero ───────────────────────────────────────────────────────── -->
<section class="phero" data-phero style="padding-bottom:clamp(1.4rem,3vw,2.2rem)">
  <span class="phero__glow" aria-hidden="true"></span>
  <div class="container phero__inner">
    <div class="breadcrumb" data-phero-eyebrow>
      <a href="<?= e(url('home')) ?>">Home</a><span>/</span><span>Contact Us</span>
    </div>

    <h1 class="phero__title">
      <span class="line"><span>Let’s start</span></span>
      <span class="line"><span class="grad-text">a conversation.</span></span>
    </h1>

    <p class="phero__sub" data-phero-item>
      Whether you need a capability, a consultant, or an entire team — tell us what you are
      trying to achieve and we will point you at the right people.
    </p>
  </div>
</section>

<!-- ── Contact ─────────────────────────────────────────────────────────── -->
<section class="section section--flush-top" id="contact-form" aria-labelledby="contact-title">
  <div class="container">
    <div class="contact__layout">

      <aside class="contact__aside">
        <h2 class="sr-only" id="contact-title">Contact details</h2>

        <div class="channels" data-reveal-stagger data-stagger="0.07">
          <?php foreach ($CONTACT_CHANNELS as $ch): ?>
            <a class="channel" href="<?= e($ch['href']) ?>"
               <?= str_starts_with($ch['href'], 'http') ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
               data-cursor="Open">
              <span class="channel__icon" aria-hidden="true"><i class="<?= e($ch['icon']) ?>"></i></span>
              <span class="channel__body">
                <span class="channel__label"><?= e($ch['label']) ?></span>
                <span class="channel__value"><?= e($ch['value']) ?></span>
                <span class="channel__note"><?= e($ch['note']) ?></span>
              </span>
            </a>
          <?php endforeach; ?>
        </div>

        <div class="card" style="padding:clamp(1.2rem,2.4vw,1.6rem);display:grid;gap:.9rem" data-reveal="up" data-delay="0.12">
          <p class="eyebrow"><span class="eyebrow__dot"></span>What happens next</p>
          <ol style="display:grid;gap:.7rem">
            <?php foreach ([
                'We read your message and route it to the right capability lead.',
                'You get a reply within one business day — from a person, not an auto-responder.',
                'If it looks like a fit, we set up a call to understand the requirement properly.',
            ] as $i => $step): ?>
              <li style="display:grid;grid-template-columns:auto 1fr;gap:.7rem;align-items:start;font-size:.88rem;color:var(--muted)">
                <span class="badge-num" style="color:var(--blue)"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                <span><?= e($step) ?></span>
              </li>
            <?php endforeach; ?>
          </ol>
        </div>

        <div class="footer__socials" style="margin-top:0">
          <?php foreach ($SOCIALS as $s): ?>
            <a class="footer__social" href="<?= e($s['href']) ?>" target="_blank" rel="noopener noreferrer"
               aria-label="<?= e($s['label']) ?>" data-cursor="Open">
              <i class="<?= e($s['icon']) ?>" aria-hidden="true"></i>
            </a>
          <?php endforeach; ?>
        </div>
      </aside>

      <div class="contact__form-wrap glow-card" data-reveal="up" data-delay="0.06">
        <div class="contact__form-head">
          <p class="eyebrow"><span class="eyebrow__dot"></span>Send us a message</p>
          <h2 style="font-size:clamp(1.45rem,2.5vw,2rem);letter-spacing:-.035em">Tell us what you need</h2>
        </div>

        <?php if ($flash): ?>
          <div class="alert alert--<?= $flash['status'] === 'success' ? 'success' : 'error' ?>" role="status" style="margin-bottom:1.4rem">
            <span class="alert__icon" aria-hidden="true">
              <i class="fa-solid fa-<?= $flash['status'] === 'success' ? 'check' : 'exclamation' ?>"></i>
            </span>
            <p>
              <strong><?= $flash['status'] === 'success' ? 'Message sent' : 'Something needs attention' ?></strong>
              <?= e($flash['message']) ?>
            </p>
          </div>
        <?php endif; ?>

        <form class="form" method="post" action="<?= e(url('contact')) ?>#contact-form" data-validate novalidate>
          <?= csrf_field() ?>
          <input type="hidden" name="form" value="contact">
          <input type="hidden" name="form_time" value="<?= time() ?>">
          <div class="honeypot" aria-hidden="true">
            <label for="x-website">Website</label>
            <input type="text" id="x-website" name="website" tabindex="-1" autocomplete="off">
          </div>

          <div class="form__row">
            <div class="field<?= $hasErr('name') ?>">
              <label class="field__label" for="f-name">Full Name <span aria-hidden="true">*</span></label>
              <input class="field__control" type="text" id="f-name" name="name" required
                     autocomplete="name" placeholder="Alex Whitfield" value="<?= $val('name') ?>">
              <p class="field__error" <?= isset($errors['name']) ? '' : 'hidden' ?>><?= e($errors['name'] ?? '') ?></p>
            </div>

            <div class="field<?= $hasErr('email') ?>">
              <label class="field__label" for="f-email">Business Email <span aria-hidden="true">*</span></label>
              <input class="field__control" type="email" id="f-email" name="email" required
                     autocomplete="email" placeholder="alex@company.com" value="<?= $val('email') ?>">
              <p class="field__error" <?= isset($errors['email']) ? '' : 'hidden' ?>><?= e($errors['email'] ?? '') ?></p>
            </div>
          </div>

          <div class="form__row">
            <div class="field<?= $hasErr('phone') ?>">
              <label class="field__label" for="f-phone">Phone</label>
              <input class="field__control" type="tel" id="f-phone" name="phone"
                     autocomplete="tel" placeholder="+1 732 555 0100" value="<?= $val('phone') ?>">
              <p class="field__error" <?= isset($errors['phone']) ? '' : 'hidden' ?>><?= e($errors['phone'] ?? '') ?></p>
            </div>

            <div class="field<?= $hasErr('company') ?>">
              <label class="field__label" for="f-company">Company</label>
              <input class="field__control" type="text" id="f-company" name="company"
                     autocomplete="organization" placeholder="Your organization" value="<?= $val('company') ?>">
              <p class="field__error" hidden></p>
            </div>
          </div>

          <div class="field<?= $hasErr('service') ?>">
            <label class="field__label" for="f-service">Capability <span aria-hidden="true">*</span></label>
            <select class="field__control" id="f-service" name="service" required>
              <option value="" disabled <?= $selectedService === '' ? 'selected' : '' ?>>What can we help with?</option>
              <?php foreach ($SERVICE_OPTIONS as $option): ?>
                <option value="<?= e($option) ?>" <?= $selectedService === $option ? 'selected' : '' ?>><?= e($option) ?></option>
              <?php endforeach; ?>
              <?php if ($selectedService !== '' && !in_array($selectedService, $SERVICE_OPTIONS, true)): ?>
                <option value="<?= e($selectedService) ?>" selected><?= e($selectedService) ?></option>
              <?php endif; ?>
            </select>
            <p class="field__error" <?= isset($errors['service']) ? '' : 'hidden' ?>><?= e($errors['service'] ?? '') ?></p>
          </div>

          <div class="field<?= $hasErr('message') ?>">
            <label class="field__label" for="f-message">Message <span aria-hidden="true">*</span></label>
            <textarea class="field__control" id="f-message" name="message" rows="5" required
                      placeholder="What are you trying to achieve, and what is currently in the way?"><?= $val('message') ?></textarea>
            <p class="field__error" <?= isset($errors['message']) ? '' : 'hidden' ?>><?= e($errors['message'] ?? '') ?></p>
          </div>

          <button class="btn btn--primary btn--lg btn--block magnetic" type="submit" data-cursor="Send">
            <span class="btn__label">Send Message</span>
            <span class="btn__arrow" aria-hidden="true">
              <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
          </button>

          <p class="field__hint" style="text-align:center">
            We reply within one business day. Your details stay with our team —
            see our <a class="link-underline" href="<?= e(url('privacy')) ?>">privacy policy</a>.
          </p>
        </form>
      </div>

    </div>
  </div>
</section>

<!-- ── Offices ─────────────────────────────────────────────────────────── -->
<section class="section section--tight" id="offices" aria-labelledby="offices-title">
  <div class="container">
    <div class="section-head section-head--split">
      <div>
        <p class="eyebrow eyebrow--line" data-reveal="up"><span class="eyebrow__dot"></span>Find Us</p>
        <h2 class="section-head__title" id="offices-title" data-split="lines">Two offices in New Jersey.</h2>
      </div>
      <div class="section-head__aside">
        <p class="lead" data-reveal="up" data-delay="0.1">
          Visits are by appointment — let us know you are coming and we will make sure the
          right people are in the room.
        </p>
      </div>
    </div>

    <div class="offices" data-reveal-stagger data-stagger="0.08" style="margin-bottom:clamp(1.5rem,3vw,2.5rem)">
      <?php foreach ($OFFICES as $office): ?>
        <a class="office" href="https://maps.google.com/?q=<?= e(rawurlencode($office['map'])) ?>"
           target="_blank" rel="noopener noreferrer" data-cursor="Map">
          <p class="office__note"><?= e($office['note']) ?></p>
          <p class="office__label"><?= e($office['label']) ?></p>
          <p class="office__address"><?= e($office['address']) ?></p>
          <span class="arrow-link" style="font-size:.84rem;pointer-events:none">
            <span>Open in Maps</span>
            <svg viewBox="0 0 16 16" fill="none"><path d="M3 13 13 3m0 0H5m8 0v8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
        </a>
      <?php endforeach; ?>
    </div>

    <div class="map" data-reveal="scale">
      <iframe
        title="Map showing the Arnex Solutions head office at <?= e(SITE_MAP_QUERY) ?>"
        src="https://www.google.com/maps?q=<?= e(rawurlencode(SITE_MAP_QUERY)) ?>&z=15&output=embed"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        allowfullscreen></iframe>
      <span class="map__tint" aria-hidden="true"></span>

      <div class="map__pin">
        <p class="map__pin-label"><?= e(SITE_LEGAL) ?></p>
        <p class="map__pin-address"><?= e(SITE_ADDRESS) ?></p>
        <a class="arrow-link" style="font-size:.82rem"
           href="https://maps.google.com/?q=<?= e(rawurlencode(SITE_MAP_QUERY)) ?>"
           target="_blank" rel="noopener noreferrer" data-cursor="Open">
          <span>Get directions</span>
          <svg viewBox="0 0 16 16" fill="none"><path d="M3 13 13 3m0 0H5m8 0v8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
      </div>
    </div>
  </div>
</section>

<?php
include __DIR__ . '/includes/footer.php';
