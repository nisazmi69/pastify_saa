<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameItem extends Model
{
    /**
     * Definisi seluruh mode permainan beserta pemetaan unik per bab.
     *
     * @var array<string, array{label: string, short_desc: string, badge: string, icon: string, chapter_order: int}>
     */
    public const MODES = [
        'tebak' => [
            'label' => 'Tebak Tokoh / Peristiwa',
            'short_desc' => 'Tebak tokoh atau peristiwa penting berdasarkan petunjuk singkat.',
            'badge' => 'bg-info text-dark',
            'icon' => 'bi-lightbulb',
            'chapter_order' => 1,
        ],
        'memori' => [
            'label' => 'Kartu Memori',
            'short_desc' => 'Buka kartu dan cocokkan tokoh dengan organisasi atau peristiwanya.',
            'badge' => 'bg-primary',
            'icon' => 'bi-grid-3x2-gap',
            'chapter_order' => 2,
        ],
        'kronologi' => [
            'label' => 'Susun Kronologi',
            'short_desc' => 'Urutkan peristiwa sejarah dari yang paling awal hingga paling akhir.',
            'badge' => 'bg-warning text-dark',
            'icon' => 'bi-arrow-down-up',
            'chapter_order' => 3,
        ],
        'benar_salah' => [
            'label' => 'Benar atau Salah Cepat',
            'short_desc' => 'Jawab cepat pernyataan sejarah Benar atau Salah sebelum timer habis.',
            'badge' => 'bg-danger',
            'icon' => 'bi-lightning-charge',
            'chapter_order' => 4,
        ],
        'petunjuk_bertahap' => [
            'label' => 'Tebak Petunjuk Bertahap',
            'short_desc' => 'Buka petunjuk satu per satu; makin sedikit petunjuk, makin tinggi poin.',
            'badge' => 'bg-success',
            'icon' => 'bi-layers',
            'chapter_order' => 5,
        ],
        'susun_kata' => [
            'label' => 'Susun Kata',
            'short_desc' => 'Susun huruf-huruf acak menjadi nama tokoh atau peristiwa sejarah.',
            'badge' => 'bg-secondary',
            'icon' => 'bi-alphabet',
            'chapter_order' => 6,
        ],
    ];

    protected $fillable = [
        'chapter_id',
        'game_type',
        'clue_text',
        'image_url',
        'answer',
        'order_no',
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
     * Mengambil metadata mode game dengan fallback aman.
     *
     * @return array{label: string, short_desc: string, badge: string, icon: string, chapter_order: int}
     */
    public static function modeMeta(string $gameType): array
    {
        return self::MODES[$gameType] ?? self::MODES['tebak'];
    }

    /**
     * Daftar opsi mode game [key => label] untuk form dan filter.
     *
     * @return array<string, string>
     */
    public static function modeOptions(): array
    {
        $options = [];
        foreach (self::MODES as $key => $meta) {
            $options[$key] = $meta['label'];
        }

        return $options;
    }

    /**
     * Menentukan mode game unik untuk nomor urut bab tertentu.
     */
    public static function modeForChapter(int $chapterOrder): string
    {
        foreach (self::MODES as $key => $meta) {
            if ($meta['chapter_order'] === $chapterOrder) {
                return $key;
            }
        }

        return 'tebak';
    }

    /**
     * Memecah petunjuk bertahap menjadi daftar kalimat terpisah.
     *
     * @return array<int, string>
     */
    public function getClueStepsAttribute(): array
    {
        $parts = preg_split('/\r?\n|\s*\|\s*/', trim((string) $this->clue_text)) ?: [];
        $steps = array_values(array_filter(array_map('trim', $parts), fn ($s) => $s !== ''));

        return $steps !== [] ? $steps : [trim((string) $this->clue_text)];
    }
}
