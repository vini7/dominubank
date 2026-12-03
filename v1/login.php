<?php

session_start();

// Lidhja me databazën
$host = "localhost";
$user = "bankuser";
$pass = "bankpass";
$db   = "dominusoft_bank";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Autentikimi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // $stmt = mysqli_prepare(
    //     $conn, "SELECT id, username FROM users WHERE username = ? AND password = ? LIMIT 1" );

    // if ($stmt) { 
    //     mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    //     mysqli_stmt_execute($stmt);
    //     $result = mysqli_stmt_get_result($stmt);
    // }
   
    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $sql);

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
                <li>Kontrolloni adresën dhe certifikatën në browser.</li>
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
