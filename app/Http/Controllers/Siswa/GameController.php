<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\GameItem;
use App\Models\GameScore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GameController extends Controller
{
    public function index(): View
    {
        $chapters = Chapter::query()
            ->withCount([
                'gameItems as tebak_count' => fn ($q) => $q->where('game_type', 'tebak'),
                'gameItems as kronologi_count' => fn ($q) => $q->where('game_type', 'kronologi'),
            ])
            ->orderBy('order')
            ->get();

        return view('siswa.games.index', compact('chapters'));
    }

    public function playTebak(Chapter $chapter): View|RedirectResponse
    {
        $items = GameItem::query()
            ->where('chapter_id', $chapter->id)
            ->where('game_type', 'tebak')
            ->get()
            ->shuffle()
            ->values();

        if ($items->isEmpty()) {
            return redirect()->route('siswa.games.index')
                ->with('error', 'Belum ada soal Tebak Tokoh/Peristiwa untuk bab ini.');
        }

        return view('siswa.games.tebak', compact('chapter', 'items'));
    }

    public function submitTebak(Request $request, Chapter $chapter): View|RedirectResponse
    {
        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'string', 'max:255'],
        ]);

        $items = GameItem::query()
            ->where('chapter_id', $chapter->id)
            ->where('game_type', 'tebak')
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('siswa.games.index')
                ->with('error', 'Item game tidak ditemukan.');
        }

        $submittedAnswers = $validated['answers'] ?? [];
        $correctCount = 0;
        $reviews = [];

        foreach ($items as $item) {
            $userAnswer = trim((string) ($submittedAnswers[$item->id] ?? ''));
            $normalizedUser = $this->normalizeText($userAnswer);
            $normalizedKey = $this->normalizeText($item->answer);
            $isCorrect = $normalizedUser !== '' && $normalizedUser === $normalizedKey;

            if ($isCorrect) {
                $correctCount++;
            }

            $reviews[] = [
                'clue' => $item->clue_text,
                'user_answer' => $userAnswer !== '' ? $userAnswer : '(kosong)',
                'correct_answer' => $item->answer,
                'is_correct' => $isCorrect,
            ];
        }

        // Poin tetap: 10 poin per jawaban benar (tanpa bonus waktu)
        $score = $correctCount * 10;

        GameScore::create([
            'user_id' => $request->user()->id,
            'game_type' => 'tebak',
            'chapter_id' => $chapter->id,
            'score' => $score,
            'played_at' => now(),
        ]);

        return view('siswa.games.result', [
            'chapter' => $chapter,
            'gameType' => 'tebak',
            'gameLabel' => 'Tebak Tokoh / Peristiwa',
            'score' => $score,
            'correctCount' => $correctCount,
            'totalItems' => $items->count(),
            'reviews' => $reviews,
        ]);
    }

    public function playKronologi(Chapter $chapter): View|RedirectResponse
    {
        $items = GameItem::query()
            ->where('chapter_id', $chapter->id)
            ->where('game_type', 'kronologi')
            ->orderBy('order_no')
            ->orderBy('id')
            ->get();

        if ($items->count() < 2) {
            return redirect()->route('siswa.games.index')
                ->with('error', 'Bab ini membutuhkan minimal 2 peristiwa kronologi untuk dimainkan.');
        }

        $shuffledItems = $items->shuffle()->values();

        return view('siswa.games.kronologi', [
            'chapter' => $chapter,
            'items' => $shuffledItems,
        ]);
    }

    public function submitKronologi(Request $request, Chapter $chapter): View|RedirectResponse
    {
        $validated = $request->validate([
            'order' => ['required', 'array', 'min:1'],
            'order.*' => ['required', 'integer'],
        ]);

        $expectedItems = GameItem::query()
            ->where('chapter_id', $chapter->id)
            ->where('game_type', 'kronologi')
            ->orderBy('order_no')
            ->orderBy('id')
            ->get()
            ->values();

        if ($expectedItems->isEmpty()) {
            return redirect()->route('siswa.games.index')
                ->with('error', 'Item kronologi tidak ditemukan.');
        }

        $submittedIds = array_values(array_map('intval', $validated['order']));
        $itemsById = $expectedItems->keyBy('id');

        $correctCount = 0;
        $reviews = [];

        foreach ($expectedItems as $index => $expectedItem) {
            $submittedId = $submittedIds[$index] ?? null;
            $submittedItem = $submittedId ? ($itemsById[$submittedId] ?? null) : null;
            $isCorrect = $submittedId !== null && $submittedId === (int) $expectedItem->id;

            if ($isCorrect) {
                $correctCount++;
            }

            $reviews[] = [
                'position' => $index + 1,
                'user_answer' => $submittedItem?->answer ?? '(tidak ada)',
                'correct_answer' => $expectedItem->answer,
                'clue' => $expectedItem->clue_text,
                'is_correct' => $isCorrect,
            ];
        }

        // Poin tetap: 10 poin per peristiwa yang ditempatkan di posisi benar
        $score = $correctCount * 10;

        GameScore::create([
            'user_id' => $request->user()->id,
            'game_type' => 'kronologi',
            'chapter_id' => $chapter->id,
            'score' => $score,
            'played_at' => now(),
        ]);

        return view('siswa.games.result', [
            'chapter' => $chapter,
            'gameType' => 'kronologi',
            'gameLabel' => 'Susun Kronologi',
            'score' => $score,
            'correctCount' => $correctCount,
            'totalItems' => $expectedItems->count(),
            'reviews' => $reviews,
        ]);
    }

    public function leaderboard(Request $request): View
    {
        $gameType = $request->input('game_type');
        $chapterId = $request->input('chapter_id');

        $scores = GameScore::query()
            ->with(['user.schoolClass', 'chapter'])
            ->when(in_array($gameType, ['tebak', 'kronologi'], true), fn ($q) => $q->where('game_type', $gameType))
            ->when(! empty($chapterId), fn ($q) => $q->where('chapter_id', (int) $chapterId))
            ->orderBy('score', 'desc')
            ->orderBy('played_at', 'asc')
            ->limit(30)
            ->get();

        $chapters = Chapter::orderBy('order')->get();

        return view('siswa.games.leaderboard', compact('scores', 'chapters', 'gameType', 'chapterId'));
    }

    private function normalizeText(string $value): string
    {
        $collapsed = preg_replace('/\s+/', ' ', trim($value)) ?? '';

        return mb_strtolower($collapsed);
    }
}
