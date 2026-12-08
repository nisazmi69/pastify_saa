<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\Material;
use App\Models\User;
use Illuminate\Database\Seeder;

class ChapterAndMaterialSeeder extends Seeder
{
    public function run(): void
    {
        $guru = User::where('email', 'guru@gmail.com')->firstOrFail();

        // Hapus hanya materi placeholder awal sebelum pemutakhiran ke struktur 6 bab Erlangga.
        $legacyPlaceholderTitles = [
            'Latar Belakang Kedatangan Bangsa Barat dan Berdirinya VOC',
            'Perang Diponegoro dan Perlawanan Daerah di Nusantara',
            'Lahirnya Budi Utomo hingga Sumpah Pemuda 1928',
            'Kebijakan Pendudukan Jepang dan Dampak bagi Bangsa Indonesia',
            'Peristiwa Sekitar Proklamasi 17 Agustus 1945',
        ];
        Material::whereIn('title', $legacyPlaceholderTitles)->delete();

        $chaptersData = [
            require __DIR__ . '/materials/bab1.php',
            require __DIR__ . '/materials/bab2.php',
            require __DIR__ . '/materials/bab3.php',
            require __DIR__ . '/materials/bab4.php',
            require __DIR__ . '/materials/bab5.php',
            require __DIR__ . '/materials/bab6.php',
        ];

        foreach ($chaptersData as $chapterItem) {
            $chapter = Chapter::updateOrCreate(
                ['order' => $chapterItem['order']],
                [
                    'title' => $chapterItem['title'],
                    'description' => $chapterItem['description'],
                ]
            );

            foreach ($chapterItem['materials'] as $materialItem) {
                Material::updateOrCreate(
                    [
                        'chapter_id' => $chapter->id,
                        'title' => $materialItem['title'],
                    ],
                    [
                        'content' => $materialItem['content'],
                        'image_path' => null,
                        'video_url' => null,
                        'status' => 'publish',
                        'created_by' => $guru->id,
                    ]
                );
            }
        }
    }
}
