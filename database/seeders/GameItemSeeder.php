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

        // Bersihkan item lama agar tiap bab hanya memiliki 1 mode game unik yang sesuai materinya.
        GameItem::query()->delete();

        $itemsByChapter = [
            // Bab 1: Tebak Tokoh / Peristiwa (5 soal)
            1 => [
                [
                    'game_type' => 'tebak',
                    'clue_text' => 'Pemimpin ekspedisi pertama Belanda dengan empat kapal yang mendarat di Pelabuhan Banten pada Juni 1596.',
                    'answer' => 'Cornelis de Houtman',
                    'order_no' => null,
                ],
                [
                    'game_type' => 'tebak',
                    'clue_text' => 'Pemimpin Kesultanan Ternate yang melanjutkan perjuangan Sultan Hairun hingga berhasil mengusir Portugis dari Ternate pada tahun 1575.',
                    'answer' => 'Sultan Baabullah',
                    'order_no' => null,
                ],
                [
                    'game_type' => 'tebak',
                    'clue_text' => 'Gubernur Jenderal pada masa pengaruh Prancis yang membangun Jalan Raya Pos dari Anyer hingga Panarukan.',
                    'answer' => 'Herman Willem Daendels',
                    'order_no' => null,
                ],
                [
                    'game_type' => 'tebak',
                    'clue_text' => 'Pemimpin Perang Jawa (1825–1830) yang dipicu pemasangan patok jalan di tanah makam leluhurnya di Tegalrejo.',
                    'answer' => 'Pangeran Diponegoro',
                    'order_no' => null,
                ],
                [
                    'game_type' => 'tebak',
                    'clue_text' => 'Pahlawan wanita dari Aceh yang gigih melanjutkan perlawanan bersenjata melawan Belanda setelah gugurnya Teuku Umar.',
                    'answer' => 'Cut Nyak Dien',
                    'order_no' => null,
                ],
            ],

            // Bab 2: Kartu Memori — cocokkan Tokoh dengan Organisasi / Peristiwanya (6 pasangan)
            2 => [
                [
                    'game_type' => 'memori',
                    'answer' => 'dr. Wahidin Sudirohusodo',
                    'clue_text' => 'Penggagas berdirinya organisasi modern pertama Budi Utomo (20 Mei 1908)',
                    'order_no' => null,
                ],
                [
                    'game_type' => 'memori',
                    'answer' => 'H.O.S. Tjokroaminoto',
                    'clue_text' => 'Pemimpin besar Sarekat Islam sekaligus guru politik tokoh pergerakan nasional',
                    'order_no' => null,
                ],
                [
                    'game_type' => 'memori',
                    'answer' => 'Ki Hajar Dewantara',
                    'clue_text' => 'Pendiri perguruan Taman Siswa (1922) dan salah satu anggota Tiga Serangkai',
                    'order_no' => null,
                ],
                [
                    'game_type' => 'memori',
                    'answer' => 'Ir. Soekarno',
                    'clue_text' => 'Pendiri Partai Nasional Indonesia (PNI, 1927) dan penulis pembelaan Indonesia Menggugat',
                    'order_no' => null,
                ],
                [
                    'game_type' => 'memori',
                    'answer' => 'W.R. Supratman',
                    'clue_text' => 'Pencipta lagu kebangsaan Indonesia Raya yang diperdengarkan pada Kongres Pemuda II (1928)',
                    'order_no' => null,
                ],
                [
                    'game_type' => 'memori',
                    'answer' => 'R.A. Kartini',
                    'clue_text' => 'Pelopor emansipasi perempuan pribumi melalui pendidikan dan surat-suratnya',
                    'order_no' => null,
                ],
            ],

            // Bab 3: Susun Kronologi — Pendudukan Jepang, Proklamasi, & Sidang PPKI (5 peristiwa)
            3 => [
                [
                    'game_type' => 'kronologi',
                    'clue_text' => '8 Maret 1942 — Letjen Hein ter Poorten menyerah tanpa syarat kepada Letjen Hitoshi Imamura di Subang, Jawa Barat.',
                    'answer' => 'Perjanjian Kalijati (8 Maret 1942)',
                    'order_no' => 1,
                ],
                [
                    'game_type' => 'kronologi',
                    'clue_text' => '14 Februari 1945 — Shodancho Supriyadi memimpin perlawanan tentara PETA menentang penindasan Jepang.',
                    'answer' => 'Pemberontakan PETA di Blitar (14 Februari 1945)',
                    'order_no' => 2,
                ],
                [
                    'game_type' => 'kronologi',
                    'clue_text' => '16 Agustus 1945 — Golongan muda mengamankan Soekarno dan Hatta ke Karawang agar segera memproklamasikan kemerdekaan.',
                    'answer' => 'Peristiwa Rengasdengklok (16 Agustus 1945)',
                    'order_no' => 3,
                ],
                [
                    'game_type' => 'kronologi',
                    'clue_text' => '17 Agustus 1945 — Pembacaan teks Proklamasi Kemerdekaan di Jalan Pegangsaan Timur No. 56 Jakarta.',
                    'answer' => 'Proklamasi Kemerdekaan RI (17 Agustus 1945)',
                    'order_no' => 4,
                ],
                [
                    'game_type' => 'kronologi',
                    'clue_text' => '18 Agustus 1945 — PPKI mengesahkan UUD 1945 serta memilih Soekarno dan Mohammad Hatta sebagai Presiden dan Wakil Presiden.',
                    'answer' => 'Sidang Pertama PPKI (18 Agustus 1945)',
                    'order_no' => 5,
                ],
            ],

            // Bab 4: Benar atau Salah Cepat — Perjuangan Mempertahankan Kemerdekaan (6 pernyataan)
            4 => [
                [
                    'game_type' => 'benar_salah',
                    'clue_text' => 'Pertempuran 10 November 1945 di Surabaya dipicu ultimatum Sekutu setelah tewasnya Brigadir Jenderal A.W.S. Mallaby.',
                    'answer' => 'Benar',
                    'order_no' => null,
                ],
                [
                    'game_type' => 'benar_salah',
                    'clue_text' => 'Taktik pengepungan rangkap "Supit Urang" pada Pertempuran Ambarawa dipimpin oleh Kolonel A.H. Nasution.',
                    'answer' => 'Salah',
                    'order_no' => null,
                ],
                [
                    'game_type' => 'benar_salah',
                    'clue_text' => 'Dalam Perundingan Linggarjati, Belanda mengakui secara de facto wilayah RI meliputi Jawa, Madura, dan Sumatera.',
                    'answer' => 'Benar',
                    'order_no' => null,
                ],
                [
                    'game_type' => 'benar_salah',
                    'clue_text' => 'Pemerintah Darurat Republik Indonesia (PDRI) di Bukittinggi saat Agresi Militer II dipimpin oleh Sjafruddin Prawiranegara.',
                    'answer' => 'Benar',
                    'order_no' => null,
                ],
                [
                    'game_type' => 'benar_salah',
                    'clue_text' => 'Garis Demarkasi Van Mook yang mempersempit wilayah RI merupakan hasil dari Konferensi Meja Bundar (KMB).',
                    'answer' => 'Salah',
                    'order_no' => null,
                ],
                [
                    'game_type' => 'benar_salah',
                    'clue_text' => 'Pengakuan kedaulatan Indonesia oleh Belanda hasil Konferensi Meja Bundar dilaksanakan pada 27 Desember 1949.',
                    'answer' => 'Benar',
                    'order_no' => null,
                ],
            ],

            // Bab 5: Tebak Petunjuk Bertahap — Masa Perjuangan, Demokrasi Liberal & Terpimpin (5 soal x 3 petunjuk)
            5 => [
                [
                    'game_type' => 'petunjuk_bertahap',
                    'clue_text' => "Kebijakan ekonomi ini diterbitkan pemerintah RI pada Oktober 1946 untuk menggantikan tiga mata uang yang memicu hiperinflasi.\nBerlaku resmi mulai 30 Oktober 1946 sehingga tanggal tersebut diperingati sebagai Hari Keuangan Nasional.\nSingkatannya terdiri atas tiga huruf: ORI.",
                    'answer' => 'Oeang Republik Indonesia',
                    'order_no' => null,
                ],
                [
                    'game_type' => 'petunjuk_bertahap',
                    'clue_text' => "Peristiwa diplomasi besar ini berlangsung pada 18–24 April 1955 pada masa Kabinet Ali Sastroamidjojo I.\nPertemuan 29 negara di Gedung Merdeka Bandung ini melahirkan Dasasila Bandung.\nSering disingkat KAA dan memperkuat politik luar negeri bebas aktif.",
                    'answer' => 'Konferensi Asia-Afrika',
                    'order_no' => null,
                ],
                [
                    'game_type' => 'petunjuk_bertahap',
                    'clue_text' => "Dicetuskan pada 13 Desember 1957 oleh Perdana Menteri Kabinet Karya (kabinet zaken).\nMengubah batas laut teritorial Indonesia dari 3 mil tiap pulau menjadi 12 mil dari garis pangkal kepulauan.\nMenegaskan laut Nusantara sebagai pemersatu wilayah NKRI dan diakui PBB lewat UNCLOS 1982.",
                    'answer' => 'Deklarasi Djuanda',
                    'order_no' => null,
                ],
                [
                    'game_type' => 'petunjuk_bertahap',
                    'clue_text' => "Kebijakan moneter pada 20 Maret 1950 untuk menekan inflasi dan mengisi kas negara.\nDicetuskan oleh Menteri Keuangan Syafruddin Prawiranegara pada masa RIS.\nDilakukan dengan memotong fisik uang kertas nominal Rp5 ke atas menjadi dua bagian.",
                    'answer' => 'Gunting Syafruddin',
                    'order_no' => null,
                ],
                [
                    'game_type' => 'petunjuk_bertahap',
                    'clue_text' => "Dikeluarkan Presiden Soekarno di Istana Merdeka setelah Dewan Konstituante hasil Pemilu 1955 gagal menetapkan dasar negara.\nMenandai berakhirnya masa Demokrasi Liberal (UUDS 1950) dan dimulainya Demokrasi Terpimpin.\nSalah satu isinya membubarkan Konstituante dan memberlakukan kembali UUD 1945 pada 5 Juli 1959.",
                    'answer' => 'Dekrit Presiden 5 Juli 1959',
                    'order_no' => null,
                ],
            ],

            // Bab 6: Susun Kata — Orde Baru & Reformasi (5 kata)
            6 => [
                [
                    'game_type' => 'susun_kata',
                    'clue_text' => 'Surat Perintah 11 Maret 1966 dari Presiden Soekarno kepada Letjen Soeharto untuk memulihkan keamanan.',
                    'answer' => 'SUPERSEMAR',
                    'order_no' => null,
                ],
                [
                    'game_type' => 'susun_kata',
                    'clue_text' => 'Presiden RI kedua yang memimpin masa pemerintahan Orde Baru selama 32 tahun (1968–1998).',
                    'answer' => 'SOEHARTO',
                    'order_no' => null,
                ],
                [
                    'game_type' => 'susun_kata',
                    'clue_text' => 'Era perubahan demokratisasi, otonomi daerah, dan kebebasan pers yang dimulai sejak 21 Mei 1998.',
                    'answer' => 'REFORMASI',
                    'order_no' => null,
                ],
                [
                    'game_type' => 'susun_kata',
                    'clue_text' => 'Presiden RI ketiga yang mengesahkan UU Pers, membuka pemilu multipartai 1999, dan otonomi daerah.',
                    'answer' => 'HABIBIE',
                    'order_no' => null,
                ],
                [
                    'game_type' => 'susun_kata',
                    'clue_text' => 'Presiden wanita pertama Republik Indonesia yang mengawal berdirinya KPK, MK, dan Pemilu langsung 2004.',
                    'answer' => 'MEGAWATI',
                    'order_no' => null,
                ],
            ],
        ];

        foreach ($itemsByChapter as $chapterOrder => $items) {
            $chapter = $chapters->get($chapterOrder);
            if (! $chapter) {
                continue;
            }

            foreach ($items as $item) {
                GameItem::create([
                    'chapter_id' => $chapter->id,
                    'game_type' => $item['game_type'],
                    'clue_text' => $item['clue_text'],
                    'image_url' => null,
                    'answer' => $item['answer'],
                    'order_no' => $item['order_no'],
                    'created_by' => $guru->id,
                ]);
            }
        }
    }
}
