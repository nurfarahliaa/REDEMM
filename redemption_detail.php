<?php
require '../includes/functions.php';
require_role(['admin']);
$id = (int)input('id', $_GET); $msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    if (input('action') === 'delete') {
        $db->beginTransaction();
        $db->prepare('DELETE FROM redemption_logs WHERE redemption_id = ?')->execute([$id]);
        $d = $db->prepare('DELETE FROM redemptions WHERE redemption_id = ?');
        $d->execute([$id]);
        $db->commit();
        $_SESSION['msg'] = $d->rowCount() ? 'Rekod dipadam.' : 'Rekod tidak dijumpai.';
        header('Location: ../cashier/dashboard.php'); exit;
    }
    $name = input('full_name'); $ic = strtoupper(str_replace(['-', ' '], '', input('ic_number')));
    $pass = strtoupper(str_replace(' ', '', input('smart_ai_pass_no'))); $pax = (int)input('pax');
    if ($name === '' || $pass === '' || !preg_match('/^[A-Z0-9]{6,20}$/', $ic) || $pax < 1 || $pax > 20) $msg = 'Semak maklumat (Pax 1 hingga 20).';
    else try {
        $s = $db->prepare("UPDATE redemptions SET full_name=?, ic_number=?, smart_ai_pass_no=?, pax=? WHERE redemption_id=? AND redemption_status='pending'");
        $s->execute([$name, $ic, $pass, $pax, $id]);
        $msg = $s->rowCount() ? 'Rekod dikemas kini.' : 'Tiada perubahan.';
    } catch (PDOException $ex) { $msg = 'Gagal. No. Pas mungkin sudah digunakan.'; }
}
$s = $db->prepare('SELECT r.*, p.product_name FROM redemptions r JOIN products p USING (product_id) WHERE redemption_id = ?');
$s->execute([$id]);
if (!($r = $s->fetch())) exit('Rekod tidak dijumpai.');
page('Rekod ' . $r['reference_no'], '../');
echo '<nav><a href="../cashier/dashboard.php">Senarai rekod</a></nav>';
if ($msg) echo '<p class="alert">' . e($msg) . '</p>';
echo '<p>' . e($r['product_name']) . '<br>' . e($r['email']) . '<br>Daftar: ' . e($r['created_at']) . '<br>Status: ' . e($r['redemption_status']) . '</p>';
$lock = $r['redemption_status'] === 'redeemed' ? ' disabled' : '';
?>
<form method="post"><input type="hidden" name="csrf" value="<?= csrf() ?>">
<?php foreach (['full_name' => 'Nama', 'ic_number' => 'No. IC', 'smart_ai_pass_no' => 'No. Pas Smart AI', 'pax' => 'Pax'] as $k => $l): ?>
<label><?= $l ?><input name="<?= $k ?>" value="<?= e($r[$k]) ?>" required<?= $lock ?>></label>
<?php endforeach ?><button<?= $lock ?>>Simpan pembetulan</button></form>
<?php if ($lock): ?>
<form method="post" action="../cashier/dashboard.php" onsubmit="return confirm('Batalkan status Redeemed?')">
<input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="action" value="reverted">
<label>Sebab pembatalan<input name="reason" required></label><button>Batalkan Redeemed</button></form>
<?php endif ?>
<form method="post" onsubmit="return confirm('Padam rekod ini secara kekal?')">
<input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="action" value="delete"><button>Padam rekod</button></form>
<h2>Sejarah</h2><ul>
<?php $h = $db->prepare('SELECT l.*, a.full_name FROM redemption_logs l JOIN admins a ON a.admin_id = l.performed_by WHERE redemption_id = ? ORDER BY log_id'); $h->execute([$id]);
foreach ($h as $l) echo '<li>' . e($l['created_at'] . ' | ' . $l['action'] . ' | ' . $l['full_name'] . ' ' . $l['reason']) . '</li>'; ?>
</ul>
<?php page_end();
