<?php
require '../includes/functions.php';
require_role(['admin']);
$pid = (int)input('id', $_GET); $gid = (int)input('program', $_GET);
$s = $db->prepare('SELECT product_name FROM products WHERE product_id = ?');
$s->execute([$pid]);
if (!($name = $s->fetchColumn())) exit('Produk tidak dijumpai.');
$s = $db->prepare('SELECT r.*, g.name program_name FROM redemptions r JOIN programs g USING (program_id) WHERE r.product_id = ? AND (? = 0 OR r.program_id = ?) ORDER BY r.created_at DESC');
$s->execute([$pid, $gid, $gid]); $rows = $s->fetchAll();
$pax = array_sum(array_column($rows, 'pax'));
$done = array_sum(array_column(array_filter($rows, fn($r) => $r['redemption_status'] === 'redeemed'), 'pax'));
page($name, '../');
?>
<nav><a href="dashboard.php?program=<?= $gid ?>">Kembali ke Dashboard</a></nav>
<p><b>Pendaftaran:</b> <?= count($rows) ?> | <b>Pax daftar:</b> <?= $pax ?> | <b>Pax redeem:</b> <?= $done ?> | <b>Baki:</b> <?= $pax - $done ?></p>
<div class="scroll"><table><tr><th>Rujukan<th>Nama / IC<th>Program<th>Pax<th>Daftar<th>Status</tr>
<?php foreach ($rows as $r): ?>
<tr><td><a href="redemption_detail.php?id=<?= $r['redemption_id'] ?>"><?= e($r['reference_no']) ?></a><td><?= e($r['full_name']) ?><br><?= e($r['ic_number']) ?><td><?= e($r['program_name']) ?><td><?= (int)$r['pax'] ?><td><?= e($r['created_at']) ?>
<td><?= $r['redemption_status'] === 'redeemed' ? 'Redeemed<br>' . e($r['redeemed_at']) : 'Belum Redeem' ?></tr>
<?php endforeach ?></table></div>
<?php if (!$rows) echo '<p>Belum ada pendaftaran untuk produk ini.</p>'; echo '<script src="../assets/refresh.js"></script>'; page_end();
