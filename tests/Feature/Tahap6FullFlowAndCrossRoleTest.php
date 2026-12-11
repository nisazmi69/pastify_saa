<?php

namespace Tests\Feature;

use App\Models\Attempt;
use App\Models\Chapter;
use App\Models\GameItem;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Tahap6FullFlowAndCrossRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login_saat_mengakses_route_terproteksi(): void
    {
        $this->seed();

        $this->get(route('guru.dashboard'))->assertRedirect(route('login'));
        $this->get(route('siswa.dashboard'))->assertRedirect(route('login'));
        $this->get(route('guru.results.index'))->assertRedirect(route('login'));
        $this->get(route('siswa.games.index'))->assertRedirect(route('login'));
    }

    public function test_akses_lintas_role_guru_dan_siswa_wajib_403(): void
    {
        $this->seed();

        $guru = User::where('email', 'guru@gmail.com')->firstOrFail();
        $siswa = User::where('email', 'siswa1@gmail.com')->firstOrFail();
        $chapter = Chapter::firstOrFail();
        $material = Material::firstOrFail();
        $quiz = Quiz::firstOrFail();
        $schoolClass = SchoolClass::firstOrFail();
        $gameItem = GameItem::firstOrFail();
        $attempt = Attempt::firstOrFail();

        // Siswa mencoba mengakses seluruh route Guru -> harus 403
        $this->actingAs($siswa);
        $guruGetRoutes = [
            route('guru.dashboard'),
            route('guru.students.index'),
            route('guru.students.create'),
            route('guru.students.show', $siswa),
            route('guru.classes.index'),
            route('guru.classes.show', $schoolClass),
            route('guru.chapters.index'),
            route('guru.chapters.show', $chapter),
            route('guru.materials.index'),
            route('guru.materials.show', $material),
            route('guru.materials.qr-download', $material),
            route('guru.quizzes.index'),
            route('guru.quizzes.show', $quiz),
            route('guru.quizzes.qr-download', $quiz),
            route('guru.game-items.index'),
            route('guru.game-items.show', $gameItem),
            route('guru.results.index'),
            route('guru.results.export.excel'),
            route('guru.results.show', $attempt),
        ];

        foreach ($guruGetRoutes as $url) {
            $this->get($url)
                ->assertStatus(403)
                ->assertSee('Akses Ditolak');
        }

        // Guru mencoba mengakses seluruh route Siswa -> harus 403
        $this->actingAs($guru);
        $siswaGetRoutes = [
            route('siswa.dashboard'),
            route('siswa.materials.index'),
            route('siswa.materials.show', $material),
            route('siswa.quizzes.index'),
            route('siswa.quizzes.show', $quiz),
            route('siswa.quizzes.start', $quiz),
            route('siswa.attempts.index'),
            route('siswa.attempts.show', $attempt),
            route('siswa.games.index'),
            route('siswa.games.tebak.play', $chapter),
            route('siswa.games.memori.play', $chapter),
            route('siswa.games.kronologi.play', $chapter),
            route('siswa.games.benar_salah.play', $chapter),
            route('siswa.games.petunjuk_bertahap.play', $chapter),
            route('siswa.games.susun_kata.play', $chapter),
            route('siswa.leaderboard'),
        ];

        foreach ($siswaGetRoutes as $url) {
            $this->get($url)
                ->assertStatus(403)
                ->assertSee('Akses Ditolak');
        }
    }

    public function test_alur_lengkap_guru_dan_siswa_dari_awal_sampai_akhir(): void
    {
        $this->seed();
        $kelas = SchoolClass::where('name', 'XI-2')->firstOrFail();

        // 1. Guru login, buat bab, materi publish, kuis, dan soal
        $this->post(route('login.post'), [
            'email' => 'guru@gmail.com',
            'password' => 'password',
        ])->assertRedirect(route('guru.dashboard'));

        $this->post(route('guru.chapters.store'), [
            'order' => 6,
            'title' => 'Bab Tambahan Kemerdekaan',
            'description' => 'Materi tambahan',
        ])->assertRedirect(route('guru.chapters.index'));

        $newChapter = Chapter::where('title', 'Bab Tambahan Kemerdekaan')->firstOrFail();

        $this->post(route('guru.materials.store'), [
            'chapter_id' => $newChapter->id,
            'title' => 'Materi Tambahan',
            'content' => "Paragraf satu.\n\nParagraf dua.",
            'status' => 'publish',
        ])->assertRedirect(route('guru.materials.index'));

        $this->post(route('guru.quizzes.store'), [
            'chapter_id' => $newChapter->id,
            'title' => 'Kuis Tambahan',
            'duration_min' => 10,
        ])->assertRedirect();

        $newQuiz = Quiz::where('title', 'Kuis Tambahan')->firstOrFail();

        $this->post(route('guru.quizzes.questions.store', $newQuiz), [
            'question_text' => 'Tanggal berapa Proklamasi Kemerdekaan Indonesia dibacakan?',
            'option_a' => '17 Agustus 1945',
            'option_b' => '18 Agustus 1945',
            'option_c' => '16 Agustus 1945',
            'option_d' => '28 Oktober 1928',
            'option_e' => '20 Mei 1908',
            'correct_answer' => 'A',
            'explanation' => 'Proklamasi dibacakan pada 17 Agustus 1945.',
        ])->assertRedirect(route('guru.quizzes.show', $newQuiz));

        $this->post(route('logout'))->assertRedirect(route('login'));

        // 2. Siswa mendaftar, membaca materi, mengerjakan kuis baru, dan cek hasil
        $this->post(route('register.post'), [
            'name' => 'Siswa Akhir',
            'email' => 'siswaakhir@gmail.com',
            'class_id' => $kelas->id,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('siswa.dashboard'));

        $newMaterial = Material::where('title', 'Materi Tambahan')->firstOrFail();
        $this->get(route('siswa.materials.show', $newMaterial))->assertOk()->assertSee('Paragraf satu.');

        $question = $newQuiz->questions()->firstOrFail();
        $this->post(route('siswa.quizzes.submit', $newQuiz), [
            'answers' => [$question->id => 'A'],
        ])->assertRedirect();

        $attempt = Attempt::where('quiz_id', $newQuiz->id)->latest('id')->firstOrFail();
        $this->assertSame(100, $attempt->score);
        $this->get(route('siswa.attempts.show', $attempt))->assertOk()->assertSee('100');
    }
}
