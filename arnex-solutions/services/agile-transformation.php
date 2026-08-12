<?php
/**
 * Agile Transformation — service page.
 *
 * Thin by design: the four sections are shared, the identity is not.
 * See components/service-page.php.
 */

require_once __DIR__ . '/../includes/config.php';

$SERVICE = $CAPABILITY_BY_SLUG['agile-transformation'];

require __DIR__ . '/../components/service-page.php';
