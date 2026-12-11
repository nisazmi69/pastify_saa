@extends('layouts.app')

@section('title', 'Leaderboard Game | Pastify')
@section('page_title', 'Leaderboard Game Edukasi')

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('siswa.leaderboard') }}" class="row g-3 align-items-end">
            <div class="col-12 col-md-4">
                <label for="game_type" class="form-label small fw-semibold">Jenis Game</label>
                <select name="game_type" id="game_type" class="form-select">
                    <option value="">Semua Game</option>
                    @foreach ($modeOptions as $typeKey => $typeLabel)
                        <option value="{{ $typeKey }}" {{ $gameType === $typeKey ? 'selected' : '' }}>{{ $typeLabel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-5">
                <label for="chapter_id" class="form-label small fw-semibold">Bab</label>
                <select name="chapter_id" id="chapter_id" class="form-select">
                    <option value="">Semua Bab</option>
                    @foreach ($chapters as $chapter)
                        <option value="{{ $chapter->id }}" {{ (string) $chapterId === (string) $chapter->id ? 'selected' : '' }}>
                            Bab {{ $chapter->order }}: {{ $chapter->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
                <a href="{{ route('siswa.leaderboard') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <span><i class="bi bi-trophy-fill text-warning me-1"></i> Papan Peringkat Skor Tertinggi</span>
        <a href="{{ route('siswa.games.index') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-joystick me-1"></i> Main Game
        </a>
    </div>
    <div class="card-body">
        @if ($scores->isEmpty())
            <p class="text-muted mb-0">Belum ada skor permainan tercatat untuk filter ini.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 75px;">Peringkat</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Game</th>
                            <th>Bab</th>
                            <th>Skor</th>
                            <th>Waktu Main</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($scores as $index => $entry)
                            @php $meta = \App\Models\GameItem::modeMeta($entry->game_type); @endphp
                            <tr>
                                <td>
                                    @if ($index === 0)
                                        <span class="badge bg-warning text-dark fs-6">#1</span>
                                    @elseif ($index === 1)
                                        <span class="badge bg-secondary fs-6">#2</span>
                                    @elseif ($index === 2)
                                        <span class="badge bg-pastify-primary fs-6">#3</span>
                                    @else
                                        <span class="fw-semibold text-muted">#{{ $index + 1 }}</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $entry->user?->name ?? '-' }}</td>
                                <td>{{ $entry->user?->schoolClass?->name ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $meta['badge'] }}">{{ $meta['label'] }}</span>
                                </td>
                                <td>Bab {{ $entry->chapter?->order }}: {{ $entry->chapter?->title }}</td>
                                <td><span class="badge bg-pastify-primary fs-6">{{ $entry->score }}</span></td>
                                <td class="small text-muted">{{ $entry->played_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
