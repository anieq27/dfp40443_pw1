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
date_default_timezone_set('Asia/Kuala_Lumpur');
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
session_start();
require_once __DIR__ . '/../src/Booking/FeeCalculator.php';
$courts = require __DIR__ . '/../data/courts.php';

function escapeHtml(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function logError(Throwable $error): void
{
    $line = date('Y-m-d H:i:s') . ' ' . get_class($error) . ': ' . $error->getMessage()
        . ' in ' . $error->getFile() . ':' . $error->getLine() . PHP_EOL;
    error_log($line, 3, __DIR__ . '/../logs/app.log');
}
