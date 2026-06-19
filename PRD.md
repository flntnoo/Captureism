# Product Requirements Document  
## Captureism

---

## 1. Document Information

| Item | Description |
|---|---|
| Product Name | Captureism |
| Project Type | Web Application |
| Platform | Web Browser |
| Backend | PHP Native |
| Database | MySQL / MariaDB |
| Web Server | Apache |
| Operating System | Ubuntu Server |
| Deployment Target | Google Cloud Platform Virtual Machine |
| Version | PRD v1.2 |

---

## 2. Product Summary

**Captureism** adalah aplikasi photobooth digital berbasis web yang memungkinkan pengguna mengambil foto secara langsung melalui kamera perangkat, memilih frame custom, menyimpan hasil foto ke server, dan menampilkan foto tersebut pada halaman galeri digital.

Aplikasi ini menggunakan **PHP** sebagai backend, **MySQL/MariaDB** sebagai database, dan **Apache** sebagai web server. Data yang disimpan meliputi nama pengguna, lokasi file foto, frame yang digunakan, dan waktu foto dibuat.

Frame pada aplikasi ini bukan hanya berupa warna atau label sederhana, tetapi berupa **desain frame custom** dalam bentuk file gambar, seperti PNG transparan. Data frame akan disimpan dalam tabel `frames`, sedangkan tabel `photos` akan menyimpan `frame_id` untuk menunjukkan frame yang digunakan pada setiap foto.

Selain fitur photobooth dan galeri, Captureism juga menyediakan **admin dashboard** untuk mengelola foto yang sudah tersimpan.

---

## 3. Background

Dalam pengembangan website sederhana, halaman statis sering kali kurang menunjukkan fungsi sistem web yang utuh. Oleh karena itu, Captureism dikembangkan sebagai aplikasi web interaktif yang memiliki fitur pengambilan foto, pemilihan frame custom, penyimpanan data, galeri digital, dan dashboard admin.

Dengan konsep photobooth, pengguna dapat berinteraksi langsung dengan aplikasi melalui kamera perangkat. Pengguna juga dapat memilih frame custom yang telah disediakan oleh sistem. Selain itu, penggunaan database memberikan nilai tambah karena data foto, data admin, dan data frame dapat disimpan, ditampilkan, dan dikelola secara terstruktur.

---

## 4. Problem Statement

Website sederhana yang hanya berisi halaman statis kurang menunjukkan implementasi sistem web yang lengkap. Oleh karena itu, diperlukan sebuah aplikasi web sederhana yang memiliki fitur nyata, interaktif, dan menggunakan database.

**Captureism** dibuat untuk menjawab kebutuhan tersebut dengan menyediakan fitur pengambilan foto, pemilihan frame custom, penyimpanan foto, galeri digital, serta dashboard admin untuk mengelola data foto.

---

## 5. Product Goals

Tujuan dari project ini adalah:

1. Membuat aplikasi web sederhana berbasis PHP dan MySQL/MariaDB.
2. Menjalankan aplikasi pada Ubuntu Server di GCP VM.
3. Menggunakan Apache sebagai web server.
4. Menyediakan fitur pengambilan foto melalui kamera browser.
5. Menyediakan pilihan frame custom untuk hasil foto.
6. Menyimpan file foto ke server.
7. Menyimpan metadata foto ke database.
8. Menyimpan data frame ke database.
9. Menampilkan foto yang tersimpan pada halaman galeri.
10. Menyediakan admin dashboard untuk mengelola foto.
11. Menunjukkan implementasi database melalui fitur penyimpanan dan pengelolaan data foto serta relasi frame.
12. Mendukung konfigurasi firewall sebagai bagian dari deployment server.

---

## 6. Product Scope

### 6.1 In Scope

Fitur yang termasuk dalam project:

- Halaman Home
- Halaman Photobooth
- Akses kamera melalui browser
- Pengambilan foto dari kamera
- Input nama pengguna
- Pemilihan frame custom
- Frame menggunakan file gambar, seperti PNG transparan
- Penyimpanan data frame ke tabel `frames`
- Penyimpanan foto ke folder server
- Penyimpanan metadata foto ke tabel `photos`
- Penyimpanan `frame_id` pada tabel `photos`
- Halaman Gallery
- Admin Login
- Admin Dashboard
- Hapus foto dari dashboard
- Perhitungan jumlah foto yang tersimpan

### 6.2 Out of Scope

Fitur yang tidak termasuk dalam versi awal:

- Halaman personal / developer page
- Registrasi pengguna umum
- Login untuk pengunjung
- Sistem komentar
- Like foto
- Sharing otomatis ke media sosial
- Upload foto manual dari perangkat
- Filter foto kompleks
- Edit foto lanjutan
- Multi-role admin
- Admin panel untuk menambah, mengedit, dan menghapus frame
- Cloud storage terpisah
- AI enhancement foto
- Payment atau monetisasi

---

## 7. Target Users

| User | Description |
|---|---|
| Visitor | Pengguna umum yang membuka website, mengambil foto, memilih frame, dan melihat galeri |
| Admin | Pengelola aplikasi yang dapat login dan menghapus foto |

---

## 8. User Needs

### 8.1 Visitor Needs

Pengunjung membutuhkan aplikasi yang:

- Mudah digunakan
- Bisa membuka kamera dari browser
- Bisa mengambil foto
- Bisa mengisi nama
- Bisa memilih frame custom
- Bisa menyimpan foto
- Bisa melihat hasil foto di galeri

### 8.2 Admin Needs

Admin membutuhkan fitur untuk:

- Login ke dashboard
- Melihat daftar foto yang tersimpan
- Melihat jumlah foto
- Melihat frame yang digunakan pada setiap foto
- Menghapus foto tertentu
- Mengelola data foto yang masuk ke sistem

---

## 9. User Flow

### 9.1 Visitor Flow

```text
Pengguna membuka website
↓
Pengguna masuk ke halaman Photobooth
↓
Browser meminta izin akses kamera
↓
Pengguna mengizinkan akses kamera
↓
Kamera tampil pada halaman
↓
Pengguna mengambil foto
↓
Pengguna mengisi nama
↓
Sistem menampilkan daftar frame dari database
↓
Pengguna memilih frame
↓
Pengguna menyimpan foto
↓
Sistem menyimpan file foto ke server
↓
Sistem menyimpan data foto dan frame_id ke database
↓
Foto tampil pada halaman Gallery
```

### 9.2 Admin Flow

```text
Admin membuka halaman login
↓
Admin memasukkan username dan password
↓
Sistem memvalidasi akun admin
↓
Jika valid, admin masuk ke dashboard
↓
Admin melihat daftar foto
↓
Admin melihat frame yang digunakan pada setiap foto
↓
Admin dapat menghapus foto tertentu
↓
Sistem menghapus data foto dari database
↓
Sistem menghapus file foto dari server
```

---

## 10. Page Structure

```text
/
├── Home
├── Photobooth
├── Gallery
└── Admin
    ├── Login
    └── Dashboard
```

---

## 11. Functional Requirements

### 11.1 Home Page

**Description:**  
Halaman Home berfungsi sebagai halaman awal yang memperkenalkan aplikasi Captureism.

| Code | Requirement |
|---|---|
| FR-001 | Sistem harus menampilkan nama aplikasi Captureism |
| FR-002 | Sistem harus menampilkan deskripsi singkat aplikasi |
| FR-003 | Sistem harus menyediakan tombol menuju halaman Photobooth |
| FR-004 | Sistem harus menyediakan tombol menuju halaman Gallery |
| FR-005 | Sistem harus menampilkan navigasi utama website |

### 11.2 Photobooth Page

**Description:**  
Halaman Photobooth merupakan fitur utama yang digunakan untuk mengambil foto melalui kamera browser dan memilih frame custom.

