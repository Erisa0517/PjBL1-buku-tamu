# Aplikasi Buku Tamu Kampus
Proyek PjBL 1 – Mata Kuliah Pemrograman Web Dasar

## Identitas
- Nama: Erisa Safitri
- NIM: A12.2025.07402
- Program Studi: Sistem Informasi
- Mata Kuliah: Pemrograman Web Dasar

## Deskripsi
Aplikasi Buku Tamu Kampus merupakan aplikasi web sederhana untuk menerima Nama, Email, dan Pesan dari pengguna. Form pada `tambahdata.php` mengirimkan data ke `proses.php` menggunakan metode POST. PHP membaca data melalui `$_POST`, melakukan validasi, kemudian menyimpan data yang valid ke database MySQL. Hasil pemrosesan ditampilkan kembali pada halaman respons.

Database dipertahankan sebagai pengembangan dari praktikum sebelumnya. Fokus materi PjBL tetap pada HTML Form, pengiriman data dengan POST, penerimaan dan pengolahan data menggunakan PHP, serta penampilan hasil pemrosesan.

## Teknologi
- HTML untuk struktur form.
- PHP untuk memproses dan memvalidasi data di sisi server.
- MySQL untuk menyimpan data.
- MySQLi untuk koneksi dan operasi database.
- CSS untuk tampilan aplikasi.
- XAMPP sebagai lingkungan server lokal.

## Struktur Folder
```text
buku_tamu/
├── cek-lingkungan.php  # Memeriksa PHP, MySQLi, dan mbstring
├── database.sql        # Membuat database dan tabel tamu
├── koneksi.php         # Menghubungkan PHP ke database MySQL
├── latihan.php         # Contoh penggunaan variabel dan if/else
├── proses.php          # Menerima POST, validasi, simpan, dan tampilkan hasil
├── README.md           # Dokumentasi proyek
├── style.css           # Mengatur tampilan halaman
└── tambahdata.php      # Form utama Buku Tamu
```

## Persyaratan
- XAMPP atau lingkungan server lokal sejenis.
- Apache dan MySQL aktif.
- PHP dengan ekstensi `mysqli` dan `mbstring` aktif.
- Browser web.

## Cara Instalasi dan Menjalankan
1. Unduh atau clone repository ini.
2. Letakkan folder `buku_tamu` di dalam direktori `C:/xampp/htdocs/`.
3. Buka XAMPP Control Panel, lalu jalankan **Apache** dan **MySQL**.
4. Buka `http://localhost/phpmyadmin`.
5. Pilih menu **Import**, pilih file `database.sql` dari folder proyek, lalu jalankan proses import. File SQL membuat database `buku_tamu` dan tabel `tamu` jika belum tersedia.
6. Buka `koneksi.php` dan pastikan konfigurasi host, username, password, serta nama database sesuai dengan pengaturan MySQL lokal. Konfigurasi bawaan ditujukan untuk XAMPP standar: host `localhost`, user `root`, password kosong, database `buku_tamu`.
7. Buka `http://localhost/buku_tamu/cek-lingkungan.php` untuk memastikan ekstensi `mysqli` dan `mbstring` tersedia.
8. Buka aplikasi melalui `http://localhost/buku_tamu/tambahdata.php`.
9. Isi Nama, Email, dan Pesan, lalu tekan tombol **Kirim**.
10. Jika data valid, aplikasi menyimpan data ke tabel `tamu` dan menampilkan halaman konfirmasi.

> Jika database atau tabel sudah pernah dibuat, phpMyAdmin dapat menampilkan pemberitahuan bahwa database/tabel sudah ada. Itu berarti objek tersebut sudah tersedia. Pastikan tabel `tamu` memiliki kolom yang sesuai dengan struktur pada `database.sql`.

