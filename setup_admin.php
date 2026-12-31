<?php
if (!in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'], true)) exit('Localhost sahaja.');
$db = require __DIR__ . '/config/database.php';
if ($db->query("SELECT COUNT(*) FROM admins WHERE role='admin'")->fetchColumn() > 0)
    exit('Admin sudah wujud. Padam fail setup_admin.php ini.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    if ($u === '' || strlen($p) < 10) exit('Isi username dan kata laluan min 10 aksara.');
    $db->prepare("INSERT INTO admins (username,password,full_name,role) VALUES (?,?,?,'admin')")
       ->execute([$u, password_hash($p, PASSWORD_DEFAULT), 'Admin']);
    exit('Admin diwujudkan. Padam fail ini, kemudian buka <a href="admin_login.php">admin_login.php</a>');
}
?>
<form method="post">
  Username: <input name="username" required><br><br>
  Password: <input type="password" name="password" minlength="10" required><br><br>
  <button>Buat Admin</button>
</form>
