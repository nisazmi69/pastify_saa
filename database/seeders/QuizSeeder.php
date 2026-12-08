<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        $guru = User::where('email', 'guru@gmail.com')->firstOrFail();
        $chapters = Chapter::orderBy('order')->get()->keyBy('order');

        // Perbarui judul kuis Bab 1 lama jika sudah ada agar riwayat percobaan siswa tetap aman
        Quiz::where('title', 'Kuis Bab 1: Kolonialisme dan Imperialisme di Indonesia')
            ->update(['title' => 'Kuis Bab 1: Kolonisasi dan Perlawanan Bangsa Indonesia']);

        $quizzesData = [
            [
                'chapter_order' => 1,
                'title' => 'Kuis Bab 1: Kolonisasi dan Perlawanan Bangsa Indonesia',
                'duration_min' => 15,
                'questions' => [
                    [
                        'question_text' => 'Peristiwa besar di Eropa pada tahun 1453 yang mendorong bangsa Barat mencari jalur pelayaran langsung ke dunia Timur adalah...',
                        'option_a' => 'Meletusnya Revolusi Industri di Inggris',
                        'option_b' => 'Jatuhnya Konstantinopel ke tangan Turki Usmani',
                        'option_c' => 'Terjadinya Perang Salib pertama',
                        'option_d' => 'Ditandatanganinya Perjanjian Tordesillas',
                        'option_e' => 'Ditemukannya mesin uap oleh James Watt',
                        'correct_answer' => 'B',
                        'explanation' => 'Jatuhnya Konstantinopel ke tangan Turki Usmani (1453) menutup akses jalur dagang darat rempah-rempah ke Eropa sehingga bangsa Barat mencari jalur laut langsung ke Nusantara.',
                    ],
                    [
                        'question_text' => 'Semboyan 3G yang menjadi pendorong utama penjelajahan samudra bangsa Barat terdiri atas...',
                        'option_a' => 'Gold, Gospel, Glory',
                        'option_b' => 'Gold, Government, Glory',
                        'option_c' => 'Grace, Gospel, Glory',
                        'option_d' => 'Gold, Gospel, Geography',
                        'option_e' => 'Globe, Gospel, Glory',
                        'correct_answer' => 'A',
                        'explanation' => 'Semboyan 3G adalah Gold (mencari kekayaan), Gospel (menyebarkan agama), dan Glory (mencapai kejayaan).',
                    ],
                    [
                        'question_text' => 'Ekspedisi pertama bangsa Belanda yang berhasil mendarat di Pelabuhan Banten pada tahun 1596 dipimpin oleh...',
                        'option_a' => 'Jan Pieterszoon Coen',
                        'option_b' => 'Pieter Both',
                        'option_c' => 'Cornelis de Houtman',
                        'option_d' => 'Jacob van Neck',
                        'option_e' => 'Herman Willem Daendels',
                        'correct_answer' => 'C',
                        'explanation' => 'Cornelis de Houtman memimpin armada pertama Belanda yang berlabuh di Banten pada Juni 1596.',
                    ],
                    [
                        'question_text' => 'Vereenigde Oostindische Compagnie (VOC) didirikan oleh pemerintah Belanda pada tanggal...',
                        'option_a' => '20 Mei 1908',
                        'option_b' => '20 Maret 1602',
                        'option_c' => '17 Agustus 1605',
                        'option_d' => '31 Desember 1799',
                        'option_e' => '18 September 1811',
                        'correct_answer' => 'B',
                        'explanation' => 'VOC berdiri pada 20 Maret 1602 atas usulan Johan van Oldenbarnevelt untuk menghindari persaingan antarpedagang Belanda.',
                    ],
                    [
                        'question_text' => 'Hak istimewa yang dimiliki VOC untuk membentuk tentara, mencetak uang, dan membuat perjanjian dengan raja-raja setempat disebut hak...',
                        'option_a' => 'Veto',
                        'option_b' => 'Prerogatif',
                        'option_c' => 'Oktroi',
                        'option_d' => 'Imunitas',
                        'option_e' => 'Ekstirpasi',
                        'correct_answer' => 'C',
                        'explanation' => 'Hak Oktroi adalah hak istimewa dari Staten Generaal Belanda yang menjadikan VOC bertindak layaknya sebuah negara.',
                    ],
                    [
                        'question_text' => 'Pasca-VOC, Gubernur Jenderal yang ditugaskan mempertahankan Jawa dari ancaman Inggris serta membangun Jalan Raya Pos Anyer–Panarukan adalah...',
                        'option_a' => 'Herman Willem Daendels',
                        'option_b' => 'Thomas Stamford Raffles',
                        'option_c' => 'Jan Willem Janssens',
                        'option_d' => 'Johannes van den Bosch',
                        'option_e' => 'Godert van der Capellen',
                        'correct_answer' => 'A',
                        'explanation' => 'H.W. Daendels memerintah pada 1808–1811 di bawah pengaruh Prancis/Kerajaan Hollandia dan membangun Jalan Raya Pos.',
                    ],
                    [
                        'question_text' => 'Penyerahan kekuasaan Hindia Belanda dari pihak Belanda kepada Inggris pada 18 September 1811 ditandai oleh...',
                        'option_a' => 'Konvensi London',
                        'option_b' => 'Perjanjian Bongaya',
                        'option_c' => 'Kapitulasi Tuntang',
                        'option_d' => 'Perjanjian Saragosa',
                        'option_e' => 'Plakat Panjang',
                        'correct_answer' => 'C',
                        'explanation' => 'Jan Willem Janssens menyerah kepada Inggris melalui Kapitulasi Tuntang pada 18 September 1811.',
                    ],
                    [
                        'question_text' => 'Sistem Tanam Paksa (Cultuurstelsel) yang mewajibkan petani menyisihkan sebagian tanah untuk tanaman ekspor diperkenalkan pada 1830 oleh...',
                        'option_a' => 'Herman Willem Daendels',
                        'option_b' => 'Thomas Stamford Raffles',
                        'option_c' => 'Johannes van den Bosch',
                        'option_d' => 'Conrad Theodor van Deventer',
                        'option_e' => 'Eduard Douwes Dekker',
                        'correct_answer' => 'C',
                        'explanation' => 'Johannes van den Bosch menerapkan Cultuurstelsel sejak 1830 untuk mengisi kas negara Belanda.',
                    ],
                    [
                        'question_text' => 'Strategi yang diterapkan Jenderal de Kock untuk mempersempit ruang gerak pasukan Pangeran Diponegoro dalam Perang Jawa (1825–1830) adalah...',
                        'option_a' => 'Pelayaran Hongi',
                        'option_b' => 'Benteng Stelsel',
                        'option_c' => 'Poenale Sanctie',
                        'option_d' => 'Landrent System',
                        'option_e' => 'Cultuurprocenten',
                        'correct_answer' => 'B',
                        'explanation' => 'Benteng Stelsel membangun jaringan benteng di setiap wilayah yang direbut guna memutus hubungan dan pasokan pasukan gerilya Diponegoro.',
                    ],
                    [
                        'question_text' => 'Revolusi besar di Eropa yang meruntuhkan monarki absolut dengan semboyan "Liberté, Égalité, Fraternité" dan menginspirasi paham demokrasi adalah...',
                        'option_a' => 'Revolusi Industri',
                        'option_b' => 'Revolusi Prancis',
                        'option_c' => 'Revolusi Amerika',
                        'option_d' => 'Revolusi Rusia',
                        'option_e' => 'Revolusi Tiongkok',
                        'correct_answer' => 'B',
                        'explanation' => 'Revolusi Prancis (1789) menyebarkan nilai kebebasan, persamaan, dan persaudaraan yang turut memengaruhi pemikiran kebangsaan kaum terpelajar Indonesia.',
                    ],
                ],
            ],
            [
                'chapter_order' => 2,
                'title' => 'Kuis Bab 2: Pergerakan Nasional dan Pengaruh Kolonialisme',
                'duration_min' => 10,
                'questions' => [
                    [
                        'question_text' => 'Organisasi modern pertama yang berdiri pada 20 Mei 1908 dan menjadi tonggak Hari Kebangkitan Nasional adalah...',
                        'option_a' => 'Sarekat Islam',
                        'option_b' => 'Indische Partij',
                        'option_c' => 'Budi Utomo',
                        'option_d' => 'Perhimpunan Indonesia',
                        'option_e' => 'Partai Nasional Indonesia',
                        'correct_answer' => 'C',
                        'explanation' => 'Budi Utomo didirikan 20 Mei 1908 oleh dr. Sutomo dan mahasiswa STOVIA atas gagasan dr. Wahidin Sudirohusodo.',
                    ],
                    [
                        'question_text' => 'Tiga Serangkai pendiri Indische Partij (1912) sebagai partai politik pertama yang tegas menuntut kemerdekaan Hindia terdiri atas...',
                        'option_a' => 'Soekarno, Hatta, Sjahrir',
                        'option_b' => 'Douwes Dekker (Setiabudi), Tjipto Mangunkusumo, Ki Hajar Dewantara',
                        'option_c' => 'H. Samanhudi, H.O.S. Tjokroaminoto, Agus Salim',
                        'option_d' => 'Sutomo, Wahidin Sudirohusodo, Gunawan Mangunkusumo',
                        'option_e' => 'Moh. Yamin, Sugondo Djojopuspito, W.R. Supratman',
                        'correct_answer' => 'B',
                        'explanation' => 'Indische Partij didirikan 25 Desember 1912 oleh Tiga Serangkai: E.F.E. Douwes Dekker (Danudirdja Setiabudi), dr. Tjipto Mangunkusumo, dan Suwardi Suryaningrat (Ki Hajar Dewantara).',
                    ],
                    [
                        'question_text' => 'Berdasarkan Pasal 163 Indische Staatsregeling, pemerintah kolonial Hindia Belanda membagi penduduk ke dalam tiga golongan hukum, yaitu...',
                        'option_a' => 'Bangsawan, Ulama, dan Rakyat Jelata',
                        'option_b' => 'Eropa, Timur Asing, dan Pribumi (Inlander)',
                        'option_c' => 'Pengusaha, Petani, dan Buruh',
                        'option_d' => 'Belanda, Inggris, dan Nusantara',
                        'option_e' => 'Sipil, Militer, dan Rohaniwan',
                        'correct_answer' => 'B',
                        'explanation' => 'Hukum kolonial membagi penduduk menjadi tiga golongan rasial: Eropa (golongan atas), Timur Asing (menengah), dan Pribumi (bawah).',
                    ],
                    [
                        'question_text' => 'Puncak ikrar persatuan pemuda Indonesia "satu tumpah darah, satu bangsa, dan menjunjung bahasa persatuan bahasa Indonesia" lahir pada...',
                        'option_a' => 'Kongres Pemuda I tahun 1926',
                        'option_b' => 'Kongres Pemuda II tanggal 28 Oktober 1928',
                        'option_c' => 'Pembentukan GAPI tahun 1939',
                        'option_d' => 'Sidang perdana Volksraad 1918',
                        'option_e' => 'Pendirian Taman Siswa tahun 1922',
                        'correct_answer' => 'B',
                        'explanation' => 'Sumpah Pemuda diikrarkan pada penutupan Kongres Pemuda II tanggal 28 Oktober 1928 di Jakarta.',
                    ],
                    [
                        'question_text' => 'Janji Gubernur Jenderal Van Limburg Stirum pada akhir Perang Dunia I (1918) untuk memperluas otonomi Hindia Belanda dikenal dengan nama...',
                        'option_a' => 'Trilogi Van Deventer',
                        'option_b' => 'Janji November (Novemberbelofte)',
                        'option_c' => 'Petisi Soetardjo',
                        'option_d' => 'Indonesia Berparlemen',
                        'option_e' => 'Piagam Atlantik',
                        'correct_answer' => 'B',
                        'explanation' => 'Janji November disampaikan pada November 1918 saat situasi politik Eropa memanas di akhir Perang Dunia I, namun kemudian tidak ditepati sepenuhnya.',
                    ],
                ],
            ],
            [
                'chapter_order' => 3,
                'title' => 'Kuis Bab 3: Pendudukan Jepang, Proklamasi, dan Pemerintahan Awal',
                'duration_min' => 10,
                'questions' => [
                    [
                        'question_text' => 'Pemerintah Hindia Belanda resmi menyerah tanpa syarat kepada tentara Jepang pada 8 Maret 1942 melalui...',
                        'option_a' => 'Kapitulasi Tuntang',
                        'option_b' => 'Perjanjian Kalijati',
                        'option_c' => 'Perjanjian Renville',
                        'option_d' => 'Konvensi London',
                        'option_e' => 'Deklarasi Potsdam',
                        'correct_answer' => 'B',
                        'explanation' => 'Letjen Hein ter Poorten menyerah kepada Letjen Hitoshi Imamura melalui Perjanjian Kalijati di Subang, 8 Maret 1942.',
                    ],
                    [
                        'question_text' => 'Tujuan utama golongan muda membawa Soekarno dan Mohammad Hatta ke Rengasdengklok pada 16 Agustus 1945 adalah...',
                        'option_a' => 'Menghindari serangan pasukan Sekutu di Jakarta',
                        'option_b' => 'Menjauhkan keduanya dari pengaruh Jepang agar segera memproklamasikan kemerdekaan',
                        'option_c' => 'Mengadakan sidang PPKI pertama secara rahasia',
                        'option_d' => 'Menunggu kedatangan Marsekal Terauchi dari Dalat',
                        'option_e' => 'Menyusun struktur 8 provinsi dan 12 kementerian',
                        'correct_answer' => 'B',
                        'explanation' => 'Golongan muda ingin proklamasi dilakukan mandiri tanpa campur tangan atau kesan hadiah dari Jepang/PPKI.',
                    ],
                    [
                        'question_text' => 'Perwira Angkatan Laut Jepang yang meminjamkan rumahnya di Jalan Imam Bonjol No. 1 Jakarta untuk merumuskan naskah Proklamasi adalah...',
                        'option_a' => 'Letjen Hitoshi Imamura',
                        'option_b' => 'Laksamana Muda Tadashi Maeda',
                        'option_c' => 'Marsekal Hisaichi Terauchi',
                        'option_d' => 'Jenderal Kumakichi Harada',
                        'option_e' => 'Laksamana Takeo Kurita',
                        'correct_answer' => 'B',
                        'explanation' => 'Laksamana Muda Tadashi Maeda menjamin keamanan perumusan teks proklamasi di kediamannya pada malam 16 Agustus 1945.',
                    ],
                    [
                        'question_text' => 'Hasil utama Sidang PPKI Pertama pada tanggal 18 Agustus 1945 adalah...',
                        'option_a' => 'Membentuk 8 provinsi dan 12 kementerian',
                        'option_b' => 'Membentuk KNIP dan Badan Keamanan Rakyat (BKR)',
                        'option_c' => 'Mengesahkan UUD 1945 serta memilih Presiden Soekarno dan Wakil Presiden Mohammad Hatta',
                        'option_d' => 'Mengeluarkan Maklumat Partai Politik',
                        'option_e' => 'Membentuk Tentara Keamanan Rakyat (TKR)',
                        'correct_answer' => 'C',
                        'explanation' => 'Sidang PPKI 18 Agustus 1945 mengesahkan UUD 1945, memilih Soekarno–Hatta sebagai Presiden dan Wakil Presiden, serta membentuk Komite Nasional sementara.',
                    ],
                    [
                        'question_text' => 'Perubahan sistem kabinet presidensial menjadi kabinet parlementer pada 14 November 1945 menempatkan Perdana Menteri pertama RI, yaitu...',
                        'option_a' => 'Amir Sjarifuddin',
                        'option_b' => 'Sutan Sjahrir',
                        'option_c' => 'Mohammad Natsir',
                        'option_d' => 'Ali Sastroamidjojo',
                        'option_e' => 'Mohammad Hatta',
                        'correct_answer' => 'B',
                        'explanation' => 'Kabinet parlementer pertama dipimpin oleh Perdana Menteri Sutan Sjahrir (Kabinet Sjahrir I).',
                    ],
                ],
            ],
            [
                'chapter_order' => 4,
                'title' => 'Kuis Bab 4: Mempertahankan Kemerdekaan dan Integritas NKRI',
                'duration_min' => 10,
                'questions' => [
                    [
                        'question_text' => 'Strategi pengepungan rangkap yang dipimpin Kolonel Soedirman hingga berhasil mengusir Sekutu pada 15 Desember 1945 di Ambarawa disebut...',
                        'option_a' => 'Benteng Stelsel',
                        'option_b' => 'Supit Urang',
                        'option_c' => 'Bumi Hangus',
                        'option_d' => 'Pagar Betis',
                        'option_e' => 'Gerilya Semesta',
                        'correct_answer' => 'B',
                        'explanation' => 'Taktik Supit Urang mengepung musuh dari dua sisi hingga memaksa Sekutu mundur dari Ambarawa ke Semarang.',
                    ],
                    [
                        'question_text' => 'Dalam upaya diplomasi, Belanda mengakui secara de facto wilayah RI meliputi Jawa, Madura, dan Sumatera merupakan hasil perundingan...',
                        'option_a' => 'Renville',
                        'option_b' => 'Linggarjati',
                        'option_c' => 'Roem–Royen',
                        'option_d' => 'Konferensi Meja Bundar',
                        'option_e' => 'Hooge Veluwe',
                        'correct_answer' => 'B',
                        'explanation' => 'Perundingan Linggarjati (November 1946, ditandatangani Maret 1947) mengakui kekuasaan de facto RI atas Jawa, Madura, dan Sumatera.',
                    ],
                    [
                        'question_text' => 'Ketika Presiden Soekarno dan Wakil Presiden Hatta ditawan Belanda saat Agresi Militer II (19 Desember 1948), pemerintah darurat (PDRI) dibentuk di Bukittinggi dipimpin oleh...',
                        'option_a' => 'Sutan Sjahrir',
                        'option_b' => 'Sjafruddin Prawiranegara',
                        'option_c' => 'Amir Sjarifuddin',
                        'option_d' => 'H. Agus Salim',
                        'option_e' => 'Moh. Roem',
                        'correct_answer' => 'B',
                        'explanation' => 'Sjafruddin Prawiranegara memimpin PDRI di Sumatera Barat agar pemerintahan RI tetap berjalan sah.',
                    ],
                    [
                        'question_text' => 'Penyerahan dan pengakuan kedaulatan Indonesia oleh Belanda sebagai hasil Konferensi Meja Bundar (KMB) resmi dilaksanakan pada tanggal...',
                        'option_a' => '17 Agustus 1945',
                        'option_b' => '1 Maret 1949',
                        'option_c' => '2 November 1949',
                        'option_d' => '27 Desember 1949',
                        'option_e' => '17 Agustus 1950',
                        'correct_answer' => 'D',
                        'explanation' => 'Penandatanganan pengakuan kedaulatan berlangsung serentak di Amsterdam dan Jakarta pada 27 Desember 1949.',
                    ],
                    [
                        'question_text' => 'Pemberontakan DI/TII di Aceh yang dipimpin Teungku Daud Beureueh pada akhirnya berhasil diselesaikan secara damai pada 1962 melalui...',
                        'option_a' => 'Operasi Pagar Betis',
                        'option_b' => 'Operasi 17 Agustus',
                        'option_c' => 'Musyawarah Kerukunan Rakyat Aceh dan status Daerah Istimewa',
                        'option_d' => 'Perjanjian Renville',
                        'option_e' => 'Ultimatum Kolonel Alex Kawilarang',
                        'correct_answer' => 'C',
                        'explanation' => 'Konflik DI/TII Aceh diselesaikan lewat jalur musyawarah (Musyawarah Kerukunan Rakyat Aceh, Desember 1962) dan pengakuan status Daerah Istimewa Aceh.',
                    ],
                ],
            ],
            [
                'chapter_order' => 5,
                'title' => 'Kuis Bab 5: Politik & Ekonomi 1945–1965 serta Perang Dingin',
                'duration_min' => 10,
                'questions' => [
                    [
                        'question_text' => 'Upaya pemerintah RI pada masa perjuangan (1946) untuk mengatasi hiperinflasi akibat beredarnya tiga mata uang asing adalah menerbitkan...',
                        'option_a' => 'Gunting Syafruddin',
                        'option_b' => 'Oeang Republik Indonesia (ORI)',
                        'option_c' => 'Program Benteng',
                        'option_d' => 'Deklarasi Ekonomi',
                        'option_e' => 'Sanering 1965',
                        'correct_answer' => 'B',
                        'explanation' => 'ORI resmi diberlakukan pada 30 Oktober 1946 sebagai mata uang nasional pertama Republik Indonesia.',
                    ],
                    [
                        'question_text' => 'Kabinet pada masa Demokrasi Liberal yang sukses menyelenggarakan Pemilihan Umum Pertama tahun 1955 adalah...',
                        'option_a' => 'Kabinet Natsir',
                        'option_b' => 'Kabinet Ali Sastroamidjojo I',
                        'option_c' => 'Kabinet Burhanuddin Harahap',
                        'option_d' => 'Kabinet Wilopo',
                        'option_e' => 'Kabinet Djuanda',
                        'correct_answer' => 'C',
                        'explanation' => 'Pemilu pertama tahun 1955 (untuk DPR dan Konstituante) terlaksana pada masa Kabinet Burhanuddin Harahap.',
                    ],
                    [
                        'question_text' => 'Deklarasi tanggal 13 Desember 1957 yang menegaskan laut di antara pulau-pulau Indonesia merupakan satu kesatuan wilayah laut teritorial NKRI adalah...',
                        'option_a' => 'Dekrit Presiden',
                        'option_b' => 'Deklarasi Djuanda',
                        'option_c' => 'Dasasila Bandung',
                        'option_d' => 'Deklarasi Bangkok',
                        'option_e' => 'Deklarasi Ekonomi',
                        'correct_answer' => 'B',
                        'explanation' => 'Deklarasi Djuanda (13 Desember 1957) menjadi landasan hukum konsep Negara Kepulauan / Wawasan Nusantara.',
                    ],
                    [
                        'question_text' => 'Kebuntuan Dewan Konstituante hasil Pemilu 1955 berakhir dan menandai dimulainya Demokrasi Terpimpin melalui...',
                        'option_a' => 'Supersemar 11 Maret 1966',
                        'option_b' => 'Dekrit Presiden 5 Juli 1959',
                        'option_c' => 'Maklumat Wakil Presiden No. X',
                        'option_d' => 'Trikora 19 Desember 1961',
                        'option_e' => 'Persetujuan New York 1962',
                        'correct_answer' => 'B',
                        'explanation' => 'Dekrit Presiden 5 Juli 1959 membubarkan Konstituante dan memberlakukan kembali UUD 1945.',
                    ],
                    [
                        'question_text' => 'Pidato Mohammad Hatta tahun 1948 yang merumuskan prinsip politik luar negeri bebas aktif Indonesia di tengah Perang Dingin berjudul...',
                        'option_a' => 'Indonesia Menggugat',
                        'option_b' => 'Penemuan Kembali Revolusi Kita',
                        'option_c' => 'Mendayung di Antara Dua Karang',
                        'option_d' => 'Membangun Dunia Kembali',
                        'option_e' => 'Trisakti Bangsa',
                        'correct_answer' => 'C',
                        'explanation' => 'Pidato "Mendayung di Antara Dua Karang" (2 September 1948) menegaskan Indonesia tidak memihak Blok Barat maupun Blok Timur.',
                    ],
                ],
            ],
            [
                'chapter_order' => 6,
                'title' => 'Kuis Bab 6: Orde Baru, Reformasi, dan Indonesia Abad ke-21',
                'duration_min' => 10,
                'questions' => [
                    [
                        'question_text' => 'Gelombang demonstrasi mahasiswa awal 1966 mengajukan Tiga Tuntutan Rakyat (Tritura) yang berisi...',
                        'option_a' => 'Amandemen UUD 1945, hapus Dwifungsi ABRI, otonomi daerah',
                        'option_b' => 'Bubarkan PKI, bersihkan kabinet dari unsur G30S/PKI, dan turunkan harga barang',
                        'option_c' => 'Adili Soeharto, bubarkan DPR, dan laksanakan pemilu langsung',
                        'option_d' => 'Kembali ke UUDS 1950, keluar dari PBB, dan hentikan impor',
                        'option_e' => 'Pembentukan KPK, Mahkamah Konstitusi, dan kebebasan pers',
                        'correct_answer' => 'B',
                        'explanation' => 'Tritura (1966) menuntut pembubaran PKI, pembersihan Kabinet Dwikora dari unsur G30S/PKI, serta penurunan harga kebutuhan pokok.',
                    ],
                    [
                        'question_text' => 'Kebijakan penyederhanaan (fusi) partai politik pada masa Orde Baru tahun 1973 menghasilkan kontestan pemilu berupa...',
                        'option_a' => 'PNI, Masyumi, dan NU',
                        'option_b' => 'PPP, PDI, dan Golongan Karya (Golkar)',
                        'option_c' => '48 partai politik nasional',
                        'option_d' => 'PKI, PNI, dan Masyumi',
                        'option_e' => 'PDI-P, Partai Demokrat, dan Golkar',
                        'correct_answer' => 'B',
                        'explanation' => 'Pada 1973 partai politik difusikan menjadi PPP dan PDI, ditambah Golkar sebagai kekuatan sosial-politik.',
                    ],
                    [
                        'question_text' => 'Keberhasilan Revolusi Hijau pada masa Orde Baru menjadikan Indonesia meraih penghargaan FAO karena mencapai swasembada beras pada tahun...',
                        'option_a' => '1969',
                        'option_b' => '1973',
                        'option_c' => '1984',
                        'option_d' => '1997',
                        'option_e' => '1998',
                        'correct_answer' => 'C',
                        'explanation' => 'Indonesia mencapai swasembada beras pada tahun 1984 melalui program Bimas, Inmas, perbaikan irigasi, dan penggunaan bibit unggul.',
                    ],
                    [
                        'question_text' => 'Pemilihan Umum Presiden dan Wakil Presiden secara langsung pertama oleh rakyat Indonesia berlangsung pada era Reformasi tahun...',
                        'option_a' => '1999',
                        'option_b' => '2001',
                        'option_c' => '2004',
                        'option_d' => '2009',
                        'option_e' => '2014',
                        'correct_answer' => 'C',
                        'explanation' => 'Setelah Amandemen UUD 1945 (1999–2002), Pemilu Presiden secara langsung pertama kali dilaksanakan pada tahun 2004.',
                    ],
                    [
                        'question_text' => 'Peran aktif Indonesia di kancah ekonomi global pada abad ke-21 ditunjukkan dengan keberhasilan Indonesia menjadi tuan rumah Presidensi KTT G20 tahun 2022 di...',
                        'option_a' => 'Jakarta',
                        'option_b' => 'Bandung',
                        'option_c' => 'Yogyakarta',
                        'option_d' => 'Bali',
                        'option_e' => 'Surabaya',
                        'correct_answer' => 'D',
                        'explanation' => 'KTT G20 Presidensi Indonesia diselenggarakan di Nusa Dua, Bali pada November 2022 dengan tema "Recover Together, Recover Stronger".',
                    ],
                ],
            ],
        ];

        foreach ($quizzesData as $quizData) {
            $chapter = $chapters->get($quizData['chapter_order']);
            if (! $chapter) {
                continue;
            }

            $quiz = Quiz::updateOrCreate(
                [
                    'chapter_id' => $chapter->id,
                    'title' => $quizData['title'],
                ],
                [
                    'duration_min' => $quizData['duration_min'],
                    'created_by' => $guru->id,
                ]
            );

            // Isi soal jika kuis baru dibuat (atau perbarui jumlah soal saat seed awal)
            if ($quiz->questions()->count() === 0) {
                foreach ($quizData['questions'] as $q) {
                    Question::create(array_merge($q, ['quiz_id' => $quiz->id]));
                }
            }
        }
    }
}
