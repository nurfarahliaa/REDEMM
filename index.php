<?php
require 'includes/functions.php';
$want = (int)input('program', $_GET);
$s = $db->prepare('SELECT * FROM programs WHERE status = 1 AND CURDATE() BETWEEN start_date AND end_date AND (? = 0 OR program_id = ?) ORDER BY program_id LIMIT 1');
$s->execute([$want, $want]);
if (!($g = $s->fetch())) { page('Pendaftaran ditutup'); echo '<p>Program ini belum dibuka atau sudah tamat.</p>'; page_end(); exit; }
$s = $db->prepare('SELECT p.product_id, p.product_name FROM products p JOIN program_products x USING (product_id) WHERE x.program_id = ? AND p.status = 1');
$s->execute([$g['program_id']]); $products = $s->fetchAll();
$links = $db->query('SELECT p.product_name, s.platform, s.social_url FROM social_links s JOIN products p USING (product_id) WHERE s.status = 1')->fetchAll();
$error = $_SESSION['error'] ?? ''; $old = $_SESSION['old'] ?? [];
unset($_SESSION['error'], $_SESSION['old']);
$v = fn($k) => e($old[$k] ?? '');
page($g['name']);
if ($error) echo '<p class="alert">' . e($error) . '</p>';
?>
<form method="post" action="submit_redemption.php">
<input type="hidden" name="csrf" value="<?= csrf() ?>">
<input type="hidden" name="program_id" value="<?= $g['program_id'] ?>">
<label>Email<input type="email" name="email" maxlength="150" value="<?= $v('email') ?>" required></label>
<label>Nama penuh (seperti dalam IC)<input name="full_name" maxlength="150" value="<?= $v('full_name') ?>" required></label>
<label>No. Kad Pengenalan<input name="ic_number" maxlength="20" value="<?= $v('ic_number') ?>" required></label>
<label><?= e($g['pass_label']) ?><input name="smart_ai_pass_no" maxlength="100" value="<?= $v('smart_ai_pass_no') ?>" required></label>
<label>Produk<select name="product_id" required><option value="">Pilih produk</option>
<?php foreach ($products as $p): ?><option value="<?= $p['product_id'] ?>"<?= ($old['product_id'] ?? '') == $p['product_id'] ? ' selected' : '' ?>><?= e($p['product_name']) ?></option><?php endforeach ?>
</select></label>
<label>Bilangan Pax<select name="pax" required><?php for ($i = 1; $i <= $g['max_pax']; $i++): ?><option value="<?= $i ?>"<?= ($old['pax'] ?? '') == $i ? ' selected' : '' ?>><?= $i ?> Pax</option><?php endfor ?></select></label>
<div class="alert"><p><b>Maksimum <?= (int)$g['max_pax'] ?> Pax bagi setiap pas.</b></p><p><em><?= nl2br(e($g['clause'])) ?></em></p></div>
<label class="check"><input type="checkbox" name="confirmation" value="1" required> Saya telah membaca, memahami dan bersetuju dengan pengesahan di atas.</label>
<label class="check"><input type="checkbox" name="privacy" value="1" required> Saya bersetuju maklumat saya, termasuk No. IC, dikumpul dan digunakan untuk semakan redemption program ini.</label>
<button>Hantar pendaftaran</button>
</form>
<div class="social-links"><?php foreach ($links as $l): if (preg_match('#^https://#', $l['social_url'])): ?>
<a class="social-link social-<?= strtolower(e($l['platform'])) ?>" href="<?= e($l['social_url']) ?>" aria-label="<?= e($l['platform']) ?>" title="<?= e($l['platform']) ?>" style="background:none;box-shadow:none;border:0;padding:0" rel="noopener noreferrer" target="_blank">
<?php $socialMark = ['Facebook' => 'f', 'Instagram' => '◎', 'TikTok' => '♪', 'Youtube' => '▶', 'YouTube' => '▶']; ?>
<?php $icon = 'assets/images/social/' . preg_replace('/[^a-z]/', '', strtolower($l['platform'])) . '.png'; ?>
<?php if (is_file(__DIR__ . '/' . $icon)): ?><img src="<?= $icon ?>" alt="" width="44" height="44" style="display:block">
<?php else: ?><span class="social-icon" aria-hidden="true"><?= e($socialMark[$l['platform']] ?? '↗') ?></span><?php endif ?></a>
<?php endif; endforeach; ?></div><?php page_end();
