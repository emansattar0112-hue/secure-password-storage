<?php
// register.php — Secure user registration
require 'db.php';
require 'validate.php';

function registerUser(PDO $pdo, string $username, string $password): string {
    $errors = validatePassword($password);
    if (!empty($errors))
        return 'Error: ' . implode(' | ', $errors);

    // Hash with bcrypt — salt is generated automatically
    $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

    $stmt = $pdo->prepare(
        'INSERT INTO users (username, password_hash) VALUES (:u, :h)'
    );
    $stmt->execute([':u' => $username, ':h' => $hash]);

    return 'User registered successfully.';
}

//echo registerUser($pdo, 'eman_fatima', 'SecureP@ss9');
echo registerUser($pdo, 'ahmad_adeel', 'AnotherP@ss2');
?>
