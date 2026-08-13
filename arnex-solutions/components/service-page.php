<?php
/**
 * Shared body of a service page.
 *
 * Each of the seven services has its own file under /services/ — its own URL,
 * title, description and schema — and they all include this to render the four
 * sections. Expects $SERVICE (one entry of $CAPABILITIES) to be set by the
 * caller; everything else is derived from it.
 *
 *   1  Hero / intro
 *   2  About the service
 *   3  Success story   — only when a case study exists for this service
 *   4  Ready to partner — CTA through to the contact form
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/cap-diagram.php';

if (empty($SERVICE)) {
    http_response_code(500);
    exit('service-page.php included without $SERVICE');
}

$service     = $SERVICE;
$serviceName = plain($service['name']);
$cases       = service_cases($service);

/* Deep-links the contact form's service picker to this service. */
$contactHref = url('contact') . '?service=' . rawurlencode($serviceName);

$PAGE_ID    = 'services';
$PAGE_TITLE = $serviceName . ' — Services | ' . SITE_NAME;
$PAGE_DESC  = plain($service['lede']);
/* Every service shares $PAGE_ID, so the canonical URL has to be stated. */
$PAGE_URL   = SITE_URL . service_url($service['slug']);

$PAGE_SCHEMA = [
    '@context'    => 'https://schema.org',
    '@type'       => 'Service',
    'name'        => $serviceName,
    'description' => plain($service['lede']),
    'url'         => SITE_URL . service_url($service['slug']),
    'provider'    => ['@type' => 'Organization', 'name' => SITE_LEGAL],
    'areaServed'  => 'Worldwide',
];

/* Section 4 copy. The per-service line already reads as a partnership ask. */
$coopHeading = 'Ready to partner with';
$coopAccent  = SITE_NAME . '?';
$coopSub     = plain($service['cta']);

include __DIR__ . '/../includes/header.php';
?>

<!-- ── 1 · Hero / intro ────────────────────────────────────────────────── -->
<section class="phero" data-phero>
  <span class="phero__glow" aria-hidden="true"></span>
  <div class="container phero__inner">
    <div class="breadcrumb" data-phero-eyebrow>
      <a href="<?= e(url('home')) ?>">Home</a><span>/</span>
      <a href="<?= e(url('services')) ?>">Services</a><span>/</span>
      <span><?= raw($service['short']) ?></span>
    </div>

    <h1 class="phero__title">
      <span class="line"><span><?= raw($service['name']) ?></span></span>
    </h1>

    <p class="phero__sub" data-phero-item><?= raw($service['lede']) ?></p>

    <div class="chips" data-phero-item style="margin-top:.4rem">
      <?php foreach ($service['nodes'] as $node): ?>
        <span class="tag tag--plain"
              style="border-color: color-mix(in srgb, <?= e($service['accent']) ?> 30%, transparent); color: <?= e($service['accent']) ?>"><?= raw($node) ?></span>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ── 2 · About the service ───────────────────────────────────────────── -->
