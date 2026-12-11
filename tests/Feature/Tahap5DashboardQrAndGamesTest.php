<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\GameItem;
use App\Models\GameScore;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Tahap5DashboardQrAndGamesTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_guru_dan_siswa_beserta_datatable_berjalan(): void
    {
        $this->seed();
        $guru = User::where('email', 'guru@gmail.com')->firstOrFail();
        $siswa = User::where('email', 'siswa1@gmail.com')->firstOrFail();

        $this->actingAs($guru)->get(route('guru.dashboard'))
            ->assertOk()
            ->assertSee('5 Hasil Kuis Terbaru');

        $this->actingAs($guru)
            ->get(route('guru.dashboard'), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJsonCount(5, 'data');

        $this->actingAs($siswa)->get(route('siswa.dashboard'))
            ->assertOk()
            ->assertSee('Riwayat Nilai Saya');

        $this->actingAs($siswa)
            ->get(route('siswa.dashboard'), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJsonStructure(['data', 'recordsTotal']);
    }

    public function test_materi_siswa_hanya_publish_dan_qr_code_svg_materi_kuis(): void
    {
        $this->seed();
        config(['app.url' => 'http://pastify.test']);

        $guru = User::where('email', 'guru@gmail.com')->firstOrFail();
        $siswa = User::where('email', 'siswa1@gmail.com')->firstOrFail();
        $chapter = Chapter::firstOrFail();

        $draftMaterial = Material::create([
            'chapter_id' => $chapter->id,
            'title' => 'Materi Rahasia Draft',
            'content' => 'Belum terbit.',
            'status' => 'draft',
            'created_by' => $guru->id,
        ]);

        $publishedMaterial = Material::where('status', 'publish')->firstOrFail();
        $quiz = Quiz::firstOrFail();

        // Guru melihat & mendownload QR Code SVG materi dan kuis
        $this->actingAs($guru)->get(route('guru.materials.show', $publishedMaterial))
            ->assertOk()
            ->assertSee('<svg', false)
            ->assertSee('http://pastify.test/siswa/materials/' . $publishedMaterial->id);

        $this->actingAs($guru)->get(route('guru.materials.qr-download', $publishedMaterial))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/svg+xml');

        $this->actingAs($guru)->get(route('guru.quizzes.show', $quiz))
            ->assertOk()
            ->assertSee('<svg', false)
            ->assertSee('http://pastify.test/siswa/quizzes/' . $quiz->id);

        $this->actingAs($guru)->get(route('guru.quizzes.qr-download', $quiz))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/svg+xml');

        // Siswa tidak boleh mengakses materi draft
        $this->actingAs($siswa)->get(route('siswa.materials.index'))
            ->assertOk()
            ->assertSee($publishedMaterial->title)
            ->assertDontSee($draftMaterial->title);

        $this->actingAs($siswa)->get(route('siswa.materials.show', $draftMaterial))
            ->assertStatus(404);

        $this->actingAs($siswa)->get(route('siswa.materials.show', $publishedMaterial))
            ->assertOk()
            ->assertSee('<svg', false);
    }

    public function test_crud_game_items_guru_dan_proteksi_role(): void
    {
        $this->seed();
        Storage::fake('public');

        $siswa = User::where('email', 'siswa1@gmail.com')->firstOrFail();
        $this->actingAs($siswa)->get(route('guru.game-items.index'))->assertStatus(403);

        $guru = User::where('email', 'guru@gmail.com')->firstOrFail();
        $this->actingAs($guru);
        $chapter = Chapter::firstOrFail();

        $this->get(route('guru.game-items.index'), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJsonStructure(['data', 'recordsTotal']);

        $image = UploadedFile::fake()->image('tokoh.jpg');
        $this->post(route('guru.game-items.store'), [
            'chapter_id' => $chapter->id,
            'game_type' => 'tebak',
            'clue_text' => 'Tokoh pendiri VOC di Indonesia.',
            'image' => $image,
            'answer' => 'Jan Pieterszoon Coen',
        ])->assertRedirect(route('guru.game-items.index'));

        $item = GameItem::where('answer', 'Jan Pieterszoon Coen')->firstOrFail();
        $this->assertNotNull($item->image_url);
        Storage::disk('public')->assertExists($item->image_url);

        $this->get(route('guru.game-items.show', $item))->assertOk();
        $this->put(route('guru.game-items.update', $item), [
            'chapter_id' => $chapter->id,
            'game_type' => 'tebak',
            'clue_text' => 'Gubernur Jenderal VOC di Batavia.',
            'answer' => 'J.P. Coen',
            'remove_image' => '1',
        ])->assertRedirect(route('guru.game-items.index'));

        $this->delete(route('guru.game-items.destroy', $item))
            ->assertRedirect(route('guru.game-items.index'));
        $this->assertDatabaseMissing('game_items', ['id' => $item->id]);
    }

    public function test_siswa_main_game_tebak_kronologi_dan_leaderboard(): void
    {
        $this->seed();
        $siswa = User::where('email', 'siswa1@gmail.com')->firstOrFail();
        $chapter1 = Chapter::where('order', 1)->firstOrFail();

        $this->actingAs($siswa);
        $this->get(route('siswa.games.index'))->assertOk();

        // Game 1: Tebak (3 item di Bab 1, jawab 2 benar = 20 poin)
        $this->get(route('siswa.games.tebak.play', $chapter1))->assertOk();
        $tebakItems = GameItem::where('chapter_id', $chapter1->id)->where('game_type', 'tebak')->get();
        $answers = [];
        foreach ($tebakItems->values() as $idx => $item) {
            $answers[$item->id] = $idx < 2 ? strtolower($item->answer) : 'Salah';
        }

        $this->post(route('siswa.games.tebak.submit', $chapter1), ['answers' => $answers])
            ->assertOk()
            ->assertSee('20');

        $this->assertDatabaseHas('game_scores', [
            'user_id' => $siswa->id,
            'game_type' => 'tebak',
            'chapter_id' => $chapter1->id,
            'score' => 20,
        ]);

        // Game 3 (Bab 3): Susun Kronologi (5 item di Bab 3, posisi 0,1,2 benar, tukar 3 & 4 -> 3 benar = 30 poin)
        $chapter3 = Chapter::where('order', 3)->firstOrFail();
        $this->get(route('siswa.games.kronologi.play', $chapter3))->assertOk();
        $kronologiItems = GameItem::where('chapter_id', $chapter3->id)
            ->where('game_type', 'kronologi')
            ->orderBy('order_no')
            ->get()
            ->values();

        $order = [
            $kronologiItems[0]->id,
            $kronologiItems[1]->id,
            $kronologiItems[2]->id,
            $kronologiItems[4]->id,
            $kronologiItems[3]->id,
        ];

        $this->post(route('siswa.games.kronologi.submit', $chapter3), ['order' => $order])
            ->assertOk()
            ->assertSee('30');

        $this->assertDatabaseHas('game_scores', [
            'user_id' => $siswa->id,
            'game_type' => 'kronologi',
            'chapter_id' => $chapter3->id,
            'score' => 30,
        ]);

        // Leaderboard
        $this->get(route('siswa.leaderboard', ['game_type' => 'kronologi', 'chapter_id' => $chapter3->id]))
            ->assertOk()
            ->assertSee($siswa->name)
            ->assertSee('30');
    }
}
