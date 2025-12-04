## Shuttle Kampus - Aplikasi Pengelolaan Armada Bus

**Precondition:**
- PHP (dengan `mysqli`) terinstall
- MySQL / MySQL Server terinstall dan running
- Browser untuk mengakses aplikasi

**Project Structure:**
- `index.php` — daftar & aksi CRUD
- `tambah.php` — form tambah data
- `ubah.php` — form ubah data
- `koneksi.php` — file koneksi ke database (penting)

**Getting Started**

1) Pastikan MySQL berjalan. Di macOS yang menggunakan MySQL resmi, binary klien biasanya berada di `/usr/local/mysql/bin/mysql`.

```bash
/usr/local/mysql/bin/mysql -u root -p
```

Masukkan password root MySQL ketika diminta.

2) (Opsional) Buat database & user khusus aplikasi (lebih aman daripada pakai `root`):

Jalankan perintah SQL ini di dalam client MySQL (ganti `your_password_here`):

```sql
CREATE DATABASE IF NOT EXISTS `Shuttle_Kampus` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
CREATE USER 'appuser'@'localhost' IDENTIFIED BY 'your_password_here';
GRANT ALL PRIVILEGES ON `Shuttle_Kampus`.* TO 'appuser'@'localhost';
FLUSH PRIVILEGES;
```

3) Perbarui `koneksi.php` dengan kredensial yang benar.
- Lokasi file: `koneksi.php`
- Contoh `koneksi.php` (gunakan `127.0.0.1` untuk menghindari perbedaan socket/TCP):

```php
<?php
$host = "127.0.0.1"; // gunakan 127.0.0.1 agar terkoneksi lewat TCP
$user = "appuser";    // ganti dengan user yang Anda buat
$pass = "your_password_here"; // ganti dengan password user
$db   = "Shuttle_Kampus";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Gagal: (" . mysqli_connect_errno() . ") " . mysqli_connect_error());
}
?>
```

4) Jalankan aplikasi
Untuk tes cepat, Anda bisa pakai PHP built-in server dari folder proyek:

- change directory ke folder project
- Akses local server dengan menjalankan command:

```bash
cd /path/to/uts-php-transportasi-kampus
php -S localhost:8000
# lalu buka http://localhost:8000 pada browser
```

5) Tes koneksi via PHP CLI (cek apakah PHP dapat terhubung ke DB. Jika tidak ada pesan error di console, maka DB terkoneksi):

```bash
php koneksi.php
```

Troubleshooting umum
- "Access denied for user 'root'@'localhost' (using password: NO)"
  - Artinya kredensial di `koneksi.php` salah (mis. password kosong), atau Anda mencoba pakai `root` tanpa password.
  - Solusi: pakai user yang sudah dibuat, atau isi password root yang benar (kurang direkomendasikan untuk aplikasi).

- Perbedaan `localhost` vs `127.0.0.1`
  - `localhost` biasanya mencoba koneksi lewat socket Unix, sedangkan `127.0.0.1` pakai TCP. Jika Anda mengalami masalah socket, coba ganti host ke `127.0.0.1` atau sebutkan socket eksplisit:

```php
$conn = mysqli_connect('localhost', 'appuser', 'your_password', 'Shuttle_Kampus', 0, '/tmp/mysql.sock');
```

- Tidak menemukan `mysql` command (macOS)
  - Jika `mysql` tidak ada di PATH, gunakan lokasi penuh `/usr/local/mysql/bin/mysql` atau tambahkan ke PATH Anda.