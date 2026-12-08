<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class DashboardController extends Controller
{
    public function guru(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $latestAttempts = Attempt::query()
                ->with(['user.schoolClass', 'quiz.chapter'])
                ->latest('finished_at')
                ->limit(5)
                ->get();

            return DataTables::of($latestAttempts)
                ->addIndexColumn()
                ->addColumn('student_name', fn (Attempt $attempt) => $attempt->user?->name ?? '-')
                ->addColumn('class_name', fn (Attempt $attempt) => $attempt->user?->schoolClass?->name ?? '-')
                ->addColumn('quiz_title', fn (Attempt $attempt) => $attempt->quiz?->title ?? '-')
                ->editColumn('score', fn (Attempt $attempt) => '<span class="badge bg-pastify-primary fs-6">' . $attempt->score . '</span>')
                ->editColumn('finished_at', fn (Attempt $attempt) => $attempt->finished_at?->format('d/m/Y H:i') ?? '-')
                ->addColumn('action', fn (Attempt $attempt) => '<a href="' . e(route('guru.results.show', $attempt)) . '" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> Detail</a>')
                ->rawColumns(['score', 'action'])
                ->make(true);
        }

        $totalSiswa = User::whereHas('role', fn ($q) => $q->where('name', 'siswa'))->count();
        $totalMateri = Material::count();
        $totalKuis = Quiz::count();
        $rataNilaiKeseluruhan = round((float) Attempt::avg('score'), 1);

        return view('dashboard.guru', compact(
            'totalSiswa',
            'totalMateri',
            'totalKuis',
            'rataNilaiKeseluruhan'
        ));
    }

    public function siswa(Request $request): View|JsonResponse
    {
        $user = $request->user()->load('schoolClass');

        if ($request->ajax()) {
            $query = Attempt::query()
                ->with(['quiz.chapter'])
                ->where('user_id', $user->id)
                ->latest('finished_at');

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('quiz_title', fn (Attempt $attempt) => $attempt->quiz?->title ?? '-')
                ->addColumn('chapter_title', fn (Attempt $attempt) => $attempt->quiz?->chapter?->title ?? '-')
                ->editColumn('score', fn (Attempt $attempt) => '<span class="badge bg-pastify-primary fs-6">' . $attempt->score . '</span>')
                ->editColumn('finished_at', fn (Attempt $attempt) => $attempt->finished_at?->format('d/m/Y H:i') ?? '-')
                ->addColumn('action', fn (Attempt $attempt) => '<a href="' . e(route('siswa.attempts.show', $attempt)) . '" class="btn btn-sm btn-outline-primary"><i class="bi bi-journal-text"></i> Pembahasan</a>')
                ->rawColumns(['score', 'action'])
                ->make(true);
        }

        $totalKuisSelesai = Attempt::where('user_id', $user->id)->count();
        $rataNilai = round((float) Attempt::where('user_id', $user->id)->avg('score'), 1);
        $nilaiTerakhir = Attempt::where('user_id', $user->id)->latest('finished_at')->value('score');
        $totalMateriTerbit = Material::where('status', 'publish')->count();

        return view('dashboard.siswa', compact(
            'user',
            'totalKuisSelesai',
            'rataNilai',
            'nilaiTerakhir',
            'totalMateriTerbit'
        ));
    }
}
