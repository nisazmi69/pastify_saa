<div class="fs-6 lh-lg mb-4">
    @foreach ($material->paragraphs as $paragraph)
        @php
            $lines = preg_split('/\R/', $paragraph) ?: [$paragraph];
            $firstLine = trim($lines[0] ?? '');
            $isSectionHeading = count($lines) > 1 && preg_match('/^(\d+\.\s+|Referensi\s*&|RANGKUMAN INTI)/i', $firstLine);
        @endphp

        @if ($isSectionHeading)
            @php
                $body = trim(implode("\n", array_slice($lines, 1)));
            @endphp
            <div class="mb-3">
                <h3 class="h6 fw-bold text-pastify-primary mb-1">{{ $firstLine }}</h3>
                <p class="mb-0">{!! nl2br(e($body)) !!}</p>
            </div>
        @elseif (preg_match('/^RANGKUMAN INTI/i', $firstLine))
            <h3 class="h5 fw-bold text-pastify-primary mb-3">{{ $firstLine }}</h3>
        @else
            <p>{!! nl2br(e($paragraph)) !!}</p>
        @endif
    @endforeach
</div>
