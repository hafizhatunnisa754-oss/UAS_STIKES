# Prompt Frontend — Portal STIKES Cakrawala Medika (Tugas 8)

Dokumen ini berisi prompt terstruktur untuk membangun seluruh antarmuka publik **Portal Institusi Sekolah Tinggi Ilmu Kesehatan (STIKES) Cakrawala Medika** menggunakan **Laravel 13 Blade**, **Tailwind CSS**, dan **Alpine.js** berdasarkan `docs/PRD.md`, `AGENTS.md`, dan hasil ekspor desain Stitch pada folder `design/`.

---

## Prompt Implementasi Frontend Publik

> Bangun seluruh halaman publik **Portal STIKES Cakrawala Medika** dengan **Blade Templates**, **Tailwind CSS**, dan **Alpine.js** mengacu pada `docs/PRD.md` dan sistem desain hasil ekspor Stitch di `design/beranda-desktop.html` & `design/design-tokens.json`.
>
> ### Ketentuan Sistem Desain & Responsivitas
> 1. Gunakan palet biru abu-abu konsisten: Navy Slate (`#1E3A5F` / `#022448`), Steel Blue (`#3B6E9C` / `#2D628F`), permukaan latar Cool Slate (`#F1F5F9` / `#F0F4F8` / `#F6FAFE`), kartu putih bersih (`#FFFFFF`), teks `#0F172A` & `#475569`, aksen medis `#0F766E`, dan amber `#B45309` untuk pengumuman penting.
> 2. Tipografi menggunakan **Plus Jakarta Sans** (judul) dan **Inter** (isi teks).
> 3. Wajib tampil rapi tanpa *horizontal overflow* pada viewport **`360 px` (mobile)** dan **`1366 px` (desktop)**.
> 4. Gunakan **Alpine.js** untuk toggle menu navigasi mobile, dropdown interaktif, dan transisi UI ringan tanpa framework SPA terpisah.
>
> ### Layout & Halaman Publik yang Dibangun
> 1. **Master Layout (`resources/views/layouts/public.blade.php`):**
>    - Top bar informasi kontak & jam layanan singkat.
>    - Sticky Navbar berisi logo STIKES Cakrawala Medika, 7 menu navigasi (*Beranda, Profil, Program Studi, Lahan Praktik, Fasilitas, Berita, Pengumuman*), tombol *Masuk Admin* (atau *Panel Admin* jika sudah login), serta menu drawer mobile berbasis Alpine.js.
>    - Footer 4 kolom berwarna biru abu-abu gelap (`#1E3A5F` / `#022448`) berisi identitas kampus, tautan cepat, alamat Banjarmasin & kontak, serta jam layanan akademik.
> 2. **Beranda (`resources/views/public/home.blade.php`):**
>    - Hero section biru abu-abu gelap dengan judul utama, tagline, 2 CTA (*Jelajahi Program Studi* & *Lihat Lahan Praktik Klinik*), serta 4 kartu statistik.
>    - Sambutan Ketua STIKES Cakrawala Medika 2 kolom (foto + sambutan + tombol ke Profil & Visi-Misi).
>    - Grid 5 Program Studi Unggulan dengan badge jenjang, akreditasi (*Unggul / Baik Sekali*), gelar lulusan, dan tautan detail.
>    - Sorotan Modul Khusus **Lahan Praktik Klinik per Prodi** dengan tab/chip filter prodi, kartu RS/Puskesmas/Klinik/Apotek/Lab lengkap dengan foto, badge prodi, tipe, kota, kuota rotasi, status MoU Aktif, dan tombol *Lihat Semua Lahan Praktik*.
>    - Berita Kampus Terbaru (3 kartu) & Pengumuman Akademik Terbaru (daftar dengan badge *Penting*) berdampingan secara responsif.
>    - Sekilas Fasilitas Kampus (4 kartu unggulan).
> 3. **Profil & Visi-Misi (`resources/views/public/profile.blade.php`):**
>    - Sejarah singkat, Sambutan lengkap Ketua STIKES, kartu Visi, daftar Misi terstruktur, serta ringkasan identitas & nilai inti institusi.
> 4. **Program Studi (`resources/views/public/programs/index.blade.php` & `show.blade.php`):**
>    - Daftar seluruh program studi dengan paginasi & detail lengkap masing-masing prodi (jenjang, akreditasi, lama studi, gelar, deskripsi) beserta **daftar Lahan Praktik Klinik yang terhubung langsung ke prodi tersebut**.
> 5. **Modul Khusus — Info Lahan Praktik Klinik (`resources/views/public/practice-sites/index.blade.php` & `show.blade.php`):**
>    - Panel filter & pencarian: kata kunci nama/kota, filter **Program Studi**, filter **Tipe Fasilitas**, serta tombol Terapkan & Reset.
>    - Ringkasan statistik lahan aktif & total kuota rotasi mahasiswa sesuai hasil filter.
>    - Grid kartu Lahan Praktik Klinik (1 kolom mobile `360px`, 2–3 kolom desktop `1366px`) dengan foto/placeholder, badge Prodi, Tipe & Akreditasi, Kota, Kuota mahasiswa, Nomor & Status MoU, daftar Unit Klinis, serta paginasi.
>    - Halaman detail (`/lahan-praktik/{slug}`) menampilkan informasi menyeluruh, alamat, unit klinis, pembimbing klinik/kontak, masa berlaku MoU, dan rekomendasi lahan praktik lain pada prodi yang sama.
> 6. **Fasilitas Kampus (`resources/views/public/facilities/index.blade.php` & `show.blade.php`):**
>    - Filter kategori fasilitas, pencarian, grid kartu dengan foto, lokasi, kapasitas, paginasi, dan halaman detail.
> 7. **Berita Kampus (`resources/views/public/news/index.blade.php` & `show.blade.php`):**
>    - Pencarian, filter kategori, grid kartu berita berpaginasi, dan halaman baca berita lengkap beserta berita terkait.
> 8. **Pengumuman Akademik (`resources/views/public/announcements/index.blade.php` & `show.blade.php`):**
>    - Pencarian, filter kategori/prioritas, daftar pengumuman dengan badge *Penting* dan tanggal berlaku, paginasi, serta halaman detail.
