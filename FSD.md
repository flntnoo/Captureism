# Functional Specification Document  
## Captureism

---

## 1. Document Information

| Item | Description |
|---|---|
| Document Name | Functional Specification Document |
| Product Name | Captureism |
| Project Type | Web Application |
| Platform | Web Browser |
| Backend | PHP Native |
| Database | MySQL / MariaDB |
| Web Server | Apache |
| Operating System | Ubuntu Server |
| Deployment Target | Google Cloud Platform Virtual Machine |
| Version | FSD v1.0 |

---

## 2. Product Overview

**Captureism** adalah aplikasi photobooth digital berbasis web yang memungkinkan pengguna mengambil foto melalui kamera browser, memilih frame custom, menyimpan hasil foto ke server, dan menampilkan foto tersebut pada halaman galeri digital.

Aplikasi ini memiliki dua jenis pengguna utama, yaitu **Visitor** dan **Admin**. Visitor dapat menggunakan fitur photobooth dan melihat galeri, sedangkan Admin dapat login ke dashboard untuk melihat dan menghapus foto yang tersimpan.

Data utama yang digunakan dalam aplikasi meliputi data foto, data frame, dan data admin. Data foto disimpan pada tabel `photos`, data frame disimpan pada tabel `frames`, dan data admin disimpan pada tabel `admins`.

---

## 3. Functional Scope

### 3.1 In Scope

Fungsi yang termasuk dalam sistem Captureism:

1. Menampilkan halaman Home.
2. Menampilkan halaman Photobooth.
3. Mengakses kamera perangkat melalui browser.
4. Mengambil foto dari kamera.
5. Menampilkan preview hasil foto.
6. Menampilkan daftar frame dari database.
7. Memilih frame custom.
8. Menyimpan hasil foto ke server.
9. Menyimpan metadata foto ke database.
10. Menyimpan `frame_id` pada tabel `photos`.
11. Menampilkan halaman Gallery.
12. Menampilkan foto beserta nama pengguna, frame, dan tanggal.
13. Menyediakan login admin.
14. Menyediakan dashboard admin.
15. Menampilkan total foto pada dashboard.
16. Menghapus foto dari dashboard admin.
17. Menghapus file foto dari folder server.
18. Logout admin.

### 3.2 Out of Scope

Fungsi yang tidak termasuk dalam versi awal:

1. Registrasi pengguna umum.
2. Login untuk visitor.
3. Komentar pada foto.
4. Like foto.
5. Upload foto manual.
6. Edit foto lanjutan.
7. Filter foto kompleks.
8. Sharing otomatis ke media sosial.
9. Multi-role admin.
10. Admin panel untuk menambah, mengedit, atau menghapus frame.
11. Cloud storage terpisah.
12. AI enhancement foto.
13. Payment atau monetisasi.

---

## 4. User Roles

### 4.1 Visitor

Visitor adalah pengguna umum yang dapat mengakses website tanpa login.

Hak akses Visitor:

| Feature | Access |
|---|---|
| Home | Yes |
| Photobooth | Yes |
| Gallery | Yes |
| Admin Login | No, kecuali mengetahui URL login |
| Admin Dashboard | No |
| Delete Photo | No |

### 4.2 Admin

Admin adalah pengelola sistem yang dapat login ke dashboard.

Hak akses Admin:

| Feature | Access |
|---|---|
| Home | Yes |
| Photobooth | Yes |
| Gallery | Yes |
| Admin Login | Yes |
| Admin Dashboard | Yes |
| Delete Photo | Yes |
| Logout | Yes |

---

## 5. Page Specification

## 5.1 Home Page

### 5.1.1 Purpose

Halaman Home berfungsi sebagai halaman awal aplikasi Captureism. Halaman ini memperkenalkan fungsi utama aplikasi dan menyediakan navigasi menuju halaman Photobooth dan Gallery.

### 5.1.2 URL

