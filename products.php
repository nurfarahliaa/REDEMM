<?php
require '../includes/functions.php';
require_role(['admin']);
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = (int)input('id'); $name = input('name'); $code = strtoupper(input('code')); $on = input('status') === '1' ? 1 : 0;
    if ($name === '' || (!$id && $code === '')) $msg = 'Lengkapkan semua medan.';
    else try {
        if ($id) $db->prepare('UPDATE products SET product_name = ?, status = ? WHERE product_id = ?')->execute([$name, $on, $id]);
        else $db->prepare('INSERT INTO products (product_code,product_name) VALUES (?,?)')->execute([$code, $name]);
        $msg = 'Disimpan.';
    } catch (PDOException $ex) { $msg = 'Gagal. Kod mungkin sudah digunakan.'; }
}
$t = '<input type="hidden" name="csrf" value="' . csrf() . '">';
page('Urus produk', '../');
echo '<nav><a href="dashboard.php">Dashboard</a></nav>';
if ($msg) echo '<p class="alert">' . e($msg) . '</p>';
foreach ($db->query('SELECT * FROM products') as $p): ?>
<form method="post" class="filters"><?= $t ?><input type="hidden" name="id" value="<?= $p['product_id'] ?>"><b><?= e($p['product_code']) ?></b>
<input name="name" value="<?= e($p['product_name']) ?>" maxlength="150" required>
<select name="status"><option value="1">Aktif</option><option value="0"<?= $p['status'] ? '' : ' selected' ?>>Tidak aktif</option></select><button>Simpan</button></form>
<?php endforeach ?>
<h2>Tambah produk</h2>
<form method="post" class="filters"><?= $t ?><input name="code" placeholder="Kod" maxlength="20" required><input name="name" placeholder="Nama produk" maxlength="150" required><button>Tambah</button></form>
<?php page_end();
