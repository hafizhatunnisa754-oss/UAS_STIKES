# Product Requirements Document (PRD)
## Portal Resmi Sekolah Tinggi Ilmu Kesehatan (STIKES) Cakrawala Medika

| Informasi Dokumen | Detail |
| :--- | :--- |
| **Nama Proyek** | Portal Institusi STIKES Cakrawala Medika |
| **Nomor Proyek / Absen** | 04 — Sekolah Tinggi Kesehatan |
| **Modul Khusus** | Info Lahan Praktik Klinik per Program Studi (`practice_sites`) |
| **Penyusun** | Hafizhatun Nisa (NIM: C030325013) |
| **Program Studi / Kelas** | D3/S1 Teknik Informatika — Semester III (3C TI) |
| **Dosen Pengampu** | Arifin Noor Asyikin |
| **Mata Kuliah** | Praktik Web (UAS Berbasis Project) |
| **Versi Dokumen** | 1.0 |
| **Bahasa Antarmuka** | Bahasa Indonesia |
| **Tema Visual** | Biru Abu-abu (*Slate Blue* & *Cool Gray* — Profesional, Klinis, Akademik) |

---

## 1. Latar Belakang dan Tujuan Produk

**Sekolah Tinggi Ilmu Kesehatan (STIKES) Cakrawala Medika** membutuhkan portal web institusi resmi yang informatif, modern, cepat, dan mudah diakses oleh calon mahasiswa, mahasiswa aktif, dosen, mitra rumah sakit/klinik, serta masyarakat umum.

Sebagai institusi pendidikan tinggi bidang kesehatan, salah satu informasi paling krusial bagi mahasiswa dan calon mahasiswa adalah **ketersediaan serta sebaran Lahan Praktik Klinik** (Rumah Sakit Pendidikan, Puskesmas, Klinik Pratama/Utama, Apotek Jejaring, dan Laboratorium Kesehatan) yang bermitra dengan setiap program studi. Oleh karena itu, portal ini tidak hanya memuat profil akademik standar, tetapi juga menyediakan **Modul Khusus Info Lahan Praktik Klinik per Prodi** yang dapat difilter secara interaktif di sisi publik dan dikelola secara terstruktur oleh pengelola di panel admin.

### Tujuan Utama
1. Menyajikan profil institusi, sambutan Ketua STIKES, visi-misi, program studi, fasilitas kampus, berita, dan pengumuman secara terpusat.
2. Menyediakan direktori interaktif **Lahan Praktik Klinik per Program Studi** lengkap dengan filter prodi, jenis fasilitas, lokasi/kota, kapasitas mahasiswa, dan status kerja sama (MoU).
3. Menyediakan Panel Admin berbasis peran (*Role-Based Access Control*) untuk `admin` dan `editor` dengan validasi sisi server, paginasi, dan manajemen media berbasis cloud storage.
4. Memastikan tampilan responsif, rapi, dan aksesibel pada layar mobile (`360 px`) maupun desktop (`1366 px`).

---

## 2. Profil Institusi & Daftar Program Studi

- **Nama Institusi:** Sekolah Tinggi Ilmu Kesehatan (STIKES) Cakrawala Medika
- **Singkatan:** STIKES Cakrawala Medika
- **Tagline:** *Mencetak Tenaga Kesehatan Unggul, Humanis, dan Berdaya Saing Klinis*
- **Alamat:** Jl. Cakrawala Husada No. 48, Banjarmasin, Kalimantan Selatan 70123
- **Kontak:** `(0511) 3254-890` | `info@stikescakrawalamedika.ac.id`
- **Daftar Program Studi:**
  1. **S1 Ilmu Keperawatan** — Jenjang S1, Akreditasi Unggul, Gelar `S.Kep.`
  2. **Pendidikan Profesi Ners** — Jenjang Profesi, Akreditasi Unggul, Gelar `Ns.`
  3. **D3 Kebidanan** — Jenjang D3, Akreditasi Baik Sekali, Gelar `A.Md.Keb.`
  4. **S1 Farmasi Klinik dan Komunitas** — Jenjang S1, Akreditasi Baik Sekali, Gelar `S.Farm.`
  5. **D3 Teknologi Laboratorium Medis (TLM)** — Jenjang D3, Akreditasi Baik Sekali, Gelar `A.Md.Kes.`

---

## 3. Arsitektur Teknologi (Stack Wajib)

