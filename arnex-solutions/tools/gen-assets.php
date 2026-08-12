<?php
/**
 * One-off generator for the site's SVG artwork (light theme).
 * Deterministic — re-running produces byte-identical files.
 * Run:  php tools/gen-assets.php
 */

declare(strict_types=1);

/* Required up front: config opens a session, which needs to happen before this
   script echoes its first "wrote …" line. Capability names and accents for the
   About artwork are read from it, so the plates never drift from the site copy. */
require_once dirname(__DIR__) . '/includes/config.php';

$out = dirname(__DIR__) . '/assets/images';
if (!is_dir($out)) { mkdir($out, 0775, true); }

function rnd(int &$seed, int $min, int $max): int
{
    $seed = ($seed * 1103515245 + 12345) & 0x7FFFFFFF;
    return $min + ($seed % max(1, $max - $min + 1));
}

function put(string $path, string $svg): void
{
    file_put_contents($path, $svg);
    echo 'wrote ' . basename($path) . PHP_EOL;
}

/* ------------------------------------------------------------------ Brand */

$logo = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="64" height="64">
  <defs>
    <linearGradient id="g" x1="6" y1="6" x2="58" y2="58" gradientUnits="userSpaceOnUse">
      <stop stop-color="#06B6D4"/><stop offset=".5" stop-color="#2563EB"/><stop offset="1" stop-color="#7C3AED"/>
    </linearGradient>
  </defs>
  <rect x="2" y="2" width="60" height="60" rx="17" fill="url(#g)"/>
  <path d="M32 15 L47 47h-8.1L32 32.4 25.1 47H17L32 15Z" fill="#fff"/>
  <circle cx="32" cy="42.5" r="4.6" fill="url(#g)" stroke="#fff" stroke-width="2.4"/>
</svg>
SVG;
put($out . '/logo-mark.svg', $logo);

$favicon = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" width="32" height="32">
  <defs>
    <linearGradient id="g" x1="3" y1="3" x2="29" y2="29" gradientUnits="userSpaceOnUse">
      <stop stop-color="#06B6D4"/><stop offset=".5" stop-color="#2563EB"/><stop offset="1" stop-color="#7C3AED"/>
    </linearGradient>
  </defs>
  <rect width="32" height="32" rx="8" fill="url(#g)"/>
  <path d="M16 7 L23.5 23h-4L16 15.8 12.5 23h-4L16 7Z" fill="#fff"/>
  <circle cx="16" cy="21" r="2.3" fill="url(#g)" stroke="#fff" stroke-width="1.3"/>
</svg>
SVG;
put($out . '/favicon.svg', $favicon);

/* --------------------------------------------------------------- OG image */

$seed = 11;
$dots = '';
for ($i = 0; $i < 64; $i++) {
    $dots .= sprintf('<circle cx="%d" cy="%d" r="%d" fill="#2563EB" opacity="%.2f"/>',
        rnd($seed, 0, 1200), rnd($seed, 0, 630), rnd($seed, 1, 3), rnd($seed, 10, 34) / 100);
}

$og = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 630" width="1200" height="630">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1200" y2="630" gradientUnits="userSpaceOnUse">
      <stop stop-color="#FFFFFF"/><stop offset=".6" stop-color="#F5F8FD"/><stop offset="1" stop-color="#EEF4FF"/>
    </linearGradient>
    <radialGradient id="orbA" cx="0" cy="0" r="1" gradientTransform="translate(960 120) scale(420)">
      <stop stop-color="#2563EB" stop-opacity=".2"/><stop offset="1" stop-color="#2563EB" stop-opacity="0"/>
    </radialGradient>
    <radialGradient id="orbB" cx="0" cy="0" r="1" gradientTransform="translate(160 570) scale(380)">
      <stop stop-color="#7C3AED" stop-opacity=".17"/><stop offset="1" stop-color="#7C3AED" stop-opacity="0"/>
    </radialGradient>
    <linearGradient id="txt" x1="80" y1="0" x2="900" y2="0" gradientUnits="userSpaceOnUse">
      <stop stop-color="#0891B2"/><stop offset=".45" stop-color="#2563EB"/><stop offset="1" stop-color="#7C3AED"/>
    </linearGradient>
    <linearGradient id="mark" x1="80" y1="80" x2="140" y2="140" gradientUnits="userSpaceOnUse">
      <stop stop-color="#06B6D4"/><stop offset=".5" stop-color="#2563EB"/><stop offset="1" stop-color="#7C3AED"/>
    </linearGradient>
    <pattern id="grid" width="48" height="48" patternUnits="userSpaceOnUse">
      <path d="M48 0H0v48" fill="none" stroke="#0F172A" stroke-opacity=".05" stroke-width="1"/>
    </pattern>
  </defs>

  <rect width="1200" height="630" fill="url(#bg)"/>
  <rect width="1200" height="630" fill="url(#grid)"/>
  <rect width="1200" height="630" fill="url(#orbA)"/>
  <rect width="1200" height="630" fill="url(#orbB)"/>
  {$dots}

  <g transform="translate(80 78)">
    <rect width="58" height="58" rx="16" fill="url(#mark)"/>
    <path d="M29 13 L42.5 42h-7.3L29 28.6 22.8 42H15.5L29 13Z" fill="#fff"/>
    <text x="76" y="27" font-family="Sora, Segoe UI, sans-serif" font-size="26" font-weight="700" letter-spacing="-1" fill="#0B1220">Arnex</text>
    <text x="76" y="48" font-family="JetBrains Mono, monospace" font-size="12" letter-spacing="5" fill="#8792A8">SOLUTIONS</text>
  </g>

  <text x="80" y="290" font-family="Sora, Segoe UI, sans-serif" font-size="66" font-weight="600" letter-spacing="-3" fill="#0B1220">We help you to invent</text>
  <text x="80" y="368" font-family="Sora, Segoe UI, sans-serif" font-size="66" font-weight="600" letter-spacing="-3" fill="#0B1220">the future by</text>
  <text x="80" y="446" font-family="Sora, Segoe UI, sans-serif" font-size="66" font-weight="600" letter-spacing="-3" fill="url(#txt)">Delivering Innovations</text>

  <text x="80" y="536" font-family="JetBrains Mono, monospace" font-size="16" letter-spacing="4" fill="#5A6782">AGILE  ·  DATA  ·  SALESFORCE  ·  PMO  ·  MOBILE  ·  SECURITY  ·  SAS CLINICAL</text>
  <rect x="80" y="562" width="140" height="4" rx="2" fill="url(#txt)"/>
