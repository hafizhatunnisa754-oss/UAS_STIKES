# Prompt Desain Google Stitch — Portal STIKES Cakrawala Medika

Dokumen ini menyimpan seluruh prompt desain yang digunakan pada **Google Stitch** (beserta rencana iterasi revisi minimal 2 kali) untuk merancang antarmuka **Portal Institusi Sekolah Tinggi Ilmu Kesehatan (STIKES) Cakrawala Medika** berdasarkan `docs/PRD.md`.

---

## 1. Identitas Sistem Desain (Design System)
- **Institusi:** Sekolah Tinggi Ilmu Kesehatan (STIKES) Cakrawala Medika
- **Bahasa:** Bahasa Indonesia
- **Nuansa & Gaya:** Akademik kesehatan modern, bersih, terpercaya, terstruktur, dan klinis (*clean institutional editorial*)
- **Palet Warna (Biru Abu-abu / Slate Blue):**
  - Warna Primer (Navy Slate): `#1E3A5F`
  - Warna Aksen (Steel Blue): `#3B6E9C`
  - Permukaan Latar Sekunder (Cool Slate): `#F1F5F9` dan `#E2E8F0`
  - Kartu & Latar Utama: `#FFFFFF`
  - Teks Utama: `#0F172A`, Teks Sekunder: `#475569`
  - Aksen Status: Hijau Medis `#0F766E` (aktif/akreditasi unggul), Amber `#B45309` (pengumuman penting)
- **Tipografi:** `Plus Jakarta Sans` untuk judul dan `Inter` untuk isi teks
- **Viewport Referensi:** Desktop (`1366px` / `1440px`) dan Mobile (`360px` / `390px`)

---

## 2. Prompt Desain Awal (Iterasi 1)

### 2.1 Halaman Beranda Publik (Desktop)
> Buat desain halaman Beranda (Homepage) portal resmi institusi pendidikan tinggi kesehatan bernama **STIKES Cakrawala Medika** (Sekolah Tinggi Ilmu Kesehatan Cakrawala Medika) dalam **Bahasa Indonesia** dengan tema warna **biru abu-abu profesional** (`#1E3A5F` navy slate, `#3B6E9C` steel blue, latar `#F1F5F9` cool gray, kartu putih bersih `#FFFFFF`).
>
> Susun halaman secara terstruktur dari atas ke bawah:
> 1. **Top Navigation Bar (Sticky):** Logo STIKES Cakrawala Medika di kiri, menu navigasi (*Beranda, Profil, Program Studi, Lahan Praktik, Fasilitas, Berita, Pengumuman*) di tengah, dan tombol masuk portal admin (*Masuk Admin*) di kanan.
> 2. **Hero Section:** Latar gradasi biru abu-abu gelap dengan foto nuansa kampus kesehatan modern. Judul besar: *"Mencetak Tenaga Kesehatan Unggul, Humanis, dan Berdaya Saing Klinis"*, subjudul singkat tentang STIKES Cakrawala Medika, dua tombol aksi (*Jelajahi Program Studi* dan *Lihat Lahan Praktik Klinik*), serta 4 kartu statistik ringkas (5 Program Studi, 24+ Lahan Praktik Mitra, 1.450+ Mahasiswa Aktif, 96% Lulus Uji Kompetensi).
> 3. **Sambutan Ketua STIKES:** Layout 2 kolom — foto profesional Ketua STIKES di kiri, nama & jabatan (*Dr. dr. Hendra Wijaya, M.Kes. — Ketua STIKES Cakrawala Medika*), kutipan sambutan hangat, dan tombol *Baca Profil & Visi-Misi*.
> 4. **Program Studi Unggulan:** Grid kartu 5 program studi (*S1 Ilmu Keperawatan, Profesi Ners, D3 Kebidanan, S1 Farmasi Klinik dan Komunitas, D3 Teknologi Laboratorium Medis*) lengkap dengan badge jenjang, akreditasi (*Unggul / Baik Sekali*), gelar lulusan, dan tautan detail.
> 5. **Sorotan Modul Khusus — Lahan Praktik Klinik per Prodi:** Bagian berlatar `#F1F5F9` dengan filter cepat tab Program Studi, menampilkan 3 kartu rumah sakit/puskesmas/klinik mitra lengkap dengan foto, badge prodi, tipe fasilitas, kota, kuota mahasiswa, dan status MoU Aktif, serta tombol *Lihat Direktori Lahan Praktik*.
> 6. **Berita & Pengumuman Terbaru:** Layout 2 kolom asimetris — 3 kartu Berita Kampus di sisi kiri (dengan foto, kategori, tanggal, ringkasan) dan daftar Pengumuman Akademik di sisi kanan dengan badge *Penting* dan tanggal berlaku.
> 7. **Fasilitas Kampus:** Grid 4 kartu fasilitas modern (*Lab Keperawatan Kritis, OSCE Center, Lab Farmasetika, Perpustakaan Digital Kesehatan*).
> 8. **Footer Institusi:** Latar `#1E3A5F` dengan 4 kolom: profil singkat & logo, tautan cepat, informasi kontak & alamat kampus di Banjarmasin, serta jam layanan akademik.

