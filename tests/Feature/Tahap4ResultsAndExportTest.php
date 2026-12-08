<?php

namespace Tests\Feature;

use App\Exports\QuizResultsExport;
use App\Models\Attempt;
use App\Models\Chapter;
use App\Models\Quiz;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Tahap4ResultsAndExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_hasil_kuis_datatable_filter_dan_sorting_eloquent(): void
    {
        $this->seed();

        $siswa = User::where('email', 'siswa1@gmail.com')->firstOrFail();
        $this->actingAs($siswa)->get(route('guru.results.index'))->assertStatus(403);

        $guru = User::where('email', 'guru@gmail.com')->firstOrFail();
        $this->actingAs($guru);

        $this->get(route('guru.results.index'))->assertOk()->assertSee('Export Excel');

        // Filter by siswa1 + sort score_desc via DataTables AJAX
        $response = $this->get(route('guru.results.index', [
            'user_id' => $siswa->id,
            'sort_by' => 'score_desc',
        ]), ['X-Requested-With' => 'XMLHttpRequest']);

        $response->assertOk()->assertJsonPath('recordsFiltered', 1);

        // Sort nilai tertinggi (score_desc) tanpa filter user
        $sortedDesc = $this->get(route('guru.results.index', [
            'sort_by' => 'score_desc',
        ]), ['X-Requested-With' => 'XMLHttpRequest'])->json('data');

        $scoresDesc = array_map(fn ($row) => (int) strip_tags($row['score']), $sortedDesc);
        $expectedDesc = $scoresDesc;
        rsort($expectedDesc);
        $this->assertSame($expectedDesc, $scoresDesc);

        // Filter berdasarkan rentang tanggal & kelas
        $kelasXi1 = SchoolClass::where('name', 'XI-1')->firstOrFail();
        $chapter1 = Chapter::where('order', 1)->firstOrFail();
        $quiz = Quiz::firstOrFail();

        $filtered = $this->get(route('guru.results.index', [
            'chapter_id' => $chapter1->id,
            'quiz_id' => $quiz->id,
            'class_id' => $kelasXi1->id,
            'date_from' => now()->subDays(10)->format('Y-m-d'),
            'date_to' => now()->format('Y-m-d'),
        ]), ['X-Requested-With' => 'XMLHttpRequest']);

        $filtered->assertOk()->assertJsonPath('recordsFiltered', 5);

        $attempt = Attempt::firstOrFail();
        $this->get(route('guru.results.show', $attempt))->assertOk()->assertSee('Rincian Jawaban Siswa');
    }

    public function test_export_excel_dan_pdf_mengikuti_filter_aktif(): void
    {
        $this->seed();
        $guru = User::where('email', 'guru@gmail.com')->firstOrFail();
        $siswa1 = User::where('email', 'siswa1@gmail.com')->firstOrFail();
        $this->actingAs($guru);

        // Pastikan QuizResultsExport mengikuti filter
        $exportFiltered = new QuizResultsExport(['user_id' => $siswa1->id]);
        $this->assertCount(1, $exportFiltered->collection());

        $exportAll = new QuizResultsExport([]);
        $this->assertCount(5, $exportAll->collection());

        // Download Excel
        $excelResponse = $this->get(route('guru.results.export.excel', ['user_id' => $siswa1->id]));
        $excelResponse->assertOk();
        $this->assertStringContainsString(
            'spreadsheetml.sheet',
            (string) $excelResponse->headers->get('content-type')
        );

        // Download PDF
        $pdfResponse = $this->get(route('guru.results.export.pdf', ['user_id' => $siswa1->id]));
        $pdfResponse->assertOk();
        $this->assertStringContainsString(
            'application/pdf',
            (string) $pdfResponse->headers->get('content-type')
        );
    }
}