```text
/
index.php
```

### 5.1.3 Main Components

| Component | Description |
|---|---|
| Navbar | Menampilkan navigasi ke Home, Photobooth, Gallery, dan Admin Login |
| Hero Section | Menampilkan nama aplikasi Captureism dan deskripsi singkat |
| CTA Photobooth | Tombol untuk menuju halaman Photobooth |
| CTA Gallery | Tombol untuk menuju halaman Gallery |

### 5.1.4 Functional Behavior

1. Sistem menampilkan nama aplikasi **Captureism**.
2. Sistem menampilkan deskripsi singkat aplikasi.
3. Sistem menyediakan tombol menuju halaman Photobooth.
4. Sistem menyediakan tombol menuju halaman Gallery.
5. Sistem menyediakan navigasi utama website.

### 5.1.5 Expected Output

Visitor dapat memahami fungsi aplikasi dan memilih untuk mengambil foto atau melihat galeri.

---

## 5.2 Photobooth Page

### 5.2.1 Purpose

Halaman Photobooth digunakan oleh Visitor untuk mengambil foto melalui kamera browser, memilih frame custom, dan menyimpan hasil foto.

### 5.2.2 URL

```text
/photobooth.php
```

### 5.2.3 Main Components

| Component | Description |
|---|---|
| Camera Preview | Area untuk menampilkan kamera aktif |
| Capture Button | Tombol untuk mengambil foto |
| Photo Preview | Area untuk menampilkan hasil foto sementara |
| Name Input | Input nama pengguna |
| Frame Selector | Daftar frame custom dari database |
| Frame Preview | Preview frame yang dipilih |
| Save Button | Tombol untuk menyimpan foto |
| Notification Area | Area untuk pesan berhasil atau error |

### 5.2.4 Functional Behavior

1. Saat halaman dibuka, sistem menampilkan area kamera.
2. Browser meminta izin akses kamera kepada pengguna.
3. Jika izin diberikan, kamera tampil pada halaman.
4. Jika izin ditolak, sistem menampilkan pesan bahwa kamera tidak dapat digunakan.
5. Sistem mengambil daftar frame dari tabel `frames`.
6. Sistem menampilkan frame dalam bentuk pilihan.
7. Pengguna dapat memilih salah satu frame.
8. Pengguna dapat menekan tombol capture untuk mengambil foto.
9. Sistem menampilkan preview hasil foto.
10. Pengguna mengisi nama.
11. Pengguna menekan tombol simpan.
12. Sistem memvalidasi input nama.
13. Sistem memvalidasi `frame_id`.
14. Sistem mengirim data foto, nama pengguna, dan `frame_id` ke backend.
15. Backend menyimpan file foto ke folder `uploads/photos/`.
16. Backend menyimpan metadata foto ke tabel `photos`.
17. Sistem menampilkan pesan berhasil jika foto tersimpan.
18. Sistem menampilkan pesan error jika proses penyimpanan gagal.

### 5.2.5 Input Data

| Input | Type | Required | Description |
|---|---|---|---|
| user_name | Text | Yes | Nama pengguna yang mengambil foto |
| frame_id | Integer | Yes | ID frame yang dipilih |
| photo_data | Base64 / Blob | Yes | Data foto hasil capture kamera |

### 5.2.6 Validation Rules

| Field | Validation |
|---|---|
| user_name | Tidak boleh kosong |
| user_name | Maksimal 100 karakter |
| user_name | Tidak boleh berisi script atau karakter berbahaya |
| frame_id | Harus tersedia pada tabel `frames` |
| photo_data | Tidak boleh kosong |
| photo_data | Harus berupa data gambar hasil capture |

### 5.2.7 Error Handling

