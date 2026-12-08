<?php

namespace Database\Seeders;

use App\Models\Attempt;
use App\Models\AttemptAnswer;
use App\Models\Chapter;
use App\Models\GameScore;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;

class AttemptAndScoreSeeder extends Seeder
{
    public function run(): void
    {
        $quiz = Quiz::with('questions')->firstOrFail();
        $questions = $quiz->questions;
        $chapter1 = Chapter::where('order', 1)->firstOrFail();

        $students = User::whereHas('role', fn ($q) => $q->where('name', 'siswa'))
            ->orderBy('email')
            ->get();

        // Variasi jumlah jawaban benar untuk data demo dashboard, filter, dan export
        $correctTargets = [9, 8, 7, 10, 6];

        foreach ($students as $idx => $student) {
            $targetCorrect = $correctTargets[$idx % count($correctTargets)];
            $startedAt = now()->subDays(5 - $idx)->subMinutes(12);
            $finishedAt = (clone $startedAt)->addMinutes(9);

            $total = $questions->count();
            $score = $total > 0 ? (int) round(($targetCorrect / $total) * 100) : 0;

            $attempt = Attempt::create([
                'user_id' => $student->id,
                'quiz_id' => $quiz->id,
                'score' => $score,
                'started_at' => $startedAt,
                'finished_at' => $finishedAt,
            ]);

            foreach ($questions as $qIdx => $question) {
                $isCorrect = $qIdx < $targetCorrect;
                $chosen = $isCorrect
                    ? $question->correct_answer
                    : ($question->correct_answer === 'A' ? 'B' : 'A');

                AttemptAnswer::create([
                    'attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                    'chosen_answer' => $chosen,
                    'is_correct' => $isCorrect,
                ]);
            }

            // Contoh skor game untuk leaderboard awal
            GameScore::create([
                'user_id' => $student->id,
                'game_type' => 'tebak',
                'chapter_id' => $chapter1->id,
                'score' => (3 - ($idx % 3)) * 10 + 10,
                'played_at' => now()->subDays(3 - ($idx % 3)),
            ]);
        }
    }
}
