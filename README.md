# Helpdesk IT Support

Sistem informasi helpdesk untuk melaporkan dan menangani kendala teknologi informasi.
Dibangun dengan **PHP Native + MySQL + Bootstrap 5**, siap dijalankan di **XAMPP**, dan tampilannya mengikuti desain Figma.
Tidak membutuhkan koneksi internet (Bootstrap, ikon, dan font sudah disertakan).

## Cara kerja singkat

| Pihak | Cara masuk | Yang bisa dilakukan |
|---|---|---|
| **Pelapor (pegawai)** | Tanpa login. Buka `/` lalu klik **Lapor Kendala** | Mengisi form (nama, unit kerja, lokasi, kategori, prioritas, judul, deskripsi, lampiran JPG/PNG/PDF). Setelah terkirim, pelapor mendapat **link pantau pribadi** untuk melihat status, hasil penanganan, atau alasan penolakan |
| **Teknisi** | `/auth/login.php` | Dashboard, Tiket Tersedia, mengambil tiket (status Diproses), mengatur prioritas, catatan pemeriksaan (internal), menyelesaikan tiket dengan hasil penanganan, menolak tiket dengan alasan, Sedang Ditangani, Riwayat |
| **Admin** | `/auth/login.php` | Dashboard, Tiket Tersedia, Semua Tiket, Kategori, Pengguna, Laporan per periode (cetak dan unduh CSV), Log Aktivitas |

Halaman login tidak ditautkan di halaman publik (sesuai desain). Petugas membukanya langsung di alamat `http://localhost/helpdesk-it/auth/login.php`.

### Beberapa akun login sekaligus di satu browser

Di halaman login, petugas bisa **menambah akun lain tanpa mengeluarkan akun yang sudah masuk**.
Klik nama di pojok kanan atas untuk berpindah akun, **Tambah akun lain**, **Keluar dari akun ini**, atau **Keluar dari semua akun**.
Setiap tab browser terikat ke akunnya sendiri (parameter `?u=` di alamat), jadi tab admin dan tab teknisi bisa dipakai bersamaan tanpa saling mengganggu.

## Syarat

- XAMPP dengan **PHP 7.4 atau lebih baru** (PHP 8.x juga bisa) dan **MySQL/MariaDB**
- Ekstensi PHP `pdo_mysql`, `mbstring`, `fileinfo` (aktif secara bawaan di XAMPP)

## Cara memasang (XAMPP, Windows)

1. Ekstrak zip ini. Salin folder **`helpdesk-it`** ke `C:\xampp\htdocs\`.
2. Buka **XAMPP Control Panel**, lalu **Start** untuk **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`, klik tab **Import**, pilih `database/helpdesk_it.sql`, lalu **Import/Go**.
   Database `helpdesk_it` dibuat otomatis beserta 5 tabel, kategori awal, dan 2 akun dummy.
   **Jika sebelumnya sudah mengimpor versi lama, hapus database `helpdesk_it` dulu** (strukturnya berubah).
4. *(Opsional)* Import juga `database/data_contoh.sql` untuk mengisi 14 tiket contoh supaya dashboard dan laporan tidak kosong. Jalankan **sekali saja**.
5. **Letakkan logo** (lihat bagian Logo di bawah).
6. Buka **http://localhost/helpdesk-it/**.

Jika MySQL Anda memakai password untuk user `root`, atau berjalan di port lain, ubah `config/database.php`.

## Logo

Logo RS tidak ikut di zip karena berasal dari file Figma. Ekspor dari Figma sebagai PNG lalu letakkan di `assets/images/`:

- `logo-rst.png` untuk navbar halaman publik dan halaman login
- `logo-rst-sidebar.png` untuk sidebar admin dan teknisi (versi untuk latar gelap)

Selama belum ada, aplikasi tampil hanya dengan teks.

## Akun dummy

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| Teknisi | `teknisi1` | `teknisi123` |

Dengan `data_contoh.sql` ditambah `teknisi2` (`teknisi123`).
**Ganti atau hapus semua akun dummy sebelum aplikasi dipakai sungguhan.**

## Aturan alur tiket

```
Menunggu --(teknisi mengambil)--> Diproses --(hasil penanganan diisi)--> Selesai
    |                                 |
    +---------(alasan wajib)----------+--> Ditolak
```

- Tiket baru berstatus **Menunggu**. Prioritas awal dipilih pelapor (bawaan Sedang) dan dapat diubah teknisi atau admin.
- **Selesai** dan **Ditolak** bersifat final. Jika masalah muncul lagi, pelapor membuat laporan baru.
- Hanya teknisi yang mengambil tiket yang boleh mencatat penanganan dan menyelesaikannya.
- Catatan pemeriksaan bersifat **internal** (hanya teknisi dan admin). Hasil penanganan dan alasan penolakan terlihat oleh pelapor.
- Setiap perubahan status dan prioritas tercatat di `ticket_history`. Login, pembuatan tiket, serta perubahan pengguna/kategori tercatat di `activity_logs`. Keduanya tidak bisa dihapus lewat aplikasi.
- Pengguna, kategori, dan tiket tidak pernah dihapus (hanya dinonaktifkan) supaya riwayat tetap utuh.