</svg>
SVG;
put($out . '/og-image.svg', $og);

/* --------------------------------------------------- Case study artwork */

$cases = [
    ['#0E7490', '#06B6D4', 'architecture'],
    ['#2563EB', '#06B6D4', 'bars'],
    ['#7C3AED', '#2563EB', 'loop'],
];

foreach ($cases as $i => [$c1, $c2, $style]) {
    $n    = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
    $seed = 2000 + $i * 53;
    $art  = '';

    if ($style === 'architecture') {
        /* Layered data platform: sources → pipeline → warehouse */
        for ($row = 0; $row < 3; $row++) {
            $y = 96 + $row * 78;
            $art .= sprintf('<rect x="%d" y="%d" width="%d" height="46" rx="12" fill="%s" fill-opacity="%.2f" stroke="%s" stroke-opacity=".45"/>',
                90 + $row * 26, $y - 23, 460 - $row * 52, $c1, 0.08 + $row * 0.05, $c1);
            for ($k = 0; $k < 4 - $row; $k++) {
                $art .= sprintf('<circle cx="%d" cy="%d" r="6" fill="%s" opacity="%.2f"/>',
                    130 + $row * 26 + $k * 96, $y, $c2, 0.5 + $k * 0.12);
            }
            if ($row < 2) {
                $art .= sprintf('<path d="M320 %d v14" stroke="%s" stroke-width="2" stroke-linecap="round" opacity=".5"/>', $y + 23, $c1);
            }
        }
    } elseif ($style === 'bars') {
        /* BI dashboard: a bar series with a trend overlay */
        for ($k = 0; $k < 13; $k++) {
            $h = 26 + (($k * 41) % 116);
            $art .= sprintf('<rect x="%d" y="%d" width="20" height="%d" rx="6" fill="%s" opacity="%.2f"/>',
                72 + $k * 38, 312 - $h, $h, $k % 3 ? $c1 : $c2, 0.2 + ($k % 5) * 0.14);
        }
        $art .= sprintf('<path d="M82 250 C 160 232, 220 196, 300 168 S 452 118, 546 92" fill="none" stroke="%s" stroke-width="3.5" stroke-linecap="round" opacity=".85"/>', $c2);
        $art .= sprintf('<circle cx="546" cy="92" r="8" fill="#fff" stroke="%s" stroke-width="3"/>', $c2);
        $art .= '<line x1="60" y1="312" x2="580" y2="312" stroke="#0F172A" stroke-opacity=".12" stroke-width="1.5"/>';
    } else {
        /* Agile: nested iteration rings with cadence markers */
        $art .= sprintf('<circle cx="320" cy="200" r="126" fill="none" stroke="#0F172A" stroke-opacity=".1" stroke-width="1.5"/>');
        $art .= sprintf('<circle cx="320" cy="200" r="84" fill="none" stroke="#0F172A" stroke-opacity=".08" stroke-width="1.5"/>');
        $art .= sprintf('<circle cx="320" cy="200" r="126" fill="none" stroke="%s" stroke-width="4" stroke-linecap="round" stroke-dasharray="500 292" transform="rotate(-90 320 200)"/>', $c1);
        $art .= sprintf('<circle cx="320" cy="200" r="84" fill="none" stroke="%s" stroke-width="3" stroke-linecap="round" stroke-dasharray="230 298" transform="rotate(-90 320 200)" opacity=".65"/>', $c2);
        for ($k = 0; $k < 6; $k++) {
            $a = deg2rad(-90 + $k * 60);
            $art .= sprintf('<circle cx="%.1f" cy="%.1f" r="9" fill="#fff" stroke="%s" stroke-width="3"/>',
                320 + 126 * cos($a), 200 + 126 * sin($a), $k % 2 ? $c2 : $c1);
        }
        $art .= sprintf('<circle cx="320" cy="200" r="18" fill="%s" opacity=".9"/>', $c1);
    }

    $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 400" width="640" height="400">
  <defs>
    <linearGradient id="b{$n}" x1="0" y1="0" x2="640" y2="400" gradientUnits="userSpaceOnUse">
      <stop stop-color="#FFFFFF"/><stop offset="1" stop-color="#F1F6FD"/>
    </linearGradient>
    <radialGradient id="o{$n}" cx="0" cy="0" r="1" gradientTransform="translate(520 60) scale(300)">
      <stop stop-color="{$c1}" stop-opacity=".16"/><stop offset="1" stop-color="{$c1}" stop-opacity="0"/>
    </radialGradient>
    <radialGradient id="p{$n}" cx="0" cy="0" r="1" gradientTransform="translate(100 350) scale(260)">
      <stop stop-color="{$c2}" stop-opacity=".14"/><stop offset="1" stop-color="{$c2}" stop-opacity="0"/>
    </radialGradient>
    <pattern id="g{$n}" width="32" height="32" patternUnits="userSpaceOnUse">
      <path d="M32 0H0v32" fill="none" stroke="#0F172A" stroke-opacity=".05" stroke-width="1"/>
    </pattern>
  </defs>
  <rect width="640" height="400" fill="url(#b{$n})"/>
  <rect width="640" height="400" fill="url(#g{$n})"/>
  <rect width="640" height="400" fill="url(#o{$n})"/>
  <rect width="640" height="400" fill="url(#p{$n})"/>
  <g>{$art}</g>
  <text x="34" y="368" font-family="JetBrains Mono, monospace" font-size="14" letter-spacing="4" fill="#0F172A" fill-opacity=".3">{$n}</text>
</svg>
SVG;
    put($out . '/case-' . $n . '.svg', $svg);
}

