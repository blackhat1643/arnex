<?php
/**
 * Front controller for hosts with no rewrite engine (Vercel).
 *
 * On Apache these rules live in .htaccess. Vercel's PHP runtime boots
 * `php -S -t <project> api/index.php`, i.e. the built-in server with this file
 * as the router, so mod_rewrite never runs and the same routing has to be
 * expressed here. Pages are untouched and know nothing about this file.
 */

declare(strict_types=1);

$root = dirname(__DIR__);

/* This file *is* the rewrite engine, so pretty URLs are live by definition.
   config.php reads this and stops emitting .php links — without it every
   internal link would take a 301 hop through the redirect rules. */
$_SERVER['ATS_CLEAN_URLS'] = '1';

$path = (string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/');

/* If a rewrite arrives as the literal lambda path, the platform did not
   preserve the original URI. Home is a better answer than a 404. */
if ($path === '/api/index.php' || $path === '/api/index' || $path === '/api') {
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

/* The built-in server hands this router every request, including ones that map
   to a real file. Returning false gives those back to the server to serve as
   static. On Vercel the filesystem phase has already answered them, so this is
   dead code there — but it is what makes `php -S -t . api/index.php` locally a
   faithful rehearsal of production rather than a stylesheet-less approximation.
   .php is excluded so a source file is never handed over to be executed. */
if ($path !== '/'
    && !str_ends_with($path, '.php')
    && !preg_match($private, $path)
    && is_file($root . $path)
) {
    return false;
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
