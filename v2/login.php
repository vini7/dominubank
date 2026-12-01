<?php
// =====================================================================
// DominuBank v2 – login i mbrojtur nga SQL Injection
// Ndryshimet nga v1 (krahaso: diff v1/login.php v2/login.php):
//   1. Kredencialet e databazës janë jashtë DocumentRoot (../config/db.php)
//   2. Query-t janë të parapërgatitura (prepared statements)
//   3. Gabimet e databazës nuk i shfaqen përdoruesit; shkojnë në logun e Apache
// Fjalëkalimet janë ende tekst i thjeshtë: kjo rregullohet te v3.
// =====================================================================

session_start();

// 1. Lidhja me databazën: kredencialet lexohen nga një skedar jashtë webroot
$config = require __DIR__ . '/../config/db.php';

// 3. Nëse databaza nuk përgjigjet, përdoruesi sheh një mesazh të përgjithshëm.
//    Detajet (emri i databazës, përdoruesi, gabimi) shkojnë te error log.
mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect($config['host'], $config['user'], $config['pass'], $config['name']);

if (!$conn) {
    error_log("DominuBank: lidhja me databazen deshtoi: " . mysqli_connect_error());
    http_response_code(500);
    die("Shërbimi nuk është i disponueshëm. Provoni më vonë.");
}

// Autentikimi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 2. Query i parapërgatitur: komanda SQL dërgohet veçmas nga të dhënat.
    //    Çdo gjë që shkruan përdoruesi trajtohet VETËM si e dhënë (?), kurrë si SQL.
    $stmt = mysqli_prepare(
        $conn, "SELECT id, username FROM users WHERE username = ? AND password = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    // Query-t e v1 (të cenueshëm) – lihen këtu vetëm për krahasim:
    // $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    // $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        $_SESSION['login_message'] = "<span style='color:green;'>Login i suksesshëm – Mirësevini!</span>";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
        $_SESSION['login_message'] = "<span style='color:red;'>Kredenciale të pasakta</span>";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}
$message = isset($_SESSION['login_message']) ? $_SESSION['login_message'] : '';
unset($_SESSION['login_message']);
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login – Banka Dominusoft</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="training-bar"><strong>Ambient trajnimi</strong> · Aplikacion i cenueshëm me qëllim. Mos përdorni kredenciale reale.</div>

<header class="site-header">
    <div class="header-inner">
        <a href="index.html" class="logo"><img src="images/dominusoft_logo.png" alt="Banka Dominusoft" /></a>
        <nav class="nav">
            <a href="index.html">Kreu</a>
            <a href="kush-jemi.html">Kush jemi</a>
            <a href="suporti.html">Suporti</a>
            <a href="login.php" class="btn btn-primary">Hyr</a>
        </nav>
    </div>
</header>

<main>
<section class="auth">
    <div class="auth-card">
        <div class="auth-side">
            <h2>Online Banking</h2>
            <p>Hyni për të parë llogaritë, kartat dhe transfertat tuaja.</p>
            <ul>
                <li>Mos e ndani kurrë fjalëkalimin me askënd.</li>
                <li>Kontrolloni adresën dhe drynin në browser.</li>
                <li>Dilni nga llogaria kur mbaroni.</li>
            </ul>
        </div>
        <div class="auth-form">
            <h1>Hyrje në sistem</h1>
            <p class="sub">Vendosni kredencialet tuaja.</p>

            <?php if (!empty($message)): ?>
                <div class="message"><?php echo $message; ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <label for="username">Përdoruesi</label>
                <input type="text" id="username" name="username" required />
                <label for="password">Fjalëkalimi</label>
                <input type="password" id="password" name="password" required />
                <button type="submit" name="login_submit" class="btn btn-primary">Hyr</button>
            </form>

            <div class="warning">Ambient trajnimi – mos përdorni kredenciale reale</div>
        </div>
    </div>
</section>
</main>

<footer class="site-footer">
    <div class="footer-inner">
        <span>© 2026 Banka Dominusoft — Ambient trajnimi</span>
        <span>Versioni <span class="version"></span></span>
    </div>
</footer>

</body>
</html>
