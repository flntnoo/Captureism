# Technical Specification Manual  
## Captureism

---

## 1. Document Information

| Item | Description |
|---|---|
| Document Name | Technical Specification Manual |
| Product Name | Captureism |
| Project Type | Web Application |
| Platform | Web Browser |
| Backend | PHP Native |
| Database | MySQL / MariaDB |
| Web Server | Apache |
| Operating System | Ubuntu Server |
| Deployment Target | Google Cloud Platform Virtual Machine |
| Version | TSM v1.0 |

---

## 2. Technical Overview

**Captureism** adalah aplikasi photobooth digital berbasis web yang dibangun menggunakan PHP Native, MySQL/MariaDB, HTML, CSS, dan JavaScript. Aplikasi ini berjalan pada Apache web server di atas Ubuntu Server yang di-deploy pada Google Cloud Platform Virtual Machine.

Aplikasi memungkinkan pengguna mengambil foto melalui kamera browser menggunakan JavaScript `getUserMedia()`, memilih frame custom dari database, lalu menyimpan hasil foto ke server. Metadata foto disimpan pada tabel `photos`, data frame disimpan pada tabel `frames`, dan data admin disimpan pada tabel `admins`.

---

## 3. Technology Stack

| Layer | Technology |
|---|---|
| Operating System | Ubuntu Server |
| Cloud Provider | Google Cloud Platform |
| Web Server | Apache2 |
| Backend | PHP Native |
| Database | MySQL / MariaDB |
| Frontend | HTML, CSS, JavaScript |
| Camera Access | JavaScript `getUserMedia()` |
| File Storage | Local server folder |
| Security | PHP Session, Password Hashing, Input Validation |
| Firewall | UFW / GCP Firewall Rules |

---

## 4. System Architecture

### 4.1 Architecture Type

Captureism menggunakan arsitektur sederhana berbasis **client-server**.

```text
Browser / Client
      ↓
Apache Web Server
      ↓
PHP Application
      ↓
MySQL / MariaDB Database
```

### 4.2 Main Architecture Flow

```text
Visitor membuka website
↓
Apache menerima request
↓
PHP memproses halaman
↓
PHP mengambil data dari database jika diperlukan
↓
HTML, CSS, dan JavaScript dikirim ke browser
↓
Browser menjalankan kamera melalui JavaScript
↓
Foto dikirim kembali ke backend PHP
↓
PHP menyimpan file foto dan metadata ke database
```

### 4.3 Component Overview

| Component | Description |
|---|---|
| Browser | Menampilkan UI dan mengakses kamera perangkat |
| Apache | Web server untuk menjalankan file PHP |
| PHP Backend | Memproses request, validasi data, session, database, dan file |
| MySQL/MariaDB | Menyimpan data admin, frame, dan foto |
| Local Storage Folder | Menyimpan file foto hasil capture dan file frame |
| Admin Dashboard | Mengelola data foto yang tersimpan |

---

## 5. Application Folder Structure

Struktur folder aplikasi Captureism:

```text
captureism/
├── index.php
├── photobooth.php
├── gallery.php
├── save_photo.php
├── config/
│   └── database.php
├── admin/
│   ├── login.php
│   ├── dashboard.php
│   ├── delete_photo.php
│   └── logout.php
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── photobooth.js
│   └── frames/
│       ├── classic-frame.png
│       ├── polaroid-frame.png
│       ├── cute-frame.png
│       └── minimal-frame.png
├── uploads/
│   └── photos/
└── database/
    └── schema.sql
```

---

## 6. File and Folder Description

