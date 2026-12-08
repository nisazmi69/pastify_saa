<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Material;
use App\Services\QrCodeService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function index(Request $request): View
    {
        $chapterId = $request->input('chapter_id');

        $chapters = Chapter::orderBy('order')->get();

        $chaptersWithMaterials = Chapter::query()
            ->when($chapterId, fn ($q) => $q->where('id', (int) $chapterId))
            ->with(['materials' => fn ($q) => $q->where('status', 'publish')->orderBy('id')])
            ->orderBy('order')
            ->get()
            ->filter(fn (Chapter $chapter) => $chapter->materials->isNotEmpty())
            ->values();

        return view('siswa.materials.index', compact('chapters', 'chaptersWithMaterials', 'chapterId'));
    }

    public function show(Material $material, QrCodeService $qrCodeService): View
    {
        // Siswa hanya boleh mengakses materi berstatus publish.
        if ($material->status !== 'publish') {
            abort(404, 'Materi tidak ditemukan.');
        }

        $material->load(['chapter', 'creator']);
        $qrUrl = $qrCodeService->buildAppUrl(route('siswa.materials.show', $material, false));
        $qrSvg = $qrCodeService->generateSvg($qrUrl, 170);

        return view('siswa.materials.show', compact('material', 'qrUrl', 'qrSvg'));
    }
}
