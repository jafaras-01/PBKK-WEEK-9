# PerpusKu — Sistem Informasi Perpustakaan (CodeIgniter 4)

Proyek latihan CodeIgniter 4: routing, controller, layout inheritance, Bootstrap, model CRUD,
upload file, autentikasi + otorisasi berbasis peran. Laporan lengkap: [`LAPORAN.md`](LAPORAN.md).

## Prasyarat
- **PHP ≥ 8.2** dengan ekstensi `intl`, `mbstring`, `sqlite3` (aktifkan di `php.ini` bila belum).
- Koneksi internet (Bootstrap & Bootstrap Icons dimuat lewat CDN).
- Tidak perlu MySQL/Composer: database SQLite sudah disertakan (`writable/perpus.db`) dan
  framework CodeIgniter 4.7.7 sudah ada di folder `vendor/`.

Cek PHP: `php -v` dan `php -m` (harus memuat `intl`, `mbstring`, `sqlite3`).
Pengguna Windows: [Laragon](https://laragon.org) atau XAMPP (PHP 8.2+) paling mudah.

## Menjalankan (VS Code)
1. `File → Open Folder…` → pilih folder `perpusku`.
2. Buka terminal (`` Ctrl+` ``) lalu jalankan:
   ```bash
   php spark serve --port 8080
   ```
   (atau `Ctrl+Shift+B` untuk task bawaan **Jalankan PerpusKu**).
3. Buka <http://localhost:8080>.

## Akun demo
| Peran  | Username | Password    | Akses                                 |
|--------|----------|-------------|---------------------------------------|
| Admin  | `admin`  | `admin123`  | `/admin/dashboard` (kelola buku & peminjaman) |
| Member | `budi`   | `user12345` | katalog, pinjam, `/saya`              |
| Member | `siti`   | `user12345` | katalog, pinjam, `/saya`              |

Anggota baru dapat mendaftar lewat menu **Daftar**.

## Reset database
```bash
php spark migrate:refresh -f
php spark db:seed InitialSeeder
```
(atau jalankan task VS Code **DB: reset (refresh + seed)**).

## Port lain
Jika memakai port selain 8080, ubah `app.baseURL` di file `.env`.

## Struktur singkat
```
app/Config/Routes.php        peta URL → controller
app/Controllers/             Home, Auth, Member, Admin/{Dashboard,Books,Loans}
app/Filters/                 AuthFilter (login), RoleFilter (peran)
app/Models/                  UserModel, CategoryModel, BookModel, LoanModel
app/Database/                Migrations + Seeds
app/Views/                   layouts/, partials/, catalog/, auth/, member/, admin/
app/Language/id/             pesan validasi Bahasa Indonesia
public/uploads/covers/       cover buku yang diunggah
writable/perpus.db           database SQLite
```
