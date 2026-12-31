<?php
require 'includes/functions.php';
$s = $db->prepare('SELECT role FROM admins WHERE admin_id = ?');
$s->execute([$_SESSION['uid'] ?? 0]);
$to = $s->fetchColumn() === 'admin' ? 'admin_login.php' : 'login.php';
$_SESSION = []; session_destroy(); header("Location: $to");
