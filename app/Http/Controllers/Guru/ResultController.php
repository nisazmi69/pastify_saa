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
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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
}