| Condition | Message |
|---|---|
| Kamera tidak diizinkan | Kamera tidak dapat diakses. Izinkan akses kamera untuk menggunakan photobooth. |
| Nama kosong | Nama pengguna wajib diisi. |
| Frame tidak valid | Frame yang dipilih tidak valid. |
| Foto belum diambil | Silakan ambil foto terlebih dahulu. |
| Gagal menyimpan foto | Foto gagal disimpan. Silakan coba lagi. |
| Berhasil menyimpan foto | Foto berhasil disimpan ke galeri. |

### 5.2.8 Expected Output

Foto berhasil disimpan ke server dan metadata foto berhasil masuk ke database dengan relasi ke `frame_id`.

---

## 5.3 Gallery Page

### 5.3.1 Purpose

Halaman Gallery digunakan untuk menampilkan semua foto yang telah disimpan oleh pengguna.

### 5.3.2 URL

```text
/gallery.php
```

### 5.3.3 Main Components

| Component | Description |
|---|---|
| Gallery Grid | Menampilkan daftar foto |
| Photo Card | Menampilkan satu foto beserta informasi pendukung |
| User Name Label | Menampilkan nama pengguna |
| Frame Name Label | Menampilkan nama frame yang digunakan |
| Created Date Label | Menampilkan tanggal foto dibuat |
| Empty State | Pesan jika belum ada foto |

### 5.3.4 Functional Behavior

1. Sistem mengambil data foto dari tabel `photos`.
2. Sistem mengambil data frame dari tabel `frames` berdasarkan `photos.frame_id`.
3. Sistem mengurutkan foto dari yang terbaru.
4. Sistem menampilkan foto dalam bentuk grid.
5. Setiap foto menampilkan nama pengguna.
6. Setiap foto menampilkan nama frame.
7. Setiap foto menampilkan tanggal foto dibuat.
8. Jika belum ada foto, sistem menampilkan pesan galeri kosong.

### 5.3.5 Data Displayed

| Data | Source |
|---|---|
| Photo | `photos.photo_path` |
| User Name | `photos.user_name` |
| Frame Name | `frames.frame_name` |
| Created Date | `photos.created_at` |

### 5.3.6 Query Logic

Data galeri ditampilkan dengan relasi antara tabel `photos` dan `frames`.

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

### 5.3.7 Empty State

Jika tidak ada data foto, sistem menampilkan pesan:

```text
Belum ada foto di galeri.
```

### 5.3.8 Expected Output

Visitor dapat melihat daftar foto yang sudah tersimpan beserta informasi nama pengguna, frame, dan waktu foto dibuat.

---

## 5.4 Admin Login Page

### 5.4.1 Purpose

Halaman Admin Login digunakan untuk membatasi akses ke dashboard admin.

### 5.4.2 URL

```text
/admin/login.php
```

### 5.4.3 Main Components

| Component | Description |
|---|---|
| Username Input | Input username admin |
| Password Input | Input password admin |
| Login Button | Tombol untuk login |
| Error Message | Pesan ketika login gagal |

### 5.4.4 Functional Behavior

1. Admin membuka halaman login.
2. Admin memasukkan username dan password.
3. Sistem mencari username pada tabel `admins`.
4. Sistem memverifikasi password menggunakan `password_verify()`.
5. Jika valid, sistem membuat session admin.
6. Jika valid, admin diarahkan ke dashboard.
7. Jika tidak valid, sistem menampilkan pesan error.

### 5.4.5 Input Data

| Input | Type | Required | Description |
|---|---|---|---|
| username | Text | Yes | Username admin |
| password | Password | Yes | Password admin |

### 5.4.6 Validation Rules

| Field | Validation |
|---|---|
| username | Tidak boleh kosong |
| password | Tidak boleh kosong |
| username | Harus terdaftar di tabel `admins` |
| password | Harus cocok dengan hash password |

### 5.4.7 Error Handling

| Condition | Message |
|---|---|
| Username kosong | Username wajib diisi. |
| Password kosong | Password wajib diisi. |
| Login gagal | Username atau password salah. |

