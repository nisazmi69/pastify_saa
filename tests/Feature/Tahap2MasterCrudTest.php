<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\Material;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Tahap2MasterCrudTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsGuru(): User
    {
        $guru = User::where('email', 'guru@gmail.com')->firstOrFail();
        $this->actingAs($guru);

        return $guru;
    }

    public function test_siswa_mendapat_403_saat_mengakses_crud_master_guru(): void
    {
        $this->seed();
        $siswa = User::where('email', 'siswa1@gmail.com')->firstOrFail();
        $this->actingAs($siswa);

        $this->get(route('guru.students.index'))->assertStatus(403);
        $this->get(route('guru.classes.index'))->assertStatus(403);
        $this->get(route('guru.chapters.index'))->assertStatus(403);
        $this->get(route('guru.materials.index'))->assertStatus(403);
    }

    public function test_crud_siswa_dan_datatable_berjalan(): void
    {
        $this->seed();
        $this->actingAsGuru();
        $kelas = SchoolClass::where('name', 'XI-1')->firstOrFail();

        // DataTables AJAX
        $this->get(route('guru.students.index'), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJsonStructure(['data', 'recordsTotal', 'recordsFiltered']);

        // Store
        $this->post(route('guru.students.store'), [
            'name' => 'Siswa Uji',
            'email' => 'siswauji@gmail.com',
            'class_id' => $kelas->id,
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('guru.students.index'));

        $student = User::where('email', 'siswauji@gmail.com')->firstOrFail();
        $this->get(route('guru.students.show', $student))->assertOk()->assertSee('Siswa Uji');

        // Update
        $this->put(route('guru.students.update', $student), [
            'name' => 'Siswa Uji Diubah',
            'email' => 'siswauji@gmail.com',
            'class_id' => $kelas->id,
        ])->assertRedirect(route('guru.students.index'));

        $this->assertDatabaseHas('users', ['id' => $student->id, 'name' => 'Siswa Uji Diubah']);

        // Delete
        $this->delete(route('guru.students.destroy', $student))
            ->assertRedirect(route('guru.students.index'));

        $this->assertDatabaseMissing('users', ['id' => $student->id]);
    }

    public function test_crud_kelas_dan_datatable_berjalan(): void
    {
        $this->seed();
        $this->actingAsGuru();

        $this->get(route('guru.classes.index'), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJsonStructure(['data', 'recordsTotal']);

        $this->post(route('guru.classes.store'), [
            'name' => 'XI-3',
            'academic_year' => '2026/2027',
        ])->assertRedirect(route('guru.classes.index'));

        $kelas = SchoolClass::where('name', 'XI-3')->firstOrFail();
        $this->get(route('guru.classes.show', $kelas))->assertOk()->assertSee('XI-3');

        $this->put(route('guru.classes.update', $kelas), [
            'name' => 'XI-3A',
            'academic_year' => '2026/2027',
        ])->assertRedirect(route('guru.classes.index'));

        $this->assertDatabaseHas('classes', ['id' => $kelas->id, 'name' => 'XI-3A']);

        $this->delete(route('guru.classes.destroy', $kelas))
            ->assertRedirect(route('guru.classes.index'));

        $this->assertDatabaseMissing('classes', ['id' => $kelas->id]);
    }

    public function test_crud_bab_dan_datatable_berjalan(): void
    {
        $this->seed();
        $this->actingAsGuru();

        $this->get(route('guru.chapters.index'), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJsonStructure(['data', 'recordsTotal']);

        $this->post(route('guru.chapters.store'), [
            'order' => 6,
            'title' => 'Bab Uji Sejarah',
            'description' => 'Deskripsi bab uji',
        ])->assertRedirect(route('guru.chapters.index'));

        $chapter = Chapter::where('title', 'Bab Uji Sejarah')->firstOrFail();
        $this->get(route('guru.chapters.show', $chapter))->assertOk()->assertSee('Bab Uji Sejarah');

        $this->put(route('guru.chapters.update', $chapter), [
            'order' => 6,
            'title' => 'Bab Uji Diubah',
            'description' => 'Deskripsi baru',
        ])->assertRedirect(route('guru.chapters.index'));

        $this->assertDatabaseHas('chapters', ['id' => $chapter->id, 'title' => 'Bab Uji Diubah']);

        $this->delete(route('guru.chapters.destroy', $chapter))
            ->assertRedirect(route('guru.chapters.index'));

        $this->assertDatabaseMissing('chapters', ['id' => $chapter->id]);
    }

    public function test_crud_materi_upload_gambar_dan_paragraf_berjalan(): void
    {
        $this->seed();
        $this->actingAsGuru();
        Storage::fake('public');

        $chapter = Chapter::firstOrFail();

        $this->get(route('guru.materials.index'), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJsonStructure(['data', 'recordsTotal']);

        $image = UploadedFile::fake()->image('ilustrasi.jpg');

        $this->post(route('guru.materials.store'), [
            'chapter_id' => $chapter->id,
            'title' => 'Materi Uji Sejarah',
            'content' => "Paragraf pertama.\n\nParagraf kedua.",
            'image' => $image,
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'status' => 'publish',
        ])->assertRedirect(route('guru.materials.index'));

        $material = Material::where('title', 'Materi Uji Sejarah')->firstOrFail();
        $this->assertNotNull($material->image_path);
        Storage::disk('public')->assertExists($material->image_path);

        $this->get(route('guru.materials.show', $material))
            ->assertOk()
            ->assertSee('Paragraf pertama.')
            ->assertSee('Paragraf kedua.')
            ->assertSee('youtube.com/embed/dQw4w9WgXcQ');

        $oldPath = $material->image_path;

        $this->put(route('guru.materials.update', $material), [
            'chapter_id' => $chapter->id,
            'title' => 'Materi Uji Diubah',
            'content' => 'Isi baru saja.',
            'remove_image' => '1',
            'status' => 'draft',
        ])->assertRedirect(route('guru.materials.index'));

        Storage::disk('public')->assertMissing($oldPath);
        $this->assertDatabaseHas('materials', ['id' => $material->id, 'title' => 'Materi Uji Diubah', 'status' => 'draft']);

        $this->delete(route('guru.materials.destroy', $material))
            ->assertRedirect(route('guru.materials.index'));

        $this->assertDatabaseMissing('materials', ['id' => $material->id]);
    }
}
