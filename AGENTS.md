# AGENTS.md — Panduan Kerja Agen AI Proyek Portal STIKES Cakrawala Medika

Dokumen ini menjadi acuan baku bagi seluruh agen AI (Antigravity IDE, OpenCode, dan asisten pengembang lainnya) yang bekerja pada repositori **Portal Institusi Sekolah Tinggi Ilmu Kesehatan (STIKES) Cakrawala Medika**.

---

## 1. Ringkasan Proyek
- **Institusi:** Sekolah Tinggi Ilmu Kesehatan (STIKES) Cakrawala Medika
- **Project No.:** 04 (Sekolah Tinggi Kesehatan)
- **Modul Khusus:** Info Lahan Praktik Klinik per Program Studi (`practice_sites`)
- **Dokumen Sumber Utama:** `docs/PRD.md` (selalu rujuk PRD sebelum mengubah skema, rute, atau antarmuka)
- **Aset Desain Referensi:** `design/` (hasil ekspor dari Google Stitch melalui Stitch MCP)

---

## 2. Stack Teknologi Wajib
- **Framework:** Laravel 13 (PHP)
- **Frontend:** Blade Templates, Tailwind CSS, Alpine.js (dilarang mengganti dengan React/Vue/SPA terpisah)
- **Database:** MySQL (pengembangan lokal) dan PostgreSQL di Supabase (produksi)
- **Storage:** Disk publik lokal saat pengembangan dan Supabase Storage (S3-compatible / REST upload) pada tahap produksi
- **Deployment:** Vercel
- **Bahasa UI & Konten:** Bahasa Indonesia baku, sopan, dan bernuansa akademik-kesehatan
- **Tema Warna:** Biru Abu-abu (*Navy Slate* `#1E3A5F`, *Steel Blue* `#3B6E9C`, *Cool Slate Gray* `#F1F5F9` / `#E2E8F0`, teks `#0F172A` & `#475569`)

---

## 3. Struktur Direktori yang Diharapkan
- `docs/` — PRD, semua berkas prompt (`prompt-desain.md`, `prompt-frontend.md`, `prompt-backend.md`), daftar revisi Stitch, dan folder `docs/screenshots/` untuk bukti laporan.
- `design/` — Hasil ekspor desain (HTML/CSS/tangkapan layar) dari Google Stitch melalui MCP.
- `app/Http/Controllers/Public/` — Controller halaman publik (tanpa login).
- `app/Http/Controllers/Admin/` — Controller panel admin (terproteksi `auth` dan middleware role).
- `app/Http/Middleware/EnsureUserHasRole.php` — Middleware pemeriksaan peran (`admin` / `editor`) yang mengembalikan `403 Forbidden` jika tidak berwenang.
- `app/Services/MediaStorageService.php` — Layanan terpusat untuk unggah & hapus gambar (mendukung disk lokal dan Supabase Storage).
- `resources/views/layouts/` — `public.blade.php`, `admin.blade.php`, `guest.blade.php`.
- `resources/views/public/` — Halaman publik (beranda, profil, prodi, lahan praktik, fasilitas, berita, pengumuman).
- `resources/views/admin/` — Halaman dashboard dan CRUD admin.
- `tests/Feature/` — Pengujian fitur PHPUnit/Pest (minimal 5 test, wajib menyertakan test `editor` ditolak `403` pada manajemen pengguna).

---

## 4. Aturan Kode & Konvensi Wajib

### 4.1 Backend & Database
1. Gunakan **Eloquent ORM** dengan relasi eksplisit (`StudyProgram hasMany PracticeSite`, `PracticeSite belongsTo StudyProgram`, `News belongsTo User`, `Announcement belongsTo User`).
2. Pastikan seluruh kueri kompatibel dengan **MySQL dan PostgreSQL** (hindari fungsi SQL spesifik satu engine saja; gunakan `whereLike` atau `LOWER(...) LIKE ...` secara portabel, hindari `ENUM` mentah yang menyulitkan migrasi PostgreSQL — gunakan kolom `string` dengan validasi `in:...`).
3. Wajib menerapkan **validasi sisi server** pada seluruh aksi `store` dan `update`.
4. Wajib menerapkan **paginasi (`paginate()`)** pada seluruh halaman daftar publik dan tabel admin.
5. Wajib menghasilkan **`slug` unik** otomatis untuk `study_programs`, `practice_sites`, `news`, `announcements`, dan `facilities`.
6. Pastikan **seeder (`DatabaseSeeder`)** bersifat realistis, berbahasa Indonesia, dan mengisi data awal lengkap (1 akun `admin`, 1 akun `editor`, 5 program studi, minimal 8 lahan praktik klinik lintas prodi, 6 fasilitas, 6 berita, 5 pengumuman, dan 1 baris pengaturan institusi).

### 4.2 Keamanan & Hak Akses
1. **Jangan pernah** mengunggah file `.env`, API key, token, atau password sensitif ke Git. Pastikan `.gitignore` mengecualikan `.env`.
2. Selalu gunakan proteksi `@csrf` pada setiap form dan `@method('PUT')` / `@method('DELETE')` untuk aksi ubah/hapus.
3. Role `admin` memiliki akses penuh ke seluruh rute `/admin/*`.
4. Role `editor` hanya boleh mengakses dashboard, Berita, Pengumuman, Lahan Praktik Klinik, dan Fasilitas. Akses `editor` ke `/admin/users`, `/admin/study-programs`, dan `/admin/settings` wajib mengembalikan **`403 Forbidden`**.

### 4.3 Frontend & Responsivitas
1. Rancang seluruh tampilan berdasarkan sistem desain biru abu-abu yang diekspor di `design/`.
2. Wajib teruji rapi tanpa *horizontal overflow* pada lebar **`360 px` (mobile)** dan **`1366 px` (desktop)**.
3. Gunakan **Alpine.js** untuk interaksi ringan (toggle menu mobile, dropdown profil admin, konfirmasi hapus modal, dan filter cepat) tanpa menambah dependensi JavaScript berat.
4. Sediakan fallback visual/placeholder yang rapi apabila gambar konten belum diunggah.

---

## 5. Daftar Perintah Verifikasi Standar
Sebelum menyelesaikan setiap tugas pengembangan, jalankan verifikasi berikut:
- `php artisan migrate:fresh --seed` — memastikan seluruh migrasi & seeder berjalan bersih.
- `php artisan test` — memastikan seluruh feature test lulus tanpa error.
- `npm run build` — memastikan aset Tailwind CSS & Alpine.js terkompilasi tanpa peringatan/galat.
- `git status` — memastikan tidak ada berkas rahasia (`.env`) yang ikut ter-stage.