### 5.4.8 Expected Output

Admin berhasil login dan diarahkan ke dashboard jika data login valid.

---

## 5.5 Admin Dashboard Page

### 5.5.1 Purpose

Admin Dashboard digunakan untuk melihat daftar foto yang sudah tersimpan dan menghapus foto jika diperlukan.

### 5.5.2 URL

```text
/admin/dashboard.php
```

### 5.5.3 Access Rule

Halaman ini hanya dapat diakses oleh admin yang sudah login.

Jika admin belum login, sistem harus mengarahkan pengguna ke halaman login.

### 5.5.4 Main Components

| Component | Description |
|---|---|
| Total Photo Counter | Menampilkan jumlah foto yang tersimpan |
| Photo List | Menampilkan daftar foto |
| User Name | Menampilkan nama pengguna |
| Frame Name | Menampilkan nama frame |
| Created Date | Menampilkan waktu foto dibuat |
| Delete Button | Tombol untuk menghapus foto |
| Logout Button | Tombol untuk keluar dari dashboard |

### 5.5.5 Functional Behavior

1. Sistem mengecek session admin.
2. Jika session tidak tersedia, sistem mengarahkan ke halaman login.
3. Jika session tersedia, sistem menampilkan dashboard.
4. Sistem menghitung total foto dari tabel `photos`.
5. Sistem menampilkan daftar foto.
6. Sistem menampilkan nama pengguna pada setiap foto.
7. Sistem menampilkan frame yang digunakan pada setiap foto.
8. Sistem menampilkan waktu foto dibuat.
9. Admin dapat menekan tombol hapus pada foto tertentu.
10. Sistem meminta konfirmasi sebelum foto dihapus.
11. Jika dikonfirmasi, sistem menghapus data foto dari tabel `photos`.
12. Sistem menghapus file foto dari folder server.
13. Sistem menampilkan pesan berhasil setelah foto dihapus.

### 5.5.6 Data Displayed

| Data | Source |
|---|---|
| Total Photo | `COUNT(*)` dari tabel `photos` |
| Photo | `photos.photo_path` |
| User Name | `photos.user_name` |
| Frame Name | `frames.frame_name` |
| Created Date | `photos.created_at` |

### 5.5.7 Query Logic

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

Untuk menghitung total foto:

```sql
SELECT COUNT(*) AS total_photos FROM photos;
```

### 5.5.8 Expected Output

Admin dapat melihat jumlah foto, daftar foto, frame yang digunakan, dan dapat menghapus foto yang tidak diperlukan.

---

## 5.6 Delete Photo Function

### 5.6.1 Purpose

Fungsi Delete Photo digunakan untuk menghapus foto dari database dan folder server.

### 5.6.2 URL

```text
/admin/delete_photo.php
```

### 5.6.3 Access Rule

Fungsi ini hanya dapat dijalankan oleh admin yang sudah login.

### 5.6.4 Input Data

| Input | Type | Required | Description |
|---|---|---|---|
| photo_id | Integer | Yes | ID foto yang akan dihapus |

### 5.6.5 Functional Behavior

1. Sistem mengecek session admin.
2. Sistem menerima `photo_id`.
3. Sistem memvalidasi apakah `photo_id` tersedia di tabel `photos`.
4. Sistem mengambil `photo_path` berdasarkan `photo_id`.
5. Sistem menghapus data foto dari tabel `photos`.
6. Sistem menghapus file foto dari folder server.
7. Sistem mengarahkan admin kembali ke dashboard.
8. Sistem menampilkan pesan berhasil atau error.

### 5.6.6 Validation Rules

| Field | Validation |
|---|---|
| photo_id | Tidak boleh kosong |
| photo_id | Harus berupa angka |
| photo_id | Harus tersedia di tabel `photos` |

### 5.6.7 Error Handling