| Code | Requirement |
|---|---|
| FR-006 | Sistem harus meminta izin akses kamera kepada pengguna |
| FR-007 | Sistem harus menampilkan preview kamera di browser |
| FR-008 | Sistem harus menyediakan tombol untuk mengambil foto |
| FR-009 | Sistem harus menampilkan preview hasil foto setelah diambil |
| FR-010 | Sistem harus menyediakan input nama pengguna |
| FR-011 | Sistem harus mengambil daftar frame dari tabel `frames` |
| FR-012 | Sistem harus menampilkan pilihan frame custom kepada pengguna |
| FR-013 | Sistem harus menampilkan preview frame yang dipilih |
| FR-014 | Sistem harus menyediakan tombol simpan foto |
| FR-015 | Sistem harus melakukan validasi agar nama pengguna tidak kosong |
| FR-016 | Sistem harus melakukan validasi agar frame yang dipilih tersedia di database |
| FR-017 | Sistem harus mengirim data foto, nama pengguna, dan `frame_id` ke backend PHP |
| FR-018 | Sistem harus menyimpan file foto ke folder server |
| FR-019 | Sistem harus menyimpan metadata foto ke tabel `photos` |
| FR-020 | Sistem harus menyimpan `frame_id` pada tabel `photos` |
| FR-021 | Sistem harus menampilkan pesan berhasil setelah foto tersimpan |
| FR-022 | Sistem harus menampilkan pesan error jika foto gagal disimpan |

### 11.3 Gallery Page

**Description:**  
Halaman Gallery digunakan untuk menampilkan semua foto yang sudah tersimpan di sistem.

| Code | Requirement |
|---|---|
| FR-023 | Sistem harus mengambil data foto dari tabel `photos` |
| FR-024 | Sistem harus mengambil data frame dari tabel `frames` melalui relasi `frame_id` |
| FR-025 | Sistem harus menampilkan foto dalam bentuk galeri |
| FR-026 | Sistem harus menampilkan nama pengguna pada setiap foto |
| FR-027 | Sistem harus menampilkan nama frame yang digunakan |
| FR-028 | Sistem harus menampilkan tanggal foto dibuat |
| FR-029 | Sistem harus mengurutkan foto terbaru di bagian atas |
| FR-030 | Sistem harus tetap menampilkan halaman galeri meskipun belum ada foto |
| FR-031 | Sistem harus menampilkan pesan jika galeri masih kosong |

### 11.4 Admin Login

**Description:**  
Admin Login digunakan untuk membatasi akses ke dashboard pengelolaan foto.

| Code | Requirement |
|---|---|
| FR-032 | Sistem harus menyediakan halaman login admin |
| FR-033 | Sistem harus menyediakan input username dan password |
| FR-034 | Sistem harus memvalidasi username dan password |
| FR-035 | Sistem harus menolak login jika data tidak sesuai |
| FR-036 | Sistem harus mengarahkan admin ke dashboard jika login berhasil |
| FR-037 | Sistem harus menyimpan status login menggunakan session |
| FR-038 | Sistem harus menyediakan fitur logout |

### 11.5 Admin Dashboard

**Description:**  
Admin Dashboard digunakan untuk melihat dan mengelola foto yang tersimpan.

| Code | Requirement |
|---|---|
| FR-039 | Sistem harus membatasi akses dashboard hanya untuk admin yang sudah login |
| FR-040 | Sistem harus menampilkan total foto yang tersimpan |
| FR-041 | Sistem harus menampilkan daftar foto dari database |
| FR-042 | Sistem harus menampilkan nama pengguna pada setiap foto |
| FR-043 | Sistem harus menampilkan nama frame yang digunakan pada setiap foto |
| FR-044 | Sistem harus menampilkan waktu foto dibuat |
| FR-045 | Sistem harus menyediakan tombol hapus foto |
| FR-046 | Sistem harus meminta konfirmasi sebelum foto dihapus |
| FR-047 | Sistem harus menghapus data foto dari tabel `photos` |
| FR-048 | Sistem harus menghapus file foto dari folder server |
| FR-049 | Sistem harus menampilkan pesan berhasil setelah foto dihapus |

---

## 12. Non-Functional Requirements

