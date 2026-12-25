<?php
/*
 * Full Name: [MUHAMMAD ANIEQ ASYRANI BIN NAZRI]
 * Student Reg. Number: [18DIT25F1065]
 * Class: [DIT4E]
 * Track & Group: [SW4G3]
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */
require_once __DIR__ . '/includes/config.php';

if (!empty($_SESSION['userEmail'])) {
    header('Location: index.php');
    exit;
}
$users = require __DIR__ . '/data/users.php';
$email = $message = '';
if (isset($_SESSION['lockedUntil']) && time() >= $_SESSION['lockedUntil']) {
    unset($_SESSION['lockedUntil'], $_SESSION['failedAttempts']);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_SESSION['lockedUntil'])) {
    $email = trim((string) filter_input(INPUT_POST, 'email'));
    $password = (string) filter_input(INPUT_POST, 'password');
    // Always verify a hash, so response time does not reveal which accounts exist
    $isMatch = password_verify($password, $users[$email] ?? reset($users));
    if ($isMatch && isset($users[$email])) {
        session_regenerate_id(true);
        $_SESSION['userEmail'] = $email;
        $_SESSION['lastActivity'] = time();
        unset($_SESSION['failedAttempts']);
        header('Location: index.php');
        exit;
    }
    $_SESSION['failedAttempts'] = ($_SESSION['failedAttempts'] ?? 0) + 1;
    if ($_SESSION['failedAttempts'] >= 3) {
        $_SESSION['lockedUntil'] = time() + 300;
    } else {
        $message = 'Incorrect e-mail or password.';
    }
}
if (isset($_SESSION['lockedUntil'])) {
    $waitSeconds = $_SESSION['lockedUntil'] - time();
    $message = sprintf('Too many failed attempts. Try again in %d min %02d s.', intdiv($waitSeconds, 60), $waitSeconds % 60);
} elseif ($message === '' && filter_input(INPUT_GET, 'status') === 'timeout') {
    $message = 'Your session timed out. Please log in again.';
}
$pageTitle = 'Log in';
require_once __DIR__ . '/includes/header.php';
?>
<?php if ($message !== ''): ?>
<div class="alert alert-warning"><?= escapeHtml($message) ?></div>
<?php endif; ?>
<form method="post">
    <label class="form-label" for="email">E-mail</label>
    <input class="form-control mb-3" type="email" id="email" name="email" value="<?= escapeHtml($email) ?>" required>
    <label class="form-label" for="password">Password</label>
    <input class="form-control mb-3" type="password" id="password" name="password" required>
    <button class="btn btn-primary">Log in</button>
</form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
