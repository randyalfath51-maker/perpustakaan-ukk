# Dokumentasi Aplikasi Perpustakaan Digital (Pro-Library)

![ERD Perpustakaan Digital](assets/img/erd.png)

Aplikasi Perpustakaan Digital berbasis web yang dibangun menggunakan framework **CodeIgniter 3**. Sistem ini dirancang untuk mempermudah manajemen sirkulasi buku, anggota, dan laporan denda secara otomatis.

---

## 1. Arsitektur Teknologi
*   **Framework:** CodeIgniter 3.1.13
*   **Bahasa:** PHP 7.4+ / 8.x
*   **Database:** MySQL / MariaDB
*   **Frontend:** Vanilla CSS (Modern Dark UI), Font Awesome 6.x, Google Fonts (Inter)
*   **Keamanan:** Enkripsi Password Bcrypt, Session-based Authentication.

---

## 2. Fitur Utama

### **A. Modul Admin**
1.  **Dashboard Modern:** Statistik real-time total buku, anggota, peminjaman aktif, dan total pendapatan denda.
2.  **Kelola Anggota (CRUD):** Tambah, Edit, Detail, dan Nonaktifkan (Blacklist) Anggota.
3.  **Kelola Katalog Buku:** Manajemen data buku lengkap dengan sistem **Stok Otomatis** (berkurang saat di-ACC, bertambah saat kembali).
4.  **Kelola Kategori:** Pengelompokan buku berdasarkan genre/kategori.
5.  **Manajemen Transaksi:** 
    *   Verifikasi (ACC) pengajuan pinjam user.
    *   Tolak pengajuan dengan catatan alasan.
    *   Proses pengembalian buku.
    *   Pencatatan pembayaran denda.
6.  **Sistem Denda Otomatis:** Denda Rp2.000/hari otomatis dihitung jika melewati batas waktu 7 hari.
7.  **Laporan:** Filter transaksi per periode dan status, serta fitur **Cetak Laporan** (Print-friendly).

### **B. Modul User (Anggota)**
1.  **Registrasi Mandiri:** Daftar akun menggunakan email.
2.  **Lengkapi Profil:** Form wajib isi data diri (Nama, Kelas, HP, Alamat) sebelum bisa meminjam.
3.  **Katalog Buku:** Pencarian dan filter buku yang tersedia.
4.  **Peminjaman:** User mengajukan pinjam secara online (menunggu ACC admin).
5.  **Riwayat Transaksi:** Melihat status buku (menunggu/dipinjam/kembali) dan info denda pribadi.

---

## 3. Dokumentasi Database (ERD)

Berikut adalah struktur hubungan antar tabel dalam database `perpustakaan`:

```mermaid
erDiagram
    USERS ||--|| ANGGOTA : "has profile"
    USERS {
        int id PK
        string email
        string password
        enum role "admin, user"
        enum status "active, pending, inactive"
    }
    ANGGOTA {
        int id PK
        int user_id FK
        string no_anggota
        string nama_lengkap
        string kelas
        string no_hp
        text alamat
        string foto
    }
    KATEGORI ||--o{ BUKU : "categorizes"
    KATEGORI {
        int id PK
        string nama_kategori
        text deskripsi
    }
    BUKU {
        int id PK
        int kategori_id FK
        string kode_buku
        string judul
        string pengarang
        string penerbit
        year tahun_terbit
        string isbn
        int stok
        int stok_tersedia
        text deskripsi
        string cover
        string rak
    }
    ANGGOTA ||--o{ TRANSAKSI : "makes"
    BUKU ||--o{ TRANSAKSI : "items"
    USERS ||--o{ TRANSAKSI : "processed by (admin)"
    TRANSAKSI {
        int id PK
        string kode_transaksi
        int anggota_id FK
        int buku_id FK
        date tgl_pinjam
        date tgl_kembali_rencana
        date tgl_kembali_aktual
        enum status "menunggu, dipinjam, dikembalikan, ditolak"
        int denda
        enum status_denda "tidak_ada, belum_bayar, sudah_bayar"
        int admin_id FK
    }
```

### **Penjelasan Relasi Database:**

1.  **Users ↔ Anggota (One-to-One)**
    *   Setiap akun di tabel `users` hanya boleh memiliki satu profil di tabel `anggota`.
    *   Relasi dihubungkan melalui `anggota.user_id` yang merujuk ke `users.id`.
    *   Tujuannya untuk memisahkan data login (email & password) dengan data profil (Nama, Kelas, Alamat).

2.  **Kategori ↔ Buku (One-to-Many)**
    *   Satu kategori (misal: "Fiksi") dapat menampung banyak buku.
    *   Relasi dihubungkan melalui `buku.kategori_id` ke `kategori.id`.
    *   Jika kategori dihapus (ON DELETE SET NULL), maka kolom `kategori_id` pada buku terkait akan menjadi kosong tanpa menghapus datanya.

3.  **Anggota ↔ Transaksi (One-to-Many)**
    *   Satu anggota dapat melakukan banyak transaksi peminjaman seiring waktu.
    *   Relasi dihubungkan melalui `transaksi.anggota_id` ke `anggota.id`.
    *   Ini memungkinkan sistem melacak riwayat peminjaman setiap anggota secara spesifik.

4.  **Buku ↔ Transaksi (One-to-Many)**
    *   Satu buku dapat dipinjam dalam berbagai transaksi yang berbeda (bergantian).
    *   Relasi dihubungkan melalui `transaksi.buku_id` ke `buku.id`.
    *   Sistem menggunakan ini untuk mengupdate `stok_tersedia` pada tabel buku saat transaksi di-ACC atau dikembalikan.

5.  **Admin (Users) ↔ Transaksi (One-to-Many)**
    *   Satu Admin dapat memproses/menyetujui banyak transaksi.
    *   Relasi dihubungkan melalui `transaksi.admin_id` ke `users.id` (dengan role 'admin').
    *   Digunakan untuk audit trail guna mengetahui siapa petugas yang bertanggung jawab atas transaksi tersebut.

---

## 4. Alur Kerja Sistem (Workflow)

1.  **User Baru:** Mendaftar -> Login -> Mengisi Data Diri (Profile).
2.  **Peminjaman:** User memilih buku di Katalog -> Klik Pinjam -> Status transaksi menjadi **"Menunggu"**.
3.  **Persetujuan Admin:** Admin melihat daftar transaksi -> Klik **"Setujui"** -> Stok buku otomatis berkurang -> Status menjadi **"Dipinjam"**.
4.  **Pengembalian:** User mengembalikan buku fisik ke perpus -> Admin proses di sistem -> Klik **"Kembalikan"** -> Stok buku bertambah -> Jika terlambat (>7 hari), sistem mencatat **Denda**.
5.  **Denda:** Jika ada denda, status denda menjadi **"Belum Bayar"**. Setelah user bayar, Admin klik **"Bayar"** -> Status menjadi **"Lunas"**.

---

## 5. Cara Instalasi (Local)

1.  Copy folder `perpus-ci3` ke dalam `C:\xampp\htdocs\`.
2.  Import database `perpustakaan.sql` melalui **phpMyAdmin**.
3.  Buka folder `application/config/config.php` dan sesuaikan `base_url`.
4.  Buka folder `application/config/database.php` dan sesuaikan username/password database Anda.
5.  Akses aplikasi di browser: `http://localhost/perpus-ci3/`.

**Login Admin Default:**
*   Email: `admin@perpus.com`
*   Password: `admin123`
