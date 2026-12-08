<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\GameItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class GameItemSeeder extends Seeder
{
    public function run(): void
    {
        $guru = User::where('email', 'guru@gmail.com')->first()
            ?? User::whereHas('role', fn ($q) => $q->where('name', 'guru'))->firstOrFail();

        $chapters = Chapter::orderBy('order')->get()->keyBy('order');

        // Bersihkan item pengganti dari versi seeder 6-bab sebelumnya agar Bab 1-5 kembali ke soal awal.
        $this->restorePreviousBab1To5Items($chapters, $guru->id);

        // Hanya isi slot yang masih "(Belum tersedia)": Tebak Bab 6 (jika kosong) & Kronologi Bab 2, 3, 4, 6 (jika < 2).
        $missingTebakByChapter = [
            6 => [
                [
                    'clue_text' => 'Presiden RI ketiga yang membuka era Reformasi, kebebasan pers, pemilu multipartai 1999, dan otonomi daerah.',
                    'answer' => 'B.J. Habibie',
                ],
                [
                    'clue_text' => 'Presiden RI keempat yang dikenal sebagai Bapak Pluralisme dan memulihkan hak-hak sipil warga Tionghoa di Indonesia.',
                    'answer' => 'Abdurrahman Wahid',
                ],
                [
                    'clue_text' => 'Presiden wanita pertama Republik Indonesia yang mengawal berdirinya KPK, Mahkamah Konstitusi, dan Pemilu langsung 2004.',
                    'answer' => 'Megawati Soekarnoputri',
                ],
            ],
        ];

        foreach ($missingTebakByChapter as $chapterOrder => $items) {
            $chapter = $chapters->get($chapterOrder);
            if (! $chapter) {
                continue;
            }

            if ($chapter->gameItems()->where('game_type', 'tebak')->count() > 0) {
                continue;
            }

            foreach ($items as $item) {
                GameItem::create([
                    'chapter_id' => $chapter->id,
                    'game_type' => 'tebak',
                    'clue_text' => $item['clue_text'],
                    'image_url' => null,
                    'answer' => $item['answer'],
                    'order_no' => null,
                    'created_by' => $guru->id,
                ]);
            }
        }

        $missingKronologiByChapter = [
            2 => [
                [
                    'clue_text' => 'Lahirnya organisasi modern pertama yang menandai Kebangkitan Nasional Indonesia.',
                    'answer' => 'Berdirinya Budi Utomo (20 Mei 1908)',
                    'order_no' => 1,
                ],
                [
                    'clue_text' => 'Tiga Serangkai mendirikan partai politik pertama yang tegas menuntut kemerdekaan Hindia.',
                    'answer' => 'Berdirinya Indische Partij (1912)',
                    'order_no' => 2,
                ],
                [
                    'clue_text' => 'Dewan Rakyat bentukan pemerintah kolonial bersidang pertama kali menjelang akhir Perang Dunia I.',
                    'answer' => 'Sidang Perdana Volksraad (1918)',
                    'order_no' => 3,
                ],
                [
                    'clue_text' => 'Soekarno dan kawan-kawan mendirikan Partai Nasional Indonesia di Bandung.',
                    'answer' => 'Berdirinya PNI (4 Juli 1927)',
                    'order_no' => 4,
                ],
                [
                    'clue_text' => 'Kongres Pemuda II mengikrarkan satu tumpah darah, satu bangsa, dan bahasa Indonesia.',
                    'answer' => 'Ikrar Sumpah Pemuda (28 Oktober 1928)',
                    'order_no' => 5,
                ],
            ],
            3 => [
                [
                    'clue_text' => 'Belanda menyerah tanpa syarat kepada tentara Jepang di Subang, Jawa Barat.',
                    'answer' => 'Perjanjian Kalijati (8 Maret 1942)',
                    'order_no' => 1,
                ],
                [
                    'clue_text' => 'Jepang menyerah tanpa syarat kepada Sekutu dan menimbulkan kekosongan kekuasaan.',
                    'answer' => 'Kapitulasi Jepang kepada Sekutu (15 Agustus 1945)',
                    'order_no' => 2,
                ],
                [
                    'clue_text' => 'Golongan muda mengamankan Soekarno dan Hatta ke Karawang agar segera memproklamasikan kemerdekaan.',
                    'answer' => 'Peristiwa Rengasdengklok (16 Agustus 1945)',
                    'order_no' => 3,
                ],
                [
                    'clue_text' => 'Pembacaan teks Proklamasi Kemerdekaan di Jalan Pegangsaan Timur No. 56 Jakarta.',
                    'answer' => 'Proklamasi Kemerdekaan RI (17 Agustus 1945)',
                    'order_no' => 4,
                ],
                [
                    'clue_text' => 'PPKI mengesahkan UUD 1945 dan memilih Soekarno–Hatta sebagai Presiden dan Wakil Presiden.',
                    'answer' => 'Sidang Pertama PPKI (18 Agustus 1945)',
                    'order_no' => 5,
                ],
            ],
            4 => [
                [
                    'clue_text' => 'Pertempuran heroik rakyat Surabaya melawan ultimatum pasukan Sekutu.',
                    'answer' => 'Pertempuran Surabaya (10 November 1945)',
                    'order_no' => 1,
                ],
                [
                    'clue_text' => 'Belanda mengakui secara de facto wilayah RI meliputi Jawa, Madura, dan Sumatera.',
                    'answer' => 'Perundingan Linggarjati (1946–1947)',
                    'order_no' => 2,
                ],
                [
                    'clue_text' => 'Perundingan di atas kapal perang AS setelah Agresi Militer I yang menetapkan Garis Van Mook.',
                    'answer' => 'Perjanjian Renville (Januari 1948)',
                    'order_no' => 3,
                ],
                [
                    'clue_text' => 'TNI berhasil menduduki Yogyakarta selama 6 jam dan membuka mata dunia atas kekuatan RI.',
                    'answer' => 'Serangan Umum 1 Maret 1949',
                    'order_no' => 4,
                ],
                [
                    'clue_text' => 'Belanda resmi mengakui kedaulatan Indonesia sebagai tindak lanjut Konferensi Meja Bundar.',
                    'answer' => 'Pengakuan Kedaulatan Hasil KMB (27 Desember 1949)',
                    'order_no' => 5,
                ],
            ],
            6 => [
                [
                    'clue_text' => 'Presiden Soekarno memberi mandat pemulihan keamanan kepada Letjen Soeharto di awal transisi Orde Baru.',
                    'answer' => 'Terbitnya Supersemar (11 Maret 1966)',
                    'order_no' => 1,
                ],
                [
                    'clue_text' => 'Berkat program Revolusi Hijau dan Repelita, Indonesia meraih penghargaan FAO dalam pemenuhan pangan.',
                    'answer' => 'Pencapaian Swasembada Beras (1984)',
                    'order_no' => 2,
                ],
                [
                    'clue_text' => 'Presiden Soeharto mengundurkan diri dan digantikan B.J. Habibie menandai lahirnya era demokratisasi.',
                    'answer' => 'Dimulainya Era Reformasi (21 Mei 1998)',
                    'order_no' => 3,
                ],
                [
                    'clue_text' => 'Rakyat Indonesia untuk pertama kalinya memilih Presiden dan Wakil Presiden secara langsung.',
                    'answer' => 'Pemilu Presiden Langsung Pertama (2004)',
                    'order_no' => 4,
                ],
                [
                    'clue_text' => 'Indonesia memimpin forum ekonomi dunia negara-negara utama di Nusa Dua, Bali.',
                    'answer' => 'Presidensi KTT G20 Indonesia di Bali (2022)',
                    'order_no' => 5,
                ],
            ],
        ];

        foreach ($missingKronologiByChapter as $chapterOrder => $items) {
            $chapter = $chapters->get($chapterOrder);
            if (! $chapter) {
                continue;
            }

            if ($chapter->gameItems()->where('game_type', 'kronologi')->count() >= 2) {
                continue;
            }

            foreach ($items as $item) {
                GameItem::create([
                    'chapter_id' => $chapter->id,
                    'game_type' => 'kronologi',
                    'clue_text' => $item['clue_text'],
                    'image_url' => null,
                    'answer' => $item['answer'],
                    'order_no' => $item['order_no'],
                    'created_by' => $guru->id,
                ]);
            }
        }
    }

    private function restorePreviousBab1To5Items($chapters, int $guruId): void
    {
        $overwrittenTebakByChapter = [
            1 => ['Pangeran Diponegoro', 'Cut Nyak Dien'],
            2 => ['Wahidin Sudirohusodo', 'Ki Hajar Dewantara', 'H.O.S. Tjokroaminoto'],
            3 => ['Supriyadi', 'Laksamana Tadashi Maeda', 'Sayuti Melik'],
            4 => ['Bung Tomo', 'Jenderal Soedirman', 'Sjafruddin Prawiranegara'],
            5 => ['Mohammad Hatta', 'Djuanda Kartawidjaja', 'Ali Sastroamidjojo'],
        ];

        $deletedCounts = [];
        foreach ($overwrittenTebakByChapter as $chapterOrder => $answers) {
            if ($chapter = $chapters->get($chapterOrder)) {
                $deletedCounts[$chapterOrder] = GameItem::where('chapter_id', $chapter->id)
                    ->where('game_type', 'tebak')
                    ->whereIn('answer', $answers)
                    ->delete();
            }
        }

        $originalTebakItems = [
            1 => [
                [
                    'clue_text' => 'Pemimpin ekspedisi pertama Belanda yang berlabuh di Banten pada tahun 1596.',
                    'answer' => 'Cornelis de Houtman',
                ],
                [
                    'clue_text' => 'Gubernur Jenderal yang membangun Jalan Raya Pos dari Anyer hingga Panarukan.',
                    'answer' => 'Herman Willem Daendels',
                ],
                [
                    'clue_text' => 'Pengarang buku Max Havelaar dengan nama pena Multatuli yang mengkritik Tanam Paksa.',
                    'answer' => 'Eduard Douwes Dekker',
                ],
            ],
            2 => [
                [
                    'clue_text' => 'Pemimpin perang besar di Jawa tahun 1825–1830 yang dipicu pemasangan patok jalan di tanah makam leluhurnya.',
                    'answer' => 'Pangeran Diponegoro',
                ],
                [
                    'clue_text' => 'Raja Gowa yang dijuluki Ayam Jantan dari Timur karena gigih menentang monopoli VOC.',
                    'answer' => 'Sultan Hasanuddin',
                ],
                [
                    'clue_text' => 'Pahlawan wanita dari Aceh yang melanjutkan perjuangan melawan Belanda setelah gugurnya Teuku Umar.',
                    'answer' => 'Cut Nyak Dien',
                ],
            ],
            3 => [
                [
                    'clue_text' => 'Tokoh penggagas berdirinya organisasi pergerakan modern pertama Budi Utomo.',
                    'answer' => 'Wahidin Sudirohusodo',
                ],
                [
                    'clue_text' => 'Bapak Pendidikan Nasional Indonesia yang mendirikan perguruan Taman Siswa pada tahun 1922.',
                    'answer' => 'Ki Hajar Dewantara',
                ],
            ],
            4 => [
                [
                    'clue_text' => 'Pemimpin pemberontakan tentara PETA di Blitar melawan kekejaman Jepang pada Februari 1945.',
                    'answer' => 'Supriyadi',
                ],
            ],
            5 => [
                [
                    'clue_text' => 'Tokoh yang mengetik naskah Proklamasi Kemerdekaan Indonesia pada dini hari 17 Agustus 1945.',
                    'answer' => 'Sayuti Melik',
                ],
            ],
        ];

        foreach ($originalTebakItems as $chapterOrder => $items) {
            $chapter = $chapters->get($chapterOrder);
            if (! $chapter) {
                continue;
            }

            $wasOverwritten = ($deletedCounts[$chapterOrder] ?? 0) > 0;
            $hasExistingTebak = $chapter->gameItems()->where('game_type', 'tebak')->count() > 0;
            if ($hasExistingTebak && ! $wasOverwritten) {
                continue;
            }

            foreach ($items as $item) {
                GameItem::firstOrCreate(
                    [
                        'chapter_id' => $chapter->id,
                        'game_type' => 'tebak',
                        'answer' => $item['answer'],
                    ],
                    [
                        'clue_text' => $item['clue_text'],
                        'image_url' => null,
                        'order_no' => null,
                        'created_by' => $guruId,
                    ]
                );
            }
        }

        $originalKronologiBab1And5 = [
            1 => [
                'marker' => 'Pembangunan Jalan Raya Pos (1808)',
                'items' => [
                    [
                        'clue_text' => '1453 — Konstantinopel jatuh ke tangan Turki Usmani sehingga jalur dagang darat terputus.',
                        'answer' => 'Jatuhnya Konstantinopel (1453)',
                        'order_no' => 1,
                    ],
                    [
                        'clue_text' => '1511 — Armada Portugis pimpinan Alfonso de Albuquerque menaklukkan Malaka.',
                        'answer' => 'Portugis Menaklukkan Malaka (1511)',
                        'order_no' => 2,
                    ],
                    [
                        'clue_text' => '1596 — Ekspedisi Belanda pimpinan Cornelis de Houtman tiba di Banten.',
                        'answer' => 'Belanda Tiba di Banten (1596)',
                        'order_no' => 3,
                    ],
                    [
                        'clue_text' => '1602 — Serikat dagang Belanda VOC resmi didirikan dengan hak oktroi.',
                        'answer' => 'Berdirinya VOC (1602)',
                        'order_no' => 4,
                    ],
                    [
                        'clue_text' => '1830 — Pemerintah kolonial Hindia Belanda memberlakukan Sistem Tanam Paksa.',
                        'answer' => 'Penerapan Sistem Tanam Paksa (1830)',
                        'order_no' => 5,
                    ],
                ],
            ],
            5 => [
                'marker' => 'Penerbitan Oeang Republik Indonesia / ORI (1946)',
                'items' => [
                    [
                        'clue_text' => '14–15 Agustus 1945 — Jepang menyerah tanpa syarat kepada Sekutu dan golongan muda mendesak proklamasi.',
                        'answer' => 'Jepang Menyerah kepada Sekutu',
                        'order_no' => 1,
                    ],
                    [
                        'clue_text' => '16 Agustus 1945 dini hari — Soekarno dan Hatta diamankan golongan muda ke Rengasdengklok.',
                        'answer' => 'Peristiwa Rengasdengklok',
                        'order_no' => 2,
                    ],
                    [
                        'clue_text' => '16 Agustus 1945 malam — Perumusan naskah proklamasi di rumah Laksamana Maeda.',
                        'answer' => 'Perumusan Teks Proklamasi',
                        'order_no' => 3,
                    ],
                    [
                        'clue_text' => '17 Agustus 1945 — Pembacaan teks Proklamasi Kemerdekaan di Jalan Pegangsaan Timur No. 56.',
                        'answer' => 'Proklamasi Kemerdekaan Indonesia',
                        'order_no' => 4,
                    ],
                    [
                        'clue_text' => '18 Agustus 1945 — PPKI mengesahkan UUD 1945 dan memilih Soekarno-Hatta sebagai Presiden dan Wakil Presiden.',
                        'answer' => 'Sidang Pertama PPKI',
                        'order_no' => 5,
                    ],
                ],
            ],
        ];

        foreach ($originalKronologiBab1And5 as $chapterOrder => $config) {
            $chapter = $chapters->get($chapterOrder);
            if (! $chapter) {
                continue;
            }

            $currentCount = $chapter->gameItems()->where('game_type', 'kronologi')->count();
            $hasOverwrittenData = $chapter->gameItems()
                ->where('game_type', 'kronologi')
                ->where('answer', $config['marker'])
                ->exists();

            if ($currentCount >= 2 && ! $hasOverwrittenData) {
                continue;
            }

            foreach ($config['items'] as $item) {
                GameItem::updateOrCreate(
                    [
                        'chapter_id' => $chapter->id,
                        'game_type' => 'kronologi',
                        'order_no' => $item['order_no'],
                    ],
                    [
                        'clue_text' => $item['clue_text'],
                        'image_url' => null,
                        'answer' => $item['answer'],
                        'created_by' => $guruId,
                    ]
                );
            }
        }
    }
}