| Condition | Message |
|---|---|
| Belum login | Anda harus login terlebih dahulu. |
| ID foto tidak valid | Foto tidak ditemukan. |
| File gagal dihapus | Data foto berhasil dihapus, tetapi file foto tidak ditemukan atau gagal dihapus. |
| Berhasil dihapus | Foto berhasil dihapus. |

### 5.6.8 Expected Output

Foto terhapus dari database dan file foto terhapus dari folder server.

---

## 5.7 Logout Function

### 5.7.1 Purpose

Fungsi Logout digunakan untuk mengakhiri session admin.

### 5.7.2 URL

```text
/admin/logout.php
```

### 5.7.3 Functional Behavior

1. Admin menekan tombol logout.
2. Sistem menghancurkan session admin.
3. Sistem mengarahkan admin ke halaman login.

### 5.7.4 Expected Output

Admin keluar dari dashboard dan tidak dapat mengakses dashboard tanpa login ulang.

---

## 6. Database Functional Specification

## 6.1 Table: `admins`

Tabel `admins` digunakan untuk menyimpan data akun admin.

| Field | Type | Constraint | Description |
|---|---|---|---|
| id | INT | Primary Key, Auto Increment | ID unik admin |
| username | VARCHAR(100) | Not Null, Unique | Username admin |
| password | VARCHAR(255) | Not Null | Password admin dalam bentuk hash |
| created_at | TIMESTAMP | Default Current Timestamp | Waktu akun dibuat |

### Functional Usage

- Digunakan pada proses login admin.
- Password harus diverifikasi menggunakan `password_verify()`.
- Password tidak boleh disimpan dalam bentuk plaintext.

---

## 6.2 Table: `frames`

Tabel `frames` digunakan untuk menyimpan data frame custom yang dapat dipilih oleh pengguna.

| Field | Type | Constraint | Description |
|---|---|---|---|
| id | INT | Primary Key, Auto Increment | ID unik frame |
| frame_name | VARCHAR(100) | Not Null | Nama frame |
| frame_file | VARCHAR(255) | Not Null | Lokasi file frame |
| created_at | TIMESTAMP | Default Current Timestamp | Waktu frame dibuat |

### Functional Usage

- Digunakan untuk menampilkan pilihan frame pada halaman Photobooth.
- Digunakan untuk menampilkan nama frame pada halaman Gallery.
- Digunakan untuk mengetahui frame yang dipakai oleh setiap foto melalui relasi `frame_id`.

---

## 6.3 Table: `photos`

Tabel `photos` digunakan untuk menyimpan data foto yang diambil oleh pengguna.

| Field | Type | Constraint | Description |
|---|---|---|---|
| id | INT | Primary Key, Auto Increment | ID unik foto |
| user_name | VARCHAR(100) | Not Null | Nama pengguna |
| photo_path | VARCHAR(255) | Not Null | Lokasi file foto |
| frame_id | INT | Not Null, Foreign Key | ID frame yang digunakan |
| created_at | TIMESTAMP | Default Current Timestamp | Waktu foto disimpan |

### Functional Usage

- Digunakan untuk menyimpan metadata foto.
- Digunakan untuk menampilkan foto pada halaman Gallery.
- Digunakan untuk menampilkan daftar foto pada Admin Dashboard.
- Digunakan untuk proses hapus foto.

---

## 6.4 Database Relationship

Relasi utama pada sistem:

```text
frames.id 1 ──── * photos.frame_id
```

Artinya:

- Satu frame dapat digunakan oleh banyak foto.
- Satu foto hanya menggunakan satu frame.

---

## 7. Data Flow

## 7.1 Save Photo Data Flow

```text
Visitor
↓
Membuka halaman Photobooth
↓
Mengambil foto
↓
Mengisi nama
↓
Memilih frame
↓
Klik Simpan
↓
Frontend mengirim photo_data, user_name, frame_id
↓
Backend PHP menerima data
↓
Backend memvalidasi user_name
↓
Backend memvalidasi frame_id ke tabel frames
↓
Backend menyimpan file foto ke uploads/photos/
↓
Backend menyimpan metadata ke tabel photos
↓
Sistem menampilkan pesan berhasil
```