/* ------------------------------------------------------ About page artwork */

$aboutOut = $out . '/about';
if (!is_dir($aboutOut)) { mkdir($aboutOut, 0775, true); }

/** Shared plate chrome: paper ground, hairline grid, two accent glows. */
function plate(string $uid, int $w, int $h, string $c1, string $c2, string $art, int $grid = 36): string
{
    $gx = (int) ($w * 0.82); $gy = (int) ($h * 0.16); $gr = (int) ($w * 0.52);
    $hx = (int) ($w * 0.14); $hy = (int) ($h * 0.88); $hr = (int) ($w * 0.45);

    return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {$w} {$h}" width="{$w}" height="{$h}" role="img">
  <defs>
    <linearGradient id="bg{$uid}" x1="0" y1="0" x2="{$w}" y2="{$h}" gradientUnits="userSpaceOnUse">
      <stop stop-color="#FFFFFF"/><stop offset=".62" stop-color="#F7FAFE"/><stop offset="1" stop-color="#EEF4FF"/>
    </linearGradient>
    <radialGradient id="ga{$uid}" cx="0" cy="0" r="1" gradientTransform="translate({$gx} {$gy}) scale({$gr})">
      <stop stop-color="{$c1}" stop-opacity=".20"/><stop offset="1" stop-color="{$c1}" stop-opacity="0"/>
    </radialGradient>
    <radialGradient id="gb{$uid}" cx="0" cy="0" r="1" gradientTransform="translate({$hx} {$hy}) scale({$hr})">
      <stop stop-color="{$c2}" stop-opacity=".16"/><stop offset="1" stop-color="{$c2}" stop-opacity="0"/>
    </radialGradient>
    <pattern id="gr{$uid}" width="{$grid}" height="{$grid}" patternUnits="userSpaceOnUse">
      <path d="M{$grid} 0H0v{$grid}" fill="none" stroke="#0F172A" stroke-opacity=".05" stroke-width="1"/>
    </pattern>
  </defs>
  <rect width="{$w}" height="{$h}" fill="url(#bg{$uid})"/>
  <rect width="{$w}" height="{$h}" fill="url(#gr{$uid})"/>
  <rect width="{$w}" height="{$h}" fill="url(#ga{$uid})"/>
  <rect width="{$w}" height="{$h}" fill="url(#gb{$uid})"/>
  {$art}
</svg>
SVG;
}

