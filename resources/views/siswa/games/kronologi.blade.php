@extends('layouts.app')

@section('title', 'Game Susun Kronologi | Pastify')
@section('page_title', 'Susun Kronologi Sejarah')

@section('content')
<div class="card mb-4 bg-pastify-parchment">
    <div class="card-body p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <span class="badge bg-pastify-primary">Bab {{ $chapter->order }}: {{ $chapter->title }}</span>
            <div class="small text-muted mt-1">
                Seret kartu peristiwa (atau gunakan tombol panah) dari yang <strong>paling awal (atas)</strong> hingga <strong>paling akhir (bawah)</strong>. Setiap posisi benar bernilai <strong>10 poin</strong>.
            </div>
        </div>
        <a href="{{ route('siswa.games.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<form method="POST" action="{{ route('siswa.games.kronologi.submit', $chapter) }}" id="kronologiForm">
    @csrf

    <div id="kronologiList" class="d-grid gap-3 mb-4">
        @foreach ($items as $idx => $item)
            <div class="card kronologi-card shadow-sm" data-id="{{ $item->id }}" style="cursor: grab;">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        <i class="bi bi-grip-vertical fs-4 text-pastify-primary"></i>
                        <span class="badge bg-pastify-primary fs-6 position-badge">{{ $idx + 1 }}</span>
                    </div>

                    @if ($item->image_url)
                        <img src="{{ asset('storage/' . $item->image_url) }}" alt="{{ $item->answer }}" class="rounded border d-none d-sm-block" style="width: 64px; height: 64px; object-fit: cover;">
                    @endif

                    <div class="flex-grow-1">
                        <div class="fw-bold">{{ $item->answer }}</div>
                        <div class="small text-muted">{{ $item->clue_text }}</div>
                    </div>

                    <div class="btn-group-vertical btn-group-sm flex-shrink-0">
                        <button type="button" class="btn btn-outline-secondary btn-move-up" title="Geser ke atas">
                            <i class="bi bi-chevron-up"></i>
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-move-down" title="Geser ke bawah">
                            <i class="bi bi-chevron-down"></i>
                        </button>
                    </div>

                    <input type="hidden" name="order[]" value="{{ $item->id }}">
                </div>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-body p-3 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary btn-lg px-4">
                <i class="bi bi-check-circle me-1"></i> Periksa Urutan & Simpan Skor
            </button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        const list = document.getElementById('kronologiList');

        function refreshOrderBadges() {
            const cards = list.querySelectorAll('.kronologi-card');
            cards.forEach(function (card, idx) {
                const badge = card.querySelector('.position-badge');
                if (badge) {
                    badge.textContent = idx + 1;
                }
            });
        }

        if (list && typeof Sortable !== 'undefined') {
            new Sortable(list, {
                animation: 150,
                onEnd: refreshOrderBadges
            });
        }

        list.addEventListener('click', function (event) {
            const upBtn = event.target.closest('.btn-move-up');
            const downBtn = event.target.closest('.btn-move-down');
            if (!upBtn && !downBtn) {
                return;
            }

            const card = event.target.closest('.kronologi-card');
            if (!card) {
                return;
            }

            if (upBtn && card.previousElementSibling) {
                list.insertBefore(card, card.previousElementSibling);
                refreshOrderBadges();
            } else if (downBtn && card.nextElementSibling) {
                list.insertBefore(card.nextElementSibling, card);
                refreshOrderBadges();
            }
        });
    })();
</script>
@endpush
