# PANGROK (Pangan Rakyat OK)

Proyek UAS Pemrograman Web (PBW) — **Tema P02: Harga Pangan di Pasar Tradisional**  
**Kelompok 5 • Kelas A1** (Inisiator: Muhammad Al Faruq)

Aplikasi dibangun menggunakan **satu proyek Laravel** (Blade + Bootstrap 5 CDN + Axios CDN tanpa Node.js/npm), REST API di `routes/api.php`, autentikasi token **Laravel Sanctum**, dan basis data **MySQL**.

---

## Pembagian Modul & Branch

| Anggota | Tugas / Modul | Branch | Endpoint / Halaman |
| --- | --- | --- | --- |
| Muhammad Al Faruq | Fondasi, Auth (`login`/`logout`), Middleware `CheckRole`, Layout Zine | `main` | `/login`, `/api/login`, `/api/logout`, `/api/me` |
| Sarina | Master Komoditas | `feat/komoditas` | `/komoditas`, `/api/komoditas` |
| Hilda | Master Pasar | `feat/pasar` | `/pasar`, `/api/pasar` |
| Huzaifah | Transaksi Pencatatan Harga | `feat/pencatatan-harga` | `/pencatatan-harga`, `/api/pencatatan-harga` |
| Fahri | Rekap & Perbandingan Harga | `feat/rekap` | `/rekap`, `/api/rekap` |

---

## Prasyarat

- PHP >= 8.3 (dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`)
- Composer
- MySQL / MariaDB (mis. melalui XAMPP atau Laragon)
- **Tidak perlu Node.js / npm** (Bootstrap 5 dan Axios dimuat via CDN)

---

## Instalasi & Menjalankan Proyek

1. **Masuk ke folder proyek dan instal dependensi PHP** (jika baru clone dari Git):
   ```bash
   composer install
   ```

2. **Salin file konfigurasi lingkungan**:
   ```bash
   cp .env.example .env
   ```
   *(Di Windows PowerShell: `Copy-Item .env.example .env`)*

3. **Generate `APP_KEY` aplikasi**:
   ```bash
   php artisan key:generate
   ```

4. **Siapkan database MySQL**:
   - Nyalakan MySQL di XAMPP/Laragon.
   - Buat database baru bernama `pangrok` (sesuaikan `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di `.env` jika berbeda).

5. **Jalankan migrasi dan seeder**:
   ```bash
   php artisan migrate --seed
   ```
   *(Gunakan `php artisan migrate:fresh --seed` jika ingin mengulang dari awal.)*

6. **Jalankan server lokal Laravel**:
   ```bash
   php artisan serve
   ```
   Buka `http://localhost:8000` di browser.

> **Catatan keamanan:** File `.env` tidak disertakan di repositori agar rahasia dan kredensial lokal tidak ikut ter-commit.

---

## Akun Uji (DatabaseSeeder)

| Role | Email | Password | Hak Akses |
| --- | --- | --- | --- |
| `petugas` | `petugas@ukri.test` | `password123` | Baca & tulis (master + transaksi) |
| `pimpinan` | `pimpinan@ukri.test` | `password123` | Hanya baca (`GET`); aksi tulis/ubah/hapus diblokir **HTTP 403** |

Data awal seeder:
- Komoditas: **Cabai Rawit Merah** (`kg`, `Bumbu & Sayuran`)
- Pasar: **Pasar Kosambi** (`Sumur Bandung`) & **Pasar Caringin** (`Babakan Ciparay`)
- Pencatatan Harga:
  - Pasar Kosambi: kemarin `40000` → hari ini `50000`
  - Pasar Caringin: hari ini `45000`

---

## Struktur Database Singkat

- `users`: ditambah kolom `role` (`enum('petugas', 'pimpinan')`, default `petugas`).
- `komoditas`: `nama_komoditas` (unique), `satuan`, `kategori`.
- `pasars`: `nama_pasar` (unique), `alamat`, `kecamatan`.
- `pencatatan_hargas`: `pasar_id` (FK), `komoditas_id` (FK), `user_id` (FK), `tanggal`, `harga` (`unsignedInteger`), dan unique gabungan `(pasar_id, komoditas_id, tanggal)`.

---

## Verifikasi Cepat (API & Cek HTTP 403)

### 1. Login sebagai `pimpinan` dan uji blokir tulis (HTTP 403)
```bash
# Login pimpinan
curl -X POST http://localhost:8000/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"pimpinan@ukri.test","password":"password123"}'

# Salin token dari respons, lalu uji POST (harus HTTP 403)
curl -i -X POST http://localhost:8000/api/komoditas \
  -H "Accept: application/json" \
  -H "Authorization: Bearer TOKEN_PIMPINAN" \
  -d '{}'
```

### 2. Jalankan pengujian otomatis (PHPUnit)
```bash
php artisan test
```
Pengujian mencakup login/logout, validasi role `CheckRole` (403 untuk `pimpinan`), akses baca `GET` (200), dan batasan unique `(pasar_id, komoditas_id, tanggal)`.