/** Motif per capability — each plate has to read as its own practice. */
function cap_art(string $slug, string $c1, string $c2): string
{
    $a = '';

    switch ($slug) {
        /* Agile — nested iteration rings with cadence markers. */
        case 'agile-transformation':
            $a .= sprintf('<circle cx="360" cy="196" r="128" fill="none" stroke="#0F172A" stroke-opacity=".09" stroke-width="1.5"/>');
            $a .= sprintf('<circle cx="360" cy="196" r="86" fill="none" stroke="#0F172A" stroke-opacity=".07" stroke-width="1.5"/>');
            $a .= sprintf('<circle cx="360" cy="196" r="128" fill="none" stroke="%s" stroke-width="5" stroke-linecap="round" stroke-dasharray="508 296" transform="rotate(-90 360 196)"/>', $c1);
            $a .= sprintf('<circle cx="360" cy="196" r="86" fill="none" stroke="%s" stroke-width="3.5" stroke-linecap="round" stroke-dasharray="236 305" transform="rotate(-90 360 196)" opacity=".6"/>', $c2);
            for ($k = 0; $k < 6; $k++) {
                $ang = deg2rad(-90 + $k * 60);
                $a .= sprintf('<circle cx="%.1f" cy="%.1f" r="10" fill="#fff" stroke="%s" stroke-width="3.2"/>',
                    360 + 128 * cos($ang), 196 + 128 * sin($ang), $k % 2 ? $c2 : $c1);
            }
            $a .= sprintf('<circle cx="360" cy="196" r="20" fill="%s" opacity=".92"/>', $c1);
            break;

        /* Data — a bar series resolving into a trend. */
        case 'data-analytics':
            for ($k = 0; $k < 15; $k++) {
                $hgt = 30 + (($k * 43) % 128);
                $a .= sprintf('<rect x="%d" y="%d" width="22" height="%d" rx="7" fill="%s" opacity="%.2f"/>',
                    76 + $k * 40, 306 - $hgt, $hgt, $k % 3 ? $c1 : $c2, 0.18 + ($k % 5) * 0.14);
            }
            $a .= '<line x1="60" y1="306" x2="664" y2="306" stroke="#0F172A" stroke-opacity=".12" stroke-width="1.5"/>';
            /* Ends short of the index label in the top-right corner. */
            $a .= sprintf('<path d="M88 252 C 180 234, 250 196, 344 170 S 520 124, 612 106" fill="none" stroke="%s" stroke-width="4" stroke-linecap="round" opacity=".9"/>', $c2);
            $a .= sprintf('<circle cx="612" cy="106" r="9" fill="#fff" stroke="%s" stroke-width="3.4"/>', $c2);
            break;

        /* Salesforce — records orbiting a single customer core. */
        case 'salesforce-crm':
            $a .= sprintf('<circle cx="360" cy="192" r="132" fill="none" stroke="#0F172A" stroke-opacity=".08" stroke-width="1.5" stroke-dasharray="3 8"/>');
            for ($k = 0; $k < 6; $k++) {
                $ang = deg2rad(-90 + $k * 60);
                $x = 360 + 132 * cos($ang); $y = 192 + 132 * sin($ang);
                $a .= sprintf('<line x1="360" y1="192" x2="%.1f" y2="%.1f" stroke="%s" stroke-opacity=".35" stroke-width="1.6"/>', $x, $y, $c1);
                $a .= sprintf('<rect x="%.1f" y="%.1f" width="66" height="42" rx="11" fill="#fff" stroke="%s" stroke-opacity=".5" stroke-width="1.6"/>', $x - 33, $y - 21, $c1);
                $a .= sprintf('<rect x="%.1f" y="%.1f" width="34" height="5" rx="2.5" fill="%s" opacity=".55"/>', $x - 22, $y - 9, $c2);
                $a .= sprintf('<rect x="%.1f" y="%.1f" width="22" height="5" rx="2.5" fill="%s" opacity=".3"/>', $x - 22, $y + 3, $c1);
            }
            $a .= sprintf('<circle cx="360" cy="192" r="42" fill="%s" opacity=".12"/>', $c1);
            $a .= sprintf('<circle cx="360" cy="192" r="28" fill="%s"/>', $c1);
            /* Concentric mark rather than a figure — the centre is the record,
               and stock person glyphs are the clipart tell we are avoiding. */
            $a .= '<circle cx="360" cy="192" r="11" fill="none" stroke="#fff" stroke-width="2.6"/>';
            $a .= '<circle cx="360" cy="192" r="3.6" fill="#fff"/>';
            break;

        /* PMO — a delivery plan as a gantt with a today marker. */
        case 'pmo-suite':
            for ($row = 0; $row < 6; $row++) {
                $y = 78 + $row * 42;
                $x = 96 + (($row * 71) % 150);
                $wid = 150 + (($row * 97) % 250);
                $a .= sprintf('<rect x="72" y="%d" width="%d" height="26" rx="8" fill="#0F172A" fill-opacity=".035"/>', $y, 560);
                $a .= sprintf('<rect x="%d" y="%d" width="%d" height="26" rx="8" fill="%s" opacity="%.2f"/>',
                    $x, $y, $wid, $row % 2 ? $c2 : $c1, 0.42 + $row * 0.08);
                $a .= sprintf('<circle cx="%d" cy="%d" r="5" fill="#fff" stroke="%s" stroke-width="2.4"/>', $x + $wid, $y + 13, $c1);
            }
            $a .= sprintf('<line x1="408" y1="60" x2="408" y2="352" stroke="%s" stroke-width="2" stroke-dasharray="5 6" opacity=".7"/>', $c2);
            $a .= sprintf('<circle cx="408" cy="60" r="6" fill="%s"/>', $c2);
            break;

        /* Application & mobile — one product across three surfaces. */
        case 'application-mobile-development':
            $a .= sprintf('<rect x="86" y="96" width="250" height="184" rx="16" fill="#fff" stroke="%s" stroke-opacity=".45" stroke-width="2"/>', $c1);
            $a .= sprintf('<rect x="86" y="96" width="250" height="30" rx="16" fill="%s" opacity=".14"/>', $c1);
            $a .= '<circle cx="106" cy="111" r="4" fill="#0F172A" fill-opacity=".2"/><circle cx="120" cy="111" r="4" fill="#0F172A" fill-opacity=".2"/><circle cx="134" cy="111" r="4" fill="#0F172A" fill-opacity=".2"/>';
            for ($k = 0; $k < 4; $k++) {
                $a .= sprintf('<rect x="106" y="%d" width="%d" height="9" rx="4.5" fill="%s" opacity="%.2f"/>', 148 + $k * 26, 210 - $k * 34, $c2, 0.5 - $k * 0.09);
            }
            $a .= sprintf('<rect x="366" y="70" width="140" height="228" rx="22" fill="#fff" stroke="%s" stroke-opacity=".5" stroke-width="2"/>', $c2);
            $a .= sprintf('<rect x="380" y="96" width="112" height="176" rx="10" fill="%s" opacity=".1"/>', $c2);
            $a .= '<rect x="418" y="80" width="36" height="5" rx="2.5" fill="#0F172A" fill-opacity=".18"/>';
            for ($k = 0; $k < 3; $k++) {
                $a .= sprintf('<rect x="396" y="%d" width="80" height="34" rx="9" fill="#fff" stroke="%s" stroke-opacity=".4" stroke-width="1.6"/>', 116 + $k * 46, $c1);
            }
            $a .= sprintf('<rect x="534" y="128" width="98" height="152" rx="18" fill="#fff" stroke="%s" stroke-opacity=".4" stroke-width="2"/>', $c1);
            $a .= sprintf('<circle cx="583" cy="204" r="26" fill="%s" opacity=".16"/>', $c1);
            $a .= sprintf('<circle cx="583" cy="204" r="12" fill="%s"/>', $c1);
            break;

        /* Cyber security — a shield over a scanned perimeter. */
        case 'cyber-security':
            $a .= sprintf('<path d="M360 58 L472 100 v104 c0 74-48 118-112 142-64-24-112-68-112-142V100Z" fill="%s" fill-opacity=".1" stroke="%s" stroke-width="3"/>', $c1, $c1);
            $a .= sprintf('<path d="M360 96 L436 124 v76 c0 52-34 84-76 100-42-16-76-48-76-100v-76Z" fill="none" stroke="%s" stroke-opacity=".45" stroke-width="2" stroke-dasharray="6 7"/>', $c2);
            $a .= sprintf('<rect x="330" y="180" width="60" height="48" rx="10" fill="%s"/>', $c1);
            $a .= sprintf('<path d="M342 180v-14a18 18 0 0 1 36 0v14" fill="none" stroke="%s" stroke-width="7" stroke-linecap="round"/>', $c1);
            $a .= '<circle cx="360" cy="200" r="6" fill="#fff"/><rect x="357" y="203" width="6" height="14" rx="3" fill="#fff"/>';
            for ($k = 0; $k < 5; $k++) {
                $a .= sprintf('<line x1="%d" y1="%d" x2="%d" y2="%d" stroke="%s" stroke-opacity=".22" stroke-width="1.6"/>',
                    72, 110 + $k * 46, 236, 110 + $k * 46, $c2);
                $a .= sprintf('<line x1="%d" y1="%d" x2="%d" y2="%d" stroke="%s" stroke-opacity=".22" stroke-width="1.6"/>',
                    484, 110 + $k * 46, 648, 110 + $k * 46, $c2);
            }
            break;

        /* SAS clinical — observations resolving into a fitted response curve. */
        default:
            $a .= '<line x1="92" y1="316" x2="656" y2="316" stroke="#0F172A" stroke-opacity=".12" stroke-width="1.5"/>';
            $a .= '<line x1="92" y1="60" x2="92" y2="316" stroke="#0F172A" stroke-opacity=".12" stroke-width="1.5"/>';
            $seed = 4242;
            for ($k = 0; $k < 34; $k++) {
                $x = 116 + $k * 16 + rnd($seed, -6, 6);
                $curve = 296 - 210 / (1 + exp(-($k - 17) / 4.4));
                $y = (int) round($curve + rnd($seed, -26, 26));
                $a .= sprintf('<circle cx="%d" cy="%d" r="5" fill="%s" opacity="%.2f"/>', $x, $y, $k % 2 ? $c1 : $c2, 0.3 + ($k % 5) * 0.12);
            }
            $pts = [];
            for ($k = 0; $k <= 34; $k += 2) {
                $pts[] = sprintf('%d %.1f', 116 + $k * 16, 296 - 210 / (1 + exp(-($k - 17) / 4.4)));
            }
            $a .= sprintf('<polyline points="%s" fill="none" stroke="%s" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" opacity=".92"/>', implode(' ', $pts), $c1);
            break;
    }

    return $a;
}

