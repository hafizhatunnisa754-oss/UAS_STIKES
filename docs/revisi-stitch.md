# Daftar Revisi Desain Google Stitch — Portal STIKES Cakrawala Medika

- **Proyek Stitch:** `Portal STIKES Cakrawala Medika` (`projects/16595505981783386116`)
- **Design System ID:** `assets/dd41f1cfd718471985b82fcacf9e0d4b`
- **Tema:** Biru Abu-abu (*Navy Slate* `#1E3A5F`, *Primary Deep Blue* `#022448`, *Steel Blue* `#2D628F` / `#3B6E9C`, *Cool Slate* `#F0F4F8` / `#EAEEF2`)

---

## Ringkasan Iterasi Desain

### Iterasi 1 (Generasi Awal — 4 Layar Utama)
Menghasilkan 4 layar dasar dari `docs/prompt-desain.md`:
1. `Beranda - STIKES Cakrawala Medika` (Desktop) — Screen ID: `1b2c373c86f74adeb1db7dd4655eaf71`
2. `Direktori Lahan Praktik Klinik - STIKES Cakrawala Medika` (Desktop) — Screen ID: `8ee76115096b428a99e3eaf1a85ef525`
3. `Beranda Mobile - STIKES Cakrawala Medika` (Mobile) — Screen ID: `9c6d2730519044058ce8b9ed0f31762f`
4. `Panel Admin - Manajemen Lahan Praktik Klinik` (Desktop) — Screen ID: `6d5ef79423a64b26900374b9d9f07f50`

### Revisi 1 (Desktop Beranda & Direktori Lahan Praktik Klinik)
- **Screen yang direvisi:** `1b2c373c86f74adeb1db7dd4655eaf71` → `edcd17b7e8c64b08b97405b941bdf8a1`; `8ee76115096b428a99e3eaf1a85ef525` → `4f3272681b9543d48820f890c6e656da`.
- **Perubahan yang diterapkan:**
  1. Melengkapi menu navigasi utama dengan tautan **Pengumuman** sehingga seluruh 7 menu PRD tampil lengkap (*Beranda, Profil, Program Studi, Lahan Praktik, Fasilitas, Berita, Pengumuman*, + tombol *Masuk Admin*).
  2. Mempertegas kontras warna biru abu-abu (`#1E3A5F` dan `#3B6E9C`) pada kartu statistik hero dan tombol aksi utama.
  3. Menonjolkan badge **Akreditasi** (*Unggul / Baik Sekali*) dan **Gelar Lulusan** pada setiap kartu Program Studi.
  4. Menambahkan detail **Kuota Mahasiswa per Rotasi**, **Status & Tahun Berlaku MoU**, serta **Unit Praktik Klinis** (IGD, ICU, Rawat Inap, dll.) pada kartu Lahan Praktik Klinik.
  5. Menambahkan badge **Penting** berwarna amber (`#B45309`) pada daftar Pengumuman Akademik prioritas tinggi.

### Revisi 2 (Mobile 360px & Panel Admin)
- **Screen yang direvisi:** `9c6d2730519044058ce8b9ed0f31762f` → `f3249a5f12724bd0b816c5f7c38ed3f3`; `6d5ef79423a64b26900374b9d9f07f50` → `0f3ee7cef0df4cbbaef8e55d23bb7ab0`.
- **Perubahan yang diterapkan:**
  1. **Mobile (`360px`):** Menyesuaikan tinggi minimal tombol aksi & chip filter prodi (`>= 44px`), memastikan tata letak 1 kolom bebas *horizontal overflow*, menambahkan badge akreditasi + kuota/status MoU di kartu mobile, menambahkan bagian Pengumuman Penting, serta merapikan footer 1 kolom.
  2. **Panel Admin:** Memisahkan kelompok sidebar secara eksplisit menjadi **Konten Editorial** (*Dashboard, Lahan Praktik Klinik, Berita, Pengumuman, Fasilitas*) dan **Khusus Admin** (*Program Studi, Profil & Visi-Misi, Manajemen Pengguna*) agar selaras dengan kebijakan RBAC (`admin` vs `editor`), menambahkan kolom **Masa Berlaku MoU** & badge status aktif, serta menambahkan filter **Tipe Fasilitas** di toolbar.

---

## Ekspor ke Folder `design/`
- [design/beranda-desktop.html](../design/beranda-desktop.html) — Kode HTML + konfigurasi Tailwind hasil ekspor langsung dari Google Stitch MCP (`Beranda - STIKES Cakrawala Medika (Revisi 1)`).
- [design/design-tokens.json](../design/design-tokens.json) — Token warna, tipografi, dan spasi dari Design System Stitch.
- [design/stitch-projects-list.json](../design/stitch-projects-list.json) — Bukti hasil perintah `list_projects` dari Stitch MCP.
- [design/stitch-screens-manifest.json](../design/stitch-screens-manifest.json) — Manifest seluruh 8 layar (4 awal + 2 Revisi 1 + 2 Revisi 2).
