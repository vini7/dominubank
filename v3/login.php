<?php
// =====================================================================
// DominuBank v3 – login me fjalëkalime të hash-uara
// Ndryshimet nga v2:
//   1. Databaza ruan hash bcrypt, jo fjalëkalimin (password_verify)
//   2. Pas login-it krijohet një sesion i ri (session_regenerate_id)
//   3. Tentativat e dështuara regjistrohen në logun e Apache
//   4. Përdoruesi kalon te dashboard.php
// =====================================================================

require __DIR__ . '/includes/bootstrap.php';

// Nëse është tashmë i loguar, shko direkt te dashboard
if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_submit'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // 1. Kërkojmë përdoruesin VETËM sipas emrit (query i parapërgatitur).
    //    Fjalëkalimi nuk shkon më në SQL: krahasohet në PHP me hash-in.
    $stmt = mysqli_prepare($conn,
        "SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($user && password_verify($password, $user['password'])) {
        // 2. ID e re e sesionit pas login-it (mbrojtje nga session fixation)
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];

        header('Location: dashboard.php');
        exit();
    }

    // 3. Gjurmë për hetim: kush provoi, nga cila IP.
    //    preg_replace heq karakteret e çuditshme, që askush të mos "shkruajë" rreshta të rremë në log.
    $safeUser = preg_replace('/[^A-Za-z0-9_.@-]/', '?', substr($username, 0, 50));
    error_log("DominuBank: login i deshtuar per '$safeUser' nga " . $_SERVER['REMOTE_ADDR']);

    // E njëjta përgjigje kur emri ose fjalëkalimi është gabim:
    // sulmuesi nuk mëson dot cilët përdorues ekzistojnë.
    $error = 'Kredenciale të pasakta';
}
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

            <?php if ($error !== ''): ?>
                <div class="message message-err"><?= e($error) ?></div>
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