| Lapisan | Teknologi |
| :--- | :--- |
| **Backend Framework** | Laravel 13 (PHP) |
| **Template Engine** | Blade |
| **CSS Framework** | Tailwind CSS |
| **Interaktivitas UI** | Alpine.js |
| **Database Lokal** | MySQL |
| **Database Produksi** | PostgreSQL (Supabase) — dengan Data API nonaktif |
| **Object Storage** | Supabase Storage (untuk unggahan gambar berita, fasilitas, prodi, lahan praktik) |
| **Deployment / Hosting** | Vercel |
| **Desain & Alur Agen** | Google Stitch + Stitch MCP, Antigravity IDE, OpenCode |

---

## 4. Ruang Lingkup Fitur Publik (Tanpa Login)

Seluruh halaman publik dapat diakses bebas tanpa autentikasi, memiliki navigasi konsisten (*sticky header* dengan menu responsif Alpine.js) dan *footer* lengkap.

### 4.1 Beranda (`/`)
1. **Hero Section:** Judul utama STIKES Cakrawala Medika, subjudul/tagline, tombol aksi (*Jelajahi Program Studi* & *Lihat Lahan Praktik Klinik*), serta ringkasan statistik kampus (Jumlah Prodi, Lahan Praktik Mitra, Mahasiswa Aktif, Tingkat Kelulusan Uji Kompetensi).
2. **Sambutan Ketua STIKES:** Foto Ketua STIKES, nama & gelar, kutipan singkat, serta ringkasan sambutan dengan tautan menuju halaman profil lengkap.
3. **Highlight Program Studi:** Kartu ringkas 5 program studi beserta jenjang, akreditasi, dan tautan detail.
4. **Sorotan Modul Khusus — Lahan Praktik Klinik Unggulan:** Cuplikan beberapa rumah sakit/klinik mitra terbaru dengan badge program studi dan tombol *"Lihat Semua Lahan Praktik"*.
5. **Berita Kampus Terbaru:** 3 berita terbit terbaru dengan gambar sampul, tanggal, ringkasan, dan tautan baca selengkapnya.
6. **Pengumuman Akademik Terbaru:** Daftar pengumuman penting/aktif lengkap dengan tanggal dan kategori.
7. **Sekilas Fasilitas Kampus:** Pratinjau fasilitas laboratorium dan sarana pembelajaran utama.
8. **Footer Institusi:** Logo/identitas STIKES, deskripsi singkat, navigasi cepat, kontak resmi, jam layanan akademik, dan hak cipta.

### 4.2 Profil & Visi-Misi (`/profil`)
- Sejarah singkat dan identitas STIKES Cakrawala Medika.
- Sambutan lengkap Ketua STIKES.
- Visi, Misi, Tujuan, dan Nilai Inti Institusi.
- Ringkasan akreditasi dan struktur pimpinan singkat.

### 4.3 Program Studi (`/program-studi` & `/program-studi/{slug}`)
- Daftar seluruh program studi dengan informasi jenjang, akreditasi, lama studi, gelar lulusan, dan ringkasan kompetensi.
- Halaman detail prodi menampilkan deskripsi lengkap, profil lulusan, prospek karier, serta **daftar Lahan Praktik Klinik yang terhubung langsung dengan prodi tersebut**.

### 4.4 Modul Khusus: Info Lahan Praktik Klinik (`/lahan-praktik` & `/lahan-praktik/{slug}`)
- **Filter & Pencarian Interaktif:**
  - Filter berdasarkan **Program Studi** (dropdown / tab cepat: Semua Prodi, S1 Keperawatan, Profesi Ners, D3 Kebidanan, S1 Farmasi, D3 TLM).
  - Filter berdasarkan **Tipe Fasilitas** (`Rumah Sakit`, `Puskesmas`, `Klinik`, `Apotek`, `Laboratorium Kesehatan`).
  - Kolom pencarian berdasarkan nama instansi atau kota/kabupaten.
- **Informasi pada Kartu & Detail:**
  - Foto fasilitas kesehatan (tersimpan di storage / Supabase Storage).
  - Nama lahan praktik (mis. *RSUD Ulin Banjarmasin*), Program Studi terkait, Tipe & Kelas/Akreditasi fasilitas.
  - Alamat lengkap & Kota/Kabupaten.
  - Kuota / Kapasitas mahasiswa per rotasi.
  - Nomor & Status MoU (Aktif / Diperpanjang) serta masa berlaku kerja sama.
  - Deskripsi unit/ruang praktik yang tersedia (mis. IGD, ICU, Ruang Bersalin, Farmasi Klinis, Patologi Klinik) dan narahubung/pembimbing klinik (CI).
