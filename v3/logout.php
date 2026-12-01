<?php
// =====================================================================
// DominuBank v3 – dalja nga sistemi
// Sesioni fshihet plotësisht: në server dhe cookie-ja në browser.
// =====================================================================

require __DIR__ . '/includes/bootstrap.php';

$_SESSION = [];

$params = session_get_cookie_params();
setcookie(session_name(), '', time() - 3600, $params['path'], $params['domain'],
          $params['secure'], $params['httponly']);

session_destroy();

header('Location: login.php');
exit();
