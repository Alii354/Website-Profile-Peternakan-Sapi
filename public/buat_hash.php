<?php

/*
|--------------------------------------------------------------------------
| SCRIPT PEMBUAT HASH PASSWORD ADMIN
|--------------------------------------------------------------------------
|
| 1. Ganti 'password_baru_anda' di bawah dengan password yang Anda inginkan.
| 2. Buka file ini di browser (http://localhost:8080/buat_hash.php).
| 3. Salin hash yang muncul.
| 4. HAPUS FILE INI SETELAH SELESAI.
|
*/

// TULIS PASSWORD BARU ANDA DI SINI
$password_baru = 'sapi0123';

// Script akan membuat hash-nya
$hash = password_hash($password_baru, PASSWORD_DEFAULT);

echo "Password Anda: " . htmlspecialchars($password_baru) . "<br><br>";
echo "Hash (salin kode ini): <br>";
echo "<strong>" . htmlspecialchars($hash) . "</strong>";

?>
