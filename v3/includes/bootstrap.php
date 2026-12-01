<?php
// =====================================================================
// DominuBank v3 – pjesa e përbashkët e çdo faqeje PHP
//   - sesioni me cookie të sigurta
//   - lidhja me databazën
//   - funksione ndihmëse
// =====================================================================

// Ky skedar nuk hapet direkt nga browser-i
if (realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(403);
    exit();
}

// Cookie e sesionit:
//   httponly → JavaScript nuk e lexon dot (mbrojtje nga vjedhja me XSS)
//   secure   → dërgohet vetëm me HTTPS (kur faqja hapet me HTTPS)
//   samesite → nuk dërgohet nga faqe të tjera (mbrojtje bazë nga CSRF)
session_set_cookie_params([
    'httponly' => true,
    'secure'   => !empty($_SERVER['HTTPS']),
    'samesite' => 'Lax',
]);
session_start();

$config = require __DIR__ . '/../../config/db.php';

mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect($config['host'], $config['user'], $config['pass'], $config['name']);

if (!$conn) {
    error_log("DominuBank: lidhja me databazen deshtoi: " . mysqli_connect_error());
    http_response_code(500);
    die("Shërbimi nuk është i disponueshëm. Provoni më vonë.");
}
mysqli_set_charset($conn, 'utf8mb4');

// Shfaq tekst në HTML pa e lejuar të bëhet kod (mbrojtje nga XSS)
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// Faqet që kërkojnë login e thërrasin në fillim
function require_login(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }
}
