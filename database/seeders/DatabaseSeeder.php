<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\News;
use App\Models\Announcement;
use App\Models\Achievement;
use App\Models\WorkProgram;
use App\Models\Gallery;
use App\Models\Division;
use App\Models\Member;
use App\Models\Period;
use App\Models\VisionMission;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin Users
        User::factory()->create([
            'name' => 'Admin Himapunan',
            'email' => 'admin@himapunan.com',
            'password' => bcrypt('password123')
        ]);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password123')
        ]);

        // Create Visi Misi
        VisionMission::create([
            'vision' => 'Menjadi himpunan mahasiswa yang progresif, inovatif, dan berkomitmen untuk kemajuan akademik dan sosial bersama.',
            'mission' => 'Memberikan wadah bagi mahasiswa untuk berkembang dan belajar.\nMemperkuat ikatan kebersamaan antar mahasiswa.\nMencetak pemimpin masa depan yang berkarakter.\nMewujudkan program kerja yang berdampak positif bagi kampus dan masyarakat.'
        ]);

        // Create Period
        $period = Period::create([
            'name' => '2025/2026',
            'start_year' => 2025,
            'end_year' => 2026,
            'is_active' => true
        ]);

        // Create Divisions with Period
        $divisions = [
            [
                'name' => 'BPH (Badan Pengurus Harian)',
                'description' => 'Pengurus inti yang menjalankan roda organisasi himapunan.',
                'responsibilities' => 'Memimpin, mengarahkan, dan mengkoordinasikan semua kegiatan himapunan.',
                'period_id' => $period->id
            ],
            [
                'name' => 'MPH (Majelis Permusyawaratan Himpunan)',
                'description' => 'Badan tertinggi dalam struktur organisasi Himapunan.',
                'responsibilities' => 'Menetapkan kebijakan umum dan mengawasi jalannya organisasi.',
                'period_id' => $period->id
            ],
            [
                'name' => 'Sarana Prasarana',
                'description' => 'Mengelola sarana dan prasarana organisasi.',
                'responsibilities' => 'Merawat dan mengembangkan fasilitas dan perlengkapan organisasi.',
                'period_id' => $period->id
            ],
            [
                'name' => 'Akademik',
                'description' => 'Menangani program akademik dan pengembangan potensi akademis.',
                'responsibilities' => 'Mengadakan seminar, workshop, dan program bimbingan akademik.',
                'period_id' => $period->id
            ],
            [
                'name' => 'Humas (Hubungan Masyarakat)',
                'description' => 'Mengelola komunikasi eksternal dan publikasi himapunan.',
                'responsibilities' => 'Mengelola media sosial, website, dan publikasi resmi himapunan.',
                'period_id' => $period->id
            ],
            [
                'name' => 'Kreatif',
                'description' => 'Mengelola aspek kreatif dan inovasi dalam kegiatan organisasi.',
                'responsibilities' => 'Mengembangkan ide kreatif untuk berbagai program dan event.',
                'period_id' => $period->id
            ],
            [
                'name' => 'Keuangan',
                'description' => 'Mengelola keuangan dan administrasi himapunan.',
                'responsibilities' => 'Mengelola anggaran, laporan keuangan, dan transparansi finansial.',
                'period_id' => $period->id
            ],
            [
                'name' => 'Acara',
                'description' => 'Mengorganisir kegiatan dan acara-acara himapunan.',
                'responsibilities' => 'Merencanakan dan melaksanakan berbagai kegiatan dan event.',
                'period_id' => $period->id
            ],
            [
                'name' => 'Dokumentasi',
                'description' => 'Mengelola dokumentasi dan arsip kegiatan himapunan.',
                'responsibilities' => 'Mendokumentasikan setiap kegiatan dan menjaga arsip organisasi.',
                'period_id' => $period->id
            ]
        ];

        foreach ($divisions as $division) {
            Division::create($division);
        }

        // Create Members with new structure
        $members = [
            // BPH
            [
                'name' => 'Budi Santoso',
                'position' => 'Ketua Himpunan',
                'position_level' => 'ketua',
                'division_id' => 1,
                'period_id' => $period->id,
                'photo' => null,
                'angkatan' => '2022',
                'bio' => 'Mahasiswa semester 8, visioner, dan berdedikasi tinggi.',
                'contact' => '081234567890',
                'user_id' => 1
            ],
            [
                'name' => 'Siti Nuraini',
                'position' => 'Wakil Ketua',
                'position_level' => 'wakil',
                'division_id' => 1,
                'period_id' => $period->id,
                'photo' => null,
                'angkatan' => '2023',
                'bio' => 'Mahasiswa semester 7, strategis, dan komunikatif.',
                'contact' => '081234567891',
                'user_id' => 1
            ],
            [
                'name' => 'Teguh Wijaya',
                'position' => 'Bendahara Umum',
                'position_level' => 'bendahara',
                'division_id' => 1,
                'period_id' => $period->id,
                'photo' => null,
                'angkatan' => '2023',
                'bio' => 'Ahli dalam pengelolaan keuangan dan administrasi.',
                'contact' => '081234567892',
                'user_id' => 1
            ],
            [
                'name' => 'Eka Pramadhani',
                'position' => 'Sekretaris 1',
                'position_level' => 'sekretaris',
                'division_id' => 1,
                'period_id' => $period->id,
                'photo' => null,
                'angkatan' => '2023',
                'bio' => 'Terampil dalam administrasi dan dokumen organisasi.',
                'contact' => '081234567893',
                'user_id' => 1
            ],
            [
                'name' => 'Riza Fahmi',
                'position' => 'Sekretaris 2',
                'position_level' => 'sekretaris',
                'division_id' => 1,
                'period_id' => $period->id,
                'photo' => null,
                'angkatan' => '2024',
                'bio' => 'Berpengalaman dalam pengelolaan dokumentasi.',
                'contact' => '081234567894',
                'user_id' => 1
            ],
            // MPH
            [
                'name' => 'Prof. Dr. Ahmad Hidayat',
                'position' => 'Ketua MPH',
                'position_level' => 'ketua',
                'division_id' => 2,
                'period_id' => $period->id,
                'photo' => null,
                'angkatan' => '2000',
                'bio' => 'Dosen pembimbing dan mentor organisasi.',
                'contact' => '081234567895',
                'user_id' => 1
            ],
            [
                'name' => 'Anita Kusuma',
                'position' => 'Anggota MPH',
                'position_level' => 'anggota',
                'division_id' => 2,
                'period_id' => $period->id,
                'photo' => null,
                'angkatan' => '2022',
                'bio' => 'Anggota aktif dalam pengambilan kebijakan.',
                'contact' => '081234567896',
                'user_id' => 1
            ],
            // Sarana Prasarana
            [
                'name' => 'Ahmad Firdaus',
                'position' => 'Ketua Sarana Prasarana',
                'position_level' => 'ketua',
                'division_id' => 3,
                'period_id' => $period->id,
                'photo' => null,
                'angkatan' => '2022',
                'bio' => 'Ahli dalam pengelolaan fasilitas dan perawatan.',
                'contact' => '081234567897',
                'user_id' => 1
            ],
            [
                'name' => 'Bambang Setiawan',
                'position' => 'Wakil Sarana Prasarana',
                'position_level' => 'wakil',
                'division_id' => 3,
                'period_id' => $period->id,
                'photo' => null,
                'angkatan' => '2023',
                'bio' => 'Membantu ketua dalam mengelola sarana organisasi.',
                'contact' => '081234567898',
                'user_id' => 1
            ],
            // Akademik
            [
                'name' => 'Dina Rahmawati',
                'position' => 'Ketua Divisi Akademik',
                'position_level' => 'ketua',
                'division_id' => 4,
                'period_id' => $period->id,
                'photo' => null,
                'angkatan' => '2022',
                'bio' => 'Ahli dalam pengembangan akademik dan event seminar.',
                'contact' => '081234567899',
                'user_id' => 1
            ],
            [
                'name' => 'Fajar Gunawan',
                'position' => 'Wakil Akademik',
                'position_level' => 'wakil',
                'division_id' => 4,
                'period_id' => $period->id,
                'photo' => null,
                'angkatan' => '2023',
                'bio' => 'Mendampingi ketua dalam program akademik.',
                'contact' => '081234567800',
                'user_id' => 1
            ],
            // Humas
            [
                'name' => 'Doni Hermawan',
                'position' => 'Ketua Divisi Humas',
                'position_level' => 'ketua',
                'division_id' => 5,
                'period_id' => $period->id,
                'photo' => null,
                'angkatan' => '2022',
                'bio' => 'Expert dalam digital marketing dan komunikasi.',
                'contact' => '081234567801',
                'user_id' => 1
            ],
            [
                'name' => 'Siti Rahayu',
                'position' => 'Wakil Humas',
                'position_level' => 'wakil',
                'division_id' => 5,
                'period_id' => $period->id,
                'photo' => null,
                'angkatan' => '2023',
                'bio' => 'Ahli dalam media dan publikasi organisasi.',
                'contact' => '081234567802',
                'user_id' => 1
            ],
            // Kreatif
            [
                'name' => 'Rino Kristanto',
                'position' => 'Ketua Divisi Kreatif',
                'position_level' => 'ketua',
                'division_id' => 6,
                'period_id' => $period->id,
                'photo' => null,
                'angkatan' => '2023',
                'bio' => 'Bersemangat dalam mengembangkan ide-ide kreatif.',
                'contact' => '081234567803',
                'user_id' => 1
            ],
            [
                'name' => 'Maya Sari',
                'position' => 'Wakil Kreatif',
                'position_level' => 'wakil',
                'division_id' => 6,
                'period_id' => $period->id,
                'photo' => null,
                'angkatan' => '2024',
                'bio' => 'Kreatif dan inovatif dalam berbagai aspek.',
                'contact' => '081234567804',
                'user_id' => 1
            ],
            // Keuangan
            [
                'name' => 'Arif Suryanto',
                'position' => 'Ketua Divisi Keuangan',
                'position_level' => 'ketua',
                'division_id' => 7,
                'period_id' => $period->id,
                'photo' => null,
                'angkatan' => '2022',
                'bio' => 'Profesional dalam manajemen keuangan.',
                'contact' => '081234567805',
                'user_id' => 1
            ],
            // Acara
            [
                'name' => 'Rina Wijaya',
                'position' => 'Ketua Divisi Acara',
                'position_level' => 'ketua',
                'division_id' => 8,
                'period_id' => $period->id,
                'photo' => null,
                'angkatan' => '2023',
                'bio' => 'Berpengalaman dalam mengorganisir berbagai acara.',
                'contact' => '081234567806',
                'user_id' => 1
            ],
            [
                'name' => 'Hendra Pratama',
                'position' => 'Wakil Acara',
                'position_level' => 'wakil',
                'division_id' => 8,
                'period_id' => $period->id,
                'photo' => null,
                'angkatan' => '2023',
                'bio' => 'Membantu koordinasi dan pelaksanaan acara.',
                'contact' => '081234567807',
                'user_id' => 1
            ],
            // Dokumentasi
            [
                'name' => 'Lucia Valentin',
                'position' => 'Ketua Divisi Dokumentasi',
                'position_level' => 'ketua',
                'division_id' => 9,
                'period_id' => $period->id,
                'photo' => null,
                'angkatan' => '2023',
                'bio' => 'Ahli dalam fotografi dan dokumentasi acara.',
                'contact' => '081234567808',
                'user_id' => 1
            ],
            [
                'name' => 'Santo Wijaya',
                'position' => 'Wakil Dokumentasi',
                'position_level' => 'wakil',
                'division_id' => 9,
                'period_id' => $period->id,
                'photo' => null,
                'angkatan' => '2024',
                'bio' => 'Terampil dalam videografi dan editing.',
                'contact' => '081234567809',
                'user_id' => 1
            ]
        ];

        foreach ($members as $member) {
            Member::create($member);
        }

        // Create News
        $newsItems = [
            [
                'title' => 'Peluncuran Program Mentoring Akademik Tahun 2026',
                'content' => 'Himapunan dengan bangga mengumumkan peluncuran program mentoring akademik yang dirancang untuk membantu mahasiswa baru dalam perjalanan akademis mereka. Program ini melibatkan mahasiswa senior berprestasi yang siap memberikan bimbingan.',
                'excerpt' => 'Program mentoring akademik baru diluncurkan untuk membantu mahasiswa baru...',
                'user_id' => 1
            ],
            [
                'title' => 'Seminar "Membangun Karir di Era Digital" Berhasil Diselenggarakan',
                'content' => 'Acara seminar yang diadakan minggu lalu menghadirkan pembicara dari industri teknologi terkemuka. Lebih dari 200 peserta hadir dan antusias mengikuti diskusi tentang peluang karir di era digital.',
                'excerpt' => 'Seminar karir menghadirkan pembicara dari industri teknologi terkemuka...',
                'user_id' => 1
            ],
            [
                'title' => 'Himapunan Raih Penghargaan Organisasi Terbaik Tahun 2025',
                'content' => 'Dalam ajang pemilihan organisasi terbaik se-kampus, Himapunan berhasil meraih penghargaan bergengsi ini. Pencapaian ini adalah hasil dari kerja keras dan dedikasi seluruh pengurus dan anggota sepanjang tahun.',
                'excerpt' => 'Himapunan meraih penghargaan organisasi terbaik tahun 2025...',
                'user_id' => 1
            ]
        ];

        foreach ($newsItems as $news) {
            News::create($news);
        }

        // Create Announcements
        $announcements = [
            [
                'title' => 'Pendaftaran Ketua Divisi Tahun Akademik 2026/2027',
                'content' => 'Pendaftaran calon ketua divisi untuk tahun akademik 2026/2027 telah dibuka. Bagi mahasiswa yang berminat memimpin divisi, segera daftarkan diri Anda di ruang kantor Himapunan. Batas waktu pendaftaran: 30 April 2026.',
                'date' => now(),
                'user_id' => 1
            ],
            [
                'title' => 'Libur Panjang: Kantor Himapunan Tutup Sementara',
                'content' => 'Kantor Himapunan akan ditutup sementara selama libur nasional, dari tanggal 1-5 Mei 2026. Untuk keperluan mendesak, hubungi Ketua Umum melalui nomor yang tersedia di website.',
                'date' => now(),
                'user_id' => 1
            ],
            [
                'title' => 'Rapat Koordinasi BPH Setiap Hari Rabu Pukul 19:00',
                'content' => 'Pengingat untuk semua anggota BPH bahwa rapat koordinasi rutin dilaksanakan setiap hari Rabu pukul 19:00 WIB di ruang kantor Himapunan. Kehadiran wajib bagi semua anggota.',
                'date' => now(),
                'user_id' => 1
            ]
        ];

        foreach ($announcements as $announcement) {
            Announcement::create($announcement);
        }

        // Create Achievements
        $achievements = [
            [
                'title' => 'Juara 1 Kompetisi Akademik Antar Kampus',
                'description' => 'Tim Himapunan berhasil memenangkan kompetisi akademik yang diikuti oleh 15 universitas. Prestasi ini membuktikan komitmen kami terhadap keunggulan akademik.',
                'year' => 2025
            ],
            [
                'title' => 'Program CSR "Pendidikan untuk Negeri" Menjangkau 500 Anak',
                'description' => 'Program CSR yang kami jalankan berhasil memberikan beasiswa kepada 500 anak kurang mampu. Ini adalah kontribusi nyata Himapunan untuk pendidikan berkualitas.',
                'year' => 2025
            ],
            [
                'title' => 'Penghargaan Mahasiswa Berprestasi Kategori Organisasi',
                'description' => 'Lima anggota Himapunan berhasil meraih penghargaan mahasiswa berprestasi dalam kategori organisasi. Pengakuan ini memotivasi kami untuk terus berkembang.',
                'year' => 2024
            ]
        ];

        foreach ($achievements as $achievement) {
            Achievement::create($achievement);
        }

        // Create Work Programs
        $programs = [
            [
                'name' => 'Seminar Pengembangan Skill',
                'description' => 'Serangkaian seminar tentang pengembangan skill profesional untuk mahasiswa, mencakup leadership, public speaking, dan digital marketing.',
                'start_date' => '2026-04-15',
                'end_date' => '2026-06-15',
                'user_id' => 1
            ],
            [
                'name' => 'Program Magang Bersama Industri',
                'description' => 'Memfasilitasi mahasiswa untuk mendapatkan pengalaman magang di perusahaan-perusahaan terkemuka.',
                'start_date' => '2026-05-01',
                'end_date' => '2026-07-31',
                'user_id' => 1
            ],
            [
                'name' => 'Bakti Sosial Pendidikan Anak Negeri',
                'description' => 'Program pemberian beasiswa dan pelatihan untuk anak-anak kurang mampu di daerah terpencil.',
                'start_date' => '2026-06-01',
                'end_date' => '2026-12-31',
                'user_id' => 1
            ],
            [
                'name' => 'Gathering Tahunan Himapunan',
                'description' => 'Acara gathering untuk mempererat silaturahmi antar anggota Himapunan dan merayakan pencapaian bersama.',
                'start_date' => '2026-07-10',
                'end_date' => '2026-07-12',
                'user_id' => 1
            ]
        ];

        foreach ($programs as $program) {
            WorkProgram::create($program);
        }

        // Create Gallery (tanpa image untuk seeder)
        $galleries = [
            [
                'title' => 'Seminar Karir 2026',
                'description' => 'Dokumentasi seminar karir di era digital dengan lebih dari 200 peserta.',
                'image' => 'galleries/sample1.jpg',
                'date' => now()->subMonth(),
                'user_id' => 1
            ],
            [
                'title' => 'Gathering Anggota Himapunan',
                'description' => 'Kebersamaan anggota Himapunan dalam acara gathering akhir tahun.',
                'image' => 'galleries/sample2.jpg',
                'date' => now()->subMonths(2),
                'user_id' => 1
            ],
            [
                'title' => 'Kegiatan Bakti Sosial',
                'description' => 'Program CSR "Pendidikan untuk Negeri" memberikan dampak positif bagi komunitas.',
                'image' => 'galleries/sample3.jpg',
                'date' => now()->subMonths(3),
                'user_id' => 1
            ]
        ];

        foreach ($galleries as $gallery) {
            Gallery::create($gallery);
        }

        $this->command->info('Database seeding completed successfully with new organizational structure!');
    }
}

