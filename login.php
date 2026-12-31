<?php
require 'includes/functions.php';
$mode = $mode ?? 'cashier';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    if (($_SESSION['wait'] ?? 0) > time()) $error = 'Terlalu banyak cubaan. Tunggu seminit.';
    else {
        $s = $db->prepare('SELECT * FROM admins WHERE username = ? AND role = ? AND status = 1');
        $s->execute([input('username'), $mode]);
        $u = $s->fetch();
        if ($u && password_verify((string)($_POST['password'] ?? ''), $u['password'])) {
            session_regenerate_id(true);
            $_SESSION['uid'] = $u['admin_id']; unset($_SESSION['fail']);
            header('Location: ' . ($u['role'] === 'admin' ? 'admin/dashboard.php' : 'cashier/dashboard.php')); exit;
        }
        $_SESSION['fail'] = ($_SESSION['fail'] ?? 0) + 1;
        if ($_SESSION['fail'] >= 5) { $_SESSION['wait'] = time() + 60; $_SESSION['fail'] = 0; }
        $error = 'Nama pengguna atau kata laluan salah.';
    }
}
page($mode === 'admin' ? 'Log masuk Admin' : 'Log masuk Cashier');
if ($error) echo '<p class="alert">' . e($error) . '</p>';
?>
<form method="post"><input type="hidden" name="csrf" value="<?= csrf() ?>">
<label>Nama pengguna<input name="username" required></label>
<label>Kata laluan<input type="password" name="password" id="pw" required></label>
<label class="check"><input type="checkbox" onchange="document.getElementById('pw').type = this.checked ? 'text' : 'password'"> Tunjuk kata laluan</label>
<button>Log masuk</button></form>
<?php page_end();
