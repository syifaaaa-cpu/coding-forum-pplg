# Laporan Project Akhir Web Forum Diskusi

## 1. Halaman Judul

- Nama siswa: [Isi Nama Kamu]
- Kelas / Program Keahlian: [Isi Kelas / Program Keahlian]
- Judul proyek: Sistem Forum Diskusi dengan Approval Admin pada Laravel

## 2. Deskripsi Sistem

### Latar Belakang dan Tujuan

Sistem forum diskusi dibuat untuk memungkinkan pengguna membuat diskusi, memberi komentar, dan memberi like. Sistem ini juga menyediakan dashboard admin untuk memantau komentar, pengunjung, dan persetujuan admin baru.

### Gambaran Umum Fitur Utama

- Registrasi user dan admin request
- Login dan dashboard pengguna
- Halaman diskusi dan komentar
- Sistem approval admin baru oleh admin lama
- Admin dapat melihat komentar, menyetujui atau menolak permintaan admin baru
- Pengunjung sehari-hari dihitung dari sesi database (SQLite)

### Peran Dashboard

- Dashboard User:
    - Melihat status login dan akses ke halaman utama forum
    - Membuat diskusi baru jika sudah login
    - Melihat daftar diskusi dan membaca detail diskusi
    - Memberi komentar pada diskusi yang tersedia
    - Melihat tombol return ke forum utama

- Dashboard Admin:
    - Melihat ringkasan statistik seperti jumlah komentar, pengguna, dan pengunjung hari ini
    - Melihat daftar permintaan admin baru yang menunggu persetujuan
    - Menyetujui atau menolak akun yang meminta role admin
    - Mengakses daftar komentar terbaru untuk review, edit, atau hapus komentar

## 3. Desain Sistem (Flowchart)

### Alur Sistem Utama

1. Pengguna buka halaman utama.
2. Pengguna daftar dengan memilih role `User` atau `Admin`.
3. Jika pilih `Admin`, akun dibuat sebagai `user` dan `admin_requested = true`.
4. Admin lama login dan buka Dashboard Admin.
5. Admin lama melihat daftar permintaan admin baru.
6. Admin lama memilih `Setuju` atau `Tolak`.
7. Jika disetujui, role berubah menjadi `admin`.
8. Jika ditolak, request admin dihapus dan tetap menjadi `user`.

### Flowchart Sederhana

```mermaid
flowchart TD
    Start([Start]) --> Register["Register / Open Homepage"]
    Register --> Choose{"Pilih role"}
    Choose -- "User" --> UserAccount["Akun user biasa"]
    Choose -- "Admin" --> AdminRequest["Akun request admin (admin_requested=true)"]
    AdminRequest --> AdminLogin["Admin lama login"]
    AdminLogin --> Pending["Tampilkan pending admin"]
    Pending -->|Setuju| Approve["Ubah role jadi admin"]
    Pending -->|Tolak| Reject["Tolak request (admin_requested=false)"]
    UserAccount --> Browse["Lihat/Buat Diskusi"]
    Browse --> Create{"Buat diskusi?"}
    Create --> Write["Tulis & Submit Diskusi"]
    Write --> Saved["Diskusi tersimpan"]
    Saved --> Interact["Pengguna lain komentar / like"]
    Interact --> End([End])
```

## 4. Desain Database (ERD)

### Tabel dan Relasi Utama

- `users`
    - id
    - name
    - email
    - password
    - role
    - admin_requested
- `categories`
    - id
    - ...
- `discussions`
    - id
    - user_id -> users.id
    - category_id -> categories.id
    - title
    - slug
    - body
- `comments`
    - id
    - discussion_id -> discussions.id
    - user_id -> users.id
    - body
- `likes`
    - id
    - user_id -> users.id
    - comment_id -> comments.id

### ERD Sederhana

```mermaid
erDiagram
        USERS ||--o{ DISCUSSIONS : has
        USERS ||--o{ COMMENTS : writes
        USERS ||--o{ LIKES : gives
        CATEGORIES ||--o{ DISCUSSIONS : contains
        DISCUSSIONS ||--o{ COMMENTS : has
        COMMENTS ||--o{ LIKES : has

        USERS {
            int id PK
            string name
            string email
            string role
            bool admin_requested
        }
        CATEGORIES {
            int id PK
            string name
        }
        DISCUSSIONS {
            int id PK
            int user_id FK
            int category_id FK
            string title
            string slug
            text body
        }
        COMMENTS {
            int id PK
            int discussion_id FK
            int user_id FK
            text body
        }
        LIKES {
            int id PK
            int comment_id FK
            int user_id FK
        }
```

Mermaid source files: `flowchart.mmd` and `erd.mmd` (di root repo).

## 5. Screenshot Kode Utama Laravel

### Kode yang paling penting untuk di-screenshot

- `app/Http/Controllers/Auth/RegisteredUserController.php`
    - menampilkan tempat validasi register
    - logika `admin_requested`
- `app/Http/Controllers/AdminDashboardController.php`
    - menampilkan `index`, `approve`, `reject`
    - logika admin-only
- `app/Models/User.php`
    - atribut `role`, `admin_requested`
    - fungsi `isAdmin()` dan `hasAdminRequest()`
- `routes/web.php`
    - route admin dashboard
    - route approve/reject admin
- `resources/views/auth/register.blade.php`
    - form register dengan pilihan role
- `resources/views/admin/dashboard.blade.php`
    - tampilan tabel permintaan admin
    - tombol Setuju / Tolak

### Keterangan fungsi setiap bagian kode

- Controller utama mengatur alur register dan approval.
- Model `User` menyimpan flag admin request.
- View `register` memungkinkan pengguna memilih admin.
- View `admin.dashboard` menampilkan permintaan admin baru.
- `routes/web.php` menghubungkan URL ke controller.

## 6. Screenshot Tampilan Aplikasi

Screenshot yang disarankan:

- Halaman login / register
- Halaman dashboard pengguna
- Halaman Admin Dashboard
- Bagian tabel `Permintaan Admin Baru`
- Bagian `Komentar Terbaru`

## 7. Analisis Kekurangan dan Solusi

### Kendala yang ditemukan

- Jika belum ada admin terdaftar, tidak ada yang bisa menyetujui admin baru.
- Sistem approval masih manual lewat dashboard.
- User yang mendaftar sebagai admin tetap bisa login sebagai user biasa sampai disetujui.

### Solusi realistis

- Tambahkan admin default awal lewat seeder atau create manual di database.
- Tambahkan notifikasi email ketika permintaan admin disetujui atau ditolak.
- Blokir akses ke halaman `admin/dashboard` untuk user biasa secara ketat.

## 8. Kesimpulan dan Saran

### Kesimpulan

Aplikasi ini merupakan sistem forum diskusi sederhana dengan fitur user dan kontrol akses admin. Tambahan approval admin membuat sistem lebih aman karena admin baru tidak langsung aktif.

### Saran Pengembangan

- Tambah notifikasi email untuk persetujuan admin.
- Tambah role lebih lengkap (misalnya moderator).
- Tambah fitur laporan aktivitas user dan statistik diskusi.
- Tambah tampilan peran admin pada halaman profil.
