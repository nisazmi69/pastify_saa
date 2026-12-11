<?php

namespace Tests\Feature;

use App\Models\Attempt;
use App\Models\Chapter;
use App\Models\GameItem;
use App\Models\Material;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Tahap1AuthAndDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_mengisi_11_tabel_dan_relasi_eloquent_berjalan(): void
    {
        $this->seed();

        $this->assertSame(2, Role::count());
        $this->assertSame(2, SchoolClass::count());
        $this->assertSame(6, User::count());
        $this->assertSame(6, Chapter::count());
        $this->assertSame(33, Material::count());
        $this->assertSame(6, Quiz::count());
        $this->assertSame(35, Question::count());
        $this->assertSame(5, GameItem::where('game_type', 'tebak')->count());
        $this->assertSame(6, GameItem::where('game_type', 'memori')->count());
        $this->assertSame(5, GameItem::where('game_type', 'kronologi')->count());
        $this->assertSame(6, GameItem::where('game_type', 'benar_salah')->count());
        $this->assertSame(5, GameItem::where('game_type', 'petunjuk_bertahap')->count());
        $this->assertSame(5, GameItem::where('game_type', 'susun_kata')->count());
        $this->assertSame(5, Attempt::count());

        $siswa1 = User::where('email', 'siswa1@gmail.com')->firstOrFail();
        $this->assertTrue($siswa1->isSiswa());
        $this->assertSame('XI-1', $siswa1->schoolClass->name);
        $this->assertCount(1, $siswa1->attemptedQuizzes);
        $this->assertNotNull($siswa1->attemptedQuizzes->first()->pivot->score);

        $quiz = Quiz::firstOrFail();
        $this->assertCount(5, $quiz->users);
    }

    public function test_login_redirect_sesuai_role_dan_middleware_403_bekerja(): void
    {
        $this->seed();

        $responseGuru = $this->post('/login', [
            'email' => 'guru@gmail.com',
            'password' => 'password',
        ]);
        $responseGuru->assertRedirect('/guru/dashboard');

        $this->get('/guru/dashboard')->assertStatus(200);
        $this->get('/siswa/dashboard')->assertStatus(403);

        $this->post('/logout')->assertRedirect('/login');

        $responseSiswa = $this->post('/login', [
            'email' => 'siswa1@gmail.com',
            'password' => 'password',
        ]);
        $responseSiswa->assertRedirect('/siswa/dashboard');

        $this->get('/siswa/dashboard')->assertStatus(200);
        $this->get('/guru/dashboard')->assertStatus(403);
    }

    public function test_register_hanya_membuat_akun_siswa(): void
    {
        $this->seed();
        $kelas = SchoolClass::where('name', 'XI-2')->firstOrFail();

        $response = $this->post('/register', [
            'name' => 'Siswa Baru',
            'email' => 'siswabaru@gmail.com',
            'class_id' => $kelas->id,
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect('/siswa/dashboard');

        $user = User::where('email', 'siswabaru@gmail.com')->with('role')->firstOrFail();
        $this->assertSame('siswa', $user->role->name);
        $this->assertSame($kelas->id, $user->class_id);
    }
}
