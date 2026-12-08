<?php

namespace App\Services;

use App\Models\Attempt;
use App\Models\AttemptAnswer;
use App\Models\Quiz;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class QuizSubmissionService
{
    /**
     * Memproses pengumpulan jawaban kuis siswa dalam satu transaksi database.
     * Jika salah satu langkah gagal, seluruh perubahan otomatis di-rollback.
     *
     * @param  array<int|string, string|null>  $answers  Peta [question_id => 'A'|'B'|'C'|'D'|'E'|null]
     */
    public function submit(User $user, Quiz $quiz, array $answers, ?Carbon $startedAt = null): Attempt
    {
        $quiz->loadMissing('questions');

        try {
            // Memulai transaksi database agar penyimpanan attempt, jawaban, dan skor bersifat atomik.
            return DB::transaction(function () use ($user, $quiz, $answers, $startedAt) {
                $questions = $quiz->questions;

                if ($questions->isEmpty()) {
                    throw new RuntimeException('Kuis belum memiliki soal.');
                }

                // 1. Simpan baris percobaan (attempt) awal dengan skor sementara 0.
                $attempt = Attempt::create([
                    'user_id' => $user->id,
                    'quiz_id' => $quiz->id,
                    'score' => 0,
                    'started_at' => $startedAt ?? now(),
                    'finished_at' => now(),
                ]);

                $correctCount = 0;

                // 2. Simpan seluruh jawaban siswa ke tabel attempt_answers.
                foreach ($questions as $question) {
                    $rawAnswer = $answers[$question->id] ?? null;
                    $chosen = is_string($rawAnswer) ? strtoupper(trim($rawAnswer)) : null;

                    if (! in_array($chosen, ['A', 'B', 'C', 'D', 'E'], true)) {
                        $chosen = null;
                    }

                    $isCorrect = $chosen !== null && $chosen === strtoupper($question->correct_answer);
                    if ($isCorrect) {
                        $correctCount++;
                    }

                    AttemptAnswer::create([
                        'attempt_id' => $attempt->id,
                        'question_id' => $question->id,
                        'chosen_answer' => $chosen,
                        'is_correct' => $isCorrect,
                    ]);
                }

                // 3. Hitung nilai skala 0-100 (dibulatkan) lalu perbarui kolom score di attempts.
                $score = (int) round(($correctCount / $questions->count()) * 100);
                $attempt->update(['score' => $score]);

                return $attempt->fresh(['quiz.chapter', 'attemptAnswers.question']);
            });
        } catch (Throwable $e) {
            // 4. Jika terjadi error di langkah mana pun, DB::transaction otomatis melakukan rollback.
            Log::error('Gagal menyimpan pengerjaan kuis (transaksi di-rollback).', [
                'user_id' => $user->id,
                'quiz_id' => $quiz->id,
                'error' => $e->getMessage(),
            ]);

            throw new RuntimeException(
                'Maaf, terjadi gangguan saat menyimpan jawaban kuis. Seluruh data dibatalkan dengan aman, silakan coba kirim ulang.',
                0,
                $e
            );
        }
    }
}
