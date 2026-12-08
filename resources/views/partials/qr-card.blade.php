<div class="card border qr-print-area">
    <div class="card-header py-2 d-flex justify-content-between align-items-center">
        <span><i class="bi bi-qr-code me-1"></i> {{ $qrTitle ?? 'QR Code Akses' }}</span>
    </div>
    <div class="card-body text-center p-3">
        <div class="d-inline-block p-2 bg-white border rounded mb-2">
            {!! $qrSvg !!}
        </div>
        <div class="small text-muted text-break mb-3">
            <code>{{ $qrUrl }}</code>
        </div>
        <div class="d-flex flex-wrap justify-content-center gap-2 no-print">
            @if (! empty($downloadRoute))
                <a href="{{ $downloadRoute }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-download me-1"></i> Download QR (SVG)
                </a>
            @endif
            <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-printer me-1"></i> Cetak QR
            </button>
        </div>
    </div>
</div>
