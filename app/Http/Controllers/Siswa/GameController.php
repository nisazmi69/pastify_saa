<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\GameItem;
use App\Models\GameScore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class GameController extends Controller
{
    public function index(): View
    {
        $chapters = Chapter::query()
            ->with(['gameItems:id,chapter_id,game_type'])
            ->orderBy('order')
            ->get()
            ->map(function (Chapter $chapter) {
                $modeKey = GameItem::modeForChapter((int) $chapter->order);
                $modeMeta = GameItem::modeMeta($modeKey);
                $minRequired = in_array($modeKey, ['kronologi', 'memori'], true) ? 2 : 1;
                $itemCount = $chapter->gameItems->where('game_type', $modeKey)->count();

                $chapter->setAttribute('assigned_mode_key', $modeKey);
                $chapter->setAttribute('assigned_mode_meta', $modeMeta);
                $chapter->setAttribute('assigned_item_count', $itemCount);
                $chapter->setAttribute('assigned_min_required', $minRequired);

                return $chapter;
            });

        return view('siswa.games.index', compact('chapters'));
    }

    public function playTebak(Chapter $chapter): View|RedirectResponse
    {
        $items = $this->getChapterItems($chapter, 'tebak')->shuffle()->values();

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

        $items = $this->getChapterItems($chapter, 'tebak');
        if ($items->isEmpty()) {
            return redirect()->route('siswa.games.index')
                ->with('error', 'Item game tidak ditemukan.');
        }

        $submittedAnswers = $validated['answers'] ?? [];
        $correctCount = 0;
        $reviews = [];

        foreach ($items as $item) {
            $userAnswer = trim((string) ($submittedAnswers[$item->id] ?? ''));
            $isCorrect = $this->normalizeText($userAnswer) !== ''
                && $this->normalizeText($userAnswer) === $this->normalizeText($item->answer);

            if ($isCorrect) {
                $correctCount++;
            }

            $reviews[] = [
                'clue' => $item->clue_text,
                'user_answer' => $userAnswer !== '' ? $userAnswer : '(kosong)',
                'correct_answer' => $item->answer,
                'is_correct' => $isCorrect,
                'points' => $isCorrect ? 10 : 0,
            ];
        }

        return $this->saveScoreAndResult(
            $request,
            $chapter,
            'tebak',
            $correctCount * 10,
            $correctCount,
            $items->count(),
            $reviews
        );
    }

    public function playKronologi(Chapter $chapter): View|RedirectResponse
    {
        $items = $this->getChapterItems($chapter, 'kronologi', ordered: true);

        if ($items->count() < 2) {
            return redirect()->route('siswa.games.index')
                ->with('error', 'Bab ini membutuhkan minimal 2 peristiwa kronologi untuk dimainkan.');
        }

        return view('siswa.games.kronologi', [
            'chapter' => $chapter,
            'items' => $items->shuffle()->values(),
        ]);
    }

    public function submitKronologi(Request $request, Chapter $chapter): View|RedirectResponse
    {
        $validated = $request->validate([
            'order' => ['required', 'array', 'min:1'],
            'order.*' => ['required', 'integer'],
        ]);

        $expectedItems = $this->getChapterItems($chapter, 'kronologi', ordered: true)->values();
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
                'points' => $isCorrect ? 10 : 0,
            ];
        }

        return $this->saveScoreAndResult(
            $request,
            $chapter,
            'kronologi',
            $correctCount * 10,
            $correctCount,
            $expectedItems->count(),
            $reviews
        );
    }

    public function playMemori(Chapter $chapter): View|RedirectResponse
    {
        $items = $this->getChapterItems($chapter, 'memori');
        if ($items->count() < 2) {
            return redirect()->route('siswa.games.index')
                ->with('error', 'Bab ini membutuhkan minimal 2 pasangan Kartu Memori.');
        }

        $cards = collect();
        foreach ($items as $item) {
            $cards->push([
                'uid' => "tokoh_{$item->id}",
                'pair_id' => $item->id,
                'side' => 'Tokoh',
                'text' => $item->answer,
            ]);
            $cards->push([
                'uid' => "peristiwa_{$item->id}",
                'pair_id' => $item->id,
                'side' => 'Peristiwa / Peran',
                'text' => $item->clue_text,
            ]);
        }

        return view('siswa.games.memori', [
            'chapter' => $chapter,
            'items' => $items,
            'cards' => $cards->shuffle()->values(),
        ]);
    }

    public function submitMemori(Request $request, Chapter $chapter): View|RedirectResponse
    {
        $validated = $request->validate([
            'matched_ids' => ['nullable', 'array'],
            'matched_ids.*' => ['integer'],
            'moves' => ['nullable', 'integer', 'min:0'],
        ]);

        $items = $this->getChapterItems($chapter, 'memori');
        if ($items->isEmpty()) {
            return redirect()->route('siswa.games.index')
                ->with('error', 'Item Kartu Memori tidak ditemukan.');
        }

        $validIds = $items->pluck('id')->map(fn ($id) => (int) $id)->all();
        $matchedIds = collect($validated['matched_ids'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->filter(fn ($id) => in_array($id, $validIds, true))
            ->values()
            ->all();

        $matchedCount = count($matchedIds);
        $moves = (int) ($validated['moves'] ?? 0);
        $efficiencyBonus = ($matchedCount === $items->count() && $moves > 0 && $moves <= $items->count() + 3) ? 10 : 0;
        $score = ($matchedCount * 10) + $efficiencyBonus;

        $reviews = [];
        foreach ($items as $item) {
            $isMatched = in_array((int) $item->id, $matchedIds, true);
            $reviews[] = [
                'clue' => $item->clue_text,
                'user_answer' => $isMatched ? $item->answer . ' (Cocok)' : '(Belum dicocokkan)',
                'correct_answer' => $item->answer,
                'is_correct' => $isMatched,
                'points' => $isMatched ? 10 : 0,
            ];
        }

        $note = $efficiencyBonus > 0
            ? "Semua pasangan cocok dalam {$moves} langkah (+{$efficiencyBonus} bonus efisiensi)."
            : ($moves > 0 ? "Diselesaikan dalam {$moves} langkah." : null);

        return $this->saveScoreAndResult(
            $request,
            $chapter,
            'memori',
            $score,
            $matchedCount,
            $items->count(),
            $reviews,
            $note
        );
    }

    public function playBenarSalah(Chapter $chapter): View|RedirectResponse
    {
        $items = $this->getChapterItems($chapter, 'benar_salah')->shuffle()->values();
        if ($items->isEmpty()) {
            return redirect()->route('siswa.games.index')
                ->with('error', 'Belum ada soal Benar atau Salah Cepat untuk bab ini.');
        }

        $durationSeconds = max(30, $items->count() * 10);

        return view('siswa.games.benar_salah', compact('chapter', 'items', 'durationSeconds'));
    }

    public function submitBenarSalah(Request $request, Chapter $chapter): View|RedirectResponse
    {
        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'in:Benar,Salah'],
            'remaining_seconds' => ['nullable', 'integer', 'min:0', 'max:300'],
        ]);

        $items = $this->getChapterItems($chapter, 'benar_salah');
        if ($items->isEmpty()) {
            return redirect()->route('siswa.games.index')
                ->with('error', 'Item Benar atau Salah tidak ditemukan.');
        }

        $submittedAnswers = $validated['answers'] ?? [];
        $correctCount = 0;
        $reviews = [];

        foreach ($items as $item) {
            $userAnswer = trim((string) ($submittedAnswers[$item->id] ?? ''));
            $isCorrect = $userAnswer !== ''
                && $this->normalizeText($userAnswer) === $this->normalizeText($item->answer);

            if ($isCorrect) {
                $correctCount++;
            }

            $reviews[] = [
                'clue' => $item->clue_text,
                'user_answer' => $userAnswer !== '' ? $userAnswer : '(waktu habis / kosong)',
                'correct_answer' => $item->answer,
                'is_correct' => $isCorrect,
                'points' => $isCorrect ? 10 : 0,
            ];
        }

        $maxDuration = max(30, $items->count() * 10);
        $remaining = min($maxDuration, max(0, (int) ($validated['remaining_seconds'] ?? 0)));
        $speedBonus = $correctCount >= (int) ceil($items->count() / 2) ? intdiv($remaining, 10) : 0;
        $score = ($correctCount * 10) + $speedBonus;

        $note = $speedBonus > 0 ? "Termasuk +{$speedBonus} poin bonus kecepatan (sisa waktu {$remaining} detik)." : null;

        return $this->saveScoreAndResult(
            $request,
            $chapter,
            'benar_salah',
            $score,
            $correctCount,
            $items->count(),
            $reviews,
            $note
        );
    }

    public function playPetunjukBertahap(Chapter $chapter): View|RedirectResponse
    {
        $items = $this->getChapterItems($chapter, 'petunjuk_bertahap')->shuffle()->values();
        if ($items->isEmpty()) {
            return redirect()->route('siswa.games.index')
                ->with('error', 'Belum ada soal Tebak Petunjuk Bertahap untuk bab ini.');
        }

        return view('siswa.games.petunjuk_bertahap', compact('chapter', 'items'));
    }

    public function submitPetunjukBertahap(Request $request, Chapter $chapter): View|RedirectResponse
    {
        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'string', 'max:255'],
            'clues_used' => ['nullable', 'array'],
            'clues_used.*' => ['nullable', 'integer', 'min:1', 'max:10'],
        ]);

        $items = $this->getChapterItems($chapter, 'petunjuk_bertahap');
        if ($items->isEmpty()) {
            return redirect()->route('siswa.games.index')
                ->with('error', 'Item Tebak Petunjuk Bertahap tidak ditemukan.');
        }

        $submittedAnswers = $validated['answers'] ?? [];
        $submittedClues = $validated['clues_used'] ?? [];
        $correctCount = 0;
        $totalScore = 0;
        $reviews = [];

        foreach ($items as $item) {
            $clueSteps = $item->clue_steps;
            $maxClues = count($clueSteps);
            $cluesUsed = max(1, min($maxClues, (int) ($submittedClues[$item->id] ?? 1)));

            $userAnswer = trim((string) ($submittedAnswers[$item->id] ?? ''));
            $isCorrect = $this->normalizeText($userAnswer) !== ''
                && $this->normalizeText($userAnswer) === $this->normalizeText($item->answer);

            $points = $isCorrect ? max(10, ($maxClues + 1 - $cluesUsed) * 10) : 0;
            if ($isCorrect) {
                $correctCount++;
                $totalScore += $points;
            }

            $reviews[] = [
                'clue' => $clueSteps[0] . " (memakai {$cluesUsed} dari {$maxClues} petunjuk)",
                'user_answer' => $userAnswer !== '' ? $userAnswer : '(kosong)',
                'correct_answer' => $item->answer,
                'is_correct' => $isCorrect,
                'points' => $points,
            ];
        }

        return $this->saveScoreAndResult(
            $request,
            $chapter,
            'petunjuk_bertahap',
            $totalScore,
            $correctCount,
            $items->count(),
            $reviews,
            'Makin sedikit petunjuk yang dibuka, makin besar poin per soal (30 / 20 / 10).'
        );
    }

    public function playSusunKata(Chapter $chapter): View|RedirectResponse
    {
        $items = $this->getChapterItems($chapter, 'susun_kata')->shuffle()->values();
        if ($items->isEmpty()) {
            return redirect()->route('siswa.games.index')
                ->with('error', 'Belum ada soal Susun Kata untuk bab ini.');
        }

        $preparedItems = $items->map(function (GameItem $item) {
            $cleanWord = mb_strtoupper(preg_replace('/\s+/', '', trim((string) $item->answer)) ?? '');
            $letters = mb_str_split($cleanWord);
            $shuffled = $letters;

            if (count($shuffled) > 1) {
                for ($attempt = 0; $attempt < 5; $attempt++) {
                    shuffle($shuffled);
                    if ($shuffled !== $letters) {
                        break;
                    }
                }
            }

            return [
                'item' => $item,
                'letters' => $shuffled,
                'word_length' => count($letters),
            ];
        });

        return view('siswa.games.susun_kata', compact('chapter', 'preparedItems'));
    }

    public function submitSusunKata(Request $request, Chapter $chapter): View|RedirectResponse
    {
        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'string', 'max:255'],
        ]);

        $items = $this->getChapterItems($chapter, 'susun_kata');
        if ($items->isEmpty()) {
            return redirect()->route('siswa.games.index')
                ->with('error', 'Item Susun Kata tidak ditemukan.');
        }

        $submittedAnswers = $validated['answers'] ?? [];
        $correctCount = 0;
        $reviews = [];

        foreach ($items as $item) {
            $userAnswer = trim((string) ($submittedAnswers[$item->id] ?? ''));
            $isCorrect = $this->normalizeWord($userAnswer) !== ''
                && $this->normalizeWord($userAnswer) === $this->normalizeWord($item->answer);

            if ($isCorrect) {
                $correctCount++;
            }

            $reviews[] = [
                'clue' => $item->clue_text,
                'user_answer' => $userAnswer !== '' ? strtoupper($userAnswer) : '(kosong)',
                'correct_answer' => $item->answer,
                'is_correct' => $isCorrect,
                'points' => $isCorrect ? 10 : 0,
            ];
        }

        return $this->saveScoreAndResult(
            $request,
            $chapter,
            'susun_kata',
            $correctCount * 10,
            $correctCount,
            $items->count(),
            $reviews
        );
    }

    public function leaderboard(Request $request): View
    {
        $gameType = $request->input('game_type');
        $chapterId = $request->input('chapter_id');
        $validTypes = array_keys(GameItem::MODES);

        $scores = GameScore::query()
            ->with(['user.schoolClass', 'chapter'])
            ->when(in_array($gameType, $validTypes, true), fn ($q) => $q->where('game_type', $gameType))
            ->when(! empty($chapterId), fn ($q) => $q->where('chapter_id', (int) $chapterId))
            ->orderBy('score', 'desc')
            ->orderBy('played_at', 'asc')
            ->limit(30)
            ->get();

        $chapters = Chapter::orderBy('order')->get();
        $modeOptions = GameItem::modeOptions();

        return view('siswa.games.leaderboard', compact('scores', 'chapters', 'gameType', 'chapterId', 'modeOptions'));
    }

    /**
     * @return Collection<int, GameItem>
     */
    private function getChapterItems(Chapter $chapter, string $gameType, bool $ordered = false): Collection
    {
        return GameItem::query()
            ->where('chapter_id', $chapter->id)
            ->where('game_type', $gameType)
            ->when($ordered, fn ($q) => $q->orderBy('order_no')->orderBy('id'))
            ->get();
    }

    /**
     * @param  array<int, array<string, mixed>>  $reviews
     */
    private function saveScoreAndResult(
        Request $request,
        Chapter $chapter,
        string $gameType,
        int $score,
        int $correctCount,
        int $totalItems,
        array $reviews,
        ?string $note = null
    ): View {
        GameScore::create([
            'user_id' => $request->user()->id,
            'game_type' => $gameType,
            'chapter_id' => $chapter->id,
            'score' => $score,
            'played_at' => now(),
        ]);

        $meta = GameItem::modeMeta($gameType);

        return view('siswa.games.result', [
            'chapter' => $chapter,
            'gameType' => $gameType,
            'gameLabel' => $meta['label'],
            'score' => $score,
            'correctCount' => $correctCount,
            'totalItems' => $totalItems,
            'reviews' => $reviews,
            'note' => $note,
        ]);
    }

    private function normalizeText(string $value): string
    {
        $collapsed = preg_replace('/\s+/', ' ', trim($value)) ?? '';

        return mb_strtolower($collapsed);
    }

    private function normalizeWord(string $value): string
    {
        $stripped = preg_replace('/\s+/', '', trim($value)) ?? '';

        return mb_strtolower($stripped);
    }
}