## Alur Kerja Aplikasi
1. Pengguna membuka `tambahdata.php` dan mengisi Nama, Email, serta Pesan.
2. Elemen `<form>` mengirimkan data ke `proses.php` dengan `method="post"`.
3. `proses.php` memeriksa metode request melalui `$_SERVER["REQUEST_METHOD"]`.
4. Nilai input diterima menggunakan `$_POST` berdasarkan atribut `name` pada setiap elemen form.
5. PHP memastikan nilai input berbentuk teks.
6. PHP memvalidasi isian wajib, panjang karakter dengan `mb_strlen()`, dan format email dengan `filter_var()` serta `FILTER_VALIDATE_EMAIL`.
7. Pesan kesalahan disimpan dalam array `$errors` dan ditampilkan menggunakan `foreach` jika ditemukan kesalahan.
8. Jika seluruh data valid, PHP menjalankan perintah `INSERT` menggunakan prepared statement (`prepare()` dan `bind_param()`) untuk menyimpan data ke MySQL.
9. PHP menampilkan konfirmasi dan data yang telah diproses. `htmlspecialchars()` digunakan untuk mengamankan output ketika ditampilkan dalam HTML.

## Aturan Validasi
| Kolom | Ketentuan |
|---|---|
| Nama | Wajib diisi dan maksimal 80 karakter. Spasi yang diketik pada Nama dipertahankan. |
| Email | Wajib diisi, harus memiliki format email yang valid, dan maksimal 120 karakter. |
| Pesan | Wajib diisi dan maksimal 500 karakter. |

Validasi dilakukan di sisi server menggunakan PHP. Atribut `required`, `type="email"`, dan `maxlength` pada form membantu pemeriksaan di browser, tetapi tidak menggantikan validasi server.

## Struktur Database
Nama database: `buku_tamu`

Nama tabel: `tamu`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT | Primary key, auto increment |
| `nama` | VARCHAR(80) | Nama pengirim, wajib diisi |
| `email` | VARCHAR(120) | Email pengirim, wajib diisi |
| `pesan` | VARCHAR(500) | Isi pesan, wajib diisi |
| `created_at` | TIMESTAMP | Waktu data dibuat secara otomatis |

## Skenario Pengujian
Lakukan pengujian berikut di lingkungan lokal dan catat hasil aktualnya.

| No. | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | Mengirim Nama, Email, dan Pesan yang valid | Data disimpan dan konfirmasi tampil. |
| 2 | Nama kosong atau hanya berisi spasi | Data ditolak dan pesan kesalahan Nama ditampilkan. |
| 3 | Email menggunakan format tidak valid | Data ditolak dan pesan kesalahan Email ditampilkan. |
| 4 | Pesan kosong atau hanya berisi spasi | Data ditolak dan pesan kesalahan Pesan ditampilkan. |
| 5 | Nama melebihi 80 karakter | Data ditolak oleh validasi PHP. |
| 6 | Email melebihi 120 karakter | Data ditolak oleh validasi PHP. |
| 7 | Pesan melebihi 500 karakter | Data ditolak oleh validasi PHP. |
| 8 | Membuka `proses.php` langsung menggunakan GET | Request ditolak; pengguna diminta mengirim melalui form. |
| 9 | Mengisi Nama dengan spasi berulang di tengah | Spasi pada Nama tetap dipertahankan saat ditampilkan dan disimpan. |

## Troubleshooting
- **Koneksi database gagal:** pastikan MySQL aktif dan konfigurasi pada `koneksi.php` sesuai.
- **Database atau tabel belum tersedia:** impor `database.sql` melalui phpMyAdmin.
- **Pesan `undefined function mb_strlen()`:** aktifkan ekstensi `mbstring` pada konfigurasi PHP XAMPP, kemudian restart Apache.
- **Data tidak tersimpan:** pastikan form mengarah ke `proses.php`, menggunakan metode POST, dan tabel memiliki kolom sesuai struktur SQL.
- **Halaman tidak ditemukan:** pastikan folder proyek berada di `htdocs` dan URL sesuai dengan nama folder.

## Catatan Keamanan dan GitHub
- `database.sql` merupakan file struktur/perintah SQL untuk membuat database dan tabel, bukan salinan database aktif beserta seluruh data yang sudah diinput.
- Jangan mengunggah password database, kredensial pribadi, atau data tamu sungguhan yang bersifat pribadi ke repository publik.
- Konfigurasi bawaan `koneksi.php` menggunakan akun lokal XAMPP. Untuk hosting, sesuaikan kredensial melalui konfigurasi yang aman.
- Repository ini ditujukan untuk pembelajaran dan pengujian lokal.

## Repository dan Video Demonstrasi
- Repository GitHub: https://github.com/Erisa0517/PjBL1-buku-tamu.git
- Video YouTube (Unlisted): https://youtu.be/w_8IqpEI3FQ?si=f3jqOgRfGYDjecVK