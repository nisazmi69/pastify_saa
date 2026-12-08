<?php

namespace Tests\Feature;

use App\Models\Attempt;
use App\Models\AttemptAnswer;
use App\Models\Chapter;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Tahap3QuizAndTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_crud_kuis_dan_soal_guru_serta_proteksi_role(): void
    {
        $this->seed();

        $siswa = User::where('email', 'siswa1@gmail.com')->firstOrFail();
        $this->actingAs($siswa)->get(route('guru.quizzes.index'))->assertStatus(403);

        $guru = User::where('email', 'guru@gmail.com')->firstOrFail();
        $this->actingAs($guru);
        $this->get(route('siswa.quizzes.index'))->assertStatus(403);

        $chapter = Chapter::where('order', 2)->firstOrFail();

        // DataTables Kuis
        $this->get(route('guru.quizzes.index'), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJsonStructure(['data', 'recordsTotal']);

        // Store Kuis
        $this->post(route('guru.quizzes.store'), [
            'chapter_id' => $chapter->id,
            'title' => 'Kuis Bab 2 Uji',
            'duration_min' => 20,
        ])->assertRedirect();

        $quiz = Quiz::where('title', 'Kuis Bab 2 Uji')->firstOrFail();

        // Store Soal
        $this->post(route('guru.quizzes.questions.store', $quiz), [
            'question_text' => 'Siapa pemimpin Perang Diponegoro?',
            'option_a' => 'Pangeran Diponegoro',
            'option_b' => 'Sultan Agung',
            'option_c' => 'Pattimura',
            'option_d' => 'Tuanku Imam Bonjol',
            'option_e' => 'Teuku Umar',
            'correct_answer' => 'A',
            'explanation' => 'Perang Diponegoro dipimpin oleh Pangeran Diponegoro.',
        ])->assertRedirect(route('guru.quizzes.show', $quiz));

        $question = Question::where('quiz_id', $quiz->id)->firstOrFail();

        // DataTables Soal di halaman detail kuis
        $this->get(route('guru.quizzes.show', $quiz), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJsonStructure(['data', 'recordsTotal']);

        // Show & Update Soal
        $this->get(route('guru.quizzes.questions.show', [$quiz, $question]))->assertOk();
        $this->put(route('guru.quizzes.questions.update', [$quiz, $question]), [
            'question_text' => 'Siapa pemimpin Perang Jawa (1825-1830)?',
            'option_a' => 'Pangeran Diponegoro',
            'option_b' => 'Sultan Agung',
            'option_c' => 'Pattimura',
            'option_d' => 'Tuanku Imam Bonjol',
            'option_e' => 'Teuku Umar',
            'correct_answer' => 'A',
            'explanation' => 'Perang Jawa dikenal sebagai Perang Diponegoro.',
        ])->assertRedirect(route('guru.quizzes.show', $quiz));

        // Delete Soal & Kuis
        $this->delete(route('guru.quizzes.questions.destroy', [$quiz, $question]))
            ->assertRedirect(route('guru.quizzes.show', $quiz));
        $this->delete(route('guru.quizzes.destroy', $quiz))
            ->assertRedirect(route('guru.quizzes.index'));
        $this->assertDatabaseMissing('quizzes', ['id' => $quiz->id]);
    }

    public function test_siswa_mengerjakan_kuis_ulang_dan_melihat_pembahasan(): void
    {
        $this->seed();
        $siswa1 = User::where('email', 'siswa1@gmail.com')->firstOrFail();
        $siswa2 = User::where('email', 'siswa2@gmail.com')->firstOrFail();
        $quiz = Quiz::with('questions')->firstOrFail();

        $this->actingAs($siswa1);
        $this->get(route('siswa.quizzes.index'))->assertOk();
        $this->get(route('siswa.quizzes.show', $quiz))->assertOk();
        $this->get(route('siswa.quizzes.start', $quiz))->assertOk()->assertSee('Sisa Waktu');

        // Jawab 8 benar, 2 salah dari 10 soal -> skor 80
        $answers = [];
        foreach ($quiz->questions->values() as $idx => $question) {
            if ($idx < 8) {
                $answers[$question->id] = $question->correct_answer;
            } else {
                $answers[$question->id] = $question->correct_answer === 'A' ? 'B' : 'A';
            }
        }

        $beforeCount = Attempt::where('user_id', $siswa1->id)->where('quiz_id', $quiz->id)->count();

        $response = $this->post(route('siswa.quizzes.submit', $quiz), ['answers' => $answers]);
        $response->assertRedirect();

        $afterCount = Attempt::where('user_id', $siswa1->id)->where('quiz_id', $quiz->id)->count();
        $this->assertSame($beforeCount + 1, $afterCount);

        $latestAttempt = Attempt::where('user_id', $siswa1->id)->latest('id')->firstOrFail();
        $this->assertSame(80, $latestAttempt->score);
        $this->assertCount(10, $latestAttempt->attemptAnswers);

        $this->get(route('siswa.attempts.show', $latestAttempt))
            ->assertOk()
            ->assertSee('80')
            ->assertSee('Pembahasan Tiap Soal');

        // Siswa lain tidak boleh melihat hasil siswa1
        $this->actingAs($siswa2)
            ->get(route('siswa.attempts.show', $latestAttempt))
            ->assertStatus(403);
    }

    public function test_transaksi_submit_kuis_melakukan_rollback_jika_terjadi_kegagalan(): void
    {
        $this->seed();
        $siswa = User::where('email', 'siswa1@gmail.com')->firstOrFail();
        $quiz = Quiz::with('questions')->firstOrFail();

        $initialAttempts = Attempt::count();
        $initialAnswers = AttemptAnswer::count();

        $counter = 0;
        AttemptAnswer::creating(function () use (&$counter) {
            $counter++;
            if ($counter === 3) {
                throw new \RuntimeException('Simulasi kegagalan database.');
            }
        });

        $answers = [];
        foreach ($quiz->questions as $question) {
            $answers[$question->id] = $question->correct_answer;
        }

        $response = $this->actingAs($siswa)
            ->post(route('siswa.quizzes.submit', $quiz), ['answers' => $answers]);

        $response->assertRedirect(route('siswa.quizzes.show', $quiz));
        $response->assertSessionHas('error');

        // Pastikan Attempt maupun AttemptAnswer sama sekali tidak tersimpan (rollback penuh)
        $this->assertSame($initialAttempts, Attempt::count());
        $this->assertSame($initialAnswers, AttemptAnswer::count());

        AttemptAnswer::flushEventListeners();
    }
}
