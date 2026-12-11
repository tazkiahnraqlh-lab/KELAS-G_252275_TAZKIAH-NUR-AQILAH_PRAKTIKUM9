
<?php
// buat-hash.php - menghasilkan SQL akun petugas
$hash = password_hash("petugas123", PASSWORD_DEFAULT);

echo "<pre>INSERT INTO pengguna (username, nama, sandi, peran)
VALUES ('petugas', 'Petugas', '" . $hash . "', 'user');</pre>";
