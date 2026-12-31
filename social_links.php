<?php
require '../includes/functions.php';
require_role(['admin']);
$platforms = ['Facebook', 'Instagram', 'Youtube', 'TikTok'];
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $pid = (int)input('product_id'); $pf = input('platform'); $url = input('url');
    if (!in_array($pf, $platforms, true) || !preg_match('#^https://\S+$#', $url) || strlen($url) > 500) $msg = 'Masukkan URL bermula https://';
    else {
        $db->prepare('INSERT INTO social_links (product_id,platform,social_url) VALUES (?,?,?) ON DUPLICATE KEY UPDATE social_url = VALUES(social_url), status = 1')->execute([$pid, $pf, $url]);
        $msg = 'Pautan disimpan.';
    }
}
page('Pautan media sosial', '../');
echo '<nav><a href="dashboard.php">Dashboard</a></nav>';
if ($msg) echo '<p class="alert">' . e($msg) . '</p>';
?>
<form method="post"><input type="hidden" name="csrf" value="<?= csrf() ?>">
<label>Produk<select name="product_id"><?php foreach ($db->query('SELECT * FROM products') as $p): ?><option value="<?= $p['product_id'] ?>"><?= e($p['product_name']) ?></option><?php endforeach ?></select></label>
<label>Platform<select name="platform"><?php foreach ($platforms as $pf): ?><option><?= $pf ?></option><?php endforeach ?></select></label>
<label>URL rasmi<input type="url" name="url" required></label><button>Simpan pautan</button></form>
<ul><?php foreach ($db->query('SELECT p.product_name, s.platform, s.social_url FROM social_links s JOIN products p USING (product_id) ORDER BY 1,2') as $l): ?>
<li><?= e($l['product_name'] . ' | ' . $l['platform'] . ': ' . $l['social_url']) ?></li><?php endforeach ?></ul>
<?php page_end();
