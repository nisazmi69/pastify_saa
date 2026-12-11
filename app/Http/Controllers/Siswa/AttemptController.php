<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Attempt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class AttemptController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = Attempt::query()
                ->with(['quiz.chapter'])
                ->where('user_id', $request->user()->id);

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('quiz_title', fn (Attempt $attempt) => $attempt->quiz?->title ?? '-')
                ->filterColumn('quiz_title', function ($query, $keyword) {
                    $query->whereHas('quiz', fn ($q) => $q->where('title', 'like', "%{$keyword}%"));
                })
                ->addColumn('chapter_title', fn (Attempt $attempt) => $attempt->quiz?->chapter?->title ?? '-')
                ->editColumn('score', fn (Attempt $attempt) => '<span class="badge bg-pastify-primary fs-6">' . $attempt->score . '</span>')
                ->editColumn('finished_at', fn (Attempt $attempt) => $attempt->finished_at?->format('d/m/Y H:i') ?? '-')
                ->addColumn('action', function (Attempt $attempt) {
                    return '<a href="' . e(route('siswa.attempts.show', $attempt)) . '" class="btn btn-sm btn-outline-primary">'
                        . '<i class="bi bi-journal-text me-1"></i> Pembahasan</a>';
                })
                ->rawColumns(['score', 'action'])
                ->make(true);
        }

        return view('siswa.attempts.index');
    }

    public function show(Request $request, Attempt $attempt): View
    {
        if ((int) $attempt->user_id !== (int) $request->user()->id) {
            abort(403, 'Anda tidak memiliki izin melihat hasil kuis siswa lain.');
        }

        $attempt->load(['quiz.chapter', 'attemptAnswers.question']);

        $totalQuestions = $attempt->attemptAnswers->count();
        $correctCount = $attempt->attemptAnswers->where('is_correct', true)->count();
        $hasPerfectScore = Attempt::query()
            ->where('user_id', $request->user()->id)
            ->where('quiz_id', $attempt->quiz_id)
            ->where('score', '>=', 100)
            ->exists();

        return view('siswa.attempts.show', compact('attempt', 'totalQuestions', 'correctCount', 'hasPerfectScore'));
    }
}