/* Gallery plates — one wide plate per capability.
   Purely graphical: the deck card beside each plate already carries the
   capability name, meta line and index, so baking them in would double up. */
foreach ($CAPABILITIES as $i => $cap) {
    $n      = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
    $accent = $cap['accent'];
    $c2     = ['#06B6D4', '#2563EB', '#7C3AED'][$i % 3];

    $art  = sprintf('<rect x="56" y="52" width="46" height="4" rx="2" fill="%s"/>', $accent);
    $art .= cap_art($cap['slug'], $accent, $c2);

    put($aboutOut . '/gallery-' . $cap['slug'] . '.svg', plate('c' . $n, 720, 400, $accent, $c2, $art));
}

/* Story schematic — one precise drawing rather than a stack of soft plates.
   Monoline, grid-registered, a single accent: it reads as a drawn schematic
   instead of generic decoration. Structure mirrors the copy beside it — seven
   capabilities on one spine, the talent side on the other, meeting at the
   firm. Numbering matches the capability numbers used elsewhere on the page. */

$SW = 640; $SH = 640;
$sx = 118;                       // left spine
$trunk = 322;                    // centre trunk
$rx = 552;                       // right terminals
$rowTop = 132; $rowGap = 44;     // seven capability rows
$hub = 500;                      // trunk foot