## 7.2 Display Gallery Data Flow

```text
Visitor membuka halaman Gallery
↓
Sistem mengambil data dari tabel photos
↓
Sistem melakukan JOIN ke tabel frames
↓
Sistem mengurutkan foto terbaru
↓
Sistem menampilkan foto dalam bentuk grid
```

## 7.3 Delete Photo Data Flow

```text
Admin login
↓
Admin membuka dashboard
↓
Admin klik tombol hapus
↓
Sistem mengecek session admin
↓
Sistem mengambil data foto berdasarkan photo_id
↓
Sistem menghapus data dari tabel photos
↓
Sistem menghapus file dari uploads/photos/
↓
Sistem menampilkan pesan berhasil
```

---

## 8. Business Rules

| Code | Rule |
|---|---|
| BR-001 | Visitor tidak perlu login untuk menggunakan photobooth |
| BR-002 | Visitor wajib mengisi nama sebelum menyimpan foto |
| BR-003 | Visitor wajib memilih frame sebelum menyimpan foto |
| BR-004 | Frame yang dipilih harus tersedia di tabel `frames` |
| BR-005 | Setiap foto harus memiliki satu `frame_id` |
| BR-006 | Foto yang berhasil disimpan harus tampil di Gallery |
| BR-007 | Foto terbaru harus tampil paling atas |
| BR-008 | Admin harus login sebelum mengakses dashboard |
| BR-009 | Admin dapat menghapus foto dari dashboard |
| BR-010 | Saat foto dihapus, data database dan file foto harus ikut dihapus |
| BR-011 | Password admin tidak boleh disimpan dalam plaintext |
| BR-012 | File frame disiapkan secara manual pada folder `assets/frames/` |
| BR-013 | Data frame dimasukkan secara manual ke tabel `frames` |

---

## 9. System Messages

| Condition | Message |
|---|---|
| Kamera berhasil diakses | Kamera berhasil diaktifkan. |
| Kamera gagal diakses | Kamera tidak dapat diakses. Pastikan izin kamera sudah diberikan. |
| Foto berhasil diambil | Foto berhasil diambil. |
| Nama kosong | Nama pengguna wajib diisi. |
| Frame kosong | Silakan pilih frame terlebih dahulu. |
| Frame tidak valid | Frame yang dipilih tidak valid. |
| Foto berhasil disimpan | Foto berhasil disimpan ke galeri. |
| Foto gagal disimpan | Foto gagal disimpan. Silakan coba lagi. |
| Galeri kosong | Belum ada foto di galeri. |
| Login berhasil | Login berhasil. |
| Login gagal | Username atau password salah. |
| Logout berhasil | Anda telah logout. |
| Foto berhasil dihapus | Foto berhasil dihapus. |
| Foto tidak ditemukan | Foto tidak ditemukan. |

---

## 10. Security Functional Specification

## 10.1 Admin Authentication

1. Admin login menggunakan username dan password.
2. Password diverifikasi menggunakan `password_verify()`.
3. Setelah login berhasil, sistem membuat session admin.
4. Dashboard hanya dapat diakses jika session admin tersedia.
5. Logout akan menghancurkan session admin.

## 10.2 Input Validation

1. Input nama pengguna tidak boleh kosong.
2. Input nama pengguna harus dibersihkan dari script atau karakter berbahaya.
3. `frame_id` harus divalidasi ke tabel `frames`.
4. `photo_id` pada proses hapus harus divalidasi ke tabel `photos`.

## 10.3 File Handling

1. File foto harus disimpan dengan nama unik.
2. File foto disimpan pada folder `uploads/photos/`.
3. File frame disimpan pada folder `assets/frames/`.
4. Sistem tidak menerima upload file manual dari visitor.
5. Sistem hanya menyimpan foto dari hasil capture kamera.
6. Saat foto dihapus, file pada folder server juga harus dihapus.

