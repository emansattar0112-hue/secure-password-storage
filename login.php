<?php
// login.php — Secure login with account lockout
require 'db.php';

define('MAX_ATTEMPTS', 5);
define('LOCKOUT_MINUTES', 15);

function loginUser(PDO $pdo, string $username, string $password): string {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :u');
    $stmt->execute([':u' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) return 'Invalid username or password.';

    if ($user['lockout_until'] && new DateTime() < new DateTime($user['lockout_until']))
        return 'Account locked. Try again after ' . $user['lockout_until'] . '.';

    if (password_verify($password, $user['password_hash'])) {
        $pdo->prepare('UPDATE users SET failed_attempts=0, lockout_until=NULL WHERE id=:id')
            ->execute([':id' => $user['id']]);
        return 'Login successful. Welcome, ' . $username . '!';
    }

    $attempts = $user['failed_attempts'] + 1;
    $lockout  = null;
    if ($attempts >= MAX_ATTEMPTS) {
        $lockout = (new DateTime())
            ->modify('+' . LOCKOUT_MINUTES . ' minutes')
            ->format('Y-m-d H:i:s');
    }

    $pdo->prepare(
        'UPDATE users SET failed_attempts=:a, lockout_until=:l WHERE id=:id'
    )->execute([':a' => $attempts, ':l' => $lockout, ':id' => $user['id']]);

    $remaining = MAX_ATTEMPTS - $attempts;
    return $remaining > 0
        ? "Invalid password. $remaining attempt(s) remaining."
        : 'Account locked for ' . LOCKOUT_MINUTES . ' minutes.';
}

//echo loginUser($pdo, 'eman_fatima', 'WrongPass!');
echo loginUser($pdo, 'eman_sattar', 'SecureP@ss7');
?>
