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
if (empty($_SESSION['userEmail'])) {
    header('Location: login.php');
    exit;
}
if (time() - ($_SESSION['lastActivity'] ?? 0) > 600) {
    $_SESSION = [];
    setcookie(session_name(), '', ['expires' => time() - 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
    session_destroy();
    header('Location: login.php?status=timeout');
    exit;
}
$_SESSION['lastActivity'] = time();
