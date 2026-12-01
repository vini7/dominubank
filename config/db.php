<?php
// =====================================================================
// DominuBank – kredencialet e databazës (përdoren nga v2, v3 dhe db/hash_passwords.php)
//
// Ky skedar ndodhet JASHTË DocumentRoot (/var/www/myapp/dominubank/v2 ose v3),
// prandaj Apache nuk e shërben kurrë në browser.
// Te v1 kredencialet ishin brenda login.php, në direktorinë publike.
//
// Në një server real: chmod 640 dhe grupi www-data, që ta lexojë vetëm Apache.
// =====================================================================

return [
    'host' => 'localhost',
    'user' => 'bankuser',
    'pass' => 'bankpass',
    'name' => 'dominusoft_bank',
];
