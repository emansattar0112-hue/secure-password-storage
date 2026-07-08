<?php
// demo_hash.php — Demonstrates salted hashing
$password = 'SecureP@ss9';

$hash1 = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
$hash2 = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

echo 'Hash 1: ' . $hash1 . '<br>';
echo 'Hash 2: ' . $hash2 . '<br>';
echo 'Hashes identical: ' . ($hash1 === $hash2 ? 'Yes' : 'No') . '<br>';
echo 'Verify Hash 1: ' . (password_verify($password, $hash1) ? 'Valid' : 'Invalid') . '<br>';
echo 'Verify Hash 2: ' . (password_verify($password, $hash2) ? 'Valid' : 'Invalid') . '<br>';
?>
