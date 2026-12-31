<?php
require '../includes/functions.php';
require_role(['admin']);
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = (int)input('id');
    if (input('action') === 'delete') {
        $s = $db->prepare('SELECT name, (SELECT COUNT(*) FROM redemptions r WHERE r.program_id = g.program_id) n FROM programs g WHERE program_id = ?');
        $s->execute([$id]); $g = $s->fetch();
        if (!$g) $msg = 'Program tidak dijumpai.';
        elseif ($g['n'] > 0 && input('confirm_name') !== $g['name']) $msg = "Program ini ada {$g['n']} rekod. Taip nama program dengan tepat untuk padam, atau nyahaktifkan sahaja.";
        else {
            $db->beginTransaction();
            foreach (['DELETE l FROM redemption_logs l JOIN redemptions r USING (redemption_id) WHERE r.program_id = ?',
                      'DELETE FROM redemptions WHERE program_id = ?', 'DELETE FROM program_products WHERE program_id = ?',
                      'DELETE FROM programs WHERE program_id = ?'] as $q) $db->prepare($q)->execute([$id]);
            $db->commit(); $msg = 'Program dipadam.';
        }
    } else {
        $f = [input('name'), input('start_date'), input('end_date'), (int)input('max_pax'), input('pass_label'), input('clause'), input('status') === '1' ? 1 : 0];
        $prod = array_map('intval', (array)($_POST['products'] ?? []));
        if (in_array('', [$f[0], $f[1], $f[2], $f[4], $f[5]], true) || $f[2] < $f[1] || $f[3] < 1 || $f[3] > 20 || !$prod) $msg = 'Lengkapkan semua medan. Tarikh tamat tidak boleh sebelum tarikh mula, dan pilih sekurang-kurangnya satu produk.';
        else {
            $db->beginTransaction();
            if ($id) $db->prepare('UPDATE programs SET name=?,start_date=?,end_date=?,max_pax=?,pass_label=?,clause=?,status=? WHERE program_id=?')->execute([...$f, $id]);
            else { $db->prepare('INSERT INTO programs (name,start_date,end_date,max_pax,pass_label,clause,status) VALUES (?,?,?,?,?,?,?)')->execute($f); $id = (int)$db->lastInsertId(); }
            $db->prepare('DELETE FROM program_products WHERE program_id = ?')->execute([$id]);
            $ins = $db->prepare('INSERT INTO program_products VALUES (?,?)');
            foreach (array_unique($prod) as $p) $ins->execute([$id, $p]);
            $db->commit(); $msg = 'Program disimpan.';
        }
    }
}
$products = $db->query('SELECT product_id, product_name FROM products')->fetchAll();
$list = $db->query('SELECT * FROM programs ORDER BY start_date DESC')->fetchAll();
$edit = null;
foreach ($list as $g) if ($g['program_id'] == input('edit', $_GET)) $edit = $g;
$chosen = [];
if ($edit) { $s = $db->prepare('SELECT product_id FROM program_products WHERE program_id = ?'); $s->execute([$edit['program_id']]); $chosen = $s->fetchAll(PDO::FETCH_COLUMN); }
$v = fn($k, $d = '') => e($edit[$k] ?? $d);
$t = '<input type="hidden" name="csrf" value="' . csrf() . '">';
page($edit ? 'Edit program' : 'Urus program', '../');
echo '<nav><a href="dashboard.php">Dashboard</a> <a href="programs.php">Program baharu</a></nav>';
if ($msg) echo '<p class="alert">' . e($msg) . '</p>';
?>
<form method="post" action="programs.php"><?= $t ?><input type="hidden" name="id" value="<?= $v('program_id', 0) ?>">
<label>Nama program<input name="name" maxlength="150" value="<?= $v('name') ?>" required></label>
<label>Tarikh mula<input type="date" name="start_date" value="<?= $v('start_date') ?>" required></label>
<label>Tarikh tamat<input type="date" name="end_date" value="<?= $v('end_date') ?>" required></label>
<label>Maksimum Pax<input type="number" name="max_pax" min="1" max="20" value="<?= $v('max_pax', 5) ?>" required></label>
<label>Label nombor pas<input name="pass_label" maxlength="100" value="<?= $v('pass_label') ?>" required></label>
<label>Klausa pengesahan<textarea name="clause" rows="5" style="width:100%" required><?= $v('clause') ?></textarea></label>
<?php foreach ($products as $p): ?><label class="check"><input type="checkbox" name="products[]" value="<?= $p['product_id'] ?>"<?= in_array($p['product_id'], $chosen) ? ' checked' : '' ?>> <?= e($p['product_name']) ?></label><?php endforeach ?>
<label>Status<select name="status"><option value="1">Aktif</option><option value="0"<?= $edit && !$edit['status'] ? ' selected' : '' ?>>Tidak aktif</option></select></label>
<button>Simpan program</button></form>
<div class="scroll"><table><tr><th>Program<th>Tarikh<th>Status<th>Pautan borang<th>Tindakan</tr>
<?php foreach ($list as $g): ?><tr><td><?= e($g['name']) ?><td><?= e($g['start_date'] . ' hingga ' . $g['end_date']) ?><td><?= $g['status'] ? 'Aktif' : 'Tidak aktif' ?>
<td><a href="../index.php?program=<?= $g['program_id'] ?>">index.php?program=<?= $g['program_id'] ?></a>
<td><a href="?edit=<?= $g['program_id'] ?>">Edit</a>
<form method="post" action="programs.php" onsubmit="return confirm('Padam program ini secara kekal?')"><?= $t ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $g['program_id'] ?>"><input name="confirm_name" placeholder="Nama program (jika ada rekod)"><button>Padam</button></form></tr>
<?php endforeach ?></table></div>
<?php page_end();
