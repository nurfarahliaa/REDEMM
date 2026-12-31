<?php
require '../includes/functions.php';
$user = require_role(['cashier', 'admin']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = (int)input('id'); $undo = input('action') === 'reverted'; $reason = input('reason');
    if ($undo && ($user['role'] !== 'admin' || $reason === '')) exit('Hanya Admin boleh batalkan, dengan sebab.');
    $db->beginTransaction();
    $s = $db->prepare($undo
        ? "UPDATE redemptions SET redemption_status='pending', redeemed_at=NULL, redeemed_by=NULL WHERE redemption_id=? AND redemption_status='redeemed'"
        : "UPDATE redemptions SET redemption_status='redeemed', redeemed_at=NOW(), redeemed_by=? WHERE redemption_id=? AND redemption_status='pending'");
    $s->execute($undo ? [$id] : [$user['admin_id'], $id]);
    $ok = $s->rowCount() === 1;
    if ($ok) $db->prepare('INSERT INTO redemption_logs (redemption_id,action,performed_by,reason) VALUES (?,?,?,?)')
        ->execute([$id, $undo ? 'reverted' : 'redeemed', $user['admin_id'], $undo ? mb_substr($reason, 0, 255) : null]);
    $db->commit();
    $_SESSION['msg'] = $ok ? 'Status dikemas kini.' : 'Tiada perubahan: status rekod sudah ditukar.';
    header('Location: dashboard.php?' . $_SERVER['QUERY_STRING']); exit;
}
$q = input('q', $_GET); $pid = input('product', $_GET); $st = input('status', $_GET); $date = input('date', $_GET); $gid = (int)input('program', $_GET);
$where = ['1=1']; $args = [];
if ($q !== '') { $where[] = '(full_name LIKE ? OR ic_number LIKE ? OR reference_no LIKE ? OR smart_ai_pass_no LIKE ?)'; array_push($args, "%$q%", '%' . str_replace(['-', ' '], '', $q) . '%', "%$q%", '%' . str_replace(' ', '', $q) . '%'); }
if ($pid !== '') { $where[] = 'r.product_id = ?'; $args[] = (int)$pid; }
if (in_array($st, ['pending', 'redeemed'], true)) { $where[] = 'redemption_status = ?'; $args[] = $st; }
if ($gid) { $where[] = 'r.program_id = ?'; $args[] = $gid; }
if ($date !== '') { $where[] = 'DATE(r.created_at) = ?'; $args[] = $date; }
$s = $db->prepare('SELECT r.*, p.product_name, g.name program_name FROM redemptions r JOIN products p USING (product_id) JOIN programs g USING (program_id) WHERE ' . implode(' AND ', $where) . ' ORDER BY r.created_at DESC LIMIT 200');
$s->execute($args);
page('Semakan Cashier', '../');
echo '<nav>' . ($user['role'] === 'admin' ? '<a href="../admin/dashboard.php">Dashboard</a> ' : '') . '<a href="../logout.php">Log keluar</a></nav>';
if (isset($_SESSION['msg'])) { echo '<p class="alert">' . e($_SESSION['msg']) . '</p>'; unset($_SESSION['msg']); }
?>
<form class="filters"><input name="q" placeholder="Nama, IC, no. pas atau rujukan" value="<?= e($q) ?>">
<select name="program"><option value="0">Semua program</option><?php foreach ($db->query('SELECT program_id, name FROM programs') as $g): ?><option value="<?= $g['program_id'] ?>"<?= $gid == $g['program_id'] ? ' selected' : '' ?>><?= e($g['name']) ?></option><?php endforeach ?></select>
<select name="product"><option value="">Semua produk</option><?php foreach ($db->query('SELECT * FROM products') as $p): ?><option value="<?= $p['product_id'] ?>"<?= $pid == $p['product_id'] ? ' selected' : '' ?>><?= e($p['product_name']) ?></option><?php endforeach ?></select>
<select name="status"><option value="">Semua status</option><option value="pending"<?= $st === 'pending' ? ' selected' : '' ?>>Belum Redeem</option><option value="redeemed"<?= $st === 'redeemed' ? ' selected' : '' ?>>Redeemed</option></select>
<input type="date" name="date" value="<?= e($date) ?>"><button>Cari</button> <a href="dashboard.php">Reset</a></form>
<div class="scroll"><table><tr><th>Rujukan<th>Nama / IC<th>Pas Smart AI<th>Produk<th>Pax<th>Daftar<th>Status</tr>
<?php foreach ($s as $r): $done = $r['redemption_status'] === 'redeemed'; ?>
<tr><td><?php if ($user['role'] === 'admin'): ?><a href="../admin/redemption_detail.php?id=<?= $r['redemption_id'] ?>"><?= e($r['reference_no']) ?></a><?php else: echo e($r['reference_no']); endif ?><td><?= e($r['full_name']) ?><br><?= e($r['ic_number']) ?><td><?= e($r['smart_ai_pass_no']) ?><td><?= e($r['program_name']) ?><br><?= e($r['product_name']) ?><td><?= $r['pax'] ?><td><?= e($r['created_at']) ?><td>
<?php if ($done): echo '<b>Redeemed</b><br>' . e($r['redeemed_at']); else: ?>
<form method="post" onsubmit="return confirm('Sudah semak IC semua peserta, pas, halaman pengesahan dan bilangan Pax? Tandakan Redeemed?')">
<input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="id" value="<?= $r['redemption_id'] ?>">
<input type="hidden" name="action" value="redeemed"><button>Redeem</button></form><?php endif ?></tr>
<?php endforeach ?></table></div>
<?php echo '<script src="../assets/refresh.js"></script>'; page_end();
