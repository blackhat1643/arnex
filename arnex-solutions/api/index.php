<?php
/**
 * Front controller for hosts with no rewrite engine (Vercel).
 *
 * On Apache these rules live in .htaccess. Vercel's PHP runtime boots
 * `php -S -t <root> arnex-solutions/api/index.php`, i.e. the built-in server
 * with this file as the router, so mod_rewrite never runs and the same routing
 * has to be expressed here. Pages are untouched and know nothing about this
 * file.
 *
 * Reproduce production locally with the runtime's own invocation:
 *   php -S 127.0.0.1:8012 -t . arnex-solutions/api/index.php
 */

declare(strict_types=1);

$root = dirname(__DIR__);

/* The session is opened by config.php the moment a page includes it, so the
   save path has to be corrected first. A serverless filesystem is read-only
   apart from the temp dir, and PHP would warn on every request without this. */
ini_set('session.save_path', sys_get_temp_dir());

/* Where the platform thinks the web root is. The app sits in a sub-folder of
   the repository, so on Vercel this is one level above $root — and config.php,
   which derives BASE_PATH by subtracting it, would prefix every link with
   /arnex-solutions, a path the public URLs do not have. The router is the
   authority on where the app root is, so it says so. */
$docroot = rtrim(str_replace('\\', '/', (string) ($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
$_SERVER['DOCUMENT_ROOT'] = $root;

/* This file *is* the rewrite engine, so pretty URLs are live by definition.
   config.php reads this and stops emitting .php links — without it every
   internal link would take a 301 hop through the redirect rules. */
$_SERVER['ATS_CLEAN_URLS'] = '1';

$path = (string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/');

/* If a rewrite arrives as the literal lambda path, the platform did not
   preserve the original URI. Home is a better answer than a 404. */
if (preg_match('#^/(?:arnex-solutions/)?api(?:/index(?:\.php)?)?$#', $path)) {
    $path = '/';
}

$path = '/' . trim(rawurldecode($path), '/');

/* Mirrors the RewriteRule ... [F,L] block in .htaccess. Vercel denies these at
   the edge too; this is the second lock, for the case where a request reaches
   PHP some other way (the built-in server would happily execute them). */
$private = '#^/(?:includes|handlers|components|storage|uploads|tools|api)(?:/|$)#';

/* Every real page is one or two lowercase-hyphen segments, so matching that
   shape exactly is also what makes path traversal unrepresentable. */
$slug = '#^/[a-z0-9][a-z0-9-]*(?:/[a-z0-9][a-z0-9-]*)?$#';

/* Static files. Vercel's filesystem phase answers these before the lambda is
   ever invoked, so this is a safety net there — but it is what makes the local
   rehearsal serve stylesheets instead of a bare-HTML approximation. */
if ($path !== '/'
    && !str_ends_with($path, '.php')
    && !preg_match($private, $path)
    && is_file($root . $path)
) {
    /* Handing the file back to the built-in server only works when its document
       root is the app root; otherwise it would look one level too high. */
    if ($docroot === $root) {
        return false;
    }
    static $types = [
        'css' => 'text/css', 'js' => 'application/javascript', 'mjs' => 'application/javascript',
        'json' => 'application/json', 'map' => 'application/json', 'xml' => 'application/xml',
        'svg' => 'image/svg+xml', 'png' => 'image/png', 'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg', 'gif' => 'image/gif', 'webp' => 'image/webp',
        'avif' => 'image/avif', 'ico' => 'image/x-icon', 'woff2' => 'font/woff2',
        'woff' => 'font/woff', 'mp4' => 'video/mp4', 'webm' => 'video/webm',
        'pdf' => 'application/pdf', 'txt' => 'text/plain',
    ];
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    header('Content-Type: ' . ($types[$ext] ?? 'application/octet-stream'));
    header('Content-Length: ' . (string) filesize($root . $path));
    readfile($root . $path);
    return;
}

$page = null;

if ($path === '/') {
    $page = $root . '/index.php';
} elseif ($path === '/sitemap.xml') {
    $page = $root . '/sitemap.php';
} elseif (!preg_match($private, $path) && preg_match($slug, $path)) {
    /* /about -> about.php, /services -> services/index.php */
    foreach ([$root . $path . '.php', $root . $path . '/index.php'] as $candidate) {
        if (is_file($candidate)) {
            $page = $candidate;
            break;
        }
    }
}

if ($page === null) {
    http_response_code(404);
    require $root . '/404.php';
    return;
}

require $page;
