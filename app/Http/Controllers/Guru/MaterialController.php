<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Concerns\BuildsActionButtons;
use App\Http\Controllers\Controller;
use App\Http\Requests\Guru\StoreMaterialRequest;
use App\Http\Requests\Guru\UpdateMaterialRequest;
use App\Models\Chapter;
use App\Models\Material;
use App\Services\QrCodeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class MaterialController extends Controller
{
    use BuildsActionButtons;

    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = Material::query()->with(['chapter', 'creator']);

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('chapter_title', fn (Material $material) => $material->chapter ? "Bab {$material->chapter->order}: {$material->chapter->title}" : '-')
                ->filterColumn('chapter_title', function ($query, $keyword) {
                    $query->whereHas('chapter', fn ($q) => $q->where('title', 'like', "%{$keyword}%"));
                })
                ->editColumn('status', function (Material $material) {
                    if ($material->status === 'publish') {
                        return '<span class="badge bg-success">Publish</span>';
                    }

                    return '<span class="badge bg-secondary">Draft</span>';
                })
                ->addColumn('action', function (Material $material) {
                    return $this->renderActionButtons(
                        route('guru.materials.show', $material),
                        route('guru.materials.edit', $material),
                        route('guru.materials.destroy', $material),
                        $material->title
                    );
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        return view('guru.materials.index');
    }

    public function create(): View
    {
        $chapters = Chapter::orderBy('order')->get();

        return view('guru.materials.create', compact('chapters'));
    }

    public function store(StoreMaterialRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('materials', 'public');
        }

        Material::create([
            'chapter_id' => $validated['chapter_id'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'image_path' => $imagePath,
            'video_url' => $validated['video_url'] ?? null,
            'status' => $validated['status'],
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('guru.materials.index')
            ->with('success', 'Materi pembelajaran berhasil ditambahkan.');
    }

    public function show(Material $material, QrCodeService $qrCodeService): View
    {
        $material->load(['chapter', 'creator']);
        $qrUrl = $qrCodeService->buildAppUrl(route('siswa.materials.show', $material, false));
        $qrSvg = $qrCodeService->generateSvg($qrUrl, 180);

        return view('guru.materials.show', compact('material', 'qrUrl', 'qrSvg'));
    }

    public function downloadQr(Material $material, QrCodeService $qrCodeService): Response
    {
        $qrUrl = $qrCodeService->buildAppUrl(route('siswa.materials.show', $material, false));
        $svg = $qrCodeService->generateSvg($qrUrl, 320);

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="qr-materi-' . $material->id . '.svg"',
        ]);
    }

    public function edit(Material $material): View
    {
        $chapters = Chapter::orderBy('order')->get();

        return view('guru.materials.edit', compact('material', 'chapters'));
    }

    public function update(UpdateMaterialRequest $request, Material $material): RedirectResponse
    {
        $validated = $request->validated();
        $imagePath = $material->image_path;

        if ($request->boolean('remove_image') && $imagePath) {
            Storage::disk('public')->delete($imagePath);
            $imagePath = null;
        }

        if ($request->hasFile('image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('materials', 'public');
        }

        $material->update([
            'chapter_id' => $validated['chapter_id'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'image_path' => $imagePath,
            'video_url' => $validated['video_url'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()->route('guru.materials.index')
            ->with('success', 'Materi pembelajaran berhasil diperbarui.');
    }

    public function destroy(Material $material): RedirectResponse
    {
        if ($material->image_path) {
            Storage::disk('public')->delete($material->image_path);
        }

        $material->delete();

        return redirect()->route('guru.materials.index')
            ->with('success', 'Materi pembelajaran berhasil dihapus.');
    }
}
