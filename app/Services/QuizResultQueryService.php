<?php

namespace App\Services;

use App\Models\Attempt;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class QuizResultQueryService
{
    /**
     * Membangun query Eloquent hasil kuis beserta filter dan pengurutan.
     * Digunakan bersama oleh Yajra DataTables, Export Excel, dan Export PDF.
     *
     * @param  array<string, mixed>  $filters
     */
    public function buildQuery(array $filters = [], bool $applySorting = true): Builder
    {
        $query = Attempt::query()
            ->with(['user.schoolClass', 'quiz.chapter']);

        // Filter Bab
        if (! empty($filters['chapter_id'])) {
            $chapterId = (int) $filters['chapter_id'];
            $query->whereHas('quiz', fn (Builder $q) => $q->where('chapter_id', $chapterId));
        }

        // Filter Kuis
        if (! empty($filters['quiz_id'])) {
            $query->where('quiz_id', (int) $filters['quiz_id']);
        }

        // Filter Siswa
        if (! empty($filters['user_id'])) {
            $query->where('user_id', (int) $filters['user_id']);
        }

        // Filter Kelas
        if (! empty($filters['class_id'])) {
            $classId = (int) $filters['class_id'];
            $query->whereHas('user', fn (Builder $q) => $q->where('class_id', $classId));
        }

        // Filter Rentang Tanggal (menggunakan whereBetween jika kedua batas diisi)
        $dateFrom = ! empty($filters['date_from']) ? Carbon::parse($filters['date_from'])->startOfDay() : null;
        $dateTo = ! empty($filters['date_to']) ? Carbon::parse($filters['date_to'])->endOfDay() : null;

        if ($dateFrom && $dateTo) {
            $query->whereBetween('finished_at', [$dateFrom, $dateTo]);
        } elseif ($dateFrom) {
            $query->where('finished_at', '>=', $dateFrom);
        } elseif ($dateTo) {
            $query->where('finished_at', '<=', $dateTo);
        }

        if ($applySorting) {
            $sortBy = $filters['sort_by'] ?? 'date_desc';

            match ($sortBy) {
                'score_desc' => $query->orderBy('score', 'desc')->orderBy('finished_at', 'desc'),
                'score_asc' => $query->orderBy('score', 'asc')->orderBy('finished_at', 'desc'),
                'date_asc' => $query->orderBy('finished_at', 'asc'),
                'name_asc' => $query->orderBy(
                    User::select('name')->whereColumn('users.id', 'attempts.user_id')->limit(1),
                    'asc'
                ),
                'name_desc' => $query->orderBy(
                    User::select('name')->whereColumn('users.id', 'attempts.user_id')->limit(1),
                    'desc'
                ),
                default => $query->orderBy('finished_at', 'desc'),
            };
        }

        return $query;
    }
}
