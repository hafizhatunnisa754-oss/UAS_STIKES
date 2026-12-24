# Prompt Backend — Portal STIKES Cakrawala Medika (Tugas 9)

Dokumen ini berisi prompt terstruktur untuk membangun seluruh lapisan backend, basis data, autentikasi, otorisasi peran (`admin` & `editor`), CRUD admin (termasuk modul khusus `practice_sites`), dukungan unggah media (lokal & Supabase Storage), serta pengujian fitur otomatis (*Feature Tests*) pada proyek **Laravel 13**.

---

## Prompt Implementasi Backend, Role, CRUD & Pengujian

> Bangun seluruh backend **Portal STIKES Cakrawala Medika** pada **Laravel 13** mengacu pada `docs/PRD.md` dan `AGENTS.md`:
>
> ### 1. Basis Data (Migrations, Models, Relasi & Seeder)
> 1. Tambahkan kolom `role` (`string(20)`, default `'editor'`) pada tabel `users`.
> 2. Buat 6 migrasi tabel utama yang kompatibel 100% dengan **MySQL** dan **PostgreSQL** (gunakan `string`, bukan `enum` mentah):
>    - `study_programs` (`name`, `slug` unik, `degree`, `accreditation`, `graduate_title`, `duration_semesters`, `summary`, `description`, `image_path`, `is_active`)
>    - `practice_sites` — **Modul Khusus** (`study_program_id` FK ke `study_programs`, `name`, `slug` unik, `facility_type`, `accreditation_level`, `city`, `address`, `student_capacity`, `mou_number`, `mou_valid_until`, `clinical_units`, `contact_person`, `description`, `image_path`, `is_active`)
>    - `news` (`user_id` FK ke `users`, `title`, `slug` unik, `category`, `excerpt`, `content`, `image_path`, `status`, `published_at`)
>    - `announcements` (`user_id` FK ke `users`, `title`, `slug` unik, `category`, `content`, `is_important`, `is_published`, `published_at`, `valid_until`)
>    - `facilities` (`name`, `slug` unik, `category`, `location`, `capacity`, `description`, `image_path`, `is_active`)
>    - `institution_settings` (`institution_name`, `tagline`, `chairperson_name`, `chairperson_title`, `chairperson_message`, `chairperson_photo`, `vision`, `mission`, `history`, `address`, `phone`, `email`)
> 3. Definisikan relasi Eloquent eksplisit (`StudyProgram hasMany PracticeSite`, `PracticeSite belongsTo StudyProgram`, `News belongsTo User`, `Announcement belongsTo User`) serta helper pembuat **slug unik otomatis** untuk setiap model konten publik.
> 4. Buat `DatabaseSeeder` berbahasa Indonesia yang realistis:
>    - 1 akun `admin` (`admin@stikescakrawalamedika.ac.id`) dan 1 akun `editor` (`editor@stikescakrawalamedika.ac.id`).
>    - 1 baris `institution_settings` lengkap dengan sambutan Ketua STIKES, visi, misi, dan sejarah.
>    - 5 Program Studi (S1 Ilmu Keperawatan, Profesi Ners, D3 Kebidanan, S1 Farmasi Klinik dan Komunitas, D3 Teknologi Laboratorium Medis).
>    - 10 Lahan Praktik Klinik lintas seluruh prodi (RSUD Ulin Banjarmasin, RS Islam Banjarmasin, RSUD Ansari Saleh, Puskesmas Cempaka, RSIA Annisa, Puskesmas Pekapuran Raya, Apotek Kimia Farma Medika, IFRS RSUD Ulin, Labkesda Kalimantan Selatan, Lab Klinik Prodia Banjarmasin).
>    - 6 Fasilitas Kampus, 6 Berita Kampus, dan 5 Pengumuman Akademik.
>
> ### 2. Autentikasi & Otorisasi Berbasis Peran (RBAC)
> 1. Buat `AuthController` (`/login`, `POST /login`, `POST /logout`) dengan validasi server, regenerasi sesi, dan redirect ke `/admin/dashboard`.
> 2. Buat middleware `EnsureUserHasRole` (`role:admin`, `role:admin,editor`) yang mengembalikan **`403 Forbidden`** jika peran pengguna tidak sesuai.
> 3. Terapkan matriks hak akses:
>    - `admin`: seluruh rute `/admin/*` termasuk `/admin/users`, `/admin/study-programs`, dan `/admin/settings`.
>    - `editor`: hanya `/admin/dashboard`, `/admin/practice-sites`, `/admin/news`, `/admin/announcements`, dan `/admin/facilities`. Akses `editor` ke `/admin/users`, `/admin/study-programs`, dan `/admin/settings` **wajib mengembalikan HTTP 403**.
>
> ### 3. Layanan Media Storage (`MediaStorageService`)
> - Buat layanan unggah dan hapus gambar terpusat yang mendukung disk lokal (`public`) saat pengembangan dan **Supabase Storage** (melalui Supabase Storage REST API dengan bucket publik) saat produksi tanpa mengubah kode controller.
>
> ### 4. Controller & View Panel Admin
> - Layout `resources/views/layouts/admin.blade.php` bertema biru abu-abu sesuai revisi 2 Stitch (sidebar terpisah *Konten Editorial* dan *Khusus Admin*, menu responsif mobile Alpine.js, modal konfirmasi hapus).
> - CRUD lengkap dengan validasi server-side, pesan sukses/error, unggah gambar, pencarian, filter, dan **paginasi (`paginate()`)** untuk:
>   - `PracticeSiteController` (Modul Khusus — dengan filter prodi & tipe fasilitas)
>   - `NewsController`
>   - `AnnouncementController`
>   - `FacilityController`
>   - `StudyProgramController` (khusus admin)
>   - `InstitutionSettingController` (khusus admin)
>   - `UserController` (khusus admin, cegah admin menghapus dirinya sendiri)
>
> ### 5. Feature Tests Otomatis (`tests/Feature/`)
> Buat minimal 8 Feature Test PHPUnit yang memastikan:
> 1. Seluruh halaman publik utama (Beranda, Profil, Prodi, Lahan Praktik, Fasilitas, Berita, Pengumuman) mengembalikan `200 OK` dan detail berbasis `slug` berfungsi.
> 2. Filter Lahan Praktik Klinik berdasarkan Program Studi dan kata kunci pada halaman publik berfungsi akurat.
> 3. Pengguna belum login diarahkan ke `/login` saat membuka `/admin/dashboard`; login & logout bekerja benar.
> 4. **Role `editor` DITOLAK (`403 Forbidden`)** saat mengakses rute Manajemen Pengguna (`/admin/users` GET/POST/DELETE), Program Studi, dan Pengaturan Institusi.
> 5. Role `admin` dapat mengakses, menambah, mengubah, dan menghapus pengguna di `/admin/users`.
> 6. CRUD Modul Khusus `practice_sites` berfungsi lengkap (validasi gagal mengembalikan error, pembuatan menghasilkan slug unik otomatis, update & delete sukses).
> 7. CRUD Berita (`news`) dan Pengumuman (`announcements`) oleh `editor` berhasil dengan validasi, slug unik, dan paginasi.
> 8. Generasi slug unik ketika ada judul/nama kembar menghasilkan akhiran unik tanpa konflik database.
