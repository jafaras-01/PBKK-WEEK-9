# Laporan Praktikum Framework CodeIgniter 4

| | |
|---|---|
| **Nama** | _(isi nama)_ |
| **NIM** | _(isi NIM)_ |
| **Mata kuliah** | _(isi mata kuliah)_ |
| **Proyek** | PerpusKu — Sistem Informasi Perpustakaan |
| **Folder proyek** | `perpusku` |
| **Framework / PHP** | CodeIgniter 4.7.7 / PHP 8.2+ |
| **Tanggal** | 12 Desember 2026 |

**Daftar Isi**

1. [Latihan 1 — Konsep Fundamental CodeIgniter 4](#latihan-1--konsep-fundamental-codeigniter-4)
2. [Latihan 2 — Implementasi Proyek Mandiri: PerpusKu](#latihan-2--implementasi-proyek-mandiri-perpusku)
3. [Pengujian dan Temuan](#pengujian-dan-temuan)
4. [Panduan Menjalankan Aplikasi](#panduan-menjalankan-aplikasi)
5. [Kesimpulan](#kesimpulan)

---

# Latihan 1 — Konsep Fundamental CodeIgniter 4

Setiap konsep di bawah ini dijelaskan singkat, lalu dikaitkan dengan kode nyata pada proyek PerpusKu.

## 1. Instalasi dan Konfigurasi

**Instalasi dengan Composer**

```bash
composer create-project codeigniter4/appstarter perpusku
```

Pada paket yang dikumpulkan, framework CodeIgniter 4.7.7 sudah diletakkan di `vendor/codeigniter4/framework`, sehingga proyek dapat langsung dijalankan tanpa `composer install`.

**Konfigurasi lingkungan (`.env`)**

Mode `development` mengaktifkan pesan error terperinci dan Debug Toolbar. Konfigurasi database memakai **SQLite** sehingga tidak butuh server database terpisah; file database otomatis berada di `writable/perpus.db`.

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'

database.default.DBDriver = SQLite3
database.default.database = perpus.db
```

**Pengaturan tambahan di `app/Config/App.php`:** `indexPage` dikosongkan (URL bersih tanpa `index.php`), `appTimezone = 'Asia/Jakarta'`, dan `defaultLocale = 'id'` agar pesan validasi berbahasa Indonesia (`app/Language/id/Validation.php`).

**Migrasi & seeder.** Skema database dibuat lewat kode (bisa diulang di mesin mana pun), bukan impor SQL manual:

```bash
php spark migrate                      # membuat tabel users, categories, books, loans
php spark db:seed InitialSeeder        # mengisi data contoh
```

## 2. Router dan Controller

**Router — `app/Config/Routes.php`** memetakan URL ke `Controller::method`. Rute dikelompokkan menurut tingkat akses:

```php
// Publik
$routes->get('/', 'Home::index');
$routes->get('buku/(:num)', 'Home::show/$1');
$routes->post('login', 'Auth::attempt');

// Wajib login
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes): void {
    $routes->get('saya', 'Member::loans');
    $routes->post('saya/pinjam/(:num)', 'Member::borrow/$1');
});

// Khusus admin
$routes->group('admin', ['filter' => ['auth', 'role:admin'], 'namespace' => 'App\Controllers\Admin'], static function (RouteCollection $routes): void {
    $routes->get('buku', 'Books::index');
    $routes->post('buku/hapus/(:num)', 'Books::delete/$1');
});
```

Auto-routing dimatikan (`$autoRoute = false`, bawaan) sehingga hanya rute yang terdaftar yang bisa diakses. Aksi yang mengubah data (hapus, pinjam, logout) **hanya** menerima `POST`.

**Controller — `app/Controllers/`** menerima request, memvalidasi, memanggil model, lalu mengembalikan view atau redirect:

```php
class Home extends BaseController
{
    public function index(): string
    {
        $keyword    = trim((string) $this->request->getGet('q'));
        $categoryId = (int) $this->request->getGet('kategori');
        $books      = new BookModel();

        return view('catalog/index', [
            'title' => 'Katalog Buku',
            'books' => $books->catalog($keyword, $categoryId)->paginate(8),
            'pager' => $books->pager,
            // ...
        ]);
    }
}
```

## 3. Bootstrap dan Layout View

**Integrasi Bootstrap.** Bootstrap 5.3 dan Bootstrap Icons dimuat via CDN pada layout induk sehingga seluruh halaman responsif.

**Layout inheritance (`extend` / `section`).** Dua layout induk dipakai ulang oleh semua halaman:

- `app/Views/layouts/main.php` — layout publik (navbar, katalog, login).
- `app/Views/layouts/admin.php` — layout panel admin.

```php
<!-- layouts/main.php -->
<main class="container py-4">
    <?= $this->include('partials/flash') ?>
    <?= $this->renderSection('content') ?>
</main>
```

```php
<!-- catalog/show.php -->
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
    <h1><?= esc($book['title']) ?></h1>
<?= $this->endSection() ?>
```

Potongan UI yang berulang dipisah menjadi *partial* (`partials/flash.php` untuk notifikasi, `partials/cover.php` untuk gambar sampul/placeholder).

## 4. Template Dashboard Admin

Panel admin memakai layout bergaya dashboard klasik (_SB Admin_): sidebar yang dapat di-toggle, topbar dengan dropdown profil, kartu statistik, dan tabel — dibangun langsung di atas Bootstrap pada `layouts/admin.php` dan `public/css/app.css` (tanpa menyalin aset template pihak ketiga). Semua view modul admin mewarisi layout ini sehingga tampilan konsisten. Dua modal dipakai ulang di seluruh panel: konfirmasi **logout** dan konfirmasi **hapus** (satu modal, diisi data tombol `data-action` / `data-label`).

## 5. Model dan Operasi CRUD

**Model — `app/Models/`** membungkus tabel database melalui Query Builder, dengan proteksi field (`$allowedFields`) dan timestamp otomatis.

```php
class BookModel extends Model
{
    protected $table         = 'books';
    protected $allowedFields = ['category_id', 'isbn', 'title', 'author', 'publisher', 'year', 'stock', 'cover', 'description'];
    protected $useTimestamps = true;
}
```

| Operasi | Contoh pada proyek | Kegunaan |
| --- | --- | --- |
| Create | `$this->books->insert($data)` | Menambah buku |
| Read | `$model->find($id)`, `->catalog($q, $cat)->paginate(8)` | Detail, pencarian, paginasi |
| Update | `$this->books->update($id, $data)` | Mengubah buku |
| Delete | `$this->books->delete($id)` | Menghapus buku |

Logika bisnis diletakkan di model, bukan controller. Contoh: `UserModel` meng-hash password lewat *callback* `beforeInsert`, dan `LoanModel::borrow()` / `giveBack()` menjalankan transaksi database (`transStart` / `transComplete`) dengan `UPDATE books SET stock = stock - 1 WHERE id = ? AND stock > 0` sehingga stok tidak pernah negatif walau dua permintaan datang bersamaan.

## 6. Penanganan File Upload

1. **Ambil file:** `$file = $this->request->getFile('cover')`.
2. **Validasi gambar, tipe, dan ukuran:**

   ```php
   'cover' => 'uploaded[cover]|is_image[cover]|mime_in[cover,image/jpg,image/jpeg,image/png,image/webp]|max_size[cover,2048]'
   ```

3. **Buat nama unik & simpan.** Ekstensi ditentukan dari _allow-list_ MIME hasil deteksi isi file (bukan dari nama file klien):

   ```php
   private const COVER_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

   $ext  = self::COVER_TYPES[$file->getMimeType()] ?? null;
   $name = bin2hex(random_bytes(12)) . '.' . $ext;
   $file->move(FCPATH . 'uploads/covers', $name);
   ```

4. **Bersihkan file lama:** `unlink()` dijalankan saat cover diganti atau buku dihapus, dengan `basename()` untuk mencegah _path traversal_.
5. **Catatan penting:** aturan cover **tidak** boleh memakai `permit_empty` (lihat [Temuan 1](#temuan-1--celah-upload-akibat-permit_empty)). Aturan hanya dipasang bila ada file yang benar-benar diunggah.

## 7. Autentikasi dan Hak Akses

**Login dan logout**

- Password disimpan dengan `password_hash(..., PASSWORD_BCRYPT)` (otomatis di `UserModel`) dan diverifikasi dengan `password_verify()`.
- Setelah login, `session()->regenerate()` dipanggil (mencegah _session fixation_) lalu data disimpan: `isLoggedIn`, `userId`, `username`, `fullName`, `role`.
- Pesan gagal login bersifat generik ("Username atau password salah") agar tidak membocorkan username yang valid; percobaan dibatasi 5 kali/menit/IP dengan `service('throttler')`.
- Logout dilakukan lewat `POST` + token CSRF, dengan modal konfirmasi pada panel admin.

**Filter keamanan — `app/Filters/`**

- `AuthFilter`: pengguna yang belum login diarahkan ke `/login` beserta pesan error; tujuan awal disimpan (hanya path internal, mencegah _open redirect_).
- `RoleFilter`: otorisasi berbasis peran, dipakai sebagai `role:admin`. Member yang mengakses `/admin/*` dialihkan ke beranda.

```php
// Filters.php
public array $aliases = [ /* ... */ 'auth' => AuthFilter::class, 'role' => RoleFilter::class ];
public array $globals = ['before' => ['csrf', 'invalidchars'], 'after' => ['secureheaders']];
```

Filter global `csrf` melindungi semua request `POST`; `secureheaders` menambahkan header `X-Frame-Options`, `X-Content-Type-Options`, dan `Referrer-Policy`.

---

# Latihan 2 — Implementasi Proyek Mandiri: PerpusKu

**Folder proyek:** `perpusku`

PerpusKu adalah aplikasi perpustakaan berbasis CodeIgniter 4 yang memisahkan **katalog publik** (untuk anggota) dan **panel admin** (untuk petugas). Proyek ini menerapkan seluruh konsep Latihan 1 dalam satu aplikasi utuh.

## Modul dan Fitur

### Autentikasi dan hak akses

- Login, registrasi anggota, dan logout (POST + CSRF; modal konfirmasi di panel admin).
- Dua peran: `admin` dan `member`. Registrasi publik selalu menghasilkan `member`.
- Pembatasan percobaan login dan perlindungan _session fixation_.

### Katalog publik

- Banner pencarian: kata kunci (judul / penulis / ISBN) dan filter kategori.
- Kartu buku dengan cover (atau placeholder inisial), badge stok, dan paginasi (8 buku/halaman).
- Halaman detail buku dengan tombol **Pinjam (7 hari)** untuk anggota yang login.

### Pinjaman anggota (`/saya`)

- Riwayat pinjaman dengan status **Dipinjam / Terlambat / Dikembalikan**.
- Anggota dapat mengembalikan buku miliknya sendiri; stok pulih otomatis.

### Panel admin (`/admin`)

- **Dashboard:** empat metrik (Total Buku, Anggota, Sedang Dipinjam, Terlambat) dan lima transaksi terbaru.
- **CRUD buku:** tabel dengan cover, ISBN, kategori, stok; form tambah/edit dengan pratinjau gambar; hapus lewat modal konfirmasi; file cover dihapus otomatis. Buku yang pernah dipinjam tidak dapat dihapus (riwayat dijaga).
- **Peminjaman:** daftar semua transaksi dengan filter status, pencatatan peminjaman baru untuk anggota, dan tombol **Tandai kembali**.

### Database

- SQLite (`writable/perpus.db`) aktif tanpa server eksternal.
- Skema dan data contoh dibuat ulang kapan saja lewat migrasi + seeder.

## Rancangan Database

```
users (id, username UNIQUE, full_name, password, role, created_at, updated_at)
categories (id, name UNIQUE, created_at, updated_at)
books (id, category_id → categories.id [SET NULL], isbn UNIQUE, title, author, publisher,
       year, stock, cover, description, created_at, updated_at)
loans (id, user_id → users.id [RESTRICT], book_id → books.id [RESTRICT],
       loan_date, due_date, return_date NULL, status, created_at, updated_at)
```

Relasi: satu kategori memiliki banyak buku; satu anggota dan satu buku memiliki banyak transaksi peminjaman. Foreign key `RESTRICT` pada `loans` menjamin riwayat tidak yatim.

## Daftar Rute

| Method | URL | Handler | Akses |
| --- | --- | --- | --- |
| GET | `/` | `Home::index` | Publik |
| GET | `/buku/{id}` | `Home::show` | Publik |
| GET / POST | `/login` | `Auth::login` / `Auth::attempt` | Publik |
| GET / POST | `/daftar` | `Auth::register` / `Auth::store` | Publik |
| POST | `/logout` | `Auth::logout` | Login |
| GET | `/saya` | `Member::loans` | Login |
| POST | `/saya/pinjam/{id}` | `Member::borrow` | Login |
| POST | `/saya/kembali/{id}` | `Member::giveBack` | Login |
| GET | `/admin/dashboard` | `Admin\Dashboard::index` | Admin |
| GET | `/admin/buku` · `/baru` · `/edit/{id}` | `Admin\Books::index/create/edit` | Admin |
| POST | `/admin/buku` · `/update/{id}` · `/hapus/{id}` | `Admin\Books::store/update/delete` | Admin |
| GET | `/admin/peminjaman` · `/baru` | `Admin\Loans::index/create` | Admin |
| POST | `/admin/peminjaman` · `/kembali/{id}` | `Admin\Loans::store/giveBack` | Admin |

## Ringkasan Praktik Keamanan

| Ancaman | Penanganan |
| --- | --- |
| SQL Injection | Query Builder / model (parameter ter-bind); tidak ada SQL mentah dari input |
| XSS | Semua output di-escape dengan `esc()`; atribut memakai `esc($x, 'attr')` |
| CSRF | Filter global `csrf` + `csrf_field()` di setiap form; aksi destruktif hanya `POST` |
| Mass assignment | `$allowedFields`; `role` tidak pernah dibaca dari input registrasi |
| Upload berbahaya | Validasi CI4 + allow-list MIME dari isi file + nama acak + `.htaccess` di folder upload |
| Brute force | Throttler 5 percobaan/menit/IP pada login |
| Session fixation | `session()->regenerate()` setelah login |
| Open redirect | Tujuan setelah login hanya path internal dan tidak mengarah ke `/admin` untuk non-admin |
| Race condition stok | `UPDATE ... WHERE stock > 0` + transaksi database |
| Akses tidak sah | `AuthFilter` + `RoleFilter` pada grup rute |

## Hasil Aplikasi

> Tempelkan tangkapan layar di bawah ini setelah aplikasi dijalankan.

| Halaman | Tangkapan layar |
| --- | --- |
| Katalog (`/`) | _(tempel gambar)_ |
| Detail buku (`/buku/1`) | _(tempel gambar)_ |
| Login (`/login`) | _(tempel gambar)_ |
| Dashboard admin (`/admin/dashboard`) | _(tempel gambar)_ |
| Data buku (`/admin/buku`) | _(tempel gambar)_ |
| Form tambah/edit buku | _(tempel gambar)_ |
| Peminjaman (`/admin/peminjaman`) | _(tempel gambar)_ |

---

# Pengujian dan Temuan

Pengujian dilakukan dengan menjalankan `php spark serve` lalu mengirim request HTTP nyata menggunakan `curl` (lengkap dengan cookie sesi dan token CSRF) pada PHP 8.3 / Linux. Database di-reset dari data seeder sebelum pengujian.

| No | Skenario | Hasil |
| --- | --- | --- |
| 1 | Login admin dengan kredensial benar | Lulus (redirect) |
| 2 | Tambah buku dengan upload cover PNG | Lulus; file tersimpan dengan nama acak |
| 3 | Edit buku tanpa mengganti cover | Lulus; cover lama dipertahankan |
| 4 | Judul ter-update setelah edit | Lulus |
| 5 | Ganti cover | Lulus; file lama terhapus, file baru tersimpan |
| 6 | Hapus buku tanpa riwayat | Lulus; file cover ikut terhapus |
| 7 | Hapus buku yang pernah dipinjam | Lulus (ditolak dengan pesan) |
| 8 | Hapus lewat `GET` | Lulus (404, tidak ada rute) |
| 9 | Login member | Lulus |
| 10 | Member membuka `/admin/dashboard` | Lulus (dialihkan, 302) |
| 11 | Member membuka `/saya` | Lulus (200) |
| 12 | Pinjam buku | Lulus; stok berkurang 1 |
| 13 | Pinjam judul yang sama saat belum dikembalikan | Lulus (ditolak) |
| 14 | Kembalikan buku | Lulus; stok pulih |
| 15 | Status pinjaman menjadi `returned` | Lulus |
| 16 | Member mengembalikan pinjaman milik anggota lain | Lulus (ditolak) |
| 17 | Pinjam buku berstok 0 | Lulus (ditolak) |
| 18 | Admin mencatat peminjaman baru | Lulus |
| 19 | Validasi lama pinjam = 99 hari | Lulus (ditolak, maks. 30) |
| 20 | Registrasi anggota baru | Lulus |
| 21 | Registrasi dengan `role=admin` disisipkan | Lulus; role tetap `member` |
| 22 | Password tersimpan sebagai hash bcrypt (`$2y$`) | Lulus |
| 23 | 6 kali login salah beruntun | Lulus; diblokir throttler |

Pemeriksaan tambahan: `POST` tanpa token CSRF → 403; `/admin/dashboard` tanpa login → 302 ke `/login`; ID buku tidak ada → 404; judul berisi `<script>` ditampilkan sebagai teks (ter-escape); header keamanan (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`) hadir pada respons `GET`.

## Temuan 1 — Celah upload akibat `permit_empty`

Saat pengujian, ditemukan bahwa menambahkan `permit_empty` pada aturan validasi file agar cover bersifat opsional membuat CodeIgniter **melewati seluruh aturan file** (`is_image`, `mime_in`, `max_size`). Akibatnya file `.php` asli berhasil tersimpan di `public/uploads/covers/` — celah _remote code execution_.

Perbaikan (pertahanan berlapis):

1. Aturan cover hanya dipasang bila ada file yang benar-benar diunggah (`UPLOAD_ERR_NO_FILE` dikecualikan); jika ada, `uploaded` + `is_image` + `mime_in` + `max_size` dijalankan penuh.
2. Cek ulang MIME dari isi file dengan allow-list `jpeg/png/webp`; ekstensi ditentukan server, bukan klien.
3. `public/uploads/.htaccess` menolak eksekusi `.php/.phtml/.phar` di folder upload.

Setelah perbaikan, file `.php` asli maupun `.php` yang disamarkan sebagai `.png` ditolak dan tidak ada file yang tersimpan.

## Temuan 2 — Throttler dan jaringan bersama

Pembatas login menghitung semua percobaan per IP. Pada lingkungan dengan banyak pengguna di satu IP (NAT kampus), batas 5/menit bisa terlalu ketat; untuk produksi sebaiknya kunci throttle digabung dengan username atau hanya menghitung percobaan gagal.

---

# Panduan Menjalankan Aplikasi

**Prasyarat:** PHP ≥ 8.2 dengan ekstensi `intl`, `mbstring`, `sqlite3`; koneksi internet untuk CDN Bootstrap.

```bash
cd perpusku
php spark serve --port 8080
```

- **URL:** `http://localhost:8080`

| Akun | Username | Password | Keterangan |
| --- | --- | --- | --- |
| Admin | `admin` | `admin123` | Masuk ke `/admin/dashboard` |
| Member | `budi` | `user12345` | Akun demo (punya satu pinjaman aktif) |
| Member | `siti` | `user12345` | Akun demo (punya satu pinjaman terlambat) |
| Akun baru | — | — | Daftar lewat menu **Daftar** |

Reset database:

```bash
php spark migrate:refresh -f
php spark db:seed InitialSeeder
```

---

# Kesimpulan

Proyek PerpusKu menerapkan seluruh inti pembelajaran CodeIgniter 4: instalasi dan konfigurasi `.env`, routing dan controller, layout inheritance dengan Bootstrap, antarmuka dashboard admin, model dengan operasi CRUD, penanganan upload file, serta autentikasi dan otorisasi berbasis filter. Pemisahan tanggung jawab (rute → controller → model → view), validasi di sisi server, dan transaksi database membuat kode mudah dirawat. Pengujian HTTP end-to-end juga menunjukkan pentingnya memverifikasi perilaku framework secara langsung: celah upload pada `permit_empty` tidak terlihat dari membaca kode, tetapi terungkap ketika file berbahaya benar-benar diunggah.

# Referensi

- CodeIgniter 4 User Guide — <https://codeigniter.com/user_guide/>
- Bootstrap 5.3 — <https://getbootstrap.com/docs/5.3/>
- OWASP Cheat Sheet Series (File Upload, Session Management, CSRF Prevention) — <https://cheatsheetseries.owasp.org/>
