PEMASANGAN (PHP 8.0+, MySQL 8.0.16+ atau MariaDB 10.2.1+, sambungan pdo_mysql dan mbstring)
1. Import database/redemption_melaka.sql (sekali sahaja).
2. Ubah config/database.php (guna pengguna MySQL berkata laluan di server sebenar).
3. Buka http://localhost/redemption/setup_admin.php, buat Admin, kemudian PADAM fail itu.
   Akaun Cashier: log masuk Admin, klik Akaun.
4. Buka index.php (pelanggan) atau login.php (petugas).

Sebelum live: guna HTTPS; jika bukan Apache, sekat akses web ke config/, includes/, database/, tools/.
Pautan sosial diurus oleh Admin di admin/social_links.php.
Jika database lama sudah diimport, jalankan database/kemaskini.sql (bukan import semula).
