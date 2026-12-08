<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Nilai Kuis Pastify</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #2C1E16;
            margin: 16px;
        }
        .header {
            border-bottom: 2px solid #6F4E37;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            color: #6F4E37;
            margin: 0 0 4px 0;
        }
        .subtitle {
            font-size: 11px;
            color: #5C4B41;
            margin: 0;
        }
        .meta {
            margin-bottom: 12px;
            padding: 8px 10px;
            background-color: #FAF6F0;
            border: 1px solid #E2D3BE;
        }
        .meta p {
            margin: 2px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        th, td {
            border: 1px solid #CBB89D;
            padding: 6px 7px;
            text-align: left;
        }
        th {
            background-color: #6F4E37;
            color: #FFFFFF;
            font-weight: bold;
        }
        tr:nth-child(even) td {
            background-color: #FAF6F0;
        }
        .text-center {
            text-align: center;
        }
        .summary {
            margin-top: 12px;
            font-weight: bold;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">Rekap Nilai Kuis &mdash; Pastify</h1>
        <p class="subtitle">Pembelajaran Sejarah Indonesia Kelas XI (Kurikulum Merdeka Fase F)</p>
    </div>

    <div class="meta">
        <p><strong>Tanggal Cetak:</strong> {{ $printedAt }}</p>
        <p><strong>Filter Aktif:</strong> {{ $filterSummary }}</p>
        <p><strong>Total Percobaan:</strong> {{ $attempts->count() }} &bull; <strong>Rata-rata Nilai:</strong> {{ $averageScore }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 28px;">No</th>
                <th>Nama Siswa</th>
                <th style="width: 55px;">Kelas</th>
                <th>Bab</th>
                <th>Judul Kuis</th>
                <th class="text-center" style="width: 45px;">Nilai</th>
                <th style="width: 95px;">Waktu Selesai</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($attempts as $index => $attempt)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $attempt->user?->name ?? '-' }}</td>
                    <td>{{ $attempt->user?->schoolClass?->name ?? '-' }}</td>
                    <td>{{ $attempt->quiz?->chapter ? 'Bab ' . $attempt->quiz->chapter->order . ': ' . $attempt->quiz->chapter->title : '-' }}</td>
                    <td>{{ $attempt->quiz?->title ?? '-' }}</td>
                    <td class="text-center"><strong>{{ $attempt->score }}</strong></td>
                    <td>{{ $attempt->finished_at?->format('d/m/Y H:i') ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data nilai kuis untuk filter yang dipilih.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        Dicetak oleh: {{ $printedBy }}
    </div>
</body>
</html>
