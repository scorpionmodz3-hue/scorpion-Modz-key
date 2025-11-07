<?php
// verify_key2.php — verify posted key against the current server key
// This reads the same current_key.txt used by get_key.php

$keyPosted = $_POST['key'] ?? '';
$keyFile = __DIR__ . '/current_key.txt';
$validKey = null;

if (file_exists($keyFile)) {
    $validKey = trim((string)file_get_contents($keyFile));
}

// Simple comparison
if ($validKey !== null && hash_equals($validKey, $keyPosted)) {
    // On success, you can redirect to a protected area or echo a message.
    // For demonstration we echo OK.
    echo "OK";
    // Example redirect (uncomment to use):
    // header('Location: dashboard.php');
    // exit;
} else {
    echo "Invalid";
}
?>