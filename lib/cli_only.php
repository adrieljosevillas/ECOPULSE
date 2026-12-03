<?php
// Setup, debug and cron scripts sit in the web root, so block browser requests.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
