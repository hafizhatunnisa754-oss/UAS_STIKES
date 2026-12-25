<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\InstitutionSetting;
use App\Models\News;
use App\Models\PracticeSite;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@stikescakrawalamedika.ac.id'],
            [
                'name' => 'Administrator STIKES',
                'password' => Hash::make('AdminStikes123!'),
                'role' => 'admin',
            ]
        );

        $editor = User::updateOrCreate(
            ['email' => 'editor@stikescakrawalamedika.ac.id'],
            [
                'name' => 'Redaksi Humas STIKES',
                'password' => Hash::make('EditorStikes123!'),
                'role' => 'editor',
            ]
        );

        $imgBase = 'https://bkiwnoqbgqoyuuragljv.supabase.co/storage/v1/object/public/portal_media/seeded';

        InstitutionSetting::updateOrCreate(
            ['id' => 1],
            [
                'institution_name' => 'Sekolah Tinggi Ilmu Kesehatan (STIKES) Cakrawala Medika',
                'tagline' => 'Mencetak Tenaga Kesehatan Unggul, Humanis, dan Berdaya Saing Klinis',
                'chairperson_name' => 'Dr. dr. Hendra Wijaya, M.Kes.',
                'chairperson_title' => 'Ketua STIKES Cakrawala Medika',
                'chairperson_message' => "Assalamu'alaikum warahmatullahi wabarakatuh dan salam sehat untuk seluruh sivitas akademika serta masyarakat.\n\nSelamat datang di portal resmi Sekolah Tinggi Ilmu Kesehatan (STIKES) Cakrawala Medika. Sebagai institusi pendidikan tinggi kesehatan, kami berkomitmen menyelenggarakan pendidikan akademik dan vokasi yang memadukan penguasaan ilmu mutakhir, keterampilan klinis berbasis simulasi OSCE, serta etika pelayanan yang humanis.\n\nMelalui jejaring kemitraan rumah sakit pendidikan, puskesmas, klinik utama, apotek, dan laboratorium kesehatan yang luas, setiap mahasiswa kami dibekali pengalaman praktik klinik terstruktur agar siap mengabdi di tengah masyarakat dengan standar keselamatan pasien yang tinggi.",
                'chairperson_photo' => "{$imgBase}/ketua-stikes.jpg",
                'vision' => 'Menjadi Sekolah Tinggi Ilmu Kesehatan yang unggul, inovatif, dan terkemuka di tingkat nasional pada tahun 2030 dalam menghasilkan tenaga kesehatan profesional, humanis, dan berdaya saing klinis.',
                'mission' => "Menyelenggarakan pendidikan tinggi kesehatan berbasis kurikulum merdeka dan kompetensi klinis terstandar nasional.\nMengembangkan penelitian terapan di bidang keperawatan, kebidanan, farmasi klinik, dan teknologi laboratorium medis.\nMelaksanakan pengabdian kepada masyarakat yang berfokus pada promotif, preventif, dan peningkatan derajat kesehatan keluarga.\nMemperluas jejaring kemitraan lahan praktik klinik bersama rumah sakit, puskesmas, klinik, dan industri kesehatan terakreditasi.",
                'history' => 'Didirikan pada tahun 2011 di Banjarmasin, STIKES Cakrawala Medika tumbuh dari kepedulian para praktisi dan akademisi kesehatan terhadap kebutuhan tenaga medis dan paramedis yang kompeten di Kalimantan Selatan. Berawal dari dua program studi, kini STIKES Cakrawala Medika mengelola lima program studi terakreditasi dengan fasilitas laboratorium klinis modern dan puluhan lahan praktik mitra.',
                'address' => 'Jl. Cakrawala Husada No. 48, Kel. Sungai Baru, Kec. Banjarmasin Tengah, Kota Banjarmasin, Kalimantan Selatan 70123',
                'phone' => '(0511) 3254-890',
                'email' => 'info@stikescakrawalamedika.ac.id',
            ]
        );

        $programsData = [
            [
                'name' => 'S1 Ilmu Keperawatan',
                'slug' => 's1-ilmu-keperawatan',
                'degree' => 'S1',
                'accreditation' => 'Unggul',
                'graduate_title' => 'S.Kep.',
                'duration_semesters' => 8,
                'summary' => 'Membentuk sarjana keperawatan yang cakap dalam asuhan keperawatan berbasis bukti ilmiah, kepemimpinan klinis, dan komunikasi terapeutik.',
                'description' => "Program Studi S1 Ilmu Keperawatan STIKES Cakrawala Medika dirancang untuk menghasilkan sarjana keperawatan yang unggul dalam pengkajian, perencanaan, implementasi, dan evaluasi asuhan keperawatan holistik.\n\nMahasiswa dibekali praktikum laboratorium keperawatan dasar, medikal bedah, gawat darurat, maternitas, anak, dan komunitas sebelum diterjunkan ke rumah sakit pendidikan dan puskesmas mitra.",
                'image_path' => "{$imgBase}/prodi-keperawatan.jpg",
                'is_active' => true,
            ],
            [
                'name' => 'Pendidikan Profesi Ners',
                'slug' => 'pendidikan-profesi-ners',
                'degree' => 'Profesi',
                'accreditation' => 'Unggul',
                'graduate_title' => 'Ns.',
                'duration_semesters' => 2,
                'summary' => 'Program rotasi klinik intensif selama dua semester di rumah sakit rujukan dan fasilitas kesehatan primer untuk mencetak perawat profesional tersertifikasi.',
                'description' => "Program Pendidikan Profesi Ners merupakan tahapan lanjutan bagi lulusan S1 Keperawatan yang berfokus pada praktik klinik langsung di bawah bimbingan Preceptor dan Clinical Instructor (CI) berpengalaman.\n\nStase praktik meliputi Keperawatan Medikal Bedah, Gawat Darurat & Kritis (IGD/ICU), Maternitas, Anak, Jiwa, Gerontik, Manajemen Keperawatan, dan Komunitas.",
                'image_path' => "{$imgBase}/prodi-ners.jpg",
                'is_active' => true,
            ],
            [
                'name' => 'D3 Kebidanan',
                'slug' => 'd3-kebidanan',
                'degree' => 'D3',
                'accreditation' => 'Baik Sekali',
                'graduate_title' => 'A.Md.Keb.',
                'duration_semesters' => 6,
                'summary' => 'Menyiapkan ahli madya kebidanan yang terampil mendampingi kesehatan ibu, bayi baru lahir, balita, dan pelayanan kebidanan komunitas.',
                'description' => "Program Studi D3 Kebidanan menekankan keterampilan vokasional kebidanan yang aman, empatik, dan sesuai standar pelayanan kesehatan ibu dan anak.\n\nMahasiswa menjalani praktik lapangan secara bertahap di RS Ibu dan Anak, ruang bersalin rumah sakit umum, puskesmas mampu PONED, serta praktik mandiri bidan jejaring.",
                'image_path' => "{$imgBase}/prodi-kebidanan.jpg",
                'is_active' => true,
            ],
            [
                'name' => 'S1 Farmasi Klinik dan Komunitas',
                'slug' => 's1-farmasi-klinik-dan-komunitas',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'graduate_title' => 'S.Farm.',
                'duration_semesters' => 8,
                'summary' => 'Menghasilkan sarjana farmasi yang menguasai pelayanan kefarmasian klinik, formulasi sediaan farmasi, dan edukasi penggunaan obat rasional.',
                'description' => "Program Studi S1 Farmasi Klinik dan Komunitas memadukan ilmu farmasetika, farmakologi, kimia medisinal, dan pelayanan kefarmasian berorientasi pasien.\n\nPraktik kerja lapangan dilaksanakan di Instalasi Farmasi Rumah Sakit (IFRS), apotek jejaring modern, serta gudang farmasi dinas kesehatan.",
                'image_path' => "{$imgBase}/prodi-farmasi.jpg",
                'is_active' => true,
            ],
            [
                'name' => 'D3 Teknologi Laboratorium Medis',
                'slug' => 'd3-teknologi-laboratorium-medis',
                'degree' => 'D3',
                'accreditation' => 'Baik Sekali',
                'graduate_title' => 'A.Md.Kes.',
                'duration_semesters' => 6,
                'summary' => 'Mencetak analis kesehatan kompeten dalam pemeriksaan hematologi, kimia klinik, mikrobiologi, imunologi, dan penjaminan mutu laboratorium.',
                'description' => "Program Studi D3 Teknologi Laboratorium Medis (TLM) mempersiapkan tenaga ahli madya yang teliti dalam pemeriksaan spesimen klinis menggunakan instrumen diagnostik modern.\n\nMahasiswa menjalani praktik klinik di Laboratorium Kesehatan Daerah (Labkesda), laboratorium patologi klinik rumah sakit, serta laboratorium diagnostik swasta terakreditasi.",
                'image_path' => "{$imgBase}/prodi-tlm.jpg",
                'is_active' => true,
            ],
        ];

        $programs = [];
        foreach ($programsData as $item) {
            $programs[$item['slug']] = StudyProgram::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }

        $practiceSitesData = [
            [
                'study_program_slug' => 's1-ilmu-keperawatan',
                'name' => 'RSUD Ulin Banjarmasin',
                'slug' => 'rsud-ulin-banjarmasin',
                'facility_type' => 'Rumah Sakit',
                'accreditation_level' => 'Tipe A / Paripurna',
                'city' => 'Banjarmasin',
                'address' => 'Jl. Jend. Ahmad Yani Km. 2,5 No. 43, Sungai Baru, Banjarmasin Tengah, Kota Banjarmasin',
                'student_capacity' => 45,
                'mou_number' => 'MOU/STIKES-CM/RSUD-ULIN/014/2025',
                'mou_valid_until' => '2028-12-31',
                'clinical_units' => 'IGD, Rawat Inap Penyakit Dalam, Bedah, Pediatri, Poliklinik',
                'contact_person' => 'Ns. Rahmawati, M.Kep. (Koordinator Diklat)',
                'description' => 'Rumah sakit rujukan tertinggi di Kalimantan Selatan yang menjadi lahan praktik utama bagi mahasiswa S1 Ilmu Keperawatan pada stase keperawatan medikal bedah, anak, dan dasar profesi.',
                'image_path' => "{$imgBase}/rs-rujukan.jpg",
                'is_active' => true,
            ],
            [
                'study_program_slug' => 's1-ilmu-keperawatan',
                'name' => 'Puskesmas Cempaka Banjarmasin',
                'slug' => 'puskesmas-cempaka-banjarmasin',
                'facility_type' => 'Puskesmas',
                'accreditation_level' => 'Paripurna',
                'city' => 'Banjarmasin',
                'address' => 'Jl. Cempaka Besar No. 12, Kel. Kertak Baru Ulu, Banjarmasin Tengah, Kota Banjarmasin',
                'student_capacity' => 24,
                'mou_number' => 'MOU/STIKES-CM/PKM-CMP/022/2025',
                'mou_valid_until' => '2027-08-31',
                'clinical_units' => 'Poli Umum, Keperawatan Komunitas, Promosi Kesehatan, Posyandu Lansia',
                'contact_person' => 'Ns. Ahmad Fauzi, S.Kep.',
                'description' => 'Fasilitas pelayanan kesehatan tingkat pertama untuk praktik keperawatan keluarga, gerontik, dan promosi kesehatan masyarakat di wilayah perkotaan.',
                'image_path' => "{$imgBase}/puskesmas-klinik.jpg",
                'is_active' => true,
            ],
            [
                'study_program_slug' => 'pendidikan-profesi-ners',
                'name' => 'RSUD Dr. H. Moch. Ansari Saleh',
                'slug' => 'rsud-dr-h-moch-ansari-saleh',
                'facility_type' => 'Rumah Sakit',
                'accreditation_level' => 'Tipe B / Paripurna',
                'city' => 'Banjarmasin',
                'address' => 'Jl. Brigjen H. Hasan Basry No. 1, Alalak Utara, Banjarmasin Utara, Kota Banjarmasin',
                'student_capacity' => 36,
                'mou_number' => 'MOU/STIKES-CM/RSAS/018/2025',
                'mou_valid_until' => '2028-06-30',
                'clinical_units' => 'ICU, ICCU, IGD Terpadu, Bedah Sentral, Hemodialisis',
                'contact_person' => 'Ns. Dewi Kartika, M.Kep., Sp.KMB',
                'description' => 'Lahan praktik klinik unggulan untuk mahasiswa Profesi Ners khususnya stase keperawatan gawat darurat, keperawatan kritis, dan manajemen keperawatan.',
                'image_path' => "{$imgBase}/site-ansari-saleh.jpg",
                'is_active' => true,
            ],
            [
                'study_program_slug' => 'pendidikan-profesi-ners',
                'name' => 'RS Islam Banjarmasin',
                'slug' => 'rs-islam-banjarmasin',
                'facility_type' => 'Rumah Sakit',
                'accreditation_level' => 'Tipe C / Paripurna',
                'city' => 'Banjarmasin',
                'address' => 'Jl. Letjend. S. Parman No. 88, Pasar Lama, Banjarmasin Tengah, Kota Banjarmasin',
                'student_capacity' => 30,
                'mou_number' => 'MOU/STIKES-CM/RSIB/027/2025',
                'mou_valid_until' => '2028-03-31',
                'clinical_units' => 'Rawat Inap Dewasa, IGD, Maternitas, Perinatologi',
                'contact_person' => 'Ns. Siti Aminah, S.Kep.',
                'description' => 'Mitra rumah sakit swasta islami yang menyediakan bimbingan klinik intensif dengan pendekatan asuhan keperawatan spiritual dan humanis bagi peserta Profesi Ners.',
                'image_path' => "{$imgBase}/site-rs-islam.jpg",
                'is_active' => true,
            ],
            [
                'study_program_slug' => 'd3-kebidanan',
                'name' => 'RSIA Annisa Banjarmasin',
                'slug' => 'rsia-annisa-banjarmasin',
                'facility_type' => 'Rumah Sakit',
                'accreditation_level' => 'RSIA Khusus / Paripurna',
                'city' => 'Banjarmasin',
                'address' => 'Jl. Zafri Zam-Zam No. 55, Belitung Selatan, Banjarmasin Barat, Kota Banjarmasin',
                'student_capacity' => 28,
                'mou_number' => 'MOU/STIKES-CM/RSIA-AN/031/2025',
                'mou_valid_until' => '2028-09-30',
                'clinical_units' => 'Ruang Bersalin (VK), Nifas, Perinatologi, Poli KIA & KB',
                'contact_person' => 'Bdn. Hj. Noor Laila, S.ST., M.Keb.',
                'description' => 'Rumah Sakit Ibu dan Anak mitra utama Program Studi D3 Kebidanan untuk pencapaian target kompetensi asuhan persalinan normal, nifas, dan neonatal.',
                'image_path' => "{$imgBase}/site-rsia-annisa.jpg",
                'is_active' => true,
            ],
            [
                'study_program_slug' => 'd3-kebidanan',
                'name' => 'Klinik Utama Pratama Bunda Sejahtera',
                'slug' => 'klinik-utama-pratama-bunda-sejahtera',
                'facility_type' => 'Klinik',
                'accreditation_level' => 'Utama',
                'city' => 'Banjarbaru',
                'address' => 'Jl. Panglima Batur Timur No. 19, Loktabat Utara, Kota Banjarbaru',
                'student_capacity' => 16,
                'mou_number' => 'MOU/STIKES-CM/KUBS/035/2025',
                'mou_valid_until' => '2027-11-30',
                'clinical_units' => 'Antenatal Care (ANC), Imunisasi Bayi, Konseling Laktasi, KB',
                'contact_person' => 'Bdn. Maya Sari, S.Tr.Keb.',
                'description' => 'Klinik kesehatan ibu dan anak modern di Banjarbaru yang mendukung praktik pelayanan kebidanan berkesinambungan (continuity of care).',
                'image_path' => "{$imgBase}/site-klinik-bunda.jpg",
                'is_active' => true,
            ],
            [
                'study_program_slug' => 's1-farmasi-klinik-dan-komunitas',
                'name' => 'Instalasi Farmasi RSUD Ratu Zalecha',
                'slug' => 'instalasi-farmasi-rsud-ratu-zalecha',
                'facility_type' => 'Rumah Sakit',
                'accreditation_level' => 'Tipe B / Paripurna',
                'city' => 'Martapura',
                'address' => 'Jl. Menteri Empat, Sungai Paring, Martapura, Kabupaten Banjar',
                'student_capacity' => 20,
                'mou_number' => 'MOU/STIKES-CM/IFRS-RZ/041/2025',
                'mou_valid_until' => '2028-05-31',
                'clinical_units' => 'Depo Rawat Jalan, Depo Rawat Inap, PIO, Farmasi Klinis, Gudang Obat',
                'contact_person' => 'apt. Rudi Hartono, M.Farm.Klin.',
                'description' => 'Lahan praktik pelayanan farmasi rumah sakit meliputi pengelolaan perbekalan farmasi, pemantauan terapi obat (PTO), dan Pelayanan Informasi Obat (PIO).',
                'image_path' => "{$imgBase}/site-ifrs-zalecha.jpg",
                'is_active' => true,
            ],
            [
                'study_program_slug' => 's1-farmasi-klinik-dan-komunitas',
                'name' => 'Apotek Jejaring Cakrawala Farma',
                'slug' => 'apotek-jejaring-cakrawala-farma',
                'facility_type' => 'Apotek',
                'accreditation_level' => 'Standar Kemenkes',
                'city' => 'Banjarmasin',
                'address' => 'Jl. Lambung Mangkurat No. 27, Kertak Baru Ilir, Kota Banjarmasin',
                'student_capacity' => 14,
                'mou_number' => 'MOU/STIKES-CM/APTK-CF/044/2025',
                'mou_valid_until' => '2027-12-31',
                'clinical_units' => 'Skrining Resep, Swamedikasi, Konseling Pasien, Manajemen Stok',
                'contact_person' => 'apt. Nabila Putri, S.Farm.',
                'description' => 'Apotek pendidikan mitra untuk praktik kefarmasian komunitas, komunikasi konseling pasien, dan manajemen pengadaan sediaan farmasi.',
                'image_path' => "{$imgBase}/apotek-farmasi.jpg",
                'is_active' => true,
            ],
            [
                'study_program_slug' => 'd3-teknologi-laboratorium-medis',
                'name' => 'Laboratorium Kesehatan Daerah (Labkesda) Kalsel',
                'slug' => 'laboratorium-kesehatan-daerah-kalsel',
                'facility_type' => 'Laboratorium',
                'accreditation_level' => 'Terakreditasi Paripurna & ISO 15189',
                'city' => 'Banjarmasin',
                'address' => 'Jl. Bumi Mas Raya No. 15, Pemurus Baru, Banjarmasin Selatan, Kota Banjarmasin',
                'student_capacity' => 22,
                'mou_number' => 'MOU/STIKES-CM/LABKESDA/052/2025',
                'mou_valid_until' => '2028-10-31',
                'clinical_units' => 'Hematologi, Kimia Klinik, Mikrobiologi, Parasitologi, Biomolekuler',
                'contact_person' => 'dr. Lestari Handayani, Sp.PK',
                'description' => 'Laboratorium rujukan provinsi dengan peralatan otomatis dan sistem penjaminan mutu ketat untuk praktik analisis spesimen klinis mahasiswa D3 TLM.',
                'image_path' => "{$imgBase}/lab-diagnostik.jpg",
                'is_active' => true,
            ],
            [
                'study_program_slug' => 'd3-teknologi-laboratorium-medis',
                'name' => 'Laboratorium Klinik Diagnostika Medika',
                'slug' => 'laboratorium-klinik-diagnostika-medika',
                'facility_type' => 'Laboratorium',
                'accreditation_level' => 'Utama',
                'city' => 'Banjarbaru',
                'address' => 'Jl. A. Yani Km. 34,5 No. 10, Loktabat Selatan, Kota Banjarbaru',
                'student_capacity' => 15,
                'mou_number' => 'MOU/STIKES-CM/LAB-DM/056/2025',
                'mou_valid_until' => '2027-07-31',
                'clinical_units' => 'Flebotomi, Imunoserologi, Urinalisis, Kontrol Mutu Internal',
                'contact_person' => 'M. Rizky Pratama, S.Tr.AK',
                'description' => 'Laboratorium diagnostik swasta modern yang melatih ketepatan pra-analitik, flebotomi pasien rawat jalan, serta validasi hasil uji laboratorium.',
                'image_path' => "{$imgBase}/site-lab-diagnostika.jpg",
                'is_active' => true,
            ],
        ];

        foreach ($practiceSitesData as $site) {
            $program = $programs[$site['study_program_slug']];
            unset($site['study_program_slug']);
            $site['study_program_id'] = $program->id;

            PracticeSite::updateOrCreate(
                ['slug' => $site['slug']],
                $site
            );
        }

        $facilitiesData = [
            [
                'name' => 'Laboratorium Keperawatan Dasar & Kritis (Mini ICU)',
                'slug' => 'laboratorium-keperawatan-dasar-dan-kritis',
                'category' => 'Laboratorium',
                'location' => 'Gedung Florence Nightingale Lt. 2',
                'capacity' => 35,
                'description' => 'Dilengkapi manekin simulasi high-fidelity, pasien monitor multiparameter, ventilator latihan, infus pump, dan tempat tidur pasien elektrik menyerupai ruang rawat inap serta ICU rumah sakit.',
                'image_path' => "{$imgBase}/lab-keperawatan.jpg",
                'is_active' => true,
            ],
            [
                'name' => 'OSCE Center Terpadu',
                'slug' => 'osce-center-terpadu',
                'category' => 'Laboratorium',
                'location' => 'Gedung Utama Lt. 3',
                'capacity' => 48,
                'description' => 'Pusat Uji Kompetensi Klinis Terstruktur (Objective Structured Clinical Examination) dengan 12 stasiun ujian, sistem CCTV pengawasan, dan ruang briefing penguji standar nasional.',
                'image_path' => "{$imgBase}/fac-osce-center.jpg",
                'is_active' => true,
            ],
            [
                'name' => 'Laboratorium Kebidanan & Simulasi Persalinan',
                'slug' => 'laboratorium-kebidanan-dan-simulasi-persalinan',
                'category' => 'Laboratorium',
                'location' => 'Gedung Florence Nightingale Lt. 1',
                'capacity' => 30,
                'description' => 'Ruang simulasi ANC, persalinan normal, resusitasi neonatus, inkubator bayi, dan perawatan nifas yang dirancang sesuai standar fasilitas kebidanan modern.',
                'image_path' => "{$imgBase}/lab-kebidanan.jpg",
                'is_active' => true,
            ],
            [
                'name' => 'Laboratorium Farmasetika & Kimia Farmasi',
                'slug' => 'laboratorium-farmasetika-dan-kimia-farmasi',
                'category' => 'Laboratorium',
                'location' => 'Gedung Ibnu Sina Lt. 2',
                'capacity' => 32,
                'description' => 'Menunjang praktikum peracikan sediaan steril dan non-steril, analisis instrumen spektrofotometri, serta simulasi apotek pendidikan (Mini Apotek).',
                'image_path' => "{$imgBase}/fac-lab-farmasetika.jpg",
                'is_active' => true,
            ],
            [
                'name' => 'Laboratorium Patologi Klinik & Mikrobiologi',
                'slug' => 'laboratorium-patologi-klinik-dan-mikrobiologi',
                'category' => 'Laboratorium',
                'location' => 'Gedung Ibnu Sina Lt. 1',
                'capacity' => 30,
                'description' => 'Dilengkapi biosafety cabinet, mikroskop binokuler digital, hematology analyzer, sentrifus klinis, dan inkubator kultur mikroba untuk pelatihan mahasiswa D3 TLM.',
                'image_path' => "{$imgBase}/fac-lab-patologi.jpg",
                'is_active' => true,
            ],
            [
                'name' => 'Perpustakaan Digital & Repositori Kesehatan',
                'slug' => 'perpustakaan-digital-dan-repositori-kesehatan',
                'category' => 'Perpustakaan',
                'location' => 'Gedung Utama Lt. 2',
                'capacity' => 120,
                'description' => 'Menyediakan lebih dari 14.000 koleksi buku teks kedokteran & kesehatan, akses e-journal internasional terakreditasi, ruang baca tenang, dan ruang diskusi kelompok.',
                'image_path' => "{$imgBase}/perpustakaan-kesehatan.jpg",
                'is_active' => true,
            ],
        ];

        foreach ($facilitiesData as $facility) {
            Facility::updateOrCreate(
                ['slug' => $facility['slug']],
                $facility
            );
        }

        $newsData = [
            [
                'title' => 'STIKES Cakrawala Medika Perluas MoU Lahan Praktik Klinik bersama 4 Rumah Sakit Rujukan Baru',
                'slug' => 'perluasan-mou-lahan-praktik-klinik-empat-rumah-sakit',
                'category' => 'Klinik',
                'excerpt' => 'Penandatanganan perjanjian kerja sama pendidikan klinik memperbesar kapasitas rotasi mahasiswa keperawatan, profesi ners, kebidanan, farmasi, dan TLM hingga 240 kursi per periode.',
                'content' => "BANJARMASIN — STIKES Cakrawala Medika resmi memperpanjang dan memperluas nota kesepahaman (MoU) penyelenggaraan praktik klinik bersama empat fasilitas kesehatan rujukan di Kalimantan Selatan.\n\nKetua STIKES Cakrawala Medika, Dr. dr. Hendra Wijaya, M.Kes., menyampaikan bahwa ketersediaan lahan praktik klinik terakreditasi Paripurna menjadi tulang punggung mutu lulusan tenaga kesehatan.\n\nMelalui kerja sama ini, mahasiswa seluruh program studi dapat mengakses rotasi terstruktur di unit IGD, ICU, ruang bersalin, instalasi farmasi rumah sakit, hingga laboratorium patologi klinik dengan pendampingan langsung dari Clinical Instructor bersertifikat.",
                'image_path' => "{$imgBase}/berita-mou.jpg",
                'status' => 'published',
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Tingkat Kelulusan Uji Kompetensi Nasional Profesi Ners dan D3 Kebidanan Capai 96,4%',
                'slug' => 'tingkat-kelulusan-uji-kompetensi-nasional-capai-96-persen',
                'category' => 'Prestasi',
                'excerpt' => 'Hasil Uji Kompetensi Mahasiswa Bidang Kesehatan periode terbaru menunjukkan capaian first taker di atas rata-rata nasional.',
                'content' => "BANJARMASIN — Prestasi membanggakan kembali diraih oleh lulusan Pendidikan Profesi Ners dan D3 Kebidanan STIKES Cakrawala Medika pada Uji Kompetensi Nasional periode terakhir dengan persentase kelulusan first taker mencapai 96,4%.\n\nCapaian ini tidak lepas dari program pendampingan intensif try-out berbasis CBT dan simulasi OSCE Center Terpadu yang rutin dilaksanakan sebelum periode ujian nasional.",
                'image_path' => "{$imgBase}/berita-ukom-prestasi.jpg",
                'status' => 'published',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Pelepasan 180 Mahasiswa Praktik Belajar Lapangan Kesehatan Masyarakat di Kabupaten Banjar',
                'slug' => 'pelepasan-mahasiswa-praktik-belajar-lapangan-kabupaten-banjar',
                'category' => 'Pengabdian',
                'excerpt' => 'Mahasiswa lintas prodi berkolaborasi menyelenggarakan skrining hipertensi, edukasi pencegahan stunting, dan konseling penggunaan obat rasional.',
                'content' => "MARTAPURA — Sebanyak 180 mahasiswa dari lima program studi dilepas untuk melaksanakan Praktik Belajar Lapangan (PBL) Terpadu di enam desa binaan Kabupaten Banjar.\n\nPendekatan interprofessional education (IPE) diterapkan agar calon perawat, bidan, tenaga farmasi, dan analis laboratorium terbiasa berkolaborasi sejak bangku kuliah dalam memecahkan masalah kesehatan masyarakat.",
                'image_path' => "{$imgBase}/berita-pengabdian.jpg",
                'status' => 'published',
                'published_at' => now()->subDays(9),
            ],
            [
                'title' => 'Kuliah Pakar Farmasi Klinis: Strategi Pencegahan Resistensi Antimikroba di Rumah Sakit',
                'slug' => 'kuliah-pakar-farmasi-klinis-resistensi-antimikroba',
                'category' => 'Akademik',
                'excerpt' => 'Program Studi S1 Farmasi Klinik dan Komunitas menghadirkan praktisi farmasi rumah sakit membahas peran apoteker dalam program pengendalian antimikroba.',
                'content' => "BANJARMASIN — Program Studi S1 Farmasi Klinik dan Komunitas menggelar Kuliah Pakar bertema Antimicrobial Stewardship yang diikuti lebih dari 250 mahasiswa dan dosen.\n\nNarasumber menekankan pentingnya pemantauan terapi obat dan kolaborasi antara dokter, perawat, serta tenaga kefarmasian dalam mencegah penggunaan antibiotik yang tidak rasional.",
                'image_path' => "{$imgBase}/berita-seminar.jpg",
                'status' => 'published',
                'published_at' => now()->subDays(14),
            ],
            [
                'title' => 'Tim Inovasi Kesehatan Mahasiswa D3 TLM Raih Juara II Lomba Karya Tulis Ilmiah Nasional',
                'slug' => 'tim-inovasi-mahasiswa-d3-tlm-juara-kti-nasional',
                'category' => 'Kemahasiswaan',
                'excerpt' => 'Penelitian mengenai optimalisasi deteksi dini anemia remaja putri berbasis skrining lapangan berhasil memukau dewan juri.',
                'content' => "BANJARMASIN — Delegasi mahasiswa D3 Teknologi Laboratorium Medis STIKES Cakrawala Medika meraih Juara II pada ajang Lomba Karya Tulis Ilmiah Kesehatan tingkat nasional.\n\nKarya ilmiah tersebut menggabungkan metode pemeriksaan kadar hemoglobin cepat dengan modul edukasi gizi terintegrasi bagi siswi sekolah menengah.",
                'image_path' => "{$imgBase}/berita-juara-kti.jpg",
                'status' => 'published',
                'published_at' => now()->subDays(20),
            ],
            [
                'title' => 'Workshop Preceptorship bagi Pembimbing Klinik Mitra STIKES Cakrawala Medika',
                'slug' => 'workshop-preceptorship-pembimbing-klinik-mitra',
                'category' => 'Klinik',
                'excerpt' => 'Sebanyak 45 pembimbing klinik dari rumah sakit dan puskesmas mitra mengikuti penyegaran metode evaluasi bedside teaching.',
                'content' => "BANJARMASIN — Unit Penjaminan Mutu dan Koordinator Praktik Klinik menyelenggarakan Workshop Preceptorship guna menyamakan standar penilaian capaian kompetensi mahasiswa di seluruh lahan praktik mitra.\n\nMelalui kegiatan ini, kualitas bimbingan klinik diharapkan semakin terukur dan selaras dengan kebutuhan pelayanan kesehatan terkini.",
                'image_path' => "{$imgBase}/berita-workshop-ci.jpg",
                'status' => 'published',
                'published_at' => now()->subDays(26),
            ],
        ];

        foreach ($newsData as $idx => $item) {
            News::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['user_id' => $idx % 2 === 0 ? $admin->id : $editor->id])
            );
        }

        $announcementsData = [
            [
                'title' => 'Pendaftaran Rotasi Praktik Klinik Semester Genap 2026/2027 Seluruh Program Studi',
                'slug' => 'pendaftaran-rotasi-praktik-klinik-semester-genap',
                'category' => 'Praktik Klinik',
                'content' => "Diberitahukan kepada seluruh mahasiswa S1 Ilmu Keperawatan, Profesi Ners, D3 Kebidanan, S1 Farmasi, dan D3 TLM bahwa pendaftaran penempatan Lahan Praktik Klinik Semester Genap dibuka mulai 2 Januari hingga 15 Januari 2027.\n\nSyarat wajib: telah lulus uji pra-klinik (OSCE internal), melengkapi bukti vaksinasi Hepatitis B, dan memeriksa daftar kuota lahan praktik pada halaman Direktori Lahan Praktik Klinik.",
                'is_important' => true,
                'is_published' => true,
                'published_at' => now()->subDays(1),
                'valid_until' => now()->addDays(25),
            ],
            [
                'title' => 'Jadwal Uji Pra-Klinik (OSCE Internal) dan Pembekalan Keselamatan Pasien',
                'slug' => 'jadwal-uji-pra-klinik-osce-internal',
                'category' => 'Ujian',
                'content' => "Pelaksanaan Uji Pra-Klinik di OSCE Center Terpadu akan berlangsung pada 18–22 Januari 2027. Peserta wajib mengenakan seragam praktikum lengkap, papan nama, dan hadir 30 menit sebelum sesi dimulai.",
                'is_important' => true,
                'is_published' => true,
                'published_at' => now()->subDays(3),
                'valid_until' => now()->addDays(30),
            ],
            [
                'title' => 'Pengisian Kartu Rencana Studi (KRS) Online Semester Genap 2026/2027',
                'slug' => 'pengisian-krs-online-semester-genap-2026-2027',
                'category' => 'Akademik',
                'content' => "Mahasiswa aktif diharapkan melakukan konsultasi dengan Dosen Pembimbing Akademik dan menyelesaikan pengisian KRS secara daring sesuai kalender akademik yang berlaku.",
                'is_important' => false,
                'is_published' => true,
                'published_at' => now()->subDays(6),
                'valid_until' => now()->addDays(40),
            ],
            [
                'title' => 'Pembukaan Seleksi Beasiswa Prestasi Akademik & KIP Kuliah Tahap I',
                'slug' => 'seleksi-beasiswa-prestasi-akademik-dan-kip-kuliah',
                'category' => 'Beasiswa',
                'content' => "Bagian Kemahasiswaan membuka pengajuan berkas Beasiswa Prestasi bagi mahasiswa dengan IPK minimal 3,50 dan aktif dalam kegiatan organisasi/penelitian kesehatan.",
                'is_important' => false,
                'is_published' => true,
                'published_at' => now()->subDays(10),
                'valid_until' => now()->addDays(45),
            ],
            [
                'title' => 'Pembaruan Jam Layanan Perpustakaan Digital & Peminjaman Buku Teks Klinis',
                'slug' => 'pembaruan-jam-layanan-perpustakaan-digital',
                'category' => 'Umum',
                'content' => "Terhitung mulai bulan depan, Perpustakaan STIKES Cakrawala Medika buka Senin–Jumat pukul 08.00–17.00 WITA dan Sabtu pukul 08.30–13.00 WITA. Akses e-journal dapat digunakan 24 jam melalui akun mahasiswa.",
                'is_important' => false,
                'is_published' => true,
                'published_at' => now()->subDays(15),
                'valid_until' => now()->addDays(60),
            ],
        ];

        foreach ($announcementsData as $item) {
            Announcement::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['user_id' => $admin->id])
            );
        }
    }
}