$g = '';

/* Sheet registration marks — the corner ticks of a drawing sheet. */
foreach ([[40, 40, 1, 1], [$SW - 40, 40, -1, 1], [40, $SH - 40, 1, -1], [$SW - 40, $SH - 40, -1, -1]] as [$mx, $my, $dx, $dy]) {
    $g .= sprintf('<path d="M%d %dh%d M%d %dv%d" stroke="#0F172A" stroke-opacity=".4" stroke-width="1"/>',
        $mx, $my, 18 * $dx, $mx, $my, 18 * $dy);
}

/* Left measure line with seven registered rows. */
$lastRow = $rowTop + 6 * $rowGap;
$g .= sprintf('<path d="M%d %dV%d" stroke="#0F172A" stroke-opacity=".32" stroke-width="1"/>', $sx, $rowTop - 16, $lastRow + 16);

for ($i = 0; $i < 7; $i++) {
    $y = $rowTop + $i * $rowGap;
    $n = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
    /* tick, run to the trunk, and a small terminal square on the spine */
    $g .= sprintf('<path d="M%d %dh8" stroke="#0F172A" stroke-opacity=".5" stroke-width="1"/>', $sx - 8, $y);
    $g .= sprintf('<path d="M%d %dH%d" stroke="#2563EB" stroke-opacity="%.2f" stroke-width="1"/>', $sx, $y, $trunk, 0.38 + $i * 0.07);
    $g .= sprintf('<rect x="%d" y="%d" width="5" height="5" fill="#2563EB" fill-opacity="%.2f"/>', $sx - 2.5, $y - 2.5, 0.5 + $i * 0.07);
    $g .= sprintf('<text x="%d" y="%d" text-anchor="end" font-family="JetBrains Mono, monospace" font-size="10" letter-spacing="1.5" fill="#0F172A" fill-opacity=".5">%s</text>',
        $sx - 18, $y + 3.5, $n);
}

/* Centre trunk: the single accountable line both sides converge onto. */
$g .= sprintf('<path d="M%d %dV%d" stroke="#2563EB" stroke-width="1.6"/>', $trunk, $rowTop - 18, $hub);

/* Talent side: five runs off the trunk, parallel like the left, so the drawing
   reads as one spine serving two sets of rows rather than tangled routing. */
