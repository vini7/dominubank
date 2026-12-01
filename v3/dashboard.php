<?php
// =====================================================================
// DominuBank v3 – paneli pas login-it
//   - hapet vetëm me sesion aktiv (require_login)
//   - çdo e dhënë shfaqet me e() (htmlspecialchars)
//   - lista e përdoruesve shfaqet VETËM për rolin admin (autorizimi, RBAC)
// =====================================================================

require __DIR__ . '/includes/bootstrap.php';
require_login();

$isAdmin = ($_SESSION['role'] === 'admin');

// Të dhëna shembull: banka e trajnimit nuk ka tabela për llogari dhe lëvizje.
$accounts = [
    ['name' => 'Llogaria rrjedhëse', 'balance' => 245300.00,  'iban' => 'AL47 2121 1009 0000 0002 3569 8741'],
    ['name' => 'Llogaria e kursimeve', 'balance' => 1120000.00, 'iban' => 'AL35 2021 1109 0000 0000 0123 4567'],
    ['name' => 'Karta e kreditit', 'balance' => -18450.50,  'iban' => '**** **** **** 4821'],
];
$transactions = [
    ['date' => '28.11.2026', 'desc' => 'Paga – Dominusoft Sh.p.k.', 'amount' => 95000.00],
    ['date' => '27.11.2026', 'desc' => 'Supermarket, Tiranë', 'amount' => -6840.00],
    ['date' => '25.11.2026', 'desc' => 'Transfertë te llogaria e kursimeve', 'amount' => -20000.00],
    ['date' => '24.11.2026', 'desc' => 'Fatura e energjisë', 'amount' => -4310.00],
    ['date' => '22.11.2026', 'desc' => 'Rimbursim nga një mik', 'amount' => 3500.00],
];

function money(float $amount): string
{
    return number_format($amount, 2, ',', '.') . ' ALL';
}

$users = [];
if ($isAdmin) {
    // Merret vetëm ajo që shfaqet: kolona password (hash) nuk lexohet fare.
    $result = mysqli_query($conn, "SELECT id, username, role FROM users ORDER BY id");
    $users  = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Paneli – Banka Dominusoft</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="training-bar"><strong>Ambient trajnimi</strong> · Aplikacion i cenueshëm me qëllim. Mos përdorni kredenciale reale.</div>

<header class="site-header">
    <div class="header-inner">
        <a href="index.html" class="logo"><img src="images/dominusoft_logo.png" alt="Banka Dominusoft" /></a>
        <nav class="nav">
            <span class="user">Përshëndetje, <strong><?= e($_SESSION['username']) ?></strong></span>
            <a href="dashboard.php" class="active">Paneli</a>
            <a href="logout.php" class="btn btn-primary">Dil</a>
        </nav>
    </div>
</header>

<main>
<section class="dash">
    <div class="dash-head">
        <div>
            <h1>Mirësevini, <?= e($_SESSION['username']) ?>!</h1>
            <p>Përmbledhja e llogarive tuaja</p>
        </div>
        <span class="badge<?= $isAdmin ? ' badge-admin' : '' ?>">Roli: <?= e($_SESSION['role']) ?></span>
    </div>

    <div class="accounts">
        <?php foreach ($accounts as $i => $acc): ?>
            <div class="card account<?= $i === 0 ? ' primary' : '' ?>">
                <p class="label"><?= e($acc['name']) ?></p>
                <p class="amount"><?= e(money($acc['balance'])) ?></p>
                <span class="iban"><?= e($acc['iban']) ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="card panel">
        <h2>Lëvizjet e fundit</h2>
        <table class="table">
            <tr><th>Data</th><th>Përshkrimi</th><th class="num">Shuma</th></tr>
            <?php foreach ($transactions as $t): ?>
                <tr>
                    <td><?= e($t['date']) ?></td>
                    <td><?= e($t['desc']) ?></td>
                    <td class="num <?= $t['amount'] < 0 ? 'out' : 'in' ?>"><?= e(money($t['amount'])) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <p class="note">Llogaritë dhe lëvizjet janë të dhëna shembull, të njëjta për çdo përdorues.</p>
    </div>

    <?php if ($isAdmin): ?>
        <div class="card panel">
            <h2>Administrimi: përdoruesit e sistemit</h2>
            <table class="table">
                <tr><th>ID</th><th>Përdoruesi</th><th>Roli</th></tr>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= e((string)$u['id']) ?></td>
                        <td><?= e($u['username']) ?></td>
                        <td><span class="badge<?= $u['role'] === 'admin' ? ' badge-admin' : '' ?>"><?= e($u['role']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <p class="note">Kjo pjesë shfaqet vetëm për rolin admin. Fjalëkalimet (hash) nuk lexohen fare nga databaza.</p>
        </div>
    <?php endif; ?>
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
