<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Concerns\BuildsActionButtons;
use App\Http\Controllers\Controller;
use App\Http\Requests\Guru\StoreQuizRequest;
use App\Http\Requests\Guru\UpdateQuizRequest;
use App\Models\Chapter;
use App\Models\Quiz;
use App\Services\QrCodeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class QuizController extends Controller
{
    use BuildsActionButtons;

    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = Quiz::query()->with(['chapter', 'creator'])->withCount('questions');

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('chapter_title', fn (Quiz $quiz) => $quiz->chapter ? "Bab {$quiz->chapter->order}: {$quiz->chapter->title}" : '-')
                ->filterColumn('chapter_title', function ($query, $keyword) {
                    $query->whereHas('chapter', fn ($q) => $q->where('title', 'like', "%{$keyword}%"));
                })
                ->editColumn('duration_min', fn (Quiz $quiz) => "{$quiz->duration_min} menit")
                ->addColumn('action', function (Quiz $quiz) {
                    return $this->renderActionButtons(
                        route('guru.quizzes.show', $quiz),
                        route('guru.quizzes.edit', $quiz),
                        route('guru.quizzes.destroy', $quiz),
                        $quiz->title
                    );
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('guru.quizzes.index');
    }

    public function create(): View
    {
        $chapters = Chapter::orderBy('order')->get();

        return view('guru.quizzes.create', compact('chapters'));
    }

    public function store(StoreQuizRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $quiz = Quiz::create([
            'chapter_id' => $validated['chapter_id'],
            'title' => $validated['title'],
            'duration_min' => $validated['duration_min'],
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('guru.quizzes.show', $quiz)
            ->with('success', 'Kuis berhasil dibuat. Silakan tambahkan soal pilihan ganda.');
    }

    public function show(Request $request, Quiz $quiz, QrCodeService $qrCodeService): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = $quiz->questions()->newQuery();

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('question_text', fn ($q) => str($q->question_text)->limit(90))
                ->editColumn('correct_answer', fn ($q) => '<span class="badge bg-success">' . e($q->correct_answer) . '</span>')
                ->addColumn('action', function ($question) use ($quiz) {
                    return $this->renderActionButtons(
                        route('guru.quizzes.questions.show', [$quiz, $question]),
                        route('guru.quizzes.questions.edit', [$quiz, $question]),
                        route('guru.quizzes.questions.destroy', [$quiz, $question]),
                        'Soal #' . $question->id
                    );
                })
                ->rawColumns(['correct_answer', 'action'])
                ->make(true);
        }

        $quiz->load(['chapter', 'creator'])->loadCount('questions');
        $qrUrl = $qrCodeService->buildAppUrl(route('siswa.quizzes.show', $quiz, false));
        $qrSvg = $qrCodeService->generateSvg($qrUrl, 160);

        return view('guru.quizzes.show', compact('quiz', 'qrUrl', 'qrSvg'));
    }

    public function downloadQr(Quiz $quiz, QrCodeService $qrCodeService): Response
    {
        $qrUrl = $qrCodeService->buildAppUrl(route('siswa.quizzes.show', $quiz, false));
        $svg = $qrCodeService->generateSvg($qrUrl, 320);

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="qr-kuis-' . $quiz->id . '.svg"',
        ]);
    }

    public function edit(Quiz $quiz): View
    {
        $chapters = Chapter::orderBy('order')->get();

        return view('guru.quizzes.edit', compact('quiz', 'chapters'));
    }

    public function update(UpdateQuizRequest $request, Quiz $quiz): RedirectResponse
    {
        $quiz->update($request->validated());

        return redirect()->route('guru.quizzes.index')
            ->with('success', 'Data kuis berhasil diperbarui.');
    }

    public function destroy(Quiz $quiz): RedirectResponse
    {
        $quiz->delete();

        return redirect()->route('guru.quizzes.index')
            ->with('success', 'Kuis beserta seluruh soalnya berhasil dihapus.');
    }
}