- Mendukung **paginasi** dan **slug unik** di URL (`/lahan-praktik/{slug}`).

### 4.5 Fasilitas Kampus (`/fasilitas` & `/fasilitas/{slug}`)
- Katalog fasilitas kampus (Laboratorium Keperawatan Dasar & Kritis, OSCE Center, Laboratorium Kebidanan, Laboratorium Farmasetika & Kimia Farmasi, Laboratorium Patologi Klinik, Perpustakaan Digital Kesehatan, Ruang Kuliah Terpadu).
- Mendukung filter kategori fasilitas, paginasi, dan halaman detail berbasis `slug` unik.

### 4.6 Berita Kampus (`/berita` & `/berita/{slug}`)
- Daftar berita berstatus `published` diurutkan dari terbaru, dilengkapi pencarian kata kunci, filter kategori, dan paginasi.
- Halaman detail berita menampilkan gambar utama, judul, penulis, tanggal terbit, kategori, konten lengkap, serta daftar berita terkait.

### 4.7 Pengumuman Akademik (`/pengumuman` & `/pengumuman/{slug}`)
- Daftar pengumuman berstatus `published` dengan penanda prioritas (`Penting` / `Umum`), tanggal terbit, batas berlaku, pencarian, dan paginasi.
- Halaman detail pengumuman berbasis `slug` unik.

---

## 5. Ruang Lingkup Fitur Admin Panel (`/admin`)

### 5.1 Autentikasi
- Halaman Login (`/login`) dengan validasi email dan password, opsi "Ingat saya", serta pesan kesalahan yang jelas.
- Fitur Logout (`POST /logout`) yang membersihkan sesi dengan aman.
- Pengunjung yang belum login diarahkan ke `/login` saat mencoba membuka rute `/admin/*`.

### 5.2 Dashboard Admin (`/admin/dashboard`)
- Ringkasan jumlah data: Total Berita, Total Pengumuman, Total Program Studi, Total Lahan Praktik Klinik, Total Fasilitas, dan Total Pengguna (khusus admin).
- Daftar aktivitas/konten terbaru (5 berita terbaru & 5 lahan praktik klinik terbaru).
- Pintasan cepat untuk menambah konten sesuai hak akses peran.

### 5.3 Modul CRUD Admin
1. **CRUD Lahan Praktik Klinik (`/admin/practice-sites`) — Modul Khusus:**
   - Daftar tabel dengan pencarian, filter prodi, filter tipe fasilitas, status aktif, dan paginasi.
   - Tambah, edit, dan hapus data lahan praktik klinik beserta unggah/ganti foto.
   - Otomatis membuat `slug` unik dari nama lahan praktik (dengan penanganan duplikasi slug).
2. **CRUD Berita (`/admin/news`):**
   - Daftar berita dengan status (`draft`/`published`), kategori, pencarian, dan paginasi.
   - Tambah, edit, hapus berita beserta unggah gambar thumbnail dan pembuatan `slug` unik otomatis.
3. **CRUD Pengumuman (`/admin/announcements`):**
   - Daftar pengumuman dengan kategori, tanda penting (`is_important`), status publikasi, dan paginasi.
   - Tambah, edit, hapus pengumuman dengan `slug` unik otomatis.
4. **CRUD Program Studi (`/admin/study-programs`):**
   - Kelola data prodi (nama, jenjang, akreditasi, gelar, deskripsi, foto/ikon, status aktif, slug unik).
5. **CRUD Fasilitas Kampus (`/admin/facilities`):**
   - Kelola data fasilitas (nama, kategori, lokasi, kapasitas, deskripsi, foto, status aktif, slug unik).
6. **Pengaturan Profil & Sambutan Institusi (`/admin/settings`):**
   - Ubah nama/tagline institusi, nama & sambutan Ketua STIKES, foto Ketua STIKES, visi, misi, alamat, telepon, dan email resmi.
7. **Manajemen Pengguna (`/admin/users`) — Khusus `admin`:**
   - Daftar pengguna beserta role (`admin` / `editor`), pencarian, dan paginasi.
   - Tambah pengguna baru, ubah nama/email/role/password, dan hapus pengguna (dengan proteksi agar admin tidak menghapus akunnya sendiri yang sedang aktif).

