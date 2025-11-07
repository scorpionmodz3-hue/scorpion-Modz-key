<?php
// get_key.php — returns the current server key as JSON
// NOTE: Exposing the raw key to public clients is insecure. Use authentication or a safer verification flow if this key should remain secret.

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

// Path to the file that contains the current key.
// Keep this file outside the webroot if possible in production.
$keyFile = __DIR__ . '/current_key.txt';

$key = null;
if (file_exists($keyFile)) {
    $key = trim((string)file_get_contents($keyFile));
}

// Return JSON with the key (or null)
echo json_encode(['key' => $key], JSON_UNESCAPED_SLASHES);