<?php
require '../includes/functions.php';
$me = require_role(['admin']);
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $a = input('action'); $id = (int)input('id'); $pw = (string)($_POST['password'] ?? '');
    if ($a === 'toggle') {
        if ($id === (int)$me['admin_id']) $msg = 'Anda tidak boleh nyahaktifkan akaun sendiri.';
        else { $db->prepare('UPDATE admins SET status = 1 - status WHERE admin_id = ?')->execute([$id]); $msg = 'Status akaun ditukar.'; }
    } elseif (strlen($pw) < 10) $msg = 'Kata laluan minimum 10 aksara.';
    elseif ($a === 'reset') {
        $db->prepare('UPDATE admins SET password = ? WHERE admin_id = ?')->execute([password_hash($pw, PASSWORD_DEFAULT), $id]);
        $msg = 'Kata laluan ditukar.';
    } elseif (input('username') === '' || input('full_name') === '' || !in_array(input('role'), ['admin','cashier'], true)) $msg = 'Lengkapkan semua medan.';
    else try {
        $db->prepare('INSERT INTO admins (username,password,full_name,role) VALUES (?,?,?,?)')->execute([input('username'), password_hash($pw, PASSWORD_DEFAULT), input('full_name'), input('role')]);
        $msg = 'Akaun diwujudkan.';
    } catch (PDOException $ex) { $msg = 'Gagal. Username mungkin sudah digunakan.'; }
}
$t = '<input type="hidden" name="csrf" value="' . csrf() . '">';
page('Urus akaun', '../');
echo '<nav class="account-nav"><a href="dashboard.php">Dashboard</a></nav>';
if ($msg) echo '<p class="alert">' . e($msg) . '</p>';
?>
<form class="account-add-form" method="post"><?= $t ?><input type="hidden" name="action" value="add">
<label>Username<input name="username" maxlength="100" required></label><label>Nama<input name="full_name" maxlength="150" required></label>
<label>Peranan<select name="role"><option value="cashier">Cashier</option><option value="admin">Admin</option></select></label>
<label>Kata laluan<input type="password" name="password" minlength="10" required></label><button>Tambah akaun</button></form>
<div class="scroll account-table-wrap"><table class="account-table"><thead><tr><th>Username</th><th>Nama</th><th>Peranan</th><th>Status</th><th>Kata laluan baharu</th></tr></thead><tbody>
<?php foreach ($db->query('SELECT * FROM admins ORDER BY username') as $u): ?>
<tr><td><?= e($u['username']) ?><td><?= e($u['full_name']) ?><td><?= e($u['role']) ?>
<td><form class="account-action-form" method="post"><?= $t ?><input type="hidden" name="id" value="<?= $u['admin_id'] ?>"><input type="hidden" name="action" value="toggle"><button><?= $u['status'] ? 'Nyahaktifkan' : 'Aktifkan' ?></button></form>
<td><form class="account-reset-form" method="post"><?= $t ?><input type="hidden" name="id" value="<?= $u['admin_id'] ?>"><input type="hidden" name="action" value="reset"><input type="password" name="password" minlength="10" placeholder="Min. 10 aksara" aria-label="Kata laluan baharu" required><button>Tukar</button></form></tr>
<?php endforeach ?></tbody></table></div>
<?php page_end();