$tTop = 176; $tGap = 64;
$g .= sprintf('<path d="M%d %dV%d" stroke="#0F172A" stroke-opacity=".32" stroke-width="1"/>', $rx, $tTop - 16, $tTop + 4 * $tGap + 16);

for ($k = 0; $k < 5; $k++) {
    $ty = $tTop + $k * $tGap;
    $g .= sprintf('<path d="M%d %dH%d" stroke="#7C3AED" stroke-opacity="%.2f" stroke-width="1"/>', $trunk, $ty, $rx, 0.4 + $k * 0.09);
    $g .= sprintf('<circle cx="%d" cy="%d" r="3.6" fill="#fff" stroke="#7C3AED" stroke-width="1.4" stroke-opacity="%.2f"/>', $rx, $ty, 0.6 + $k * 0.09);
    $g .= sprintf('<path d="M%d %dh8" stroke="#0F172A" stroke-opacity=".5" stroke-width="1"/>', $rx + 4, $ty);
}

/* The firm: one filled mark at the foot of the trunk where the sides meet. */
$g .= sprintf('<circle cx="%d" cy="%d" r="16" fill="#2563EB" fill-opacity=".07"/>', $trunk, $hub);
$g .= sprintf('<rect x="%.1f" y="%.1f" width="11" height="11" fill="#2563EB" transform="rotate(45 %d %d)"/>',
    $trunk - 5.5, $hub - 5.5, $trunk, $hub);

/* Baseline scale — measured, not decorative. */
$g .= sprintf('<path d="M%d %dH%d" stroke="#0F172A" stroke-opacity=".32" stroke-width="1"/>', $sx, 556, $rx);
for ($i = 0; $i <= 16; $i++) {
    $x = $sx + $i * (($rx - $sx) / 16);
    $g .= sprintf('<path d="M%.1f 556v%d" stroke="#0F172A" stroke-opacity=".36" stroke-width="1"/>', $x, $i % 4 === 0 ? 9 : 5);
}

$schematic = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {$SW} {$SH}" width="{$SW}" height="{$SH}" role="img">
  <defs>
    <pattern id="sheet" width="40" height="40" patternUnits="userSpaceOnUse">
      <path d="M40 0H0v40" fill="none" stroke="#0F172A" stroke-opacity=".07" stroke-width="1"/>
    </pattern>
  </defs>
  <rect width="{$SW}" height="{$SH}" fill="#FFFFFF"/>
  <rect width="{$SW}" height="{$SH}" fill="url(#sheet)"/>
  {$g}
</svg>
SVG;
put($aboutOut . '/schematic.svg', $schematic);

/* The three soft plates this replaced are no longer referenced. */
foreach (['mosaic-01.svg', 'mosaic-02.svg', 'mosaic-03.svg'] as $stale) {
    if (is_file($aboutOut . '/' . $stale)) { unlink($aboutOut . '/' . $stale); echo 'removed ' . $stale . PHP_EOL; }
}

/* Process plates — one per engagement step, cross-faded on scroll. */

$steps = [
    ['#2563EB', '#06B6D4', 'discovery'],
    ['#0891B2', '#2563EB', 'blueprint'],
    ['#7C3AED', '#2563EB', 'enablement'],
    ['#B45309', '#7C3AED', 'support'],
];