| Code | Requirement |
|---|---|
| NFR-001 | Aplikasi harus berjalan pada Apache web server |
| NFR-002 | Backend aplikasi harus menggunakan PHP |
| NFR-003 | Database harus menggunakan MySQL atau MariaDB |
| NFR-004 | Aplikasi harus dapat berjalan pada Ubuntu Server |
| NFR-005 | Aplikasi harus dapat diakses melalui browser modern |
| NFR-006 | Tampilan aplikasi harus sederhana dan responsif |
| NFR-007 | Admin dashboard hanya dapat diakses setelah login |
| NFR-008 | Password admin harus disimpan dalam bentuk hash |
| NFR-009 | File foto harus disimpan dalam folder khusus |
| NFR-010 | File frame harus disimpan dalam folder khusus |
| NFR-011 | Nama file foto harus unik agar tidak saling menimpa |
| NFR-012 | Input pengguna harus divalidasi |
| NFR-013 | Error database tidak boleh ditampilkan secara detail ke pengguna umum |
| NFR-014 | Firewall server harus mengizinkan akses HTTP dan/atau HTTPS |
| NFR-015 | Aplikasi sebaiknya menggunakan HTTPS agar akses kamera berjalan stabil di browser |
| NFR-016 | Frame sebaiknya menggunakan format PNG transparan agar dapat menjadi overlay pada foto |

---

## 13. Data Requirements

Data utama yang disimpan oleh sistem terdiri dari data foto, data frame, dan data admin.

### 13.1 Photos Data

| Field | Description |
|---|---|
| id | ID unik foto |
| user_name | Nama pengguna yang mengambil foto |
| photo_path | Lokasi file foto di server |
| frame_id | ID frame yang digunakan oleh foto |
| created_at | Waktu foto disimpan |

### 13.2 Frames Data

| Field | Description |
|---|---|
| id | ID unik frame |
| frame_name | Nama frame |
| frame_file | Lokasi file frame di server |
| created_at | Waktu data frame dibuat |

### 13.3 Admin Data

| Field | Description |
|---|---|
| id | ID unik admin |
| username | Username admin |
| password | Password admin dalam bentuk hash |
| created_at | Waktu akun admin dibuat |

---

## 14. Database Design

### 14.1 Table: `admins`

```sql
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 14.2 Table: `frames`

```sql
CREATE TABLE frames (
    id INT AUTO_INCREMENT PRIMARY KEY,
    frame_name VARCHAR(100) NOT NULL,
    frame_file VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 14.3 Table: `photos`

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

### 14.4 Initial Frame Data

Data frame dapat dimasukkan secara manual ke tabel `frames` pada tahap awal project.

Contoh seed data:

```sql
INSERT INTO frames (frame_name, frame_file) VALUES
('Classic Frame', 'assets/frames/classic-frame.png'),
('Polaroid Frame', 'assets/frames/polaroid-frame.png'),
('Cute Frame', 'assets/frames/cute-frame.png'),
('Minimal Frame', 'assets/frames/minimal-frame.png');
```

---

## 15. Suggested Folder Structure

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

## 16. Core Feature Details

### 16.1 Camera Access

Aplikasi menggunakan JavaScript `getUserMedia()` untuk mengakses kamera perangkat.

Expected behavior:

- Browser meminta izin kamera.
- Jika izin diberikan, kamera tampil pada halaman.
- Jika izin ditolak, sistem menampilkan pesan bahwa kamera tidak dapat digunakan.

### 16.2 Capture Photo

Foto diambil dari video preview kamera dan diproses melalui elemen canvas.

Expected behavior:

- Pengguna menekan tombol capture.
- Sistem mengambil gambar dari kamera.
- Sistem menampilkan preview hasil foto.
- Pengguna dapat menyimpan foto setelah preview tampil.

### 16.3 Custom Frame Selection

Pengguna dapat memilih frame custom sebelum menyimpan foto.

Expected behavior:

- Sistem mengambil daftar frame dari tabel `frames`.
- Sistem menampilkan pilihan frame kepada pengguna.
- Frame ditampilkan berdasarkan file yang ada pada folder `assets/frames/`.
- Pengguna memilih salah satu frame.
- Sistem menyimpan `frame_id` dari frame yang dipilih ke tabel `photos`.
- Frame dapat digunakan sebagai overlay pada hasil foto.

Contoh frame:

```text
Classic Frame
Polaroid Frame
Cute Frame
Minimal Frame
```

### 16.4 Save Photo

Foto yang sudah diambil akan dikirim ke backend PHP.

Expected behavior:

- Foto dikirim ke server dalam bentuk base64 atau blob.
- PHP memproses data foto.
- File foto disimpan ke folder `uploads/photos/`.
- Path foto disimpan ke database.
- Nama pengguna, `frame_id`, dan waktu upload disimpan ke tabel `photos`.

### 16.5 Gallery Display

Galeri mengambil data dari tabel `photos` dan `frames`.

Expected behavior:

- Foto terbaru tampil paling atas.
- Setiap foto menampilkan nama pengguna.
- Setiap foto menampilkan nama frame.
- Setiap foto menampilkan tanggal pengambilan.
- Foto ditampilkan dalam layout grid.
- Data frame ditampilkan melalui relasi antara `photos.frame_id` dan `frames.id`.

### 16.6 Admin Login

Admin harus login sebelum dapat mengakses dashboard.

Expected behavior:

- Admin memasukkan username dan password.
- Sistem memeriksa data admin di database.
- Jika password sesuai, session admin dibuat.
- Jika password salah, sistem menampilkan pesan error.

### 16.7 Delete Photo

Admin dapat menghapus foto melalui dashboard.

Expected behavior:

- Admin menekan tombol hapus.
- Sistem meminta konfirmasi.
- Sistem menghapus data foto dari database.
- Sistem menghapus file foto dari server.
- Sistem menampilkan pesan bahwa foto berhasil dihapus.

---

## 17. Security Requirements

| Code | Requirement |
|---|---|
| SEC-001 | Admin dashboard hanya dapat diakses oleh admin yang sudah login |
| SEC-002 | Password admin harus disimpan menggunakan `password_hash()` |
| SEC-003 | Proses login harus menggunakan `password_verify()` |
| SEC-004 | Input nama pengguna harus divalidasi |
| SEC-005 | Nama pengguna harus dibersihkan dari karakter berbahaya |
| SEC-006 | Sistem harus mencegah akses langsung ke proses hapus tanpa session admin |
| SEC-007 | File foto harus memiliki nama unik |
| SEC-008 | Folder upload hanya digunakan untuk menyimpan file gambar hasil capture |
| SEC-009 | Folder frame hanya digunakan untuk menyimpan file gambar frame |
| SEC-010 | Error database tidak boleh ditampilkan secara detail kepada pengguna umum |
| SEC-011 | Session admin harus dihancurkan saat logout |
| SEC-012 | Sistem harus memastikan `frame_id` yang dikirim pengguna valid dan tersedia di tabel `frames` |

---

## 18. UI Requirements

Tampilan aplikasi dibuat sederhana, bersih, dan mudah digunakan.

### Style Direction

- Clean
- Modern
- Minimalis
- Responsif
- Fokus pada fitur kamera dan galeri
- Frame custom menjadi elemen visual utama pada hasil foto

### Main UI Components

- Navbar
- Hero section
- Camera preview
- Capture button
- Save button
- Input nama
- Frame selector
- Frame preview
- Gallery grid
- Admin login form
- Admin dashboard table/card
- Delete button

---

## 19. MVP Features

| Priority | Feature |
|---|---|
| Must Have | Home page |
| Must Have | Photobooth page |
| Must Have | Camera preview |
| Must Have | Capture photo |
| Must Have | Input nama pengguna |
| Must Have | Frame selection dari database |
| Must Have | Save photo to server |
| Must Have | Save photo data with `frame_id` to database |
| Must Have | Gallery page |
| Must Have | Admin login |
| Must Have | Admin dashboard |
| Must Have | Delete photo |
| Should Have | Frame preview |
| Should Have | Total photo counter |
| Could Have | Search photo by name |
| Could Have | Download photo |
| Could Have | Pagination gallery |

---

## 20. Acceptance Criteria

Project dianggap berhasil jika:

1. Website dapat diakses melalui browser.
2. Halaman Home, Photobooth, Gallery, dan Admin dapat dibuka.
3. Kamera dapat aktif di halaman Photobooth.
4. Pengguna dapat mengambil foto.
5. Pengguna dapat mengisi nama.
6. Sistem dapat menampilkan daftar frame dari database.
7. Pengguna dapat memilih frame.
8. Pengguna dapat menyimpan foto.
9. File foto tersimpan di folder server.
10. Data foto tersimpan di tabel `photos`.
11. Data foto memiliki `frame_id`.
12. Data frame tersimpan di tabel `frames`.
13. Foto tampil di halaman Gallery.
14. Nama frame yang digunakan tampil di Gallery.
15. Admin dapat login.
16. Admin dapat melihat total foto.
17. Admin dapat melihat daftar foto.
18. Admin dapat melihat frame yang digunakan pada setiap foto.
19. Admin dapat menghapus foto.
20. Data foto yang dihapus hilang dari database.
21. File foto yang dihapus hilang dari folder server.
22. Website berjalan menggunakan Apache.
23. Backend berjalan menggunakan PHP.
24. Database berjalan menggunakan MySQL/MariaDB.
25. Project dapat didemokan sebagai aplikasi web berbasis cloud server.

---

## 21. Success Criteria

Project dinilai sukses apabila:

- Semua fitur MVP berjalan.
- Aplikasi berhasil dijalankan pada Ubuntu Server di GCP VM.
- Apache berhasil menjalankan file PHP.
- Database berhasil digunakan untuk menyimpan data foto, data frame, dan data admin.
- Relasi antara tabel `photos` dan `frames` berjalan dengan benar.
- Firewall berhasil dikonfigurasi untuk akses web.
- Fitur kamera dapat digunakan pada browser.
- Foto dapat disimpan dan ditampilkan kembali di galeri.
- Frame yang digunakan pada foto dapat ditampilkan kembali melalui `frame_id`.
- Admin dapat menghapus data foto.
- Project terlihat sebagai aplikasi web interaktif, bukan halaman statis.

---

## 22. Project Constraints

Beberapa batasan project:

1. Aplikasi dibuat menggunakan PHP Native.
2. Database menggunakan MySQL atau MariaDB.
3. Pengunjung tidak perlu login.
4. Admin dibuat secara manual melalui database.
5. Data frame dapat dimasukkan secara manual melalui SQL.
6. Foto disimpan di folder server, bukan cloud storage.
7. Frame disimpan di folder `assets/frames/`.
8. Project difokuskan untuk kebutuhan tugas, bukan produksi skala besar.
9. Fitur frame dibuat menggunakan desain custom berbentuk gambar.
10. Akses kamera membutuhkan izin dari browser.
11. Akses kamera lebih stabil jika website menggunakan HTTPS.

---

## 23. Open Questions

| Question | Recommendation |
|---|---|
| Apakah frame wajib ada? | Ya, karena menjadi fitur pembeda pada aplikasi |
| Apakah frame perlu disimpan di database? | Ya, melalui tabel `frames` |
| Apakah tabel photos perlu menyimpan frame_id? | Ya, agar relasi foto dan frame lebih rapi |
| Apakah perlu login user biasa? | Tidak perlu |
| Apakah admin bisa menambah frame? | Tidak perlu untuk MVP |
| Apakah galeri bersifat publik? | Ya, agar mudah didemokan |
| Apakah foto bisa di-download? | Opsional |
| Apakah perlu pagination? | Opsional jika foto banyak |
| Apakah perlu HTTPS? | Sebaiknya iya untuk akses kamera browser |

---

## 24. Final Product Description

**Captureism** adalah aplikasi photobooth digital berbasis PHP dan MySQL/MariaDB yang memungkinkan pengguna mengambil foto melalui kamera browser, memilih frame custom, menyimpan hasil foto ke server, dan menampilkan foto tersebut pada galeri digital. Aplikasi ini menggunakan tabel `frames` untuk menyimpan data frame dan tabel `photos` untuk menyimpan data foto beserta `frame_id` yang menunjukkan frame yang digunakan. Aplikasi ini juga menyediakan admin dashboard untuk melihat dan menghapus foto yang tersimpan. Project ini dirancang untuk berjalan pada Ubuntu Server di GCP VM menggunakan Apache sebagai web server, PHP sebagai backend, MySQL/MariaDB sebagai database, serta firewall sebagai bagian dari konfigurasi server.

---

## 25. Ringkasan MVP

Versi awal project cukup berisi:

```text
1. Home
2. Photobooth
3. Capture foto dari kamera
4. Input nama pengguna
5. Pilih frame custom dari database
6. Simpan foto ke server
7. Simpan metadata foto dan frame_id ke database
8. Gallery
9. Admin login
10. Admin dashboard
11. Hapus foto
```

Dengan PRD ini, project sudah memiliki arah yang jelas sebagai **aplikasi photobooth digital berbasis database** dengan relasi data antara tabel `photos` dan tabel `frames`.
