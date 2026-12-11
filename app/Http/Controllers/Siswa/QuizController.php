<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Attempt;
use App\Models\Quiz;
use App\Models\User;
use App\Services\QrCodeService;
use App\Services\QuizSubmissionService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class QuizController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->id;

        $quizzes = Quiz::query()
            ->with(['chapter'])
            ->withCount('questions')
            ->withCount(['attempts as my_attempts_count' => fn ($q) => $q->where('user_id', $userId)])
            ->withMax(['attempts as my_best_score' => fn ($q) => $q->where('user_id', $userId)], 'score')
            ->get()
            ->sortBy(fn (Quiz $quiz) => $quiz->chapter?->order ?? 999)
            ->values();

        return view('siswa.quizzes.index', compact('quizzes'));
    }

    public function show(Request $request, Quiz $quiz, QrCodeService $qrCodeService): View
    {
        $quiz->load('chapter')->loadCount('questions');

        $myAttempts = Attempt::query()
            ->where('user_id', $request->user()->id)
            ->where('quiz_id', $quiz->id)
            ->latest('finished_at')
            ->get();

        $hasPerfectScore = $this->hasPerfectScore($request->user(), $quiz);

        $qrUrl = $qrCodeService->buildAppUrl(route('siswa.quizzes.show', $quiz, false));
        $qrSvg = $qrCodeService->generateSvg($qrUrl, 160);

        return view('siswa.quizzes.show', compact('quiz', 'myAttempts', 'hasPerfectScore', 'qrUrl', 'qrSvg'));
    }

    public function start(Request $request, Quiz $quiz): View|RedirectResponse
    {
        if ($this->hasPerfectScore($request->user(), $quiz)) {
            return redirect()->route('siswa.quizzes.show', $quiz)
                ->with('error', 'Anda sudah memperoleh nilai 100 pada kuis ini dan tidak dapat mengerjakannya lagi.');
        }

        $quiz->load(['chapter', 'questions']);

        if ($quiz->questions->isEmpty()) {
            return redirect()->route('siswa.quizzes.show', $quiz)
                ->with('error', 'Kuis ini belum memiliki soal. Silakan hubungi guru.');
        }

        $sessionKey = "quiz_started_at_{$quiz->id}";
        $startedAt = now();
        $request->session()->put($sessionKey, $startedAt->toIso8601String());

        // Acak urutan soal dan urutan pilihan jawaban yang tersedia untuk setiap siswa
        $preparedQuestions = $quiz->questions->shuffle()->values()->map(function ($question) {
            $options = collect([
                ['key' => 'A', 'text' => $question->option_a],
                ['key' => 'B', 'text' => $question->option_b],
                ['key' => 'C', 'text' => $question->option_c],
                ['key' => 'D', 'text' => $question->option_d],
                ['key' => 'E', 'text' => $question->option_e],
            ])
                ->filter(fn (array $option) => filled($option['text']))
                ->shuffle()
                ->values()
                ->all();

            return [
                'question' => $question,
                'options' => $options,
            ];
        });

        return view('siswa.quizzes.start', [
            'quiz' => $quiz,
            'preparedQuestions' => $preparedQuestions,
            'durationSeconds' => $quiz->duration_min * 60,
        ]);
    }

    public function submit(Request $request, Quiz $quiz, QuizSubmissionService $submissionService): RedirectResponse
    {
        if ($this->hasPerfectScore($request->user(), $quiz)) {
            return redirect()->route('siswa.quizzes.show', $quiz)
                ->with('error', 'Anda sudah memperoleh nilai 100 pada kuis ini dan tidak dapat mengerjakannya lagi.');
        }

        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'in:A,B,C,D,E'],
        ]);

        $sessionKey = "quiz_started_at_{$quiz->id}";
        $rawStartedAt = $request->session()->pull($sessionKey);
        $startedAt = $rawStartedAt ? Carbon::parse($rawStartedAt) : now();

        try {
            $attempt = $submissionService->submit(
                $request->user(),
                $quiz,
                $validated['answers'] ?? [],
                $startedAt
            );
        } catch (RuntimeException $e) {
            return redirect()->route('siswa.quizzes.show', $quiz)
                ->with('error', $e->getMessage());
        }

        return redirect()->route('siswa.attempts.show', $attempt)
            ->with('success', 'Jawaban kuis berhasil disimpan! Berikut nilai dan pembahasan Anda.');
    }

    private function hasPerfectScore(User $user, Quiz $quiz): bool
    {
        return Attempt::query()
            ->where('user_id', $user->id)
            ->where('quiz_id', $quiz->id)
            ->where('score', '>=', 100)
            ->exists();
    }
}
