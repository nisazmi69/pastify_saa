<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Material extends Model
{
    protected $fillable = [
        'chapter_id',
        'title',
        'content',
        'image_path',
        'video_url',
        'status',
        'created_by',
    ];

    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Memecah isi materi menjadi paragraf berdasarkan baris kosong.
     *
     * @return array<int, string>
     */
    public function getParagraphsAttribute(): array
    {
        $parts = preg_split('/\R{2,}/', trim((string) $this->content)) ?: [];

        return array_values(array_filter(array_map('trim', $parts), fn ($p) => $p !== ''));
    }

    /**
     * Mengambil ringkasan singkat isi materi untuk kartu daftar materi.
     */
    public function getPreviewTextAttribute(): string
    {
        $paragraphs = $this->paragraphs;
        if (empty($paragraphs)) {
            return '';
        }

        $first = $paragraphs[0];
        $lines = preg_split('/\R/', $first) ?: [$first];
        if (count($lines) > 1 && preg_match('/^(\d+\.|RANGKUMAN INTI)/i', trim($lines[0]))) {
            array_shift($lines);
            $text = trim(implode(' ', $lines));
        } elseif (count($paragraphs) > 1 && preg_match('/^RANGKUMAN INTI/i', trim($first))) {
            $text = $paragraphs[1];
        } else {
            $text = $first;
        }

        return str($text)->limit(135)->toString();
    }

    /**
     * Mengubah tautan YouTube menjadi URL embed yang aman.
     */
    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        if (! $this->video_url) {
            return null;
        }

        if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $this->video_url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        return null;
    }
}
