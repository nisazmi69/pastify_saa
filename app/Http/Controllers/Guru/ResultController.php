<?php

namespace App\Http\Controllers\Guru;

use App\Exports\QuizResultsExport;
use App\Http\Controllers\Controller;
use App\Models\Attempt;
use App\Models\Chapter;
use App\Models\Quiz;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\QuizResultQueryService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Yajra\DataTables\Facades\DataTables;

class ResultController extends Controller
{
    public function index(Request $request, QuizResultQueryService $queryService): View|JsonResponse
    {
        $filters = $this->extractFilters($request);

        if ($request->ajax()) {
            $hasDtOrder = ! empty($request->input('order'));
            $query = $queryService->buildQuery($filters, applySorting: ! $hasDtOrder);

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('student_name', fn (Attempt $attempt) => $attempt->user?->name ?? '-')
                ->filterColumn('student_name', function ($query, $keyword) {
                    $query->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$keyword}%"));
                })
                ->orderColumn('student_name', function ($query, $direction) {
                    $query->orderBy(
                        User::select('name')->whereColumn('users.id', 'attempts.user_id')->limit(1),
                        $direction
                    );
                })
                ->addColumn('class_name', fn (Attempt $attempt) => $attempt->user?->schoolClass?->name ?? '-')
                ->addColumn('chapter_title', fn (Attempt $attempt) => $attempt->quiz?->chapter ? "Bab {$attempt->quiz->chapter->order}: {$attempt->quiz->chapter->title}" : '-')
                ->addColumn('quiz_title', fn (Attempt $attempt) => $attempt->quiz?->title ?? '-')
                ->filterColumn('quiz_title', function ($query, $keyword) {
                    $query->whereHas('quiz', fn ($q) => $q->where('title', 'like', "%{$keyword}%"));
                })
                ->editColumn('score', fn (Attempt $attempt) => '<span class="badge bg-pastify-primary fs-6">' . $attempt->score . '</span>')
                ->editColumn('finished_at', fn (Attempt $attempt) => $attempt->finished_at?->format('d/m/Y H:i') ?? '-')
                ->addColumn('action', function (Attempt $attempt) {
                    return '<a href="' . e(route('guru.results.show', $attempt)) . '" class="btn btn-sm btn-outline-primary">'
                        . '<i class="bi bi-eye me-1"></i> Detail</a>';
                })
                ->rawColumns(['score', 'action'])
                ->make(true);
        }

        $chapters = Chapter::orderBy('order')->get();
        $quizzes = Quiz::orderBy('title')->get();
        $students = User::whereHas('role', fn ($q) => $q->where('name', 'siswa'))->orderBy('name')->get();
        $classes = SchoolClass::orderBy('name')->get();

        return view('guru.results.index', compact('chapters', 'quizzes', 'students', 'classes', 'filters'));
    }

    public function show(Attempt $attempt): View
    {
        $attempt->load(['user.schoolClass', 'quiz.chapter', 'attemptAnswers.question']);
        $totalQuestions = $attempt->attemptAnswers->count();
        $correctCount = $attempt->attemptAnswers->where('is_correct', true)->count();

        return view('guru.results.show', compact('attempt', 'totalQuestions', 'correctCount'));
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $filters = $this->extractFilters($request);
        $filename = 'rekap-nilai-kuis-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new QuizResultsExport($filters), $filename);
    }

    public function exportPdf(Request $request, QuizResultQueryService $queryService): Response
    {
        $filters = $this->extractFilters($request);
        $attempts = $queryService->buildQuery($filters, applySorting: true)->get();
        $averageScore = $attempts->isNotEmpty() ? round((float) $attempts->avg('score'), 1) : 0;

        $pdf = Pdf::loadView('guru.results.pdf', [
            'attempts' => $attempts,
            'averageScore' => $averageScore,
            'printedAt' => now()->format('d/m/Y H:i') . ' WIB',
            'printedBy' => $request->user()->name,
            'filterSummary' => $this->buildFilterSummary($filters),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('rekap-nilai-kuis-' . now()->format('Ymd-His') . '.pdf');
    }

    /**
     * @return array<string, mixed>
     */
    private function extractFilters(Request $request): array
    {
        return $request->only([
            'chapter_id',
            'quiz_id',
            'user_id',
            'class_id',
            'date_from',
            'date_to',
            'sort_by',
        ]);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function buildFilterSummary(array $filters): string
    {
        $parts = [];

        if (! empty($filters['chapter_id'])) {
            $chapter = Chapter::find($filters['chapter_id']);
            if ($chapter) {
                $parts[] = "Bab {$chapter->order}: {$chapter->title}";
            }
        }
        if (! empty($filters['quiz_id'])) {
            $quiz = Quiz::find($filters['quiz_id']);
            if ($quiz) {
                $parts[] = "Kuis: {$quiz->title}";
            }
        }
        if (! empty($filters['class_id'])) {
            $class = SchoolClass::find($filters['class_id']);
            if ($class) {
                $parts[] = "Kelas: {$class->name}";
            }
        }
        if (! empty($filters['user_id'])) {
            $student = User::find($filters['user_id']);
            if ($student) {
                $parts[] = "Siswa: {$student->name}";
            }
        }
        if (! empty($filters['date_from']) || ! empty($filters['date_to'])) {
            $from = $filters['date_from'] ?: '...';
            $to = $filters['date_to'] ?: '...';
            $parts[] = "Tanggal: {$from} s/d {$to}";
        }

        return empty($parts) ? 'Semua Data (Tanpa Filter)' : implode(' | ', $parts);
    }
}