---

## 6. Hak Akses (Role-Based Access Control)

Sistem menggunakan dua peran utama pada kolom `role` di tabel `users`:

| Modul / Fitur | Publik (Tamu) | `editor` | `admin` |
| :--- | :---: | :---: | :---: |
| Portal Publik (Beranda, Profil, Prodi, Lahan Praktik, Fasilitas, Berita, Pengumuman) | Baca | Baca | Baca |
| Dashboard Admin (`/admin/dashboard`) | ❌ Redirect Login | ✅ Akses | ✅ Akses |
| CRUD Berita (`/admin/news`) | ❌ | ✅ CRUD | ✅ CRUD |
| CRUD Pengumuman (`/admin/announcements`) | ❌ | ✅ CRUD | ✅ CRUD |
| CRUD Lahan Praktik Klinik (`/admin/practice-sites`) | ❌ | ✅ CRUD | ✅ CRUD |
| CRUD Fasilitas (`/admin/facilities`) | ❌ | ✅ CRUD | ✅ CRUD |
| CRUD Program Studi (`/admin/study-programs`) | ❌ | ❌ **403 Forbidden** | ✅ CRUD |
| Pengaturan Profil & Sambutan (`/admin/settings`) | ❌ | ❌ **403 Forbidden** | ✅ Edit |
| Manajemen Pengguna (`/admin/users`) | ❌ | ❌ **403 Forbidden** | ✅ CRUD |

> **Aturan Kunci Pengujian:** Pengguna dengan role `editor` yang mencoba mengakses rute `/admin/users` (GET, POST, PUT, DELETE) wajib ditolak oleh middleware otorisasi dengan kode status HTTP **`403 Forbidden`**.

---

## 7. Rancangan Basis Data (Skema Tabel Utama)

Sistem memiliki **6 tabel utama selain `users`** (melebihi syarat minimal 4 tabel):

### 7.1 `users`
| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint` (PK) | Primary key |
| `name` | `string(120)` | Nama lengkap pengguna |
| `email` | `string(150)` (unique) | Email login |
| `password` | `string` | Password ter-hash (bcrypt) |
| `role` | `string(20)` | `'admin'` atau `'editor'` (default `'editor'`) |
| `remember_token` | `string` (nullable) | Token remember me |
| `created_at`, `updated_at` | `timestamp` | Timestamps |

### 7.2 `study_programs` (Program Studi)
| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint` (PK) | Primary key |
| `name` | `string(150)` | Nama program studi |
| `slug` | `string(180)` (unique) | Slug URL unik |
| `degree` | `string(30)` | Jenjang (`D3`, `S1`, `Profesi`) |
| `accreditation` | `string(50)` | Peringkat akreditasi (`Unggul`, `Baik Sekali`, `Baik`) |
| `graduate_title` | `string(50)` | Gelar lulusan (mis. `S.Kep.`) |
| `duration_semesters` | `unsignedTinyInteger` | Lama studi dalam semester |
| `summary` | `text` | Ringkasan singkat prodi |
| `description` | `longText` | Deskripsi lengkap & profil lulusan |
| `image_path` | `string` (nullable) | Path/URL gambar prodi |
| `is_active` | `boolean` | Status tampil (default `true`) |
| `created_at`, `updated_at` | `timestamp` | Timestamps |

