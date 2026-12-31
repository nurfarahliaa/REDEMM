<?php
// php tools/create_user.php <username> "<nama penuh>" <admin|cashier>
if (PHP_SAPI !== 'cli') exit;
[, $u, $name, $role] = array_pad($argv, 4, '');
if ($u === '' || $name === '' || !in_array($role, ['admin', 'cashier'], true)) exit("Guna: php tools/create_user.php username \"Nama\" admin|cashier\n");
echo 'Kata laluan (min 10 aksara, akan kelihatan): ';
$pw = rtrim((string)fgets(STDIN), "\r\n");
if (strlen($pw) < 10) exit("Terlalu pendek.\n");
$db = require __DIR__ . '/../config/database.php';
$db->prepare('INSERT INTO admins (username,password,full_name,role) VALUES (?,?,?,?)')->execute([$u, password_hash($pw, PASSWORD_DEFAULT), $name, $role]);
echo "Akaun diwujudkan.\n";
