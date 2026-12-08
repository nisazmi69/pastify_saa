<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Concerns\BuildsActionButtons;
use App\Http\Controllers\Controller;
use App\Http\Requests\Guru\StoreSchoolClassRequest;
use App\Http\Requests\Guru\UpdateSchoolClassRequest;
use App\Models\SchoolClass;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class SchoolClassController extends Controller
{
    use BuildsActionButtons;

    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = SchoolClass::query()->withCount('users');

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('action', function (SchoolClass $schoolClass) {
                    return $this->renderActionButtons(
                        route('guru.classes.show', $schoolClass),
                        route('guru.classes.edit', $schoolClass),
                        route('guru.classes.destroy', $schoolClass),
                        $schoolClass->name
                    );
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('guru.classes.index');
    }

    public function create(): View
    {
        return view('guru.classes.create');
    }

    public function store(StoreSchoolClassRequest $request): RedirectResponse
    {
        SchoolClass::create($request->validated());

        return redirect()->route('guru.classes.index')
            ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function show(SchoolClass $schoolClass): View
    {
        $schoolClass->load(['users' => fn ($q) => $q->orderBy('name')]);

        return view('guru.classes.show', compact('schoolClass'));
    }

    public function edit(SchoolClass $schoolClass): View
    {
        return view('guru.classes.edit', compact('schoolClass'));
    }

    public function update(UpdateSchoolClassRequest $request, SchoolClass $schoolClass): RedirectResponse
    {
        $schoolClass->update($request->validated());

        return redirect()->route('guru.classes.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(SchoolClass $schoolClass): RedirectResponse
    {
        $schoolClass->delete();

        return redirect()->route('guru.classes.index')
            ->with('success', 'Data kelas berhasil dihapus.');
    }
}