### 7.3 `practice_sites` (Modul Khusus: Info Lahan Praktik Klinik per Prodi)
| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint` (PK) | Primary key |
| `study_program_id` | `foreignId` (FK → `study_programs.id`) | Program studi terkait (`cascadeOnDelete`) |
| `name` | `string(180)` | Nama RS / Puskesmas / Klinik / Apotek / Lab |
| `slug` | `string(200)` (unique) | Slug URL unik |
| `facility_type` | `string(60)` | Jenis (`Rumah Sakit`, `Puskesmas`, `Klinik`, `Apotek`, `Laboratorium`) |
| `accreditation_level` | `string(60)` (nullable) | Mis. `Tipe A / Paripurna`, `Tipe B`, `Utama` |
| `city` | `string(100)` | Kota / Kabupaten |
| `address` | `text` | Alamat lengkap |
| `student_capacity` | `unsignedSmallInteger` | Kuota mahasiswa per rotasi praktik |
| `mou_number` | `string(100)` (nullable) | Nomor MoU kerja sama |
| `mou_valid_until` | `date` (nullable) | Tanggal berakhir MoU |
| `clinical_units` | `string(255)` (nullable) | Unit praktik tersedia (mis. `IGD, ICU, Rawat Inap`) |
| `contact_person` | `string(120)` (nullable) | Nama pembimbing klinik / kontak instansi |
| `description` | `longText` | Deskripsi lengkap lahan praktik |
| `image_path` | `string` (nullable) | Path/URL foto lahan praktik |
| `is_active` | `boolean` | Status kemitraan aktif (default `true`) |
| `created_at`, `updated_at` | `timestamp` | Timestamps |

### 7.4 `news` (Berita Kampus)
| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint` (PK) | Primary key |
| `user_id` | `foreignId` (FK → `users.id`) | Penulis berita |
| `title` | `string(200)` | Judul berita |
| `slug` | `string(220)` (unique) | Slug URL unik |
| `category` | `string(60)` | Kategori (`Akademik`, `Klinik`, `Kemahasiswaan`, `Pengabdian`, `Prestasi`) |
| `excerpt` | `text` | Ringkasan berita |
| `content` | `longText` | Isi berita lengkap |
| `image_path` | `string` (nullable) | Path/URL gambar thumbnail |
| `status` | `string(20)` | `'draft'` atau `'published'` |
| `published_at` | `timestamp` (nullable) | Waktu publikasi |
| `created_at`, `updated_at` | `timestamp` | Timestamps |

### 7.5 `announcements` (Pengumuman Akademik)
| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint` (PK) | Primary key |
| `user_id` | `foreignId` (FK → `users.id`) | Pembuat pengumuman |
| `title` | `string(200)` | Judul pengumuman |
| `slug` | `string(220)` (unique) | Slug URL unik |
| `category` | `string(60)` | Kategori (`Akademik`, `Praktik Klinik`, `Beasiswa`, `Ujian`, `Umum`) |
| `content` | `longText` | Isi pengumuman |
| `is_important` | `boolean` | Penanda prioritas tinggi |
| `is_published` | `boolean` | Status tampil di publik |
| `published_at` | `timestamp` (nullable) | Waktu terbit |
| `valid_until` | `date` (nullable) | Tanggal akhir berlaku |
| `created_at`, `updated_at` | `timestamp` | Timestamps |

### 7.6 `facilities` (Fasilitas Kampus)
| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint` (PK) | Primary key |
| `name` | `string(160)` | Nama fasilitas |
| `slug` | `string(180)` (unique) | Slug URL unik |
| `category` | `string(60)` | Kategori (`Laboratorium`, `Perpustakaan`, `Klinik`, `Ruang Kuliah`, `Penunjang`) |
| `location` | `string(120)` (nullable) | Gedung / lantai |
| `capacity` | `unsignedSmallInteger` (nullable) | Kapasitas ruangan |
| `description` | `longText` | Deskripsi fasilitas |
| `image_path` | `string` (nullable) | Path/URL foto fasilitas |
| `is_active` | `boolean` | Status aktif |
| `created_at`, `updated_at` | `timestamp` | Timestamps |

### 7.7 `institution_settings` (Profil, Sambutan & Visi-Misi)
| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint` (PK) | Primary key |
| `institution_name` | `string(180)` | Nama lengkap institusi |
| `tagline` | `string(255)` | Tagline portal |
| `chairperson_name` | `string(150)` | Nama & gelar Ketua STIKES |
| `chairperson_title` | `string(120)` | Jabatan (Ketua STIKES Cakrawala Medika) |
| `chairperson_message` | `longText` | Isi sambutan Ketua STIKES |
| `chairperson_photo` | `string` (nullable) | Path/URL foto Ketua STIKES |
| `vision` | `text` | Visi institusi |
| `mission` | `longText` | Misi institusi (dipisahkan per baris) |
| `history` | `longText` | Sejarah singkat institusi |
| `address` | `text` | Alamat lengkap |
| `phone` | `string(50)` | Nomor telepon |
| `email` | `string(120)` | Email resmi |
| `created_at`, `updated_at` | `timestamp` | Timestamps |

---

## 8. Pedoman Desain & Antarmuka (UI/UX)

- **Palet Warna (Biru Abu-abu / Slate Blue):**
  - Primary Dark (Navy Slate): `#1E3A5F` (header, judul utama, tombol primer, footer)
  - Primary Accent (Steel Blue): `#3B6E9C` (hover, tautan aktif, ikon, badge utama)
  - Secondary / Surface Slate: `#F1F5F9` & `#E2E8F0` (latar bagian bergantian, garis pembatas halus)
  - Text Primary: `#0F172A` (*Slate 900*) & Text Secondary: `#475569` (*Slate 600*)
  - Neutral Surface: `#FFFFFF` (kartu konten bersih dengan bayangan tipis)
  - Status Accent: `#0F766E` (aktif/unggul), `#B45309` (pengumuman penting), `#DC2626` (hapus/error)
