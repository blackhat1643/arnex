<?php
/**
 * Capabilities has been replaced by /services, where each service now has its
 * own page. Kept as a permanent redirect so indexed URLs and any link already
 * out in the wild land on the new hub instead of a 404.
 */

require_once __DIR__ . '/includes/config.php';

header('Location: ' . url('services'), true, 301);
exit;