| Path | Description |
|---|---|
| `index.php` | Halaman utama aplikasi |
| `photobooth.php` | Halaman untuk mengambil foto dan memilih frame |
| `gallery.php` | Halaman untuk menampilkan galeri foto |
| `save_photo.php` | Backend untuk menyimpan foto dan metadata |
| `config/database.php` | File koneksi database |
| `admin/login.php` | Halaman login admin |
| `admin/dashboard.php` | Halaman dashboard admin |
| `admin/delete_photo.php` | Backend untuk menghapus foto |
| `admin/logout.php` | Proses logout admin |
| `assets/css/style.css` | File styling aplikasi |
| `assets/js/photobooth.js` | Script kamera, capture, frame selection, dan submit foto |
| `assets/frames/` | Folder penyimpanan file frame custom |
| `uploads/photos/` | Folder penyimpanan hasil foto pengguna |
| `database/schema.sql` | File SQL untuk membuat tabel database |

---

## 7. Database Specification

Database digunakan untuk menyimpan data admin, data frame, dan data foto.

### 7.1 Database Name

```text
captureism_db
```

---

## 8. Database Schema

### 8.1 Table: `admins`

Tabel `admins` digunakan untuk menyimpan data akun admin.

```sql
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 8.2 Table: `frames`

Tabel `frames` digunakan untuk menyimpan data frame custom.

```sql
CREATE TABLE frames (
    id INT AUTO_INCREMENT PRIMARY KEY,
    frame_name VARCHAR(100) NOT NULL,
    frame_file VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 8.3 Table: `photos`

Tabel `photos` digunakan untuk menyimpan metadata foto pengguna.

```sql
CREATE TABLE photos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(100) NOT NULL,
    photo_path VARCHAR(255) NOT NULL,
    frame_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (frame_id) REFERENCES frames(id)
);
```

---

## 9. Database Relationship

Relasi utama pada database Captureism:

```text
frames.id 1 ──── * photos.frame_id
```

Keterangan:

- Satu frame dapat digunakan oleh banyak foto.
- Satu foto hanya menggunakan satu frame.
- Tabel `photos` menyimpan `frame_id` sebagai foreign key ke tabel `frames`.

---

## 10. Initial Data

### 10.1 Initial Frame Data

Data frame dimasukkan secara manual ke tabel `frames`.

```sql
INSERT INTO frames (frame_name, frame_file) VALUES
('Classic Frame', 'assets/frames/classic-frame.png'),
('Polaroid Frame', 'assets/frames/polaroid-frame.png'),
('Cute Frame', 'assets/frames/cute-frame.png'),
('Minimal Frame', 'assets/frames/minimal-frame.png');
```

### 10.2 Initial Admin Data

Password admin harus dibuat menggunakan `password_hash()` dari PHP.

Contoh pembuatan hash password:

```php
<?php
echo password_hash('admin123', PASSWORD_DEFAULT);
?>
```

Setelah hash dibuat, data admin dapat dimasukkan ke database.

```sql
INSERT INTO admins (username, password) VALUES
('admin', '$2y$10$examplehashedpassword');
```

Catatan:

```text
Nilai password pada query di atas hanya contoh.
Password asli harus menggunakan hasil dari password_hash().
```

---

## 11. Database Connection

File koneksi database berada pada:

```text
config/database.php
```

Contoh konfigurasi koneksi:

```php
<?php
$host = "localhost";
$dbname = "captureism_db";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed.");
}
?>
```

Catatan teknis:

- Gunakan PDO untuk query database.
- Jangan menampilkan detail error database kepada user umum.
- Detail error dapat dicatat secara internal jika diperlukan.

---

## 12. Page and Endpoint Specification

## 12.1 `index.php`

### Purpose

Menampilkan halaman utama aplikasi Captureism.

### Method

```text
GET
```

### Data Source

Tidak wajib mengambil data dari database.

### Output

- Nama aplikasi
- Deskripsi singkat
- Tombol ke halaman Photobooth
- Tombol ke halaman Gallery
- Navigasi utama

---

## 12.2 `photobooth.php`

### Purpose

Menampilkan halaman photobooth untuk mengambil foto, memilih frame, dan menyimpan foto.

### Method

```text
GET
```

### Data Source

Mengambil data frame dari tabel `frames`.

### Query

```sql
SELECT id, frame_name, frame_file
FROM frames
ORDER BY id ASC;
```

### Output

- Preview kamera
- Tombol capture
- Input nama pengguna
- Pilihan frame
- Preview frame
- Tombol simpan

---

## 12.3 `save_photo.php`

### Purpose

Memproses penyimpanan foto dari halaman Photobooth.

### Method

```text
POST
```

### Input

| Field | Type | Required |
|---|---|---|
| user_name | String | Yes |
| frame_id | Integer | Yes |
| photo_data | Base64 / Blob | Yes |

### Process

1. Menerima data `user_name`, `frame_id`, dan `photo_data`.
2. Memvalidasi `user_name`.
3. Memvalidasi `frame_id` ke tabel `frames`.
4. Memvalidasi data foto.
5. Membuat nama file foto yang unik.
6. Menyimpan file foto ke folder `uploads/photos/`.
7. Menyimpan metadata foto ke tabel `photos`.
8. Mengembalikan response berhasil atau gagal.

### Query Validasi Frame

```sql
SELECT id FROM frames WHERE id = ?;
```

### Query Insert Photo

```sql
INSERT INTO photos (user_name, photo_path, frame_id)
VALUES (?, ?, ?);
```

### Output Success

```json
{
  "status": "success",
  "message": "Foto berhasil disimpan ke galeri."
}
```

### Output Error

```json
{
  "status": "error",
  "message": "Foto gagal disimpan. Silakan coba lagi."
}
```

---

## 12.4 `gallery.php`

### Purpose

Menampilkan semua foto yang sudah tersimpan di database.

### Method

```text
GET
```

### Data Source

Mengambil data dari tabel `photos` dan `frames`.

### Query

```sql
SELECT 
    photos.id,
    photos.user_name,
    photos.photo_path,
    photos.created_at,
    frames.frame_name,
    frames.frame_file
FROM photos
JOIN frames ON photos.frame_id = frames.id
ORDER BY photos.created_at DESC;
```

### Output

- Grid foto
- Nama pengguna
- Nama frame
- Tanggal foto dibuat
- Empty state jika belum ada data

---

## 12.5 `admin/login.php`

### Purpose

Menampilkan form login dan memproses autentikasi admin.

### Method

```text
GET, POST
```

### Input POST

| Field | Type | Required |
|---|---|---|
| username | String | Yes |
| password | String | Yes |

### Process

1. Admin memasukkan username dan password.
2. Sistem mencari username pada tabel `admins`.
3. Sistem memverifikasi password menggunakan `password_verify()`.
4. Jika valid, session admin dibuat.
5. Admin diarahkan ke dashboard.
6. Jika tidak valid, pesan error ditampilkan.

### Query

```sql
SELECT id, username, password
FROM admins
WHERE username = ?;
```

### Session Data

```php
$_SESSION['admin_id'] = $admin['id'];
$_SESSION['admin_username'] = $admin['username'];
```

---

## 12.6 `admin/dashboard.php`

### Purpose

Menampilkan dashboard admin untuk melihat dan menghapus foto.

### Method

```text
GET
```

### Access Rule

Hanya admin yang sudah login yang dapat mengakses halaman ini.

### Session Check

```php
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
```

### Query Total Foto

```sql
SELECT COUNT(*) AS total_photos FROM photos;
```

### Query Daftar Foto

```sql
SELECT 
    photos.id,
    photos.user_name,
    photos.photo_path,
    photos.created_at,
    frames.frame_name
FROM photos
JOIN frames ON photos.frame_id = frames.id
ORDER BY photos.created_at DESC;
```

### Output

- Total foto
- Daftar foto
- Nama pengguna
- Nama frame
- Waktu foto dibuat
- Tombol hapus
- Tombol logout

---

## 12.7 `admin/delete_photo.php`

### Purpose

Menghapus data foto dari database dan menghapus file foto dari folder server.

### Method

```text
POST
```

### Input

| Field | Type | Required |
|---|---|---|
| photo_id | Integer | Yes |

### Access Rule

Hanya admin yang sudah login yang dapat menjalankan proses ini.

### Process

1. Mengecek session admin.
2. Menerima `photo_id`.
3. Memvalidasi `photo_id`.
4. Mengambil data foto dari database.
5. Menghapus data foto dari tabel `photos`.
6. Menghapus file foto dari folder `uploads/photos/`.
7. Mengarahkan kembali ke dashboard.

### Query Select Photo

```sql
SELECT id, photo_path
FROM photos
WHERE id = ?;
```

### Query Delete Photo

```sql
DELETE FROM photos
WHERE id = ?;
```

---

## 12.8 `admin/logout.php`

### Purpose

Menghapus session admin dan mengarahkan admin ke halaman login.

### Method

```text
GET
```

### Process

```php
session_start();
session_unset();
session_destroy();

header("Location: login.php");
exit;
```

---

## 13. Frontend Technical Specification

## 13.1 Camera Access

Akses kamera dilakukan menggunakan JavaScript `navigator.mediaDevices.getUserMedia()`.

Contoh alur:

```javascript
navigator.mediaDevices.getUserMedia({ video: true })
  .then(function(stream) {
    video.srcObject = stream;
  })
  .catch(function(error) {
    console.error("Camera access error:", error);
  });
```

### Technical Notes

- Kamera membutuhkan izin dari pengguna.
- Kamera lebih stabil digunakan melalui HTTPS.
- Jika akses kamera ditolak, sistem harus menampilkan pesan error.

---

## 13.2 Capture Photo

Foto diambil dari elemen `<video>` dan digambar ke elemen `<canvas>`.

Contoh alur:

```javascript
canvas.width = video.videoWidth;
canvas.height = video.videoHeight;

const context = canvas.getContext("2d");
context.drawImage(video, 0, 0, canvas.width, canvas.height);

const photoData = canvas.toDataURL("image/png");
```

---

## 13.3 Frame Selection

Frame diambil dari database melalui PHP dan ditampilkan sebagai pilihan pada halaman Photobooth.

Contoh bentuk HTML:

```html
<label>
  <input type="radio" name="frame_id" value="1">
  <img src="assets/frames/classic-frame.png" alt="Classic Frame">
</label>
```

### Behavior

- User memilih satu frame.
- Nilai `frame_id` dikirim ke backend.
- Backend memvalidasi `frame_id` ke tabel `frames`.

---

## 13.4 Save Photo Request

Data foto dikirim dari JavaScript ke `save_photo.php`.

Contoh request:

```javascript
fetch("save_photo.php", {
  method: "POST",
  body: formData
})
.then(response => response.json())
.then(data => {
  console.log(data);
});
```

Data yang dikirim:

```text
user_name
frame_id
photo_data
```

---

## 14. Backend Technical Specification

## 14.1 Input Sanitization

Input nama pengguna harus dibersihkan sebelum diproses.

Contoh:

```php
$userName = trim($_POST['user_name']);
$userName = htmlspecialchars($userName, ENT_QUOTES, 'UTF-8');
```

## 14.2 Frame Validation

`frame_id` harus divalidasi ke tabel `frames`.

```php
$stmt = $pdo->prepare("SELECT id FROM frames WHERE id = ?");
$stmt->execute([$frameId]);
$frame = $stmt->fetch();

if (!$frame) {
    // return error
}
```

## 14.3 Photo File Naming

Nama file foto harus unik.

Contoh format:

```text
photo_YYYYMMDD_HHMMSS_uniqueid.png
```

Contoh implementasi:

```php
$fileName = 'photo_' . date('Ymd_His') . '_' . uniqid() . '.png';
```

## 14.4 Photo Storage Path

File foto disimpan pada:

```text
uploads/photos/
```

Path yang disimpan ke database:

```text
uploads/photos/photo_20260611_120000_abc123.png
```

## 14.5 Insert Photo Metadata

Setelah file tersimpan, metadata dimasukkan ke tabel `photos`.

```php
$stmt = $pdo->prepare("
    INSERT INTO photos (user_name, photo_path, frame_id)
    VALUES (?, ?, ?)
");

$stmt->execute([$userName, $photoPath, $frameId]);
```

---

## 15. Security Technical Specification

## 15.1 Password Hashing

Password admin harus disimpan menggunakan `password_hash()`.

```php
$passwordHash = password_hash($password, PASSWORD_DEFAULT);
```

Verifikasi password menggunakan `password_verify()`.

```php
if (password_verify($password, $admin['password'])) {
    // login success
}
```

## 15.2 Session Security

Session digunakan untuk menjaga status login admin.

```php
session_start();
```

Session admin dibuat setelah login berhasil:

```php
$_SESSION['admin_id'] = $admin['id'];
$_SESSION['admin_username'] = $admin['username'];
```

Dashboard wajib mengecek session:

```php
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
```

## 15.3 Prepared Statement

Semua query yang menerima input user harus menggunakan prepared statement.

Contoh:

```php
$stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
$stmt->execute([$username]);
```

## 15.4 File Security

Aturan keamanan file:

1. File foto harus memiliki nama unik.
2. Folder upload hanya digunakan untuk menyimpan hasil capture.
3. Sistem tidak menerima upload file manual dari perangkat user.
4. File frame disiapkan manual oleh developer.
5. Path file yang akan dihapus harus berasal dari database.
6. Proses hapus hanya dapat dijalankan oleh admin yang sudah login.

---

## 16. Server Deployment Specification

## 16.1 GCP VM Specification

Rekomendasi spesifikasi VM:

| Component | Recommendation |
|---|---|
| Cloud Provider | Google Cloud Platform |
| Machine Type | e2-micro / e2-small |
| OS | Ubuntu Server |
| Disk | 10 GB or higher |
| Network | Allow HTTP and HTTPS |
| Web Server | Apache2 |
| Backend Runtime | PHP |
| Database | MySQL / MariaDB |

---

## 16.2 Required Server Packages

Package yang dibutuhkan:

```bash
sudo apt update
sudo apt install apache2 php libapache2-mod-php mysql-server php-mysql unzip -y
```

Jika menggunakan MariaDB:

```bash
sudo apt update
sudo apt install apache2 php libapache2-mod-php mariadb-server php-mysql unzip -y
```

---

## 16.3 Apache Document Root

Aplikasi dapat ditempatkan pada:

```text
/var/www/html/captureism
```

URL akses:

```text
http://SERVER_IP/captureism
```

Jika menggunakan virtual host, aplikasi dapat diarahkan langsung ke root domain.

---

## 16.4 Folder Permission

Folder `uploads/photos/` harus dapat ditulis oleh Apache.

```bash
sudo chown -R www-data:www-data /var/www/html/captureism/uploads
sudo chmod -R 755 /var/www/html/captureism/uploads
```

Jika upload masih gagal, permission dapat disesuaikan:

```bash
sudo chmod -R 775 /var/www/html/captureism/uploads
```

---

## 16.5 Firewall Rules

Port yang perlu dibuka:

| Port | Service |
|---|---|
| 22 | SSH |
| 80 | HTTP |
| 443 | HTTPS |

UFW command:

```bash
sudo ufw allow OpenSSH
sudo ufw allow 80
sudo ufw allow 443
sudo ufw enable
sudo ufw status
```

Pada GCP Firewall, pastikan HTTP dan HTTPS juga diizinkan.

---

## 16.6 HTTPS Requirement

Akses kamera pada browser lebih stabil jika website menggunakan HTTPS.

Jika menggunakan domain, SSL dapat dipasang menggunakan Certbot.

```bash
sudo apt install certbot python3-certbot-apache -y
sudo certbot --apache
```

---

## 17. Error Handling Specification

| Error Condition | Handling |
|---|---|
| Database gagal terkoneksi | Tampilkan pesan umum: Database connection failed |
| Kamera tidak diizinkan | Tampilkan pesan kamera tidak dapat diakses |
| Nama kosong | Tampilkan pesan nama wajib diisi |
| Frame tidak dipilih | Tampilkan pesan pilih frame terlebih dahulu |
| Frame tidak valid | Tolak request dan tampilkan error |
| Foto kosong | Tolak request dan tampilkan error |
| File foto gagal disimpan | Tampilkan pesan gagal menyimpan foto |
| Login gagal | Tampilkan pesan username atau password salah |
| Akses dashboard tanpa login | Redirect ke halaman login |
| Foto tidak ditemukan | Tampilkan pesan foto tidak ditemukan |
| File foto tidak ditemukan saat hapus | Tetap hapus data database dan tampilkan pesan sesuai kondisi |

---

## 18. Testing Specification

## 18.1 Functional Testing

| Test Case | Expected Result |
|---|---|
| Membuka halaman Home | Halaman Home tampil |
| Membuka halaman Photobooth | Halaman Photobooth tampil |
| Mengizinkan kamera | Preview kamera tampil |
| Menolak kamera | Pesan error kamera tampil |
| Mengambil foto | Preview hasil foto tampil |
| Menyimpan tanpa nama | Sistem menampilkan error |
| Menyimpan tanpa frame | Sistem menampilkan error |
| Menyimpan foto valid | Foto tersimpan ke server dan database |
| Membuka Gallery | Foto yang tersimpan tampil |
| Login admin valid | Admin masuk dashboard |
| Login admin invalid | Sistem menampilkan error |
| Menghapus foto | Foto hilang dari database dan folder server |
| Logout admin | Session admin terhapus |

---

## 18.2 Database Testing

| Test Case | Expected Result |
|---|---|
| Insert data frame | Data masuk ke tabel `frames` |
| Insert data admin | Data masuk ke tabel `admins` |
| Simpan foto | Data masuk ke tabel `photos` |
| Simpan foto dengan frame_id | `frame_id` tersimpan dan valid |
| Join photos dan frames | Nama frame tampil sesuai foto |
| Hapus foto | Data hilang dari tabel `photos` |

---

## 18.3 Security Testing

| Test Case | Expected Result |
|---|---|
| Akses dashboard tanpa login | Redirect ke login |
| Login dengan password salah | Login ditolak |
| Kirim frame_id tidak valid | Request ditolak |
| Kirim nama kosong | Request ditolak |
| Hapus foto tanpa session admin | Request ditolak |
| Input script pada nama | Script tidak dieksekusi |

---

## 19. Final Technical Summary

Captureism dibangun menggunakan PHP Native, MySQL/MariaDB, Apache, HTML, CSS, dan JavaScript. Sistem berjalan pada Ubuntu Server di Google Cloud Platform Virtual Machine.

Aplikasi memiliki tiga tabel utama, yaitu `admins`, `frames`, dan `photos`. Tabel `photos` menyimpan `frame_id` sebagai relasi ke tabel `frames`, sehingga setiap foto dapat diketahui menggunakan frame yang mana.

Frontend menggunakan JavaScript untuk mengakses kamera browser, mengambil foto melalui elemen canvas, dan mengirim data foto ke backend. Backend PHP bertugas melakukan validasi, menyimpan file foto ke folder `uploads/photos/`, menyimpan metadata ke database, mengelola login admin, dan menghapus foto.

Dengan spesifikasi teknis ini, Captureism dapat dikembangkan sebagai aplikasi photobooth digital berbasis database yang berjalan pada cloud server menggunakan Apache, PHP, dan MySQL/MariaDB.
