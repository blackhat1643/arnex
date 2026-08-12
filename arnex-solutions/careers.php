<?php
/**
 * Careers — Arnex Solutions
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/handlers/forms.php';

handle_career_form();

$flash  = flash_get('career');
$errors = $flash['errors'] ?? [];
$old    = $flash['old'] ?? [];
$val    = static fn (string $key): string => e($old[$key] ?? '');
$hasErr = static fn (string $key): string => isset($errors[$key]) ? ' has-error' : '';

$PAGE_ID    = 'careers';
$PAGE_TITLE = 'Careers — Open Positions | ' . SITE_NAME;
$PAGE_DESC  = 'Open IT positions at Arnex Solutions across New Jersey, California and Virginia. Submit your résumé and we will keep it on file.';

$PAGE_SCHEMA = [
    '@context'        => 'https://schema.org',
    '@type'           => 'ItemList',
    'name'            => 'Open positions at ' . SITE_NAME,
    'itemListElement' => array_map(static function (array $j, int $i): array {
        return [
            '@type'    => 'ListItem',
            'position' => $i + 1,
            'item'     => [
                '@type'              => 'JobPosting',
                'title'              => $j['title'],
                'description'        => $j['desc'],
                'identifier'         => $j['ref'],
                'datePosted'         => $j['posted'],
                'hiringOrganization' => ['@type' => 'Organization', 'name' => SITE_NAME],
                'jobLocation'        => [
                    '@type'   => 'Place',
                    'address' => ['@type' => 'PostalAddress', 'addressLocality' => $j['loc'], 'addressCountry' => 'US'],
                ],
            ],
        ];
    }, $JOBS, array_keys($JOBS)),
];

$coopHeading = 'Are you interested in';
$coopAccent  = 'Cooperation?';

include __DIR__ . '/includes/header.php';
?>

<!-- ── Page hero ───────────────────────────────────────────────────────── -->
<section class="phero" data-phero>
  <span class="phero__glow" aria-hidden="true"></span>
  <div class="container phero__inner">
    <div class="breadcrumb" data-phero-eyebrow>
      <a href="<?= e(url('home')) ?>">Home</a><span>/</span><span>Careers</span>
    </div>

    <h1 class="phero__title">
      <span class="line"><span>Your career,</span></span>
      <span class="line"><span class="grad-text">our partnership.</span></span>
    </h1>

    <p class="phero__sub" data-phero-item>
      We’re not looking to offer you a job and move on. We’re determined to offer you THE job,
      and maintain a close relationship as your career partner throughout your ongoing journey.
    </p>

  </div>
</section>

<!-- ── Why Arnex ───────────────────────────────────────────────────────── -->
<?php
$whyHeading = $CAREER_INTRO['heading'];
$whyBody    = $CAREER_INTRO['body'];
include __DIR__ . '/components/why-arnex.php';
?>

<!-- ── Open positions ──────────────────────────────────────────────────── -->
<section class="section" id="positions" aria-labelledby="positions-title">
  <div class="container">
    <div class="section-head section-head--split">
      <div>
        <p class="eyebrow eyebrow--line" data-reveal="up"><span class="eyebrow__dot"></span>Open Positions</p>
        <h2 class="section-head__title" id="positions-title" data-split="lines">
          <?= count($JOBS) ?> roles open right now.
        </h2>
      </div>
      <div class="section-head__aside">
        <p class="lead" data-reveal="up" data-delay="0.1">
          Every application is read by a person on our recruitment team. Apply to a specific role,
          or send a general application and we will keep it on file.
        </p>
      </div>
    </div>

    <div class="acc" data-acc="single" data-reveal="up">
      <?php foreach ($JOBS as $i => $job): $jid = 'job-' . $i; ?>
        <div class="acc__item">
          <button class="acc__trigger" type="button" aria-expanded="false" aria-controls="<?= $jid ?>" data-cursor="Open">
            <span class="acc__heading">
              <span class="acc__title"><?= e($job['title']) ?></span>
              <span class="acc__meta">
                <span><?= e($job['loc']) ?></span>
                <span aria-hidden="true">/</span>
                <span><?= e($job['type']) ?></span>
                <span aria-hidden="true">/</span>
                <span class="job__ref">ID: <?= e($job['ref']) ?></span>
              </span>
            </span>
            <span class="acc__icon" aria-hidden="true"></span>
          </button>

          <div class="acc__panel" id="<?= $jid ?>" role="region">
            <div class="acc__content">
              <p class="acc__text"><strong>Duties:</strong> <?= e($job['desc']) ?></p>

              <div class="acc__cols">
                <div>
                  <p class="acc__col-title">Location</p>
                  <ul class="acc__list"><li><span><?= e($job['loc']) ?></span></li></ul>
                </div>
                <div>
                  <p class="acc__col-title">Type</p>
                  <ul class="acc__list"><li><span><?= e($job['type']) ?></span></li></ul>
                </div>
                <div>
                  <p class="acc__col-title">Posted</p>
                  <ul class="acc__list"><li><span><?= e(date('F j, Y', strtotime($job['posted']))) ?></span></li></ul>
                </div>
              </div>

              <div class="acc__actions">
                <a class="btn btn--primary magnetic" href="#apply" data-cursor="Apply">
                  <span class="btn__label">Apply Now</span>
                  <span class="btn__arrow" aria-hidden="true">
                    <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  </span>
                </a>
                <span class="tag"><?= e($job['type']) ?></span>
                <span class="tag"><?= e($job['loc']) ?></span>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── Submit résumé ───────────────────────────────────────────────────── -->
<section class="section section--soft" id="apply" aria-labelledby="apply-title">
  <div class="container">
    <div class="upload-panel" data-reveal="up">

      <div class="upload-panel__copy">
        <p class="eyebrow eyebrow--line"><span class="eyebrow__dot"></span>Submit Your Résumé</p>
        <h2 id="apply-title" style="font-size:clamp(1.6rem,2.8vw,2.3rem);letter-spacing:-.04em;max-width:16ch">
          Send it once. We will keep it on file.
        </h2>
        <p class="muted">
          Applying for a specific role or introducing yourself for whatever opens next —
          the same form works for both.
        </p>
        <ul class="upload-panel__list">
          <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Read by our recruitment team, not a keyword filter</span></li>
          <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Nobody has time to wait weeks for an interview — neither do we</span></li>
          <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>PDF, DOC, DOCX, RTF or TXT — up to 5 MB</span></li>
          <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Your details stay with our hiring team</span></li>
        </ul>
      </div>

      <div>
        <?php if ($flash): ?>
          <div class="alert alert--<?= $flash['status'] === 'success' ? 'success' : 'error' ?>" role="status" style="margin-bottom:1.3rem">
            <span class="alert__icon" aria-hidden="true">
              <i class="fa-solid fa-<?= $flash['status'] === 'success' ? 'check' : 'exclamation' ?>"></i>
            </span>
            <p>
              <strong><?= $flash['status'] === 'success' ? 'Application received' : 'Something needs attention' ?></strong>
              <?= e($flash['message']) ?>
            </p>
          </div>
        <?php endif; ?>

        <form class="form" method="post" action="<?= e(url('careers')) ?>#apply"
              enctype="multipart/form-data" data-validate novalidate>
          <?= csrf_field() ?>
          <input type="hidden" name="form" value="career">
          <input type="hidden" name="form_time" value="<?= time() ?>">
          <div class="honeypot" aria-hidden="true">
            <label for="career-website">Website</label>
            <input type="text" id="career-website" name="website" tabindex="-1" autocomplete="off">
          </div>

          <div class="form__row">
            <div class="field<?= $hasErr('name') ?>">
              <label class="field__label" for="c-name">Full name <span aria-hidden="true">*</span></label>
              <input class="field__control" type="text" id="c-name" name="name" required
                     autocomplete="name" placeholder="Alex Whitfield" value="<?= $val('name') ?>">
              <p class="field__error" <?= isset($errors['name']) ? '' : 'hidden' ?>><?= e($errors['name'] ?? '') ?></p>
            </div>

            <div class="field<?= $hasErr('email') ?>">
              <label class="field__label" for="c-email">Email <span aria-hidden="true">*</span></label>
              <input class="field__control" type="email" id="c-email" name="email" required
                     autocomplete="email" placeholder="alex@example.com" value="<?= $val('email') ?>">
              <p class="field__error" <?= isset($errors['email']) ? '' : 'hidden' ?>><?= e($errors['email'] ?? '') ?></p>
            </div>
          </div>

          <div class="form__row">
            <div class="field<?= $hasErr('phone') ?>">
              <label class="field__label" for="c-phone">Phone</label>
              <input class="field__control" type="tel" id="c-phone" name="phone"
                     autocomplete="tel" placeholder="+1 732 555 0100" value="<?= $val('phone') ?>">
              <p class="field__error" <?= isset($errors['phone']) ? '' : 'hidden' ?>><?= e($errors['phone'] ?? '') ?></p>
            </div>

            <div class="field<?= $hasErr('position') ?>">
              <label class="field__label" for="c-position">Position <span aria-hidden="true">*</span></label>
              <select class="field__control" id="c-position" name="position" required>
                <option value="" disabled <?= empty($old['position']) ? 'selected' : '' ?>>Select a role</option>
                <?php foreach ($JOB_TITLES as $title): ?>
                  <option value="<?= e($title) ?>" <?= ($old['position'] ?? '') === $title ? 'selected' : '' ?>><?= e($title) ?></option>
                <?php endforeach; ?>
                <option value="General application" <?= ($old['position'] ?? '') === 'General application' ? 'selected' : '' ?>>General application</option>
              </select>
              <p class="field__error" <?= isset($errors['position']) ? '' : 'hidden' ?>><?= e($errors['position'] ?? '') ?></p>
            </div>
          </div>

          <div class="field field--file<?= $hasErr('resume') ?>">
            <span class="field__label">Résumé <span aria-hidden="true">*</span></span>
            <div class="field__drop" tabindex="0" role="button" aria-controls="c-resume"
                 aria-label="Choose a résumé file or drop one here">
              <span class="field__drop-icon" aria-hidden="true"><i class="fa-solid fa-cloud-arrow-up"></i></span>
              <span class="field__drop-text">Drop your file here or <strong>browse</strong></span>
              <span class="field__drop-hint">File type must be PDF, DOC, DOCX, RTF or TXT · max 5 MB</span>
              <span class="field__file-name" hidden></span>
              <input type="file" id="c-resume" name="resume" required
                     accept=".pdf,.doc,.docx,.rtf,.txt,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
            </div>
            <p class="field__error" <?= isset($errors['resume']) ? '' : 'hidden' ?>><?= e($errors['resume'] ?? '') ?></p>
          </div>

          <div class="field">
            <label class="field__label" for="c-message">Message</label>
            <textarea class="field__control" id="c-message" name="message" rows="4"
                      placeholder="Tell us what you are looking for, and anything about your work that a résumé does not capture."><?= $val('message') ?></textarea>
            <p class="field__hint">Optional, but the applications we remember always have something here.</p>
          </div>

          <button class="btn btn--primary btn--lg btn--block magnetic" type="submit" data-cursor="Send">
            <span class="btn__label">Submit Application</span>
            <span class="btn__arrow" aria-hidden="true">
              <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
          </button>

          <p class="field__hint" style="text-align:center">
            By submitting you agree to our <a class="link-underline" href="<?= e(url('privacy')) ?>">privacy policy</a>.
          </p>
        </form>
      </div>

    </div>
  </div>
</section>

<?php
include __DIR__ . '/components/cooperation.php';
include __DIR__ . '/includes/footer.php';
