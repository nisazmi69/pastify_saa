<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Concerns\BuildsActionButtons;
use App\Http\Controllers\Controller;
use App\Http\Requests\Guru\StoreGameItemRequest;
use App\Http\Requests\Guru\UpdateGameItemRequest;
use App\Models\Chapter;
use App\Models\GameItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class GameItemController extends Controller
{
    use BuildsActionButtons;

    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $query = GameItem::query()->with(['chapter', 'creator']);

            if ($request->filled('game_type')) {
                $query->where('game_type', $request->input('game_type'));
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('chapter_title', fn (GameItem $item) => $item->chapter ? "Bab {$item->chapter->order}: {$item->chapter->title}" : '-')
                ->filterColumn('chapter_title', function ($query, $keyword) {
                    $query->whereHas('chapter', fn ($q) => $q->where('title', 'like', "%{$keyword}%"));
                })
                ->editColumn('game_type', function (GameItem $item) {
                    return $item->game_type === 'tebak'
                        ? '<span class="badge bg-info text-dark">Tebak Tokoh/Peristiwa</span>'
                        : '<span class="badge bg-warning text-dark">Susun Kronologi</span>';
                })
                ->editColumn('clue_text', fn (GameItem $item) => str($item->clue_text)->limit(70))
                ->editColumn('order_no', fn (GameItem $item) => $item->order_no ?? '-')
                ->addColumn('action', function (GameItem $item) {
                    return $this->renderActionButtons(
                        route('guru.game-items.show', $item),
                        route('guru.game-items.edit', $item),
                        route('guru.game-items.destroy', $item),
                        $item->answer
                    );
                })
                ->rawColumns(['game_type', 'action'])
                ->make(true);
        }

        return view('guru.game-items.index');
    }

    public function create(): View
    {
        $chapters = Chapter::orderBy('order')->get();

        return view('guru.game-items.create', compact('chapters'));
    }

    public function store(StoreGameItemRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('game-items', 'public');
        }

        GameItem::create([
            'chapter_id' => $validated['chapter_id'],
            'game_type' => $validated['game_type'],
            'clue_text' => $validated['clue_text'],
            'image_url' => $imagePath,
            'answer' => $validated['answer'],
            'order_no' => $validated['game_type'] === 'kronologi' ? ($validated['order_no'] ?? 1) : null,
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('guru.game-items.index')
            ->with('success', 'Item game berhasil ditambahkan.');
    }

    public function show(GameItem $gameItem): View
    {
        $gameItem->load(['chapter', 'creator']);

        return view('guru.game-items.show', compact('gameItem'));
    }

    public function edit(GameItem $gameItem): View
    {
        $chapters = Chapter::orderBy('order')->get();

        return view('guru.game-items.edit', compact('gameItem', 'chapters'));
    }

    public function update(UpdateGameItemRequest $request, GameItem $gameItem): RedirectResponse
    {
        $validated = $request->validated();
        $imagePath = $gameItem->image_url;

        if ($request->boolean('remove_image') && $imagePath) {
            Storage::disk('public')->delete($imagePath);
            $imagePath = null;
        }

        if ($request->hasFile('image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('game-items', 'public');
        }

        $gameItem->update([
            'chapter_id' => $validated['chapter_id'],
            'game_type' => $validated['game_type'],
            'clue_text' => $validated['clue_text'],
            'image_url' => $imagePath,
            'answer' => $validated['answer'],
            'order_no' => $validated['game_type'] === 'kronologi' ? ($validated['order_no'] ?? 1) : null,
        ]);

        return redirect()->route('guru.game-items.index')
            ->with('success', 'Item game berhasil diperbarui.');
    }

    public function destroy(GameItem $gameItem): RedirectResponse
    {
        if ($gameItem->image_url) {
            Storage::disk('public')->delete($gameItem->image_url);
        }

        $gameItem->delete();

        return redirect()->route('guru.game-items.index')
            ->with('success', 'Item game berhasil dihapus.');
    }
}