<section class="section-dock">
  <div class="container">
    <article class="cap" id="<?= e($service['slug']) ?>" style="--cap-accent: <?= e($service['accent']) ?>">
    <div class="cap__grid">

      <div class="cap__copy">
        <div class="cap__head">
          <span class="cap__icon" aria-hidden="true"><i class="<?= e($service['icon']) ?>"></i></span>
          <span class="cap__num" aria-hidden="true"><?= e($service['num']) ?></span>
        </div>

        <p class="cap__meta" data-reveal="up"><?= e($service['meta']) ?></p>
        <h2 class="cap__title" data-split="lines">What we do</h2>

        <ul class="questions" data-reveal-stagger data-stagger="0.08">
          <?php foreach ($service['questions'] as $q): ?>
            <li><?= e($q) ?></li>
          <?php endforeach; ?>
        </ul>

        <div class="cap__body" data-reveal="up" data-delay="0.08">
          <?php foreach ($service['body'] as $para): ?>
            <p><?= raw($para) ?></p>
          <?php endforeach; ?>
        </div>

        <?php if (!empty($service['points'])): ?>
          <?php if (!empty($service['listTitle'])): ?>
            <p class="cap__listtitle" data-reveal="up"><?= raw($service['listTitle']) ?></p>
          <?php endif; ?>
          <ul class="ticks" data-reveal-stagger data-stagger="0.05">
            <?php foreach ($service['points'] as $point): ?>
              <li><i class="fa-solid fa-check" aria-hidden="true"></i><span><?= raw($point) ?></span></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <div class="cap__foot" data-reveal="up" data-delay="0.1">
          <a class="btn btn--primary magnetic" href="<?= e($contactHref) ?>" data-cursor="Contact">
            <span class="btn__label">Contact Us</span>
            <span class="btn__arrow" aria-hidden="true">
              <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
          </a>
          <p class="muted" style="font-size:.9rem;max-width:34ch"><?= raw($service['cta']) ?></p>
        </div>
      </div>

      <aside class="cap__aside">
        <div class="split__visual" style="aspect-ratio:1/.9" data-reveal="scale">
          <span class="split__visual-grid" aria-hidden="true"></span>
          <span class="split__visual-glow" aria-hidden="true"
                style="background: radial-gradient(circle, color-mix(in srgb, <?= e($service['accent']) ?> 22%, transparent), transparent 66%)"></span>
          <div class="split__diagram"><?php cap_diagram($service['slug']); ?></div>
        </div>

        <div class="statcard" data-reveal="up" data-delay="0.08">
          <span class="statcard__value"><?= e($service['stat']['value']) ?></span>
          <span class="statcard__label"><?= e($service['stat']['label']) ?></span>
        </div>

        <?php if (!empty($service['stat2'])): ?>
          <div class="statcard" data-reveal="up" data-delay="0.12"
               style="background:#fff;border-color:var(--line)">
            <span class="statcard__value" style="font-size:clamp(1.5rem,2.4vw,2rem)"><?= e($service['stat2']['value']) ?></span>
            <span class="statcard__label"><?= e($service['stat2']['label']) ?></span>
          </div>
        <?php endif; ?>
      </aside>

    </div>

    <?php /* ── Service-specific extras ────────────────────────────────── */ ?>

    <?php if (!empty($service['tabs'])): ?>
      <div class="tabs" data-tabs style="margin-top:clamp(2rem,4vw,3rem)">
        <h3 style="font-size:clamp(1.25rem,2vw,1.7rem)" data-reveal="up">Our Services</h3>
        <p class="muted" data-reveal="up" data-delay="0.05">We utilize multiple technologies to facilitate your business growth.</p>
        <div class="tabs__list" role="tablist" aria-label="Salesforce services" data-reveal="up" data-delay="0.08">
          <?php foreach ($service['tabs'] as $i => $tab): ?>
            <button class="tabs__btn<?= $i === 0 ? ' is-active' : '' ?>" type="button" role="tab"
                    id="sf-tab-<?= $i ?>" aria-controls="sf-panel-<?= $i ?>"
                    aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" tabindex="<?= $i === 0 ? '0' : '-1' ?>"
                    data-cursor="Select"><?= raw($tab['title']) ?></button>
          <?php endforeach; ?>
        </div>
        <div class="tabs__panels">
          <?php foreach ($service['tabs'] as $i => $tab): ?>
            <div class="tabs__panel<?= $i === 0 ? ' is-active' : '' ?>" id="sf-panel-<?= $i ?>"
                 role="tabpanel" aria-labelledby="sf-tab-<?= $i ?>" aria-hidden="<?= $i === 0 ? 'false' : 'true' ?>">
              <p style="max-width:70ch"><?= raw($tab['body']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <?php if (!empty($service['models'])): ?>
      <div style="margin-top:clamp(2rem,4vw,3rem);display:grid;gap:1.2rem">
        <h3 style="font-size:clamp(1.25rem,2vw,1.7rem)" data-reveal="up">Ways to partner with us</h3>
        <div class="subgrid" data-reveal-stagger data-stagger="0.07">
          <?php foreach ($service['models'] as $m): ?>
            <div class="subcard">
              <h4 class="subcard__title"><?= raw($m['title']) ?></h4>
              <p class="subcard__text"><?= raw($m['body']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <?php if (!empty($service['platforms'])): ?>
      <div style="margin-top:clamp(2rem,4vw,3rem);display:grid;gap:1.2rem">
        <h3 style="font-size:clamp(1.25rem,2vw,1.7rem)" data-reveal="up">Platforms we build on</h3>
        <div class="subgrid" data-reveal-stagger data-stagger="0.07">
          <?php foreach ($service['platforms'] as $p): ?>
            <div class="subcard">
              <span class="subcard__icon" aria-hidden="true"><i class="<?= e($p['icon']) ?>"></i></span>
              <h4 class="subcard__title"><?= e($p['name']) ?></h4>
              <p class="subcard__text"><?= e($p['body']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <?php if (!empty($service['pillars'])): ?>
      <div style="margin-top:clamp(2rem,4vw,3rem);display:grid;gap:1.2rem">
        <h3 style="font-size:clamp(1.25rem,2vw,1.7rem)" data-reveal="up">Cybersecurity services</h3>
        <div class="subgrid" data-reveal-stagger data-stagger="0.07">
          <?php foreach ($service['pillars'] as $p): ?>
            <div class="subcard">
              <span class="subcard__icon" aria-hidden="true"><i class="<?= e($p['icon']) ?>"></i></span>
              <h4 class="subcard__title"><?= raw($p['title']) ?></h4>
              <p class="subcard__text"><?= raw($p['body']) ?></p>
              <a class="arrow-link" style="margin-top:.3rem;font-size:.84rem"
                 href="<?= e($contactHref) ?>" data-cursor="Talk">
                <span><?= raw($p['cta']) ?></span>
                <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </a>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <?php if (!empty($service['process'])): ?>
      <div style="margin-top:clamp(2rem,4vw,3rem);display:grid;gap:1.4rem;max-width:960px">
        <h3 style="font-size:clamp(1.25rem,2vw,1.7rem)" data-reveal="up">A quick look at our process</h3>
        <div class="process" data-process>
          <span class="process__rail" aria-hidden="true"><span class="process__rail-fill"></span></span>
          <?php foreach ($service['process'] as $step): ?>
            <div class="process__step">
              <span class="process__marker" aria-hidden="true"><?= e($step['num']) ?></span>
              <div class="process__body">
                <h4 class="process__title"><?= raw($step['title']) ?></h4>
                <p class="process__text"><?= raw($step['body']) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <?php if (!empty($service['talent'])): ?>
      <div style="margin-top:clamp(1.8rem,3.4vw,2.6rem);display:grid;gap:1rem" data-reveal="up">
        <h3 style="font-size:1.1rem">Our pool of talent includes</h3>
        <div class="chips">
          <?php foreach ($service['talent'] as $t): ?>
            <span class="tag tag--plain"><?= e($t) ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <?php if (!empty($service['roles'])): ?>
      <div style="margin-top:clamp(1.8rem,3.4vw,2.6rem);display:grid;gap:1rem" data-reveal="up">
        <h3 style="font-size:1.1rem">Clinical workforce solutions — Arnex is a specialist in</h3>
        <div class="chips">
          <?php foreach ($service['roles'] as $role): ?>
            <span class="tag tag--plain"><?= e($role) ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <?php if (!empty($service['streams'])): ?>
      <div style="margin-top:clamp(2rem,4vw,3rem)">
        <?php foreach ($service['streams'] as $stream): ?>
          <section class="stream">
            <h3 class="stream__title" data-reveal="up"><?= raw($stream['title']) ?></h3>
            <p class="stream__lede" data-reveal="up" data-delay="0.04"><?= raw($stream['lede']) ?></p>
            <p class="stream__text" data-reveal="up" data-delay="0.08"><?= raw($stream['body']) ?></p>
            <div class="stream__groups" data-reveal-stagger data-stagger="0.07">
              <?php foreach ($stream['groups'] as $group): ?>
                <div class="stream__group">
                  <p class="stream__group-title"><?= raw($group['title']) ?></p>
                  <ul class="stream__list">
                    <?php foreach ($group['items'] as $item): ?>
                      <li><span><?= raw($item) ?></span></li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              <?php endforeach; ?>
            </div>
          </section>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    </article>
  </div>
</section>

<?php if ($cases): /* ── 3 · Success story — only when there is one ────── */ ?>
<section class="section section--soft" id="success-story" aria-labelledby="ss-title">
  <div class="container">
    <div class="section-head section-head--split">
      <div>
        <p class="eyebrow eyebrow--line" data-reveal="up"><span class="eyebrow__dot"></span>Success Story</p>
        <h2 class="section-head__title" id="ss-title" data-split="lines">
          This work, in practice.
        </h2>
      </div>
      <div class="section-head__aside">
        <p class="lead" data-reveal="up" data-delay="0.1">
          A walk through the problem, the approach we took, and what changed for the
          client afterwards.
        </p>
        <a class="arrow-link" href="<?= e(url('resources')) ?>" data-cursor="Resources">
          <span>View all resources</span>
          <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
      </div>
    </div>

    <div class="editorial-list" data-reveal-stagger data-stagger="0.09">
      <?php foreach ($cases as $c): ?>
        <a class="erow" href="<?= e(media($c['file'])) ?>" style="--erow-accent: <?= e($c['accent']) ?>" data-cursor="Read">
          <span class="erow__num"><?= e($c['num']) ?></span>

          <span class="erow__main">
            <span class="erow__meta">
              <span class="erow__topic"><?= e($c['topic']) ?></span>
              <span class="erow__dot" aria-hidden="true"></span>
              <span>Case study</span>
              <span class="erow__dot" aria-hidden="true"></span>
              <span>PDF</span>
            </span>
            <span class="erow__title"><?= e($c['title']) ?></span>
            <span class="erow__excerpt"><?= e($c['body']) ?></span>
          </span>

          <span class="erow__thumb">
            <img src="<?= e(media($c['image'])) ?>" alt="" loading="lazy" decoding="async" width="340" height="255">
          </span>

          <span class="erow__go" aria-hidden="true">
            <svg viewBox="0 0 16 16" fill="none"><path d="M2 8h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
/* ── 4 · Ready to partner ─────────────────────────────────────────────── */
include __DIR__ . '/cooperation.php';
include __DIR__ . '/../includes/footer.php';