---

## 11. UI Functional Specification

## 11.1 General UI

Tampilan Captureism harus sederhana, modern, bersih, dan mudah digunakan.

Komponen umum:

- Navbar
- Button
- Card
- Form input
- Alert message
- Gallery grid
- Dashboard table/card

## 11.2 Home UI

Home menampilkan:

- Nama aplikasi Captureism
- Deskripsi singkat aplikasi
- Tombol menuju Photobooth
- Tombol menuju Gallery

## 11.3 Photobooth UI

Photobooth menampilkan:

- Preview kamera
- Tombol capture
- Preview hasil foto
- Input nama
- Pilihan frame
- Preview frame
- Tombol simpan
- Pesan berhasil/error

## 11.4 Gallery UI

Gallery menampilkan:

- Grid foto
- Nama pengguna
- Nama frame
- Tanggal foto dibuat
- Empty state jika belum ada foto

## 11.5 Admin Dashboard UI

Dashboard menampilkan:

- Total foto
- Daftar foto
- Nama pengguna
- Nama frame
- Waktu foto dibuat
- Tombol hapus
- Tombol logout

---

## 12. Acceptance Criteria

FSD dianggap terpenuhi jika sistem dapat menjalankan fungsi berikut:

1. Visitor dapat membuka halaman Home.
2. Visitor dapat membuka halaman Photobooth.
3. Browser dapat meminta izin kamera.
4. Kamera dapat tampil pada halaman Photobooth.
5. Visitor dapat mengambil foto.
6. Visitor dapat mengisi nama.
7. Sistem dapat mengambil daftar frame dari database.
8. Visitor dapat memilih frame.
9. Sistem dapat menampilkan preview frame.
10. Visitor dapat menyimpan foto.
11. File foto tersimpan di folder `uploads/photos/`.
12. Metadata foto tersimpan di tabel `photos`.
13. Tabel `photos` menyimpan `frame_id`.
14. Tabel `frames` menyimpan data frame.
15. Visitor dapat membuka halaman Gallery.
16. Gallery menampilkan foto dari database.
17. Gallery menampilkan nama pengguna.
18. Gallery menampilkan nama frame.
19. Gallery menampilkan tanggal foto dibuat.
20. Admin dapat login.
21. Admin dapat membuka dashboard setelah login.
22. Admin dapat melihat total foto.
23. Admin dapat melihat daftar foto.
24. Admin dapat melihat frame yang digunakan pada setiap foto.
25. Admin dapat menghapus foto.
26. Data foto yang dihapus hilang dari tabel `photos`.
27. File foto yang dihapus hilang dari folder server.
28. Admin dapat logout.
29. Dashboard tidak dapat diakses tanpa login.
30. Sistem berjalan menggunakan PHP, MySQL/MariaDB, dan Apache.

---

## 13. Final Functional Summary

**Captureism** memiliki fungsi utama sebagai aplikasi photobooth digital berbasis web. Visitor dapat mengambil foto melalui kamera browser, memilih frame custom dari database, lalu menyimpan hasil foto ke server. Foto yang tersimpan akan ditampilkan pada halaman Gallery beserta nama pengguna, nama frame, dan waktu foto dibuat.

Admin dapat login ke dashboard untuk melihat total foto, daftar foto, frame yang digunakan, dan menghapus foto yang tidak diperlukan. Sistem menggunakan relasi antara tabel `photos` dan `frames`, sehingga setiap foto memiliki informasi frame melalui `frame_id`.

Dengan spesifikasi ini, Captureism memiliki alur fungsi yang jelas, database yang terstruktur, serta fitur utama yang dapat didemokan sebagai aplikasi web interaktif berbasis PHP dan MySQL/MariaDB.