- **Tipografi:** Font sans-serif modern dan bersih (`Plus Jakarta Sans` / `Inter`) yang mudah dibaca pada dokumen akademik dan medis.
- **Responsivitas:**
  - **Mobile (`360 px`):** Navigasi hamburger dengan Alpine.js, kartu tersusun 1 kolom tanpa *horizontal overflow*, tombol sentuh nyaman (`min-height: 44px`), tabel admin dapat digulir secara horizontal dengan rapi.
  - **Desktop (`1366 px`):** Container proporsional (`max-w-7xl`), grid 2–3 kolom yang seimbang, *sidebar* admin tetap terlihat di sebelah kiri.

---

## 9. Kebutuhan Non-Fungsional & Keamanan

1. **Validasi Server-Side:** Setiap form login dan CRUD divalidasi di sisi server menggunakan Laravel Validation / `FormRequest`, termasuk validasi tipe & ukuran gambar (`jpg`, `jpeg`, `png`, `webp`, maks. 2 MB).
2. **Keamanan Data:** Proteksi CSRF pada semua form, hashing password menggunakan bcrypt, proteksi mass-assignment (`$fillable`), escaping Blade (`{{ }}`), dan tidak menyimpan kredensial/`.env` di repositori Git.
3. **Slug Unik:** Setiap konten publik (`news`, `announcements`, `study_programs`, `practice_sites`, `facilities`) memiliki slug unik yang dijamin di tingkat aplikasi dan *unique constraint* database.
4. **Paginasi:** Semua daftar publik dan tabel admin menggunakan paginasi (`paginate()`).
5. **Keamanan Supabase:** Data API (PostgREST) pada proyek Supabase dinonaktifkan karena seluruh akses database dilakukan secara eksklusif dari backend Laravel melalui koneksi PostgreSQL.

---

## 10. Kriteria Selesai (Definition of Done)

Proyek dinyatakan selesai apabila seluruh syarat berikut terpenuhi dan terverifikasi:
- [ ] Dokumen `docs/PRD.md`, `AGENTS.md`, `docs/prompt-desain.md`, `docs/prompt-frontend.md`, dan `docs/prompt-backend.md` tersusun lengkap.
- [ ] Desain dibuat di Google Stitch, direvisi minimal 2 kali dengan catatan revisi terdokumentasi, dan diekspor melalui Stitch MCP ke folder `design/`.
- [ ] Proyek Laravel 13 terinisialisasi, terhubung ke Git, dan bukti `opencode --version` tersimpan.
- [ ] Seluruh halaman publik (Beranda, Profil & Visi-Misi, Program Studi, Lahan Praktik Klinik dengan filter prodi, Fasilitas, Berita, Pengumuman) berfungsi dan tampil rapi pada lebar `360 px` dan `1366 px`.
- [ ] Panel admin mendukung login/logout, pembagian hak akses `admin` dan `editor`, serta CRUD lengkap untuk semua tabel termasuk modul khusus `practice_sites`.
- [ ] Validasi server-side, paginasi, dan slug unik bekerja dengan baik.
- [ ] Minimal 5 *Feature Test* berjalan dan seluruhnya **PASS** (`php artisan test`), termasuk pengujian bahwa `editor` menerima respons `403 Forbidden` saat mengakses manajemen pengguna.
- [ ] Database berhasil dimigrasikan ke PostgreSQL di Supabase (`php artisan migrate --seed`), unggahan gambar tersimpan di Supabase Storage, dan Data API Supabase dinonaktifkan.
- [ ] Aplikasi berhasil di-deploy ke Vercel, dapat diakses publik tanpa login, serta seluruh fitur publik dan admin berfungsi secara online.
- [ ] Laporan praktikum lengkap dengan penjelasan dan tangkapan layar tersusun dalam format Word (`.docx`) dan PDF (`Laporan_UAS_WEB_Hafizhatun_Nisa_C030325013.pdf`).
