<?php
require 'includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
check_csrf();
function back($msg) { $_SESSION['error'] = $msg; $_SESSION['old'] = $_POST; header('Location: index.php?program=' . (int)input('program_id')); exit; }
$gid = (int)input('program_id');
$s = $db->prepare('SELECT max_pax FROM programs WHERE program_id = ? AND status = 1 AND CURDATE() BETWEEN start_date AND end_date');
$s->execute([$gid]);
if (!($max = (int)$s->fetchColumn())) back('Program sudah ditutup.');

$email = input('email'); $name = input('full_name'); $pass = strtoupper(str_replace(' ', '', input('smart_ai_pass_no')));
$ic = strtoupper(str_replace(['-', ' '], '', input('ic_number')));
$pid = (int)input('product_id'); $pax = (int)input('pax');

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) back('Masukkan email yang sah.');
if ($name === '' || mb_strlen($name) > 150) back('Masukkan nama penuh.');
if (!preg_match('/^[A-Z0-9]{6,20}$/', $ic)) back('Semak No. IC anda.');
if ($pass === '' || mb_strlen($pass) > 100) back('Masukkan nombor pas.');
if ($pax < 1 || $pax > $max) back("Pilih 1 hingga $max Pax.");
if (input('confirmation') !== '1' || input('privacy') !== '1') back('Tandakan kedua-dua kotak persetujuan.');
$s = $db->prepare('SELECT 1 FROM products p JOIN program_products x USING (product_id) WHERE p.product_id = ? AND p.status = 1 AND x.program_id = ?');
$s->execute([$pid, $gid]);
if (!$s->fetch()) back('Pilih produk.');

$ref = 'RDM-' . strtoupper(bin2hex(random_bytes(5)));
try {
    $db->prepare('INSERT INTO redemptions (reference_no,email,full_name,ic_number,smart_ai_pass_no,product_id,pax,confirmation,privacy_consent_at,program_id) VALUES (?,?,?,?,?,?,?,1,NOW(),?)')
       ->execute([$ref, $email, $name, $ic, $pass, $pid, $pax, $gid]);
} catch (PDOException $ex) {
    if ($ex->getCode() === '23000') back('Pendaftaran tidak dapat diterima. Nombor pas ini mungkin sudah didaftarkan; sila hubungi kaunter.');
    error_log($ex->getMessage()); back('Pendaftaran gagal disimpan. Cuba lagi.');
}
$_SESSION['ref'] = $ref;
header('Location: success.php');