### 2.2 Halaman Modul Khusus: Direktori Lahan Praktik Klinik per Prodi (Desktop)
> Buat desain halaman publik **Info Lahan Praktik Klinik per Program Studi** untuk portal **STIKES Cakrawala Medika** dalam **Bahasa Indonesia** dengan tema **biru abu-abu** (`#1E3A5F`, `#3B6E9C`, `#F1F5F9`).
>
> Elemen yang wajib ada:
> 1. **Header & Breadcrumb:** Navigasi konsisten dengan menu *Lahan Praktik* aktif, diikuti banner judul halaman *"Direktori Lahan Praktik Klinik"* dan penjelasan singkat tentang jaringan rumah sakit, puskesmas, klinik, apotek, dan laboratorium mitra STIKES Cakrawala Medika.
> 2. **Panel Filter & Pencarian:** Bar filter bersih di atas daftar berisi: input pencarian nama instansi/kota, dropdown *Pilih Program Studi* (Semua Prodi, S1 Keperawatan, Profesi Ners, D3 Kebidanan, S1 Farmasi, D3 TLM), dropdown *Tipe Fasilitas* (Rumah Sakit, Puskesmas, Klinik, Apotek, Laboratorium), dan tombol *Terapkan Filter* serta *Reset*.
> 3. **Ringkasan Statistik Filter:** Menampilkan jumlah lahan praktik aktif dan total kuota rotasi mahasiswa.
> 4. **Grid Kartu Lahan Praktik Klinik (3 kolom):** Minimal 6 kartu realistis (misal RSUD Ulin Banjarmasin, RS Islam Banjarmasin, Puskesmas Cempaka, RSIA Annisa, Apotek Kimia Farma Medika, Labkesda Kalimantan Selatan). Setiap kartu menampilkan foto bangunan/fasilitas, badge Program Studi, badge Tipe Fasilitas & Akreditasi, alamat/kota, kuota mahasiswa per rotasi, status MoU Aktif, daftar unit klinis singkat, dan tombol *Lihat Detail*.
> 5. **Paginasi & Footer:** Navigasi halaman bernomor di bawah grid dan footer biru abu-abu gelap yang konsisten.

### 2.3 Halaman Beranda & Lahan Praktik Versi Mobile (`360px`)
> Buat desain versi mobile (lebar `360px`–`390px`) untuk **Beranda** dan **Direktori Lahan Praktik Klinik STIKES Cakrawala Medika** dalam Bahasa Indonesia, palet warna biru abu-abu (`#1E3A5F`, `#3B6E9C`, `#F1F5F9`).
>
> Pastikan tata letak 1 kolom yang bersih tanpa *horizontal overflow*, header ringkas dengan logo dan tombol menu hamburger, kartu statistik 2x2 yang proporsional, filter prodi yang mudah disentuh pada layar kecil, serta kartu lahan praktik dan berita yang mudah dibaca.

### 2.4 Dashboard & Manajemen Lahan Praktik Admin Panel (Desktop)
> Buat desain **Panel Admin Portal STIKES Cakrawala Medika** dalam Bahasa Indonesia dengan tema **biru abu-abu profesional** (`#1E3A5F` sidebar kiri, `#F8FAFC` area konten utama, kartu putih `#FFFFFF`, aksen `#3B6E9C`).
>
> Elemen utama:
> 1. **Sidebar Kiri:** Logo STIKES Admin, menu navigasi (*Dashboard, Lahan Praktik Klinik, Berita Kampus, Pengumuman, Program Studi, Fasilitas, Profil & Visi-Misi, Manajemen Pengguna*) dengan indikator menu aktif dan badge peran (*Admin / Editor*).
> 2. **Topbar:** Judul halaman, info pengguna yang sedang login beserta badge role, dan tombol *Lihat Situs Publik* serta *Keluar*.
> 3. **Konten Utama — Daftar Lahan Praktik Klinik:** 4 kartu ringkasan statistik di atas, diikuti toolbar pencarian + filter prodi + tombol *+ Tambah Lahan Praktik*, tabel data rapi berisi kolom Nama Instansi, Program Studi, Tipe, Kota, Kuota, Status MoU, dan tombol aksi (*Edit*, *Hapus*), serta paginasi di bagian bawah.

---

## 3. Rencana Revisi Desain (Minimal 2 Kali di Google Stitch)

Seluruh hasil iterasi awal akan ditinjau terhadap `docs/PRD.md` dan direvisi minimal dua kali di Google Stitch:
- **Revisi 1 (Keterbacaan, Hierarki Visual & Kelengkapan Modul Khusus):**
  Mempertegas kontras warna biru abu-abu pada kartu statistik, menonjolkan badge akreditasi prodi dan info kuota/masa berlaku MoU pada kartu Lahan Praktik Klinik, serta menambahkan indikator *Pengumuman Penting* dan filter cepat prodi yang lebih jelas.
- **Revisi 2 (Konsistensi Komponen, Navigasi Responsif & Kesiapan Implementasi Blade/Tailwind):**
  Menyelaraskan spasi antar-bagian, ukuran tombol aksi agar ramah sentuhan di mobile (`360px`), melengkapi tampilan detail informasi unit klinis dan pembimbing klinik pada halaman Lahan Praktik, serta merapikan tabel dan status peran (`Admin` vs `Editor`) pada panel admin agar selaras 100% dengan komponen Tailwind CSS yang akan dibangun di Laravel 13.