foreach ($steps as $i => [$c1, $c2, $motif]) {
    $n = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
    $s = '';

    if ($motif === 'discovery') {
        $s .= sprintf('<circle cx="250" cy="182" r="86" fill="none" stroke="%s" stroke-width="4"/>', $c1);
        $s .= sprintf('<circle cx="250" cy="182" r="86" fill="%s" fill-opacity=".07"/>', $c1);
        $s .= sprintf('<path d="M312 244 L400 332" stroke="%s" stroke-width="14" stroke-linecap="round"/>', $c1);
        for ($k = 0; $k < 7; $k++) {
            $s .= sprintf('<rect x="%d" y="%d" width="%d" height="10" rx="5" fill="%s" opacity="%.2f"/>',
                204, 140 + $k * 16, 40 + (($k * 37) % 92), $c2, 0.35 + ($k % 4) * 0.15);
        }
    } elseif ($motif === 'blueprint') {
        for ($k = 0; $k < 3; $k++) {
            $s .= sprintf('<rect x="%d" y="%d" width="%d" height="%d" rx="14" fill="#fff" stroke="%s" stroke-opacity=".5" stroke-width="2"/>',
                74 + $k * 22, 96 + $k * 20, 300, 76, $c1);
        }
        $s .= sprintf('<rect x="118" y="136" width="300" height="76" rx="14" fill="%s" fill-opacity=".14"/>', $c1);
        for ($k = 0; $k < 5; $k++) {
            $s .= sprintf('<circle cx="%d" cy="%d" r="8" fill="%s" opacity="%.2f"/>', 156 + $k * 62, 296, $c2, 0.4 + $k * 0.12);
            if ($k < 4) $s .= sprintf('<line x1="%d" y1="296" x2="%d" y2="296" stroke="%s" stroke-opacity=".4" stroke-width="2"/>', 164 + $k * 62, 210 + $k * 62, $c1);
        }
    } elseif ($motif === 'enablement') {
        $s .= sprintf('<rect x="86" y="88" width="330" height="200" rx="16" fill="#fff" stroke="%s" stroke-opacity=".45" stroke-width="2"/>', $c1);
        $s .= sprintf('<rect x="86" y="88" width="330" height="34" rx="16" fill="%s" opacity=".14"/>', $c1);
        $s .= sprintf('<path d="M214 158 l86 50-86 50z" fill="%s" opacity=".85"/>', $c1);
        /* Curriculum progression: modules filling to different depths. */
        for ($k = 0; $k < 4; $k++) {
            $y = 322 + $k * 22;
            $s .= sprintf('<rect x="86" y="%d" width="330" height="10" rx="5" fill="#0F172A" fill-opacity=".05"/>', $y);
            $s .= sprintf('<rect x="86" y="%d" width="%d" height="10" rx="5" fill="%s" opacity="%.2f"/>',
                $y, [300, 236, 176, 108][$k], $k % 2 ? $c2 : $c1, 0.75 - $k * 0.12);
            $s .= sprintf('<rect x="%d" y="%d" width="4" height="10" rx="2" fill="%s" opacity=".5"/>', 74, $y, $c1);
        }
    } else {
        $s .= sprintf('<path d="M96 300 C 160 300, 180 180, 250 180 S 350 92, 424 92" fill="none" stroke="%s" stroke-opacity=".3" stroke-width="3" stroke-dasharray="6 8"/>', $c1);
        /* Milestones grow toward the finish; the last one is the tick itself. */
        foreach ([[96, 300], [190, 236], [300, 160]] as $k => $pos) {
            $s .= sprintf('<circle cx="%d" cy="%d" r="%d" fill="#fff" stroke="%s" stroke-width="3"/>', $pos[0], $pos[1], 12 + $k * 3, $c1);
            $s .= sprintf('<circle cx="%d" cy="%d" r="%d" fill="%s" opacity="%.2f"/>', $pos[0], $pos[1], 5 + $k, $c2, 0.5 + $k * 0.15);
        }
        $s .= sprintf('<circle cx="424" cy="92" r="40" fill="%s" fill-opacity=".12"/>', $c1);
        $s .= sprintf('<circle cx="424" cy="92" r="27" fill="#fff" stroke="%s" stroke-width="3"/>', $c1);
        $s .= sprintf('<path d="M411 92 l9 10 18-21" fill="none" stroke="%s" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>', $c1);
    }

    /* No label baked in — the showreel caption names the live step. */
    put($aboutOut . '/step-' . $n . '.svg', plate('s' . $n, 560, 400, $c1, $c2, $s, 32));
}

/* Office plates — an abstracted block plan per location. */

$offices = [['#2563EB', '#06B6D4'], ['#0891B2', '#7C3AED']];

foreach ($offices as $i => [$c1, $c2]) {
    $n = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
    $seed = 9100 + $i * 41;
    $o = '';

    /* Street grid */
    for ($k = 0; $k < 6; $k++) {
        $o .= sprintf('<line x1="0" y1="%d" x2="520" y2="%d" stroke="#0F172A" stroke-opacity=".07" stroke-width="%d"/>', 44 + $k * 52, 44 + $k * 52, $k === 2 ? 6 : 2);
    }
    for ($k = 0; $k < 7; $k++) {
        $o .= sprintf('<line x1="%d" y1="0" x2="%d" y2="340" stroke="#0F172A" stroke-opacity=".07" stroke-width="%d"/>', 36 + $k * 72, 36 + $k * 72, $k === 3 ? 6 : 2);
    }
    /* Blocks */
    for ($k = 0; $k < 11; $k++) {
        $o .= sprintf('<rect x="%d" y="%d" width="%d" height="%d" rx="6" fill="%s" opacity="%.2f"/>',
            rnd($seed, 20, 440), rnd($seed, 20, 270), rnd($seed, 26, 58), rnd($seed, 22, 44), $k % 2 ? $c1 : $c2, rnd($seed, 8, 22) / 100);
    }
    /* Pin */
    $o .= sprintf('<path d="M260 96a44 44 0 0 1 44 44c0 32-44 78-44 78s-44-46-44-78a44 44 0 0 1 44-44z" fill="%s"/>', $c1);
    $o .= '<circle cx="260" cy="140" r="17" fill="#fff"/>';
    $o .= sprintf('<circle cx="260" cy="228" r="8" fill="%s" opacity=".28"/>', $c1);

    put($aboutOut . '/office-' . $n . '.svg', plate('o' . $n, 520, 360, $c1, $c2, $o, 26));
}

echo 'done' . PHP_EOL;
