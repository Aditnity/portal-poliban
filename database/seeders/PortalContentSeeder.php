<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Gallery;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class PortalContentSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->orderBy('id')->first();

        $this->seedPages();
        $this->seedPosts($admin?->id);
        $this->seedStudyPrograms();
        $this->seedFacilities();
        $this->seedHeroSlides();
        $this->seedTestimonials();
        $this->seedGalleries();
        $this->seedSiteLinks();
    }

    private function seedPages(): void
    {
        Page::query()->updateOrCreate(
            ['slug' => 'sambutan'],
            [
                'title' => 'Sambutan Pimpinan',
                'content' => "Selamat datang di portal resmi Politeknik Negeri Banjarmasin. Melalui portal ini, kami menghadirkan informasi profil, program studi, fasilitas, serta berbagai kegiatan kampus yang dapat diakses oleh calon mahasiswa, mahasiswa, orang tua, dan mitra.\n\nKami terus berupaya memperkuat kualitas pembelajaran, kemitraan industri, dan layanan pendidikan agar lulusan Poliban mampu menjawab kebutuhan dunia kerja sekaligus berkontribusi bagi masyarakat.",
                'meta' => [
                    'nama' => 'Dr. Ir. H. Ahmad Rifai, M.T.',
                    'jabatan' => 'Direktur Politeknik Negeri Banjarmasin',
                    'foto' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=800&q=80',
                    'kutipan' => 'Pendidikan vokasi adalah kunci menghadirkan lulusan yang siap kerja, adaptif, dan berkarakter.',
                ],
                'is_published' => true,
            ]
        );

        Page::query()->updateOrCreate(
            ['slug' => 'profil'],
            [
                'title' => 'Profil Institusi',
                'content' => 'Menjadi politeknik negeri unggulan yang menghasilkan lulusan vokasi profesional, inovatif, dan berdaya saing global pada tahun 2030.',
                'meta' => [
                    'misi' => [
                        'Menyelenggarakan pendidikan vokasi yang berkualitas dan relevan dengan kebutuhan industri.',
                        'Mengembangkan penelitian terapan dan pengabdian kepada masyarakat yang bermanfaat.',
                        'Membangun kemitraan strategis dengan dunia usaha, dunia industri, dan pemerintah.',
                        'Mewujudkan tata kelola kampus yang transparan, akuntabel, dan berorientasi pada mutu.',
                        'Membentuk lulusan yang berkarakter, beretika, dan memiliki jiwa kewirausahaan.',
                    ],
                    'nilai' => [
                        ['nama' => 'Integritas', 'deskripsi' => 'Menjunjung tinggi kejujuran, etika, dan tanggung jawab dalam setiap kegiatan.'],
                        ['nama' => 'Profesional', 'deskripsi' => 'Bekerja dengan kompetensi, disiplin, dan orientasi pada mutu.'],
                        ['nama' => 'Inovasi', 'deskripsi' => 'Mendorong gagasan baru dan solusi terapan untuk kemajuan bersama.'],
                        ['nama' => 'Kolaborasi', 'deskripsi' => 'Membangun kerja sama yang saling menguatkan dengan berbagai mitra.'],
                    ],
                    'sejarah' => [
                        'Politeknik Negeri Banjarmasin hadir sebagai institusi pendidikan vokasi yang berfokus pada penguasaan keterampilan terapan dan kesiapan kerja lulusan.',
                        'Seiring perkembangan kebutuhan industri dan daerah, Poliban terus memperluas program studi, memperkuat fasilitas praktik, serta meningkatkan kualitas pembelajaran berbasis kompetensi.',
                    ],
                    'pimpinan' => [
                        ['nama' => 'Dr. Ir. H. Ahmad Rifai, M.T.', 'jabatan' => 'Direktur'],
                        ['nama' => 'Siti Rahmawati, S.T., M.Eng.', 'jabatan' => 'Wakil Direktur I'],
                        ['nama' => 'M. Hidayat, S.E., M.M.', 'jabatan' => 'Wakil Direktur II'],
                        ['nama' => 'Rina Lestari, S.Kom., M.Kom.', 'jabatan' => 'Wakil Direktur III'],
                    ],
                ],
                'is_published' => true,
            ]
        );
    }

    private function seedPosts(?int $adminId): void
    {
        $berita = [
            [
                'slug' => 'poliban-resmikan-laboratorium-terapan-baru',
                'title' => 'Poliban Resmikan Laboratorium Terapan Baru untuk Penguatan Praktik Mahasiswa',
                'excerpt' => 'Laboratorium baru ini dilengkapi perangkat modern untuk mendukung pembelajaran berbasis proyek dan kebutuhan industri.',
                'content' => "Politeknik Negeri Banjarmasin meresmikan laboratorium terapan baru sebagai upaya meningkatkan kualitas pembelajaran vokasi. Fasilitas ini dirancang untuk mendukung praktik mahasiswa agar lebih dekat dengan standar dunia kerja.\n\nLaboratorium dilengkapi perangkat pendukung pembelajaran berbasis proyek, ruang kolaborasi, serta akses ke teknologi terbaru. Dengan fasilitas ini, mahasiswa diharapkan dapat mengembangkan kompetensi teknis sekaligus kemampuan problem solving.\n\nPeresmian ini juga menjadi bagian dari komitmen Poliban dalam memperkuat kemitraan dengan industri dan menghadirkan lingkungan belajar yang relevan, adaptif, dan berorientasi pada kebutuhan masa depan.",
                'category' => 'Kampus',
                'published_at' => '2026-05-12 08:00:00',
                'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'slug' => 'mahasiswa-poliban-raih-juara-inovasi-teknologi',
                'title' => 'Mahasiswa Poliban Raih Juara Lomba Inovasi Teknologi Tingkat Nasional',
                'excerpt' => 'Tim mahasiswa berhasil menghadirkan solusi terapan yang dinilai inovatif, bermanfaat, dan siap dikembangkan lebih lanjut.',
                'content' => "Tim mahasiswa Politeknik Negeri Banjarmasin berhasil meraih juara pada ajang inovasi teknologi tingkat nasional. Karya yang diusung mengangkat solusi terapan untuk membantu efisiensi proses di lingkungan industri.\n\nPrestasi ini merupakan hasil kolaborasi lintas program studi, pembimbingan dosen, serta pemanfaatan fasilitas praktik kampus. Tim menyiapkan prototipe melalui proses riset, uji coba, dan penyempurnaan berkelanjutan.\n\nCapaian ini diharapkan menjadi motivasi bagi mahasiswa lain untuk terus berkarya, berinovasi, dan membawa nama baik kampus di tingkat regional maupun nasional.",
                'category' => 'Prestasi',
                'published_at' => '2026-05-08 08:00:00',
                'image' => 'https://images.unsplash.com/photo-1523580846011-d3a5bc25702b?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'slug' => 'poliban-perkuat-kerja-sama-industri',
                'title' => 'Poliban Perkuat Kerja Sama dengan Industri untuk Program Magang Mahasiswa',
                'excerpt' => 'Kemitraan ini membuka peluang magang, pembelajaran berbasis industri, dan peningkatan kompetensi lulusan.',
                'content' => "Politeknik Negeri Banjarmasin memperkuat kerja sama dengan sejumlah mitra industri untuk mendukung program magang dan pembelajaran berbasis kebutuhan dunia kerja. Kolaborasi ini mencakup sinkronisasi kurikulum, kesempatan magang, serta keterlibatan praktisi dalam kegiatan pembelajaran.\n\nMelalui kemitraan ini, mahasiswa akan memperoleh pengalaman belajar yang lebih kontekstual dan memahami standar kompetensi yang dibutuhkan di lapangan. Industri juga mendapatkan akses ke talenta vokasi yang siap berkontribusi.\n\nPoliban berkomitmen untuk terus memperluas jejaring kemitraan agar lulusan memiliki daya saing tinggi dan mampu beradaptasi dengan perubahan kebutuhan kerja.",
                'category' => 'Kemitraan',
                'published_at' => '2026-05-02 08:00:00',
                'image' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'slug' => 'workshop-kewirausahaan-mahasiswa-vokasi',
                'title' => 'Workshop Kewirausahaan Dorong Mahasiswa Vokasi Bangun Bisnis Rintisan',
                'excerpt' => 'Kegiatan ini membekali mahasiswa dengan dasar kewirausahaan, validasi ide, dan strategi pengembangan usaha.',
                'content' => "Poliban menyelenggarakan workshop kewirausahaan untuk mendorong minat mahasiswa dalam membangun bisnis rintisan. Kegiatan ini menghadirkan praktisi dan pendamping yang berbagi pengalaman seputar pengembangan ide, validasi produk, dan strategi pemasaran.\n\nPeserta mengikuti sesi praktik untuk menyusun model bisnis sederhana dan menerima umpan balik langsung. Pendekatan ini membantu mahasiswa memahami langkah nyata dalam memulai usaha.\n\nMelalui kegiatan ini, Poliban berharap lahir lebih banyak wirausahawan muda yang inovatif dan mampu menciptakan nilai bagi masyarakat.",
                'category' => 'Kegiatan',
                'published_at' => '2026-04-28 08:00:00',
                'image' => 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'slug' => 'poliban-gelar-kuliah-umum-praktisi-industri-digital',
                'title' => 'Poliban Gelar Kuliah Umum Bersama Praktisi Industri Digital',
                'excerpt' => 'Mahasiswa mendapatkan wawasan langsung mengenai tren teknologi, budaya kerja, dan kompetensi yang dibutuhkan industri digital.',
                'content' => "Politeknik Negeri Banjarmasin menggelar kuliah umum bertema transformasi digital bersama sejumlah praktisi dari industri teknologi. Kegiatan ini diikuti mahasiswa dari berbagai program studi dan berlangsung di aula kampus.\n\nPara narasumber membagikan pengalaman mengenai pengembangan produk digital, kolaborasi tim, serta pentingnya keterampilan komunikasi di dunia kerja. Mahasiswa juga diajak berdiskusi mengenai studi kasus nyata dari industri.\n\nKegiatan ini menjadi bagian dari upaya kampus menghadirkan pembelajaran yang selaras dengan perkembangan teknologi dan kebutuhan pasar kerja.",
                'category' => 'Akademik',
                'published_at' => '2026-04-22 08:00:00',
                'image' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'slug' => 'pameran-produk-mahasiswa-administrasi-bisnis',
                'title' => 'Program Studi Administrasi Bisnis Gelar Pameran Produk Mahasiswa',
                'excerpt' => 'Pameran menampilkan karya dan rencana bisnis mahasiswa sebagai hasil pembelajaran berbasis proyek.',
                'content' => "Program Studi Administrasi Bisnis Politeknik Negeri Banjarmasin menyelenggarakan pameran produk dan rencana bisnis mahasiswa. Berbagai stan menampilkan karya kreatif yang dikembangkan melalui pembelajaran berbasis proyek.\n\nDalam kegiatan ini, mahasiswa mempresentasikan proses riset pasar, perancangan produk, hingga strategi pemasaran kepada pengunjung dan dosen penilai. Umpan balik yang diperoleh menjadi bahan evaluasi untuk pengembangan usaha.\n\nPameran ini diharapkan memperkuat kompetensi kewirausahaan sekaligus membangun kepercayaan diri mahasiswa dalam berkomunikasi dengan calon konsumen.",
                'category' => 'Kegiatan',
                'published_at' => '2026-04-18 08:00:00',
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'slug' => 'poliban-raih-penghargaan-kampus-ramah-lingkungan',
                'title' => 'Poliban Raih Penghargaan Kampus Ramah Lingkungan',
                'excerpt' => 'Penghargaan ini menjadi apresiasi atas program pengelolaan lingkungan dan pengurangan sampah plastik di kampus.',
                'content' => "Politeknik Negeri Banjarmasin menerima penghargaan sebagai kampus ramah lingkungan atas berbagai program keberlanjutan yang dijalankan civitas akademika. Program tersebut mencakup pemilahan sampah, pengurangan plastik sekali pakai, dan penghijauan area kampus.\n\nCapaian ini merupakan hasil kolaborasi mahasiswa, dosen, tenaga kependidikan, serta mitra yang terlibat dalam kegiatan lingkungan. Kampus terus mendorong gaya hidup berkelanjutan melalui pembelajaran dan kegiatan kemahasiswaan.\n\nPenghargaan ini diharapkan menjadi pemacu semangat untuk menghadirkan lingkungan kampus yang sehat, nyaman, dan bertanggung jawab bagi generasi mendatang.",
                'category' => 'Prestasi',
                'published_at' => '2026-04-12 08:00:00',
                'image' => 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'slug' => 'layanan-konsultasi-karier-tracer-study-alumni',
                'title' => 'Layanan Konsultasi Karier dan Tracer Study Dibuka untuk Alumni',
                'excerpt' => 'Alumni dapat memanfaatkan layanan konsultasi karier dan mengisi tracer study untuk mendukung pengembangan lulusan.',
                'content' => "Politeknik Negeri Banjarmasin membuka layanan konsultasi karier dan tracer study bagi alumni. Layanan ini dirancang untuk membantu lulusan memahami peluang kerja, menyiapkan dokumen lamaran, serta merencanakan pengembangan karier.\n\nMelalui tracer study, alumni juga dapat memberikan masukan mengenai relevansi pembelajaran terhadap kebutuhan dunia kerja. Data yang terkumpul akan digunakan untuk evaluasi dan peningkatan kualitas layanan pendidikan.\n\nAlumni diundang untuk memanfaatkan layanan ini secara aktif dan menghubungi pusat karier kampus untuk informasi lebih lanjut.",
                'category' => 'Kampus',
                'published_at' => '2026-04-05 08:00:00',
                'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80',
            ],
        ];

        foreach ($berita as $item) {
            Post::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $adminId,
                    'type' => Post::TYPE_BERITA,
                    'title' => $item['title'],
                    'excerpt' => $item['excerpt'],
                    'content' => $item['content'],
                    'category' => $item['category'],
                    'image' => $item['image'],
                    'status' => Post::STATUS_PUBLISHED,
                    'published_at' => Carbon::parse($item['published_at']),
                ]
            );
        }

        $pengumuman = [
            [
                'slug' => 'jadwal-her-registrasi-semester-genap-2025-2026',
                'title' => 'Jadwal Her-Registrasi Semester Genap 2025/2026',
                'excerpt' => 'Mahasiswa diwajibkan melakukan her-registrasi sesuai jadwal yang ditetapkan oleh bagian akademik.',
                'published_at' => '2026-05-15 08:00:00',
            ],
            [
                'slug' => 'pengumuman-wisuda-periode-juni-2026',
                'title' => 'Pengumuman Wisuda Periode Juni 2026',
                'excerpt' => 'Pendaftaran wisuda dibuka hingga 25 Mei 2026 melalui sistem informasi akademik.',
                'published_at' => '2026-05-10 08:00:00',
            ],
            [
                'slug' => 'pemeliharaan-sistem-informasi-kampus',
                'title' => 'Pemeliharaan Sistem Informasi Kampus',
                'excerpt' => 'Layanan sistem informasi akan mengalami pemeliharaan pada pukul 22.00–24.00 WITA.',
                'published_at' => '2026-05-05 08:00:00',
            ],
        ];

        foreach ($pengumuman as $item) {
            Post::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $adminId,
                    'type' => Post::TYPE_PENGUMUMAN,
                    'title' => $item['title'],
                    'excerpt' => $item['excerpt'],
                    'content' => $item['excerpt'],
                    'category' => 'Pengumuman',
                    'image' => null,
                    'status' => Post::STATUS_PUBLISHED,
                    'published_at' => Carbon::parse($item['published_at']),
                ]
            );
        }
    }

    private function seedStudyPrograms(): void
    {
        $programs = [
            ['slug' => 'teknik-informatika', 'degree' => 'D3', 'name' => 'Teknik Informatika', 'description' => 'Mempersiapkan ahli madya yang kompeten dalam pengembangan perangkat lunak, jaringan, dan sistem informasi.', 'accreditation' => 'B'],
            ['slug' => 'teknik-mesin', 'degree' => 'D3', 'name' => 'Teknik Mesin', 'description' => 'Fokus pada perancangan, perawatan, dan proses manufaktur dengan praktik bengkel intensif.', 'accreditation' => 'B'],
            ['slug' => 'teknik-elektro', 'degree' => 'D3', 'name' => 'Teknik Elektro', 'description' => 'Membekali mahasiswa dengan keterampilan sistem kelistrikan, kontrol, dan otomasi industri.', 'accreditation' => 'B'],
            ['slug' => 'sistem-informasi-kota-cerdas', 'degree' => 'D4', 'name' => 'Sistem Informasi Kota Cerdas', 'description' => 'Mengembangkan solusi digital terapan untuk mendukung layanan dan infrastruktur kota cerdas.', 'accreditation' => 'Baik'],
            ['slug' => 'akuntansi', 'degree' => 'D3', 'name' => 'Akuntansi', 'description' => 'Menyiapkan tenaga terampil di bidang akuntansi, perpajakan, dan pengelolaan keuangan.', 'accreditation' => 'B'],
            ['slug' => 'administrasi-bisnis', 'degree' => 'D3', 'name' => 'Administrasi Bisnis', 'description' => 'Membentuk kompetensi administrasi, layanan bisnis, dan pengelolaan operasional perkantoran modern.', 'accreditation' => 'B'],
        ];

        foreach ($programs as $index => $item) {
            StudyProgram::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'degree' => $item['degree'],
                    'accreditation' => $item['accreditation'],
                    'description' => $item['description'],
                    'image' => null,
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }

    private function seedFacilities(): void
    {
        $facilities = [
            ['slug' => 'laboratorium-komputer', 'name' => 'Laboratorium Komputer', 'description' => 'Ruang praktik dengan perangkat komputer terbaru untuk pemrograman, jaringan, dan desain.', 'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1200&q=80'],
            ['slug' => 'bengkel-teknik-mesin', 'name' => 'Bengkel Teknik Mesin', 'description' => 'Fasilitas praktik manufaktur dan perawatan mesin yang mendukung pembelajaran vokasi.', 'image' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1200&q=80'],
            ['slug' => 'perpustakaan', 'name' => 'Perpustakaan', 'description' => 'Koleksi buku, jurnal, dan ruang baca nyaman untuk mendukung kegiatan akademik.', 'image' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=1200&q=80'],
            ['slug' => 'aula-kampus', 'name' => 'Aula Kampus', 'description' => 'Ruang serbaguna untuk seminar, wisuda, dan kegiatan akademik berskala besar.', 'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80'],
            ['slug' => 'laboratorium-bahasa', 'name' => 'Laboratorium Bahasa', 'description' => 'Mendukung pengembangan kemampuan bahasa asing mahasiswa dengan fasilitas audio-visual.', 'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1200&q=80'],
            ['slug' => 'pusat-kegiatan-mahasiswa', 'name' => 'Pusat Kegiatan Mahasiswa', 'description' => 'Ruang kolaborasi untuk organisasi, kreativitas, dan pengembangan minat bakat mahasiswa.', 'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=80'],
        ];

        foreach ($facilities as $index => $item) {
            Facility::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'image' => $item['image'],
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }

    private function seedHeroSlides(): void
    {
        $slides = [
            [
                'title' => 'Membangun Generasi Vokasi yang Unggul dan Berdaya Saing',
                'eyebrow' => 'Selamat Datang di Poliban',
                'description' => 'Politeknik Negeri Banjarmasin berkomitmen menghadirkan pendidikan vokasi berkualitas untuk masa depan Kalimantan dan Indonesia.',
                'image' => 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1600&q=80',
                'button_text' => 'Jelajahi Program Studi',
                'button_url' => '/program-studi',
            ],
            [
                'title' => 'Fasilitas Lengkap untuk Mendukung Prestasi Mahasiswa',
                'eyebrow' => 'Lingkungan Belajar Modern',
                'description' => 'Laboratorium, bengkel, dan ruang belajar dirancang untuk pengalaman praktik yang relevan dengan dunia industri.',
                'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80',
                'button_text' => 'Lihat Fasilitas',
                'button_url' => '/fasilitas',
            ],
            [
                'title' => 'Informasi Resmi, Kegiatan, dan Prestasi Terbaru Poliban',
                'eyebrow' => 'Kabar Kampus',
                'description' => 'Ikuti berita dan pengumuman terbaru untuk mengetahui perkembangan kampus dan peluang bagi mahasiswa.',
                'image' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=1600&q=80',
                'button_text' => 'Baca Berita',
                'button_url' => '/berita',
            ],
        ];

        foreach ($slides as $index => $item) {
            HeroSlide::query()->updateOrCreate(
                ['title' => $item['title']],
                [
                    'eyebrow' => $item['eyebrow'],
                    'description' => $item['description'],
                    'image' => $item['image'],
                    'button_text' => $item['button_text'],
                    'button_url' => $item['button_url'],
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }

    private function seedTestimonials(): void
    {
        $testimonials = [
            ['name' => 'Nadia Putri', 'role' => 'Alumni Teknik Informatika', 'quote' => 'Pembelajaran praktik di Poliban sangat membantu saya siap bekerja. Dosen dan fasilitasnya mendukung kami untuk berkembang.', 'photo' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=300&q=80'],
            ['name' => 'Rizky Maulana', 'role' => 'Mahasiswa Teknik Mesin', 'quote' => 'Lingkungan belajarnya nyaman dan banyak kesempatan magang. Saya bisa belajar langsung dari kasus nyata industri.', 'photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80'],
            ['name' => 'Dewi Lestari', 'role' => 'Mitra Industri', 'quote' => 'Lulusan Poliban memiliki etos kerja yang baik dan kemampuan teknis yang sesuai kebutuhan perusahaan.', 'photo' => 'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&w=300&q=80'],
        ];

        foreach ($testimonials as $index => $item) {
            Testimonial::query()->updateOrCreate(
                ['name' => $item['name']],
                [
                    'role' => $item['role'],
                    'quote' => $item['quote'],
                    'photo' => $item['photo'],
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }

    private function seedGalleries(): void
    {
        $galleries = [
            ['slug' => 'pembukaan-kegiatan-akademik-semester-genap', 'category' => 'Kegiatan', 'title' => 'Pembukaan Kegiatan Akademik Semester Genap', 'image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=900&q=80'],
            ['slug' => 'praktik-laboratorium-terapan-mahasiswa', 'category' => 'Praktik', 'title' => 'Praktik Laboratorium Terapan Mahasiswa', 'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=900&q=80'],
            ['slug' => 'kuliah-umum-praktisi-industri', 'category' => 'Seminar', 'title' => 'Kuliah Umum Bersama Praktisi Industri', 'image' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=900&q=80'],
            ['slug' => 'workshop-kewirausahaan-mahasiswa-vokasi', 'category' => 'Kemahasiswaan', 'title' => 'Workshop Kewirausahaan Mahasiswa Vokasi', 'image' => 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?auto=format&fit=crop&w=900&q=80'],
            ['slug' => 'penandatanganan-kerja-sama-mitra-industri', 'category' => 'Kemitraan', 'title' => 'Penandatanganan Kerja Sama dengan Mitra Industri', 'image' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=900&q=80'],
            ['slug' => 'penyerahan-penghargaan-kampus-ramah-lingkungan', 'category' => 'Prestasi', 'title' => 'Penyerahan Penghargaan Kampus Ramah Lingkungan', 'image' => 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=900&q=80'],
        ];

        foreach ($galleries as $index => $item) {
            Gallery::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'description' => $item['title'],
                    'image' => $item['image'],
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }

    private function seedSiteLinks(): void
    {
        $links = [
            ['label' => 'SIAKAD', 'url' => '#'],
            ['label' => 'E-Learning', 'url' => '#'],
            ['label' => 'Perpustakaan Digital', 'url' => '#'],
            ['label' => 'PMB Online', 'url' => '#'],
            ['label' => 'Tracer Study', 'url' => '#'],
        ];

        foreach ($links as $index => $item) {
            SiteLink::query()->updateOrCreate(
                ['label' => $item['label']],
                [
                    'url' => $item['url'],
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
