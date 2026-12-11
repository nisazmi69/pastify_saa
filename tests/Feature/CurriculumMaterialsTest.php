<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\Material;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CurriculumMaterialsTest extends TestCase
{
    use RefreshDatabase;

    public function test_enam_bab_dan_seluruh_subbab_tampil_dengan_baik(): void
    {
        $this->seed();

        $this->assertSame(6, Chapter::count());
        $this->assertSame(33, Material::where('status', 'publish')->count());

        $expectedTitles = [
            1 => 'Kolonisasi dan Perlawanan Bangsa Indonesia',
            2 => 'Pergerakan Nasional dan Pengaruh Kolonialisme terhadap Bangsa Indonesia',
            3 => 'Pendudukan Jepang, Proklamasi Kemerdekaan, dan Terbentuknya Pemerintahan Indonesia',
            4 => 'Kedatangan Sekutu serta Perjuangan Mempertahankan Kemerdekaan dan Integritas NKRI',
            5 => 'Perkembangan Kehidupan Politik dan Ekonomi Bangsa Indonesia pada Masa Perjuangan, Masa Demokrasi Liberal, dan Masa Demokrasi Terpimpin',
            6 => 'Kehidupan Politik dan Ekonomi Indonesia pada Masa Orde Baru dan Masa Reformasi',
        ];

        foreach ($expectedTitles as $order => $title) {
            $this->assertDatabaseHas('chapters', [
                'order' => $order,
                'title' => $title,
            ]);
        }

        $siswa = User::where('email', 'siswa1@gmail.com')->firstOrFail();
        $this->actingAs($siswa);

        $indexResponse = $this->get(route('siswa.materials.index'));
        $indexResponse->assertOk();

        foreach (Material::all() as $material) {
            $indexResponse->assertSee($material->title);
            $this->get(route('siswa.materials.show', $material))
                ->assertOk()
                ->assertSee($material->title);
        }

        // Pastikan kuis dan game tersedia untuk seluruh 6 bab
        $this->get(route('siswa.quizzes.index'))
            ->assertOk()
            ->assertSee('Kuis Bab 1:')
            ->assertSee('Kuis Bab 6:');

        $this->get(route('siswa.games.index'))
            ->assertOk()
            ->assertSee('Main Tebak Tokoh / Peristiwa')
            ->assertSee('Main Kartu Memori')
            ->assertSee('Main Susun Kronologi')
            ->assertSee('Main Benar atau Salah Cepat')
            ->assertSee('Main Tebak Petunjuk Bertahap')
            ->assertSee('Main Susun Kata');
    }
}
