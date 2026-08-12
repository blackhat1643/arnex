<?php
/**
 * Animated SVG diagram per capability — each practice gets its own identity.
 * Usage: cap_diagram('agile-transformation');
 */

if (!function_exists('cap_diagram')) {

function cap_diagram(string $slug): void
{
    switch ($slug) {

        /* Agile — an iteration loop with cadence markers. */
        case 'agile-transformation': ?>
            <svg viewBox="0 0 200 200" role="img" aria-label="Diagram of an Agile inspect-and-adapt cycle">
              <circle class="dg-ring" cx="100" cy="100" r="76"/>
              <circle class="dg-ring" cx="100" cy="100" r="52"/>
              <g transform="rotate(-90 100 100)">
                <circle class="dg-arc" cx="100" cy="100" r="76" stroke-dasharray="300 178" opacity=".95">
                  <animateTransform attributeName="transform" type="rotate" from="0 100 100" to="360 100 100" dur="14s" repeatCount="indefinite"/>
                </circle>
                <circle class="dg-arc" cx="100" cy="100" r="52" stroke-dasharray="120 207" opacity=".5">
                  <animateTransform attributeName="transform" type="rotate" from="360 100 100" to="0 100 100" dur="20s" repeatCount="indefinite"/>
                </circle>
              </g>
              <?php foreach ([[100, 24], [154, 62], [154, 138], [100, 176], [46, 138], [46, 62]] as $i => [$x, $y]): ?>
                <circle class="dg-node" cx="<?= $x ?>" cy="<?= $y ?>" r="6">
                  <animate attributeName="r" values="6;8;6" dur="<?= 3 + $i * .3 ?>s" repeatCount="indefinite"/>
                </circle>
              <?php endforeach; ?>
              <circle cx="100" cy="100" r="10" fill="var(--cap-accent, #2563eb)"/>
              <text class="dg-label" x="100" y="128" text-anchor="middle">Inspect · Adapt</text>
            </svg>
        <?php break;

        /* Data & Analytics — raw signal resolving into a trend. */
        case 'data-analytics': ?>
            <svg viewBox="0 0 200 200" role="img" aria-label="Diagram of raw data resolving into an analytic trend">
              <?php for ($i = 0; $i < 16; $i++):
                  $h = 18 + (($i * 37) % 74); ?>
                <rect class="dg-bar" x="<?= 16 + $i * 11 ?>" y="<?= 150 - $h ?>" width="6" height="<?= $h ?>" rx="3"
                      opacity="<?= number_format(0.16 + ($i % 6) * 0.1, 2) ?>">
                  <animate attributeName="height" values="<?= $h ?>;<?= $h + 16 ?>;<?= $h ?>" dur="<?= 3.2 + $i * .13 ?>s" repeatCount="indefinite"/>
                  <animate attributeName="y" values="<?= 150 - $h ?>;<?= 134 - $h ?>;<?= 150 - $h ?>" dur="<?= 3.2 + $i * .13 ?>s" repeatCount="indefinite"/>
                </rect>
              <?php endfor; ?>
              <line class="dg-link" x1="12" y1="150" x2="190" y2="150"/>
              <path class="dg-arc" d="M18 128 C 60 118, 84 96, 112 74 S 164 42, 186 32" fill="none"/>
              <circle class="dg-node" cx="186" cy="32" r="6">
                <animate attributeName="opacity" values="1;.4;1" dur="2.4s" repeatCount="indefinite"/>
              </circle>
              <text class="dg-label" x="12" y="172">Raw data → insight</text>
            </svg>
        <?php break;

        /* Salesforce — a hub with connected clouds. */
        case 'salesforce-crm': ?>
            <svg viewBox="0 0 200 200" role="img" aria-label="Diagram of Salesforce as a connected platform hub">
              <circle class="dg-ring" cx="100" cy="100" r="82" stroke-dasharray="3 6"/>
              <?php $pts = [[100, 30], [162, 66], [162, 134], [100, 170], [38, 134], [38, 66]];
              foreach ($pts as $j => [$x, $y]): ?>
                <line class="dg-link" x1="100" y1="100" x2="<?= $x ?>" y2="<?= $y ?>"/>
                <g>
                  <circle class="dg-node" cx="<?= $x ?>" cy="<?= $y ?>" r="13"/>
                  <circle cx="<?= $x ?>" cy="<?= $y ?>" r="5" fill="var(--cap-accent, #2563eb)" opacity=".75">
                    <animate attributeName="opacity" values=".75;.25;.75" dur="<?= 2.6 + $j * .3 ?>s" repeatCount="indefinite"/>
                  </circle>
                </g>
              <?php endforeach; ?>
              <circle cx="100" cy="100" r="26" fill="#fff" stroke="var(--cap-accent, #2563eb)" stroke-width="2"/>
              <circle cx="100" cy="100" r="26" fill="none" stroke="var(--cap-accent, #2563eb)" stroke-width="1.5" opacity=".5">
                <animate attributeName="r" values="26;40;26" dur="3.6s" repeatCount="indefinite"/>
                <animate attributeName="opacity" values=".5;0;.5" dur="3.6s" repeatCount="indefinite"/>
              </circle>
              <text class="dg-label" x="100" y="104" text-anchor="middle" style="font-size:8px">CRM</text>
            </svg>
        <?php break;

        /* PMO — a delivery plan with milestones and a moving today-line. */
        case 'pmo-suite': ?>
            <svg viewBox="0 0 200 200" role="img" aria-label="Diagram of a delivery plan with milestones">
              <?php $rows = [[26, 30, 96], [56, 58, 76], [86, 26, 118], [116, 84, 70], [146, 48, 100]];
              foreach ($rows as $i => [$y, $x, $w]): ?>
                <line class="dg-link" x1="14" y1="<?= $y + 7 ?>" x2="188" y2="<?= $y + 7 ?>" opacity=".4"/>
                <rect class="dg-bar" x="<?= $x ?>" y="<?= $y ?>" width="<?= $w ?>" height="14" rx="7"
                      opacity="<?= number_format(0.3 + $i * 0.13, 2) ?>">
                  <animate attributeName="x" values="<?= $x ?>;<?= $x + 7 ?>;<?= $x ?>" dur="<?= 4 + $i * .4 ?>s" repeatCount="indefinite"/>
                </rect>
                <circle class="dg-node" cx="<?= $x + $w ?>" cy="<?= $y + 7 ?>" r="5"/>
              <?php endforeach; ?>
              <line x1="140" y1="14" x2="140" y2="174" stroke="var(--cap-accent, #2563eb)" stroke-width="1.6" stroke-dasharray="4 5">
                <animate attributeName="x1" values="112;172;112" dur="8s" repeatCount="indefinite"/>
                <animate attributeName="x2" values="112;172;112" dur="8s" repeatCount="indefinite"/>
              </line>
              <text class="dg-label" x="14" y="190">Scope · Time · Budget</text>
            </svg>
        <?php break;

        /* App & Mobile — a device stack. */
        case 'application-mobile-development': ?>
            <svg viewBox="0 0 200 200" role="img" aria-label="Diagram of applications across devices">
              <rect x="62" y="26" width="76" height="148" rx="14" fill="#fff" stroke="var(--cap-accent, #2563eb)" stroke-width="2"/>
              <rect x="70" y="42" width="60" height="112" rx="6" fill="var(--cap-accent, #2563eb)" opacity=".08"/>
              <?php for ($i = 0; $i < 5; $i++): ?>
                <rect class="dg-bar" x="78" y="<?= 54 + $i * 20 ?>" width="<?= 22 + (($i * 17) % 30) ?>" height="8" rx="4"
                      opacity="<?= number_format(0.25 + $i * 0.14, 2) ?>">
                  <animate attributeName="width" values="<?= 22 + (($i * 17) % 30) ?>;<?= 34 + (($i * 11) % 18) ?>;<?= 22 + (($i * 17) % 30) ?>"
                           dur="<?= 3 + $i * .35 ?>s" repeatCount="indefinite"/>
                </rect>
              <?php endfor; ?>
              <circle cx="100" cy="164" r="4" fill="var(--cap-accent, #2563eb)" opacity=".5"/>
              <?php foreach ([[26, 70], [26, 118], [174, 70], [174, 118]] as $j => [$x, $y]): ?>
                <line class="dg-link" x1="100" y1="100" x2="<?= $x ?>" y2="<?= $y ?>" opacity=".5"/>
                <circle class="dg-node" cx="<?= $x ?>" cy="<?= $y ?>" r="9">
                  <animate attributeName="r" values="9;11;9" dur="<?= 2.8 + $j * .4 ?>s" repeatCount="indefinite"/>
                </circle>
              <?php endforeach; ?>
              <text class="dg-label" x="100" y="192" text-anchor="middle">Android · iOS · Web</text>
            </svg>
        <?php break;

        /* Cyber Security — a layered shield with a scanning sweep. */
        case 'cyber-security': ?>
            <svg viewBox="0 0 200 200" role="img" aria-label="Diagram of layered security assessment">
              <path d="M100 22 L166 50 V104 C166 142 134 166 100 178 C66 166 34 142 34 104 V50 Z"
                    fill="var(--cap-accent, #2563eb)" opacity=".07"/>
              <path d="M100 22 L166 50 V104 C166 142 134 166 100 178 C66 166 34 142 34 104 V50 Z"
                    fill="none" stroke="var(--cap-accent, #2563eb)" stroke-width="2"/>
              <path d="M100 44 L146 63 V104 C146 132 124 150 100 160 C76 150 54 132 54 104 V63 Z"
                    fill="none" stroke="var(--cap-accent, #2563eb)" stroke-width="1.2" opacity=".45"/>
              <path class="dg-arc" d="M76 104 l16 18 34 -40" fill="none" stroke-width="3.4"/>
              <line x1="34" y1="60" x2="166" y2="60" stroke="var(--cap-accent, #2563eb)" stroke-width="1.4" opacity=".7">
                <animate attributeName="y1" values="46;170;46" dur="4.5s" repeatCount="indefinite"/>
                <animate attributeName="y2" values="46;170;46" dur="4.5s" repeatCount="indefinite"/>
                <animate attributeName="opacity" values=".8;.15;.8" dur="4.5s" repeatCount="indefinite"/>
              </line>
              <text class="dg-label" x="100" y="194" text-anchor="middle">Assess · Test · Attest</text>
            </svg>
        <?php break;

        /* Why Arnex — talent on one side, opportunity on the other, matched
           through Arnex in the middle. Dots travel the path to show a match. */
        case 'why-arnex': ?>
            <svg viewBox="0 0 200 200" role="img" aria-label="Diagram of talent being matched to opportunity through Arnex">
              <defs>
                <?php foreach ([0, 1, 2] as $k): $y = 54 + $k * 46; ?>
                  <path id="whyIn<?= $k ?>"  d="M30 <?= $y ?> C 58 <?= $y ?>, 62 100, 82 100"/>
                  <path id="whyOut<?= $k ?>" d="M118 100 C 138 100, 142 <?= $y ?>, 170 <?= $y ?>"/>
                <?php endforeach; ?>
              </defs>

              <?php /* Connectors */ ?>
              <?php foreach ([0, 1, 2] as $k): ?>
                <use href="#whyIn<?= $k ?>"  class="dg-link" fill="none"/>
                <use href="#whyOut<?= $k ?>" class="dg-link" fill="none"/>
              <?php endforeach; ?>

              <?php /* The middle pair is the live match */ ?>
              <use href="#whyIn1"  fill="none" stroke="var(--cap-accent, #2563eb)" stroke-width="2" opacity=".9"/>
              <use href="#whyOut1" fill="none" stroke="var(--cap-accent, #2563eb)" stroke-width="2" opacity=".9"/>

              <?php /* Talent, left */ ?>
              <?php foreach ([0, 1, 2] as $k): $y = 54 + $k * 46; ?>
                <circle class="dg-node" cx="30" cy="<?= $y ?>" r="<?= $k === 1 ? 9 : 7 ?>"/>
                <?php if ($k === 1): ?>
                  <circle cx="30" cy="<?= $y ?>" r="4" fill="var(--cap-accent, #2563eb)"/>
                <?php endif; ?>
              <?php endforeach; ?>

              <?php /* Opportunity, right */ ?>
              <?php foreach ([0, 1, 2] as $k): $y = 54 + $k * 46; ?>
                <rect class="dg-node" x="<?= $k === 1 ? 161 : 163 ?>" y="<?= $y - ($k === 1 ? 9 : 7) ?>"
                      width="<?= $k === 1 ? 18 : 14 ?>" height="<?= $k === 1 ? 18 : 14 ?>" rx="5"/>
                <?php if ($k === 1): ?>
                  <rect x="166" y="<?= $y - 4 ?>" width="8" height="8" rx="2" fill="var(--cap-accent, #2563eb)"/>
                <?php endif; ?>
              <?php endforeach; ?>

              <?php /* Arnex hub */ ?>
              <circle cx="100" cy="100" r="24" fill="none"
                      stroke="var(--cap-accent, #2563eb)" stroke-width="1" stroke-dasharray="3 5" opacity=".5">
                <animateTransform attributeName="transform" type="rotate"
                                  from="0 100 100" to="360 100 100" dur="26s" repeatCount="indefinite"/>
              </circle>
              <circle cx="100" cy="100" r="17" fill="#fff" stroke="var(--cap-accent, #2563eb)" stroke-width="2.4"/>
              <circle cx="100" cy="100" r="17" fill="none" stroke="var(--cap-accent, #2563eb)" stroke-width="1.4" opacity=".5">
                <animate attributeName="r" values="17;30;17" dur="3.8s" repeatCount="indefinite"/>
                <animate attributeName="opacity" values=".5;0;.5" dur="3.8s" repeatCount="indefinite"/>
              </circle>
              <path d="M100 92 L107 108h-3.6L100 100.6 96.6 108H93L100 92Z" fill="var(--cap-accent, #2563eb)"/>

              <?php /* A match travelling through */ ?>
              <circle r="3.2" fill="var(--cap-accent, #2563eb)">
                <animateMotion dur="3.4s" repeatCount="indefinite" keyPoints="0;1" keyTimes="0;1" calcMode="linear">
                  <mpath href="#whyIn1"/>
                </animateMotion>
                <animate attributeName="opacity" values="0;1;1;0" dur="3.4s" repeatCount="indefinite"/>
              </circle>
              <circle r="3.2" fill="var(--cap-accent, #2563eb)">
                <animateMotion dur="3.4s" begin="1.7s" repeatCount="indefinite" keyPoints="0;1" keyTimes="0;1" calcMode="linear">
                  <mpath href="#whyOut1"/>
                </animateMotion>
                <animate attributeName="opacity" values="0;1;1;0" dur="3.4s" begin="1.7s" repeatCount="indefinite"/>
              </circle>

              <?php /* Two labels only — a third in the middle collides at this width. */ ?>
              <text class="dg-label" x="6" y="186">Talent</text>
              <text class="dg-label" x="196" y="186" text-anchor="end">Opportunity</text>
            </svg>
        <?php break;

        /* SAS Clinical — a study pipeline from collection to submission. */
        case 'sas-clinical':
        default: ?>
            <svg viewBox="0 0 200 200" role="img" aria-label="Diagram of a clinical data pipeline">
              <?php $stages = ['SETUP', 'CONDUCT', 'CLOSEOUT'];
              foreach ($stages as $i => $label):
                  $y = 36 + $i * 46; ?>
                <rect x="24" y="<?= $y - 16 ?>" width="152" height="32" rx="10"
                      fill="var(--cap-accent, #2563eb)" opacity="<?= number_format(0.07 + $i * 0.05, 2) ?>"/>
                <rect x="24" y="<?= $y - 16 ?>" width="152" height="32" rx="10"
                      fill="none" stroke="var(--cap-accent, #2563eb)" stroke-width="1.2" opacity=".5"/>
                <circle class="dg-node" cx="44" cy="<?= $y ?>" r="6">
                  <animate attributeName="opacity" values="1;.35;1" dur="<?= 2.6 + $i * .5 ?>s" repeatCount="indefinite"/>
                </circle>
                <text class="dg-label" x="62" y="<?= $y + 3 ?>"><?= $label ?></text>
                <?php if ($i < 2): ?>
                  <line class="dg-link" x1="100" y1="<?= $y + 16 ?>" x2="100" y2="<?= $y + 36 ?>"/>
                  <path d="M96 <?= $y + 32 ?> l4 5 4 -5" fill="none" stroke="var(--cap-accent, #2563eb)" stroke-width="1.6" stroke-linecap="round"/>
                <?php endif; ?>
              <?php endforeach; ?>
              <?php /* Submission outputs sit clear of the stage boxes above. */ ?>
              <?php for ($i = 0; $i < 9; $i++): $h = 10 + ($i * 13) % 24; ?>
                <rect class="dg-bar" x="<?= 30 + $i * 17 ?>" y="<?= 182 - $h ?>"
                      width="9" height="<?= $h ?>" rx="3" opacity="<?= number_format(0.2 + ($i % 5) * 0.13, 2) ?>"/>
              <?php endfor; ?>
              <line class="dg-link" x1="26" y1="182" x2="186" y2="182"/>
              <text class="dg-label" x="186" y="196" text-anchor="end">SDTM · ADaM · TLF</text>
            </svg>
        <?php break;
    }
}

}