## Struktur folder

```
helpdesk-it/
├── index.php          landing page publik
├── lapor.php          form Lapor Kendala (publik)
├── status.php         halaman pantau tiket untuk pelapor (link pribadi)
├── attachment.php     menampilkan lampiran (dengan pemeriksaan hak akses)
├── profile.php        profil dan ubah password (petugas)
├── auth/              login.php, logout.php
├── technician/        dashboard.php, tickets/, history/
├── admin/             dashboard.php, tickets/, categories/, users/, reports/, logs/
├── includes/          bootstrap, functions, auth-check, role-check, ticket-service (logika tiket),
│                      header/sidebar/footer (panel), public-header/public-footer, komponen tabel/filter/detail
├── config/            config.php (pengaturan umum), database.php (koneksi)
├── assets/            css/, js/, images/, fonts/, vendor/bootstrap/
├── uploads/           lampiran (ditutup dari akses langsung)
└── database/          helpdesk_it.sql, data_contoh.sql
```

Logika bisnis tiket (buat, ambil, catat, selesaikan, tolak, prioritas) ada di satu tempat: `includes/ticket-service.php`.

## Keamanan yang diterapkan

- Password disimpan dengan `password_hash()` dan diperiksa dengan `password_verify()`
- Semua query memakai prepared statement PDO; semua output di-escape dengan `htmlspecialchars()` (fungsi `e()`)
- Token CSRF pada semua formulir yang mengubah data, termasuk form lapor kendala dan logout
- Pembatasan akses per role di setiap halaman panel; akun yang dinonaktifkan langsung tidak bisa dipakai, bahkan jika sedang login
- Link pantau pelapor memakai kode acak 32 karakter (tidak bisa ditebak); catatan internal tidak pernah ditampilkan ke pelapor
- Form publik dilindungi dari robot (kolom jebakan) dan penyalahgunaan (maksimal 10 laporan per jam per alamat IP)
- Upload: ekstensi, MIME type, dan isi file (gambar atau PDF) diperiksa; maksimal 2 MB; nama file diacak; folder `uploads/` ditutup dan lampiran hanya dibuka lewat `attachment.php`
- ID session diperbarui saat login, cookie `HttpOnly` dan `SameSite=Lax`, tiap akun keluar otomatis setelah 2 jam tanpa aktivitas
- Pesan error database tidak ditampilkan ke pengguna; pesan login gagal tidak menyebut mana yang salah; username tak dikenal yang diketik saat login gagal tidak disimpan di log
- Ekspor CSV dilindungi dari "CSV injection"

## Pemecahan masalah

| Masalah | Penyebab dan solusi |
|---|---|
| "Aplikasi belum dapat terhubung ke database" | MySQL belum berjalan, database belum diimpor, atau pengaturan di `config/database.php` salah |
| Tampilan berantakan / gambar tidak muncul / link rusak | Folder tidak berada di `htdocs/helpdesk-it`. Buka `config/config.php` dan isi `BASE_URL` secara manual, contoh `define('BASE_URL', '/helpdesk-it');` |
| Lampiran gagal diunggah | Periksa `upload_max_filesize` di `php.ini` (minimal 2M). Di Linux, pastikan folder `uploads/` dapat ditulis oleh web server (`chmod 775`) |
| Ingin melihat detail error saat belajar | Ubah `APP_DEBUG` menjadi `true` di `config/config.php`. Kembalikan ke `false` setelah selesai |
| Lupa password admin | Buat hash baru: `php -r "echo password_hash('PasswordBaru123', PASSWORD_DEFAULT);"`, lalu perbarui kolom `password` pengguna `admin` di tabel `users` lewat phpMyAdmin |
| Ingin mengulang database dari awal | Di phpMyAdmin hapus database `helpdesk_it`, lalu import ulang `helpdesk_it.sql` |

## Sebelum dipakai di lingkungan sungguhan

1. Hapus atau ganti semua akun dummy.
2. Buat user MySQL khusus untuk aplikasi (jangan `root`), lalu isi di `config/database.php`.
3. Gunakan HTTPS dan batasi akses jaringan ke server.
4. Lakukan backup database secara rutin.
5. Jangan memasukkan data pasien atau informasi internal rumah sakit tanpa izin resmi.

## Lisensi komponen pihak ketiga

Bootstrap 5.3.3 (MIT), Bootstrap Icons 1.11.3 (MIT), font Inter (SIL Open Font License 1.1).
#   i t - h e l p d e s k  
 