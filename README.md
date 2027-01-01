from pathlib import Path

content = r"""# EBook-IT — Aplikasi Katalog Buku Digital Teknologi Informasi

Aplikasi **EBook-IT** merupakan aplikasi katalog buku digital berbasis web yang berfokus pada bidang teknologi informasi (*Information Technology*). Aplikasi ini dikembangkan sebagai proyek Ujian Akhir Semester (UAS) mata kuliah **Pemrograman Web** dengan menerapkan konsep **Object-Oriented Programming (OOP)**, pemrograman modular, dan routing menggunakan `.htaccess`.

EBook-IT menyediakan dua jenis hak akses, yaitu **Administrator** dan **User**. Administrator dapat mengelola data buku serta akun pengguna, sedangkan User dapat menjelajahi katalog, mencari dan memfilter buku, melihat sampul, serta membuka buku melalui tautan baca yang tersedia.

---

## Informasi Proyek

| Keterangan | Informasi |
|---|---|
| Nama Aplikasi | EBook-IT |
| Jenis Proyek | Ujian Akhir Semester (UAS) |
| Mata Kuliah | Pemrograman Web |
| Nama | Mu’ammar Kadafi |
| NIM | 312510192 |
| Program Studi | Teknik Informatika |
| Semester | 3 |
| Kelas | I253C |
| Dosen Pengampu | Agung Nugroho, S.Kom., M.Kom. |
| Praktikum | Praktikum 13 — Testing, Debugging, Evaluasi Performa dan Usability |
| Pertemuan | 16 (Offline) |
| Tanggal pada laporan | 9 Januari 2026 |

## Demo Aplikasi

- **Website:** [https://ebook-it.masitproject.com/](https://ebook-it.masitproject.com/)
- **Repository:** `[Tambahkan URL repository GitHub]`
- **Video dokumentasi YouTube:** `[Tambahkan URL video YouTube setelah diunggah]`
- **Laporan dokumentasi PDF:** `[Tambahkan tautan file PDF laporan]`

> Video dokumentasi telah disiapkan dan akan ditambahkan setelah proses upload ke YouTube. Sesuai ketentuan UAS, durasi video maksimal 10 menit.

## Fitur Aplikasi

### 1. Autentikasi dan Hak Akses
- Login menggunakan username atau email dan password.
- Sistem session untuk menjaga status autentikasi pengguna.
- Pembagian hak akses berbasis role (*Role-Based Access Control/RBAC*).
- Pengalihan halaman berdasarkan role Admin atau User.
- Logout dengan konfirmasi.
- Password disimpan dalam bentuk hash menggunakan `password_hash()` dan diverifikasi menggunakan `password_verify()`.
- Regenerasi session ID setelah login untuk membantu mencegah *session fixation*.

### 2. Fitur Administrator
- Dashboard administrator.
- Melihat daftar koleksi buku.
- Menambahkan data buku.
- Melihat detail dan membuka buku.
- Memperbarui data buku.
- Menghapus data buku dengan konfirmasi.
- Mengelola data pengguna: tambah, lihat, ubah, dan hapus.
- Pencarian serta filter data buku dan pengguna.
- Pagination pada daftar data.

### 3. Fitur User
- Melihat katalog buku digital.
- Melihat sampul buku melalui popup.
- Membaca atau membuka buku melalui tautan yang disediakan.
- Mencari buku berdasarkan informasi koleksi.
- Memfilter buku berdasarkan kategori.
- Pagination katalog.

### 4. Fitur Antarmuka
- Desain responsif dengan pendekatan *mobile-first*.
- Tampilan tema gelap (*dark mode*) dan terang (*light mode*).
- Pilihan bahasa Indonesia dan Inggris.
- Preferensi tema dan bahasa disimpan menggunakan `localStorage`.
- Notifikasi dan dialog konfirmasi menggunakan SweetAlert2.

## Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP | Bahasa pemrograman sisi server |
| MySQL | Sistem manajemen basis data |
| PDO | Akses database dan prepared statement |
| HTML5 | Struktur halaman |
| CSS3 | Pengaturan tampilan |
| JavaScript | Interaksi antarmuka |
| Bootstrap 5.3.3 | Framework CSS responsif |
| Bootstrap Icons | Ikon antarmuka |
| Fetch API | Komunikasi data dari sisi klien |
| AJAX | Proses permintaan data tanpa memuat ulang seluruh halaman |
| Apache `.htaccess` | URL rewriting dan routing |
| SweetAlert2 | Notifikasi dan dialog konfirmasi |
| Local Storage | Penyimpanan preferensi tema dan bahasa |

## Arsitektur dan Struktur Direktori

Aplikasi disusun secara modular dengan pemisahan tanggung jawab antara Controller, Model, Core, Modules, Views, dan Assets.

```text
ebook-it/
├── app/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── BukuController.php
│   │   └── UserController.php
│   ├── Core/
│   │   ├── Auth.php
│   │   ├── Autoload.php
│   │   ├── Database.php
│   │   └── Router.php
│   └── Models/
│       ├── Buku.php
│       └── User.php
├── assets/
│   ├── css/
│   │   ├── admin-shell.css
│   │   ├── appearance.css
│   │   └── book-form.css
│   └── js/
│       ├── admin-shell.js
│       ├── admin-table-filters.js
│       ├── appearance-init.js
│       ├── appearance.js
│       ├── auth.js
│       └── i18n.js
├── config/
│   └── database.php
├── database/
│   └── migrations/
│       └── 20261226_allow_missing_book_isbn.sql
├── modules/
│   ├── auth/
│   │   └── login.php
│   ├── buku/
│   │   ├── create.php
│   │   ├── edit.php
│   │   └── index.php
│   ├── dashboard/
│   │   ├── admin.php
│   │   └── user.php
│   └── users/
│       ├── create.php
│       ├── edit.php
│       └── index.php
├── uploads/
│   └── covers/
├── views/
│   └── layouts/
│       └── admin/
│           ├── footer.php
│           ├── header.php
│           └── sidebar.php
├── screenshots/
├── .htaccess
└── index.php
```

> Struktur di atas merupakan gambaran struktur utama aplikasi. File tambahan yang terdapat pada repository tetap dipertahankan sesuai kebutuhan implementasi.

## Persyaratan Sistem

Untuk menjalankan aplikasi di lingkungan lokal, siapkan:

- Windows, Linux, atau sistem operasi yang mendukung Apache dan PHP.
- XAMPP atau lingkungan server lokal sejenis.
- Apache dengan modul `mod_rewrite` aktif.
- PHP yang mendukung sintaks aplikasi.
- MySQL atau MariaDB.
- Web browser modern.
- Visual Studio Code atau editor kode lainnya.

## Instalasi dan Konfigurasi Lokal

### 1. Clone Repository

```bash
git clone [URL-REPOSITORY]
cd ebook-it
```

Jika menggunakan XAMPP, tempatkan folder proyek di direktori `htdocs`, misalnya:

```text
C:\xampp\htdocs\ebook-it
```

### 2. Siapkan Database

1. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
2. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
3. Buat database untuk aplikasi, misalnya `ebook_it`.
4. Impor file SQL database apabila file tersebut disertakan di repository.
5. Jika diperlukan, jalankan file migration yang tersedia sesuai kondisi database.

> Pastikan file skema/database SQL tersedia di repository atau disediakan terpisah. Nama database di atas merupakan contoh konfigurasi lokal.

### 3. Atur Koneksi Database

Buka `config/database.php`, kemudian sesuaikan konfigurasi koneksi database dengan lingkungan lokal:

```php
<?php

return [
    'host' => 'localhost',
    'port' => '',
    'database' => 'ebook_it',
    'username' => 'root',
    'password' => '',
];
```

Sesuaikan nama database, username, dan password dengan konfigurasi MySQL masing-masing. Jika file konfigurasi proyek memiliki struktur berbeda, pertahankan struktur yang digunakan aplikasi dan ubah nilai konfigurasinya saja.

### 4. Aktifkan Routing Apache

Pastikan:
- Modul `mod_rewrite` Apache aktif.
- Konfigurasi VirtualHost mengizinkan penggunaan `.htaccess` melalui `AllowOverride All`.
- File `.htaccess` berada di direktori utama proyek.

### 5. Jalankan Aplikasi

Buka browser dan akses alamat lokal sesuai lokasi instalasi, misalnya:

```text
http://localhost/ebook-it/
```

Jika menggunakan VirtualHost, akses domain lokal yang telah dikonfigurasi.

## Alur Penggunaan

### Administrator
1. Buka halaman login.
2. Masuk menggunakan akun dengan role Admin.
3. Sistem mengarahkan Admin ke dashboard.
4. Buka menu Data Buku untuk mengelola koleksi buku.
5. Gunakan fungsi tambah, lihat, ubah, atau hapus sesuai kebutuhan.
6. Buka menu Data Pengguna untuk mengelola akun dan role.
7. Gunakan kolom pencarian, filter, dan pagination untuk menemukan data.
8. Pilih menu Keluar untuk mengakhiri sesi.

### User
1. Buka halaman login.
2. Masuk menggunakan akun dengan role User.
3. Sistem mengarahkan User ke katalog buku.
4. Cari buku melalui kolom pencarian atau pilih kategori pada filter.
5. Pilih sampul untuk melihat popup cover.
6. Tekan tombol Baca Buku untuk membuka tautan bacaan.
7. Pilih tombol Keluar untuk mengakhiri sesi.

## Dokumentasi Screenshot

Seluruh screenshot dokumentasi antarmuka disimpan pada direktori `screenshots/`. Screenshot mencakup proses autentikasi, pengelolaan data, pencarian, filter, popup cover, membaca buku, logout, serta tampilan responsif Admin dan User.

> Nama file di bawah harus sama persis dengan nama file yang ada di repository. Jika terdapat spasi atau perbedaan ekstensi, sesuaikan nama file atau ubah referensi Markdown ini.

### A. Administrator

#### Login, Dashboard, dan Logout

| Dokumentasi | Screenshot |
|---|---|
| Halaman login | ![Admin login](screenshots/admin_login.png) |
| Login berhasil | ![Admin login berhasil](screenshots/admin_login_berhasil.png) |
| Login gagal | ![Admin login gagal](screenshots/admin_login_gagal.png) |
| Dashboard | ![Admin dashboard](screenshots/admin_dashboard.png) |
| Logout | ![Admin logout](screenshots/admin_logout.png) |

#### Pengelolaan Data Buku

| Dokumentasi | Screenshot |
|---|---|
| Daftar data buku | ![Data buku](screenshots/admin_data_buku.png) |
| Form tambah buku | ![Tambah buku](screenshots/admin_buat_data_buku.png) |
| Form tambah buku lanjutan | ![Tambah buku lanjutan](screenshots/admin%20buat%20data%20buku%20lanjutan.png) |
| Konfirmasi tambah buku | ![Konfirmasi tambah buku](screenshots/admin_buat_data_konfirmasi.png) |
| Tambah buku berhasil | ![Tambah buku berhasil](screenshots/admin_buat_data_buku_berhasil.png) |
| Baca buku | ![Baca buku](screenshots/admin_baca_buku.png) |
| Form edit buku | ![Edit buku](screenshots/admin_perbarui_data_buku.png) |
| Form edit buku lanjutan | ![Edit buku lanjutan](screenshots/admin_perbarui_data_buku_lanjutan.png) |
| Edit buku berhasil | ![Edit buku berhasil](screenshots/admin_perbarui_data_buku_berhasil.png) |
| Konfirmasi hapus buku | ![Hapus buku](screenshots/admin_hapus_data_buku.png) |
| Hapus buku berhasil | ![Hapus buku berhasil](screenshots/admin_hapus_data_buku_berhasil.png) |
| Pencarian buku | ![Pencarian buku](screenshots/admin_pencarian_data_buku.png) |
| Hasil pencarian ditemukan | ![Buku ditemukan](screenshots/admin_pencarian_data_buku_ditemukan.png) |
| Hasil pencarian tidak ditemukan | `admin_pencarian_data_buku_tidak_ditemukan` |
| Filter buku | ![Filter buku](screenshots/admin_filter_data_buku.png) |

#### Pengelolaan Data Pengguna

| Dokumentasi | Screenshot |
|---|---|
| Daftar pengguna | ![Data pengguna](screenshots/admin_data_pengguna.png) |
| Form tambah pengguna | ![Tambah pengguna](screenshots/admin_buat_data_pengguna.png) |
| Form tambah pengguna lanjutan | ![Tambah pengguna lanjutan](screenshots/admin_buat_data_pengguna_lanjutan.png) |
| Tambah pengguna berhasil | ![Tambah pengguna berhasil](screenshots/admin_buat_data_pengguna_berhasil.png) |
| Form edit pengguna | ![Edit pengguna](screenshots/admin_perbarui_data_pengguna.png) |
| Form edit pengguna lanjutan | ![Edit pengguna lanjutan](screenshots/admin_perbarui_data_pengguna_lanjutan.png) |
| Konfirmasi edit pengguna | `admin_perbarui_data_pengguna_konfirmasi.p` |
| Edit pengguna berhasil | ![Edit pengguna berhasil](screenshots/admin_perbarui_data_pengguna_berhasil.png) |
| Konfirmasi hapus pengguna | ![Hapus pengguna](screenshots/admin_hapus_data_pengguna.png) |
| Hapus pengguna berhasil | ![Hapus pengguna berhasil](screenshots/admin_hapus_data_pengguna_berhasil.png) |

#### Tampilan Responsif Administrator

| Dokumentasi | Screenshot |
|---|---|
| Login responsif | ![Login responsif](screenshots/admin_responsif_login.png) |
| Login berhasil responsif | ![Login berhasil responsif](screenshots/admin_responsif_login_berhasil.png) |
| Login gagal responsif | `admin_responsif_login_gagal - Copy.png` |
| Dashboard responsif | ![Dashboard responsif](screenshots/admin_responsif_dashboard.png) |
| Sidebar responsif | ![Sidebar responsif](screenshots/admin_responsif_dashboard_sidebar.png) |
| Data buku responsif | ![Data buku responsif](screenshots/admin_responsif_data_buku.png) |
| Tambah buku responsif | ![Tambah buku responsif](screenshots/admin_responsif_tambah_buku.png) |
| Edit buku responsif | ![Edit buku responsif](screenshots/admin_responsif_edit_buku.png) |
| Hapus buku responsif | ![Hapus buku responsif](screenshots/admin_responsif_hapus_buku.png) |
| Data pengguna responsif | ![Pengguna responsif](screenshots/admin_responsif_pengguna.png) |
| Tambah pengguna responsif | ![Tambah pengguna responsif](screenshots/admin_responsif_tambah_pengguna.png) |
| Edit pengguna responsif | ![Edit pengguna responsif](screenshots/admin_responsif_edit_pengguna.png) |
| Hapus pengguna responsif | ![Hapus pengguna responsif](screenshots/admin_responsif_hapus_pengguna.png) |
| Logout responsif | ![Logout responsif](screenshots/admin_responsif_logout.png) |

### B. User

#### Login, Katalog, dan Aktivitas Membaca

| Dokumentasi | Screenshot |
|---|---|
| Login User | ![User login](screenshots/user_login.png) |
| Login berhasil | ![User login berhasil](screenshots/user_login_berhasil.png) |
| Login gagal | ![User login gagal](screenshots/user_login_gagal.png) |
| Katalog buku | ![Katalog](screenshots/user_katalog.png) |
| Katalog lanjutan | ![Katalog lanjutan](screenshots/user_katalog_lanjutan.png) |
| Sampul buku | ![Cover buku](screenshots/user_cover_buku.png) |
| Popup cover buku | ![Popup cover](screenshots/user_responsif_popup_cover.png) |
| Filter buku | ![Filter buku](screenshots/user_filter_buku.png) |
| Buku ditemukan | ![Pencarian ditemukan](screenshots/user_pencarian_buku_ditemukan.png) |
| Buku tidak ditemukan | ![Pencarian tidak ditemukan](screenshots/user_pencarian_buku_tidak_ditemukan.png) |
| Baca buku | ![Baca buku](screenshots/user_baca_buku.png) |
| Logout | ![User logout](screenshots/user_logout.png) |

#### Tampilan Responsif User

| Dokumentasi | Screenshot |
|---|---|
| Login responsif | ![Login responsif](screenshots/user_responsif_login.png) |
| Login berhasil responsif | ![Login berhasil responsif](screenshots/user_responsif_login_berhasil.png) |
| Login gagal responsif | ![Login gagal responsif](screenshots/user_responsif_login_gagal.png) |
| Katalog responsif | ![Katalog responsif](screenshots/user_responsif_katalog.png) |
| Cover katalog responsif | ![Cover katalog responsif](screenshots/user_responsif_katalog_cover.png) |
| Popup cover responsif | ![Popup cover responsif](screenshots/user_responsif_popup_cover.png) |
| Logout responsif | ![Logout responsif](screenshots/user_responsif_logout.png) |

## Pengujian Fungsional

Pengujian dilakukan dengan mencoba alur penggunaan dari sisi Administrator dan User. Dokumentasi visual setiap proses disertakan pada folder `screenshots/` dan laporan proyek.

| No. | Skenario Pengujian | Hasil yang diharapkan |
|---:|---|---|
| 1 | Login dengan akun valid | Pengguna berhasil masuk dan diarahkan sesuai role |
| 2 | Login dengan akun tidak valid | Sistem menampilkan notifikasi kegagalan |
| 3 | Logout | Session berakhir setelah konfirmasi |
| 4 | Admin menambahkan buku | Data buku tersimpan |
| 5 | Admin memperbarui buku | Perubahan data buku tersimpan |
| 6 | Admin menghapus buku | Data buku terhapus setelah konfirmasi |
| 7 | Admin mengelola pengguna | Admin dapat menambah, memperbarui, dan menghapus pengguna |
| 8 | Pencarian buku | Sistem menampilkan hasil yang sesuai atau kondisi data tidak ditemukan |
| 9 | Filter kategori | Sistem menampilkan buku sesuai kategori |
| 10 | Pagination | Daftar data dapat ditelusuri per halaman |
| 11 | User membuka katalog | User dapat melihat koleksi buku |
| 12 | User melihat cover dan membaca buku | Cover dapat ditampilkan dan tautan baca dapat dibuka |
| 13 | Tampilan perangkat mobile | Komponen antarmuka menyesuaikan ukuran layar |

## Keamanan dan Validasi

Beberapa mekanisme keamanan yang diterapkan berdasarkan implementasi aplikasi:

- Password disimpan menggunakan fungsi hashing `password_hash()`.
- Verifikasi password menggunakan `password_verify()`.
- Query database menggunakan PDO dan prepared statement.
- Validasi input pada proses autentikasi.
- Token CSRF digunakan pada proses login.
- Pemeriksaan autentikasi dan role dilakukan melalui class `Auth`.
- Session ID diperbarui setelah autentikasi berhasil.
- Akses halaman dibatasi berdasarkan role pengguna.

## Catatan Pengembangan

- Pastikan konfigurasi database disesuaikan dengan lingkungan masing-masing.
- Jangan mengunggah password database, kredensial hosting, atau informasi rahasia ke repository publik.
- Untuk demo publik, gunakan akun demonstrasi dengan password khusus dan ubah password bawaan sebelum aplikasi dipublikasikan.
- Pastikan tautan baca buku dan file cover yang diperlukan tersedia agar fitur katalog dapat berjalan dengan baik.
- Periksa kembali nama file screenshot agar seluruh gambar dapat ditampilkan oleh GitHub.

## Identitas Akun Demo

Akun demo untuk pengujian dapat dicantumkan pada bagian ini setelah dipastikan aman untuk dibagikan.

| Role | Username | Password |
|---|---|---|
| Administrator | `[Isi username demo]` | `[Isi password demo]` |
| User | `[Isi username demo]` | `[Isi password demo]` |

> **Keamanan:** Jangan gunakan password akun pribadi, password hosting, atau password produksi pada README repository publik. Buat kredensial demo khusus dengan hak akses dan data yang aman.

## Laporan dan Video Dokumentasi

Dokumentasi pendukung proyek:

1. **Laporan PDF** — berisi penjelasan aplikasi, perancangan, implementasi, dan screenshot fungsional sistem.
2. **Video YouTube** — berisi demonstrasi penggunaan aplikasi dengan durasi maksimal 10 menit.

Tautan akan dilengkapi setelah file PDF dan video selesai diunggah:

- Laporan PDF: `[Tautan PDF]`
- Video YouTube: `[Tautan YouTube]`

## Pengumpulan Proyek UAS

Link pengumpulan proyek sesuai ketentuan:

[Form Submit Project UAS Pemrograman Web](https://forms.gle/xoCtWAd2iy1yFTjZ6)

---

**Dibuat oleh Mu’ammar Kadafi**  
Program Studi Teknik Informatika — Kelas I253C  
Proyek UAS Pemrograman Web
"""

path = Path("/mnt/data/README.md")
path.write_text(content, encoding="utf-8")
print(f"README berhasil dibuat: {path}")
