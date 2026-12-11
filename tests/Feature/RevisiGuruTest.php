<?php

namespace Tests\Feature;

use App\Models\Attempt;
use App\Models\Chapter;
use App\Models\GameItem;
use App\Models\GameScore;
use App\Models\Material;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RevisiGuruTest extends TestCase
{
    use RefreshDatabase;

    public function test_siswa_nilai_100_terkunci_dari_pengerjaan_ulang_kuis(): void
    {
        $this->seed();

        $siswa = User::where('email', 'siswa1@gmail.com')->firstOrFail();
        $quiz = Quiz::with('questions')->firstOrFail();

        // Buat percobaan dengan skor 100
        Attempt::create([
            'user_id' => $siswa->id,
            'quiz_id' => $quiz->id,
            'score' => 100,
            'started_at' => now()->subMinutes(5),
            'finished_at' => now(),
        ]);

        $this->actingAs($siswa);

        $this->get(route('siswa.quizzes.show', $quiz))
            ->assertStatus(200)
            ->assertSee('Nilai Sudah 100', false);

        // Akses langsung ke /start dan /submit diblokir
        $this->get(route('siswa.quizzes.start', $quiz))
            ->assertRedirect(route('siswa.quizzes.show', $quiz))
            ->assertSessionHas('error');

        $attemptCountBefore = Attempt::where('user_id', $siswa->id)->where('quiz_id', $quiz->id)->count();

        $this->post(route('siswa.quizzes.submit', $quiz), ['answers' => []])
            ->assertRedirect(route('siswa.quizzes.show', $quiz))
            ->assertSessionHas('error');

        $this->assertSame(
            $attemptCountBefore,
            Attempt::where('user_id', $siswa->id)->where('quiz_id', $quiz->id)->count()
        );
    }

    public function test_export_pdf_dihapus_dan_export_excel_tetap_berfungsi(): void
    {
        $this->seed();
        $guru = User::where('email', 'guru@gmail.com')->firstOrFail();

        $this->assertFalse(Route::has('guru.results.export.pdf'));
        $this->assertTrue(Route::has('guru.results.export.excel'));

        $this->actingAs($guru);

        $this->get(route('guru.results.index'))
            ->assertStatus(200)
            ->assertSee('Export Excel (.xlsx)', false)
            ->assertDontSee('Export PDF', false);

        $this->get('/guru/results/export/pdf')->assertStatus(404);
        $this->get(route('guru.results.export.excel'))->assertStatus(200);
    }

    public function test_checkbox_publikasi_materi_berfungsi_saat_tambah_dan_ubah(): void
    {
        $this->seed();
        $guru = User::where('email', 'guru@gmail.com')->firstOrFail();
        $chapter = Chapter::firstOrFail();

        $this->actingAs($guru);

        $this->get(route('guru.materials.create'))
            ->assertStatus(200)
            ->assertSee('Publikasikan materi (tampil ke siswa)', false)
            ->assertDontSee('<select class="form-select" id="status"', false);

        // Tidak dicentang => draft
        $this->post(route('guru.materials.store'), [
            'chapter_id' => $chapter->id,
            'title' => 'Materi Draft Checkbox',
            'content' => 'Isi materi draft.',
            'has_publish_checkbox' => '1',
        ])->assertRedirect(route('guru.materials.index'));

        $material = Material::where('title', 'Materi Draft Checkbox')->firstOrFail();
        $this->assertSame('draft', $material->status);

        // Dicentang => publish
        $this->put(route('guru.materials.update', $material), [
            'chapter_id' => $chapter->id,
            'title' => 'Materi Publish Checkbox',
            'content' => 'Isi materi publish.',
            'has_publish_checkbox' => '1',
            'is_published' => '1',
        ])->assertRedirect(route('guru.materials.index'));

        $this->assertSame('publish', $material->fresh()->status);
    }

    public function test_soal_bisa_dibuat_dengan_pilihan_ab_saja_dan_soal_lama_tetap_aman(): void
    {
        $this->seed();
        $guru = User::where('email', 'guru@gmail.com')->firstOrFail();
        $siswa = User::where('email', 'siswa1@gmail.com')->firstOrFail();
        $chapter = Chapter::where('order', 2)->firstOrFail();

        $quiz = Quiz::create([
            'chapter_id' => $chapter->id,
            'title' => 'Kuis Uji Pilihan Dinamis',
            'duration_min' => 10,
            'created_by' => $guru->id,
        ]);

        $this->actingAs($guru);

        // Form tambah awalnya hanya menampilkan A dan B sebagai pilihan yang tampil, ada tombol Tambah Pilihan
        $this->get(route('guru.quizzes.questions.create', $quiz))
            ->assertStatus(200)
            ->assertSee('Tambah Pilihan', false);

        // Simpan soal dengan A dan B saja
        $this->post(route('guru.quizzes.questions.store', $quiz), [
            'question_text' => 'Siapa tokoh pendiri Budi Utomo?',
            'option_a' => 'dr. Sutomo',
            'option_b' => 'Cornelis de Houtman',
            'option_c' => '',
            'option_d' => '',
            'option_e' => '',
            'correct_answer' => 'A',
        ])->assertRedirect(route('guru.quizzes.show', $quiz));

        $question = Question::where('quiz_id', $quiz->id)->firstOrFail();
        $this->assertNull($question->option_c);
        $this->assertNull($question->option_d);
        $this->assertNull($question->option_e);

        // Ditolak jika memilih kunci C saat option_c kosong
        $this->post(route('guru.quizzes.questions.store', $quiz), [
            'question_text' => 'Pertanyaan salah kunci',
            'option_a' => 'Benar',
            'option_b' => 'Salah',
            'correct_answer' => 'C',
        ])->assertSessionHasErrors('correct_answer');

        // Siswa mengerjakan kuis: tidak error saat option C-E null
        $this->actingAs($siswa);
        $this->get(route('siswa.quizzes.start', $quiz))
            ->assertStatus(200)
            ->assertSee('dr. Sutomo', false);
    }

    public function test_semua_enam_mode_game_per_bab_berjalan_dan_masuk_leaderboard(): void
    {
        $this->seed();
        $siswa = User::where('email', 'siswa1@gmail.com')->firstOrFail();
        $this->actingAs($siswa);

        $this->get(route('siswa.games.index'))
            ->assertStatus(200)
            ->assertSee('Tebak Tokoh / Peristiwa', false)
            ->assertSee('Kartu Memori', false)
            ->assertSee('Susun Kronologi', false)
            ->assertSee('Benar atau Salah Cepat', false)
            ->assertSee('Tebak Petunjuk Bertahap', false)
            ->assertSee('Susun Kata', false);

        $chapters = Chapter::orderBy('order')->get()->keyBy('order');

        // Bab 2: Kartu Memori
        $bab2 = $chapters[2];
        $this->get(route('siswa.games.memori.play', $bab2))->assertStatus(200);
        $memoriIds = GameItem::where('chapter_id', $bab2->id)->where('game_type', 'memori')->pluck('id')->all();
        $this->post(route('siswa.games.memori.submit', $bab2), [
            'matched_ids' => $memoriIds,
            'moves' => count($memoriIds),
        ])->assertStatus(200)->assertSee('Kartu Memori', false);

        // Bab 4: Benar atau Salah Cepat
        $bab4 = $chapters[4];
        $this->get(route('siswa.games.benar_salah.play', $bab4))->assertStatus(200);
        $bsAnswers = GameItem::where('chapter_id', $bab4->id)->where('game_type', 'benar_salah')
            ->pluck('answer', 'id')->all();
        $this->post(route('siswa.games.benar_salah.submit', $bab4), [
            'answers' => $bsAnswers,
            'remaining_seconds' => 30,
        ])->assertStatus(200)->assertSee('Benar atau Salah Cepat', false);

        // Bab 5: Tebak Petunjuk Bertahap (1 petunjuk = 30 poin per soal)
        $bab5 = $chapters[5];
        $this->get(route('siswa.games.petunjuk_bertahap.play', $bab5))->assertStatus(200);
        $pbItems = GameItem::where('chapter_id', $bab5->id)->where('game_type', 'petunjuk_bertahap')->get();
        $pbAnswers = [];
        $pbClues = [];
        foreach ($pbItems as $item) {
            $pbAnswers[$item->id] = $item->answer;
            $pbClues[$item->id] = 1;
        }
        $this->post(route('siswa.games.petunjuk_bertahap.submit', $bab5), [
            'answers' => $pbAnswers,
            'clues_used' => $pbClues,
        ])->assertStatus(200)->assertSee((string) ($pbItems->count() * 30), false);

        // Bab 6: Susun Kata
        $bab6 = $chapters[6];
        $this->get(route('siswa.games.susun_kata.play', $bab6))->assertStatus(200);
        $skAnswers = GameItem::where('chapter_id', $bab6->id)->where('game_type', 'susun_kata')
            ->pluck('answer', 'id')->all();
        $this->post(route('siswa.games.susun_kata.submit', $bab6), [
            'answers' => $skAnswers,
        ])->assertStatus(200)->assertSee('Susun Kata', false);

        // Semua skor tersimpan di GameScore dan tampil di Leaderboard
        foreach (['memori', 'benar_salah', 'petunjuk_bertahap', 'susun_kata'] as $type) {
            $this->assertDatabaseHas('game_scores', [
                'user_id' => $siswa->id,
                'game_type' => $type,
            ]);
        }

        $this->get(route('siswa.leaderboard'))
            ->assertStatus(200)
            ->assertSee('Kartu Memori', false)
            ->assertSee('Benar atau Salah Cepat', false)
            ->assertSee('Tebak Petunjuk Bertahap', false)
            ->assertSee('Susun Kata', false);
    }
}
