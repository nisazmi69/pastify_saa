<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Concerns\BuildsActionButtons;
use App\Http\Controllers\Controller;
use App\Http\Requests\Guru\StoreChapterRequest;
use App\Http\Requests\Guru\UpdateChapterRequest;
use App\Models\Chapter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ChapterController extends Controller
{
    use BuildsActionButtons;

    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = Chapter::query()->withCount(['materials', 'quizzes']);

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('action', function (Chapter $chapter) {
                    return $this->renderActionButtons(
                        route('guru.chapters.show', $chapter),
                        route('guru.chapters.edit', $chapter),
                        route('guru.chapters.destroy', $chapter),
                        $chapter->title
                    );
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('guru.chapters.index');
    }

    public function create(): View
    {
        $nextOrder = ((int) Chapter::max('order')) + 1;

        return view('guru.chapters.create', compact('nextOrder'));
    }

    public function store(StoreChapterRequest $request): RedirectResponse
    {
        Chapter::create($request->validated());

        return redirect()->route('guru.chapters.index')
            ->with('success', 'Data bab berhasil ditambahkan.');
    }

    public function show(Chapter $chapter): View
    {
        $chapter->load(['materials.creator', 'quizzes']);

        return view('guru.chapters.show', compact('chapter'));
    }

    public function edit(Chapter $chapter): View
    {
        return view('guru.chapters.edit', compact('chapter'));
    }

    public function update(UpdateChapterRequest $request, Chapter $chapter): RedirectResponse
    {
        $chapter->update($request->validated());

        return redirect()->route('guru.chapters.index')
            ->with('success', 'Data bab berhasil diperbarui.');
    }

    public function destroy(Chapter $chapter): RedirectResponse
    {
        $chapter->delete();

        return redirect()->route('guru.chapters.index')
            ->with('success', 'Data bab berhasil dihapus.');
    }
}
