<?php
// =====================================================================
// DominuBank – kthimi i fjalëkalimeve në hash (Pjesa B, para v3)
// Ekzekutohet NGA TERMINALI, jo nga browser-i:
//
//     php db/hash_passwords.php
//
// Lexon çdo përdorues; nëse fjalëkalimi është ende tekst i thjeshtë,
// e zëvendëson me password_hash() (bcrypt, me salt të rastësishëm).
// Mund të ekzekutohet disa herë pa problem: hash-et nuk ri-hash-ohen.
// =====================================================================

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Ky skript ekzekutohet vetëm nga terminali.\n");
}

$config = require __DIR__ . '/../config/db.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli($config['host'], $config['user'], $config['pass'], $config['name']);
$conn->set_charset('utf8mb4');

$users  = $conn->query("SELECT id, username, password FROM users");
$update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");

foreach ($users as $u) {
    // password_get_info() tregon nëse vlera është tashmë një hash i njohur
    if (password_get_info($u['password'])['algo'] !== null) {
        echo "  = {$u['username']}: është tashmë hash, e kaloj\n";
        continue;
    }
    $hash = password_hash($u['password'], PASSWORD_DEFAULT);
    $update->bind_param('si', $hash, $u['id']);
    $update->execute();
    echo "  ✓ {$u['username']}: {$hash}\n";
}

echo "Mbaroi. Kontrollo: sudo mysql -e \"SELECT username, password FROM dominusoft_bank.users\"\n";
