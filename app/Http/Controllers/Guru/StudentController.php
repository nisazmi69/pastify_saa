<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Concerns\BuildsActionButtons;
use App\Http\Controllers\Controller;
use App\Http\Requests\Guru\StoreStudentRequest;
use App\Http\Requests\Guru\UpdateStudentRequest;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class StudentController extends Controller
{
    use BuildsActionButtons;

    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = User::query()
                ->with(['schoolClass', 'role'])
                ->whereHas('role', fn ($q) => $q->where('name', 'siswa'));

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('class_name', fn (User $student) => $student->schoolClass?->name ?? '-')
                ->filterColumn('class_name', function ($query, $keyword) {
                    $query->whereHas('schoolClass', fn ($q) => $q->where('name', 'like', "%{$keyword}%"));
                })
                ->addColumn('action', function (User $student) {
                    return $this->renderActionButtons(
                        route('guru.students.show', $student),
                        route('guru.students.edit', $student),
                        route('guru.students.destroy', $student),
                        $student->name
                    );
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('guru.students.index');
    }

    public function create(): View
    {
        $classes = SchoolClass::orderBy('name')->get();

        return view('guru.students.create', compact('classes'));
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $siswaRole = Role::where('name', 'siswa')->firstOrFail();

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'class_id' => $validated['class_id'],
            'role_id' => $siswaRole->id,
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('guru.students.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(User $student): View
    {
        $this->ensureStudent($student);
        $student->load(['schoolClass', 'attempts.quiz.chapter']);

        return view('guru.students.show', compact('student'));
    }

    public function edit(User $student): View
    {
        $this->ensureStudent($student);
        $classes = SchoolClass::orderBy('name')->get();

        return view('guru.students.edit', compact('student', 'classes'));
    }

    public function update(UpdateStudentRequest $request, User $student): RedirectResponse
    {
        $this->ensureStudent($student);
        $validated = $request->validated();

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'class_id' => $validated['class_id'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $student->update($data);

        return redirect()->route('guru.students.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(User $student): RedirectResponse
    {
        $this->ensureStudent($student);
        $student->delete();

        return redirect()->route('guru.students.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }

    private function ensureStudent(User $user): void
    {
        $user->loadMissing('role');

        if (! $user->isSiswa()) {
            abort(404, 'Data siswa tidak ditemukan.');
        }
    }
}
