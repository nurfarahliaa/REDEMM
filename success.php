<?php
require 'includes/functions.php';
$s = $db->prepare('SELECT r.*, p.product_name, g.name program_name, g.pass_label FROM redemptions r JOIN products p USING (product_id) JOIN programs g USING (program_id) WHERE reference_no = ?');
$s->execute([$_SESSION['ref'] ?? '']);
if (!($r = $s->fetch())) { header('Location: index.php'); exit; }
page('Pendaftaran berjaya');
?>
<div class="ticket"><strong><?= e($r['reference_no']) ?></strong>
<p><?= e($r['program_name']) ?><br><?= e($r['full_name']) ?><br><?= e($r['product_name']) ?><br><?= (int)$r['pax'] ?> Pax<br><?= e($r['pass_label']) ?>: <?= e($r['smart_ai_pass_no']) ?><br>IC: ******<?= e(substr($r['ic_number'], -4)) ?></p></div>
<?php
$https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
$url = ($https ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/cashier/dashboard.php?q=' . urlencode($r['reference_no']);
?>
<div id="qr" style="background:#fff;padding:16px;display:inline-block;margin:16px 0"></div>
<p>Sila screenshot halaman ini dan tunjukkan kod QR kepada Cashier.</p>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
if (window.QRCode) new QRCode(document.getElementById('qr'), {text: <?= json_encode($url, JSON_HEX_TAG | JSON_HEX_AMP) ?>, width: 220, height: 220});
else document.getElementById('qr').textContent = <?= json_encode($r['reference_no'], JSON_HEX_TAG) ?>;
</script>
<p><b>SILA TUNJUKKAN HALAMAN PENGESAHAN INI KEPADA CASHIER / PEGAWAI YANG BERTUGAS BERSERTA DOKUMEN BERIKUT UNTUK SEMAKAN SEBELUM MASUK:</b></p>
<ul><li>Kad Pengenalan (IC) semua ahli keluarga / peserta yang terlibat.</li><li>Pas yang didaftarkan (<?= e($r['pass_label']) ?>).</li><li>Halaman pengesahan borang redemption ini.</li></ul>
<p><a href="index.php?program=<?= (int)$r['program_id'] ?>">Daftar pas tambahan</a></p>
<?php page_end();
