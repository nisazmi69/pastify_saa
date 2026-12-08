<?php

namespace App\Services;

use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeService
{
    /**
     * Membuat URL target berdasarkan APP_URL di konfigurasi aplikasi.
     */
    public function buildAppUrl(string $relativePath): string
    {
        $base = rtrim((string) config('app.url'), '/');
        $path = '/' . ltrim($relativePath, '/');

        return $base . $path;
    }

    /**
     * Menghasilkan QR Code format SVG (tanpa ketergantungan ekstensi gd).
     */
    public function generateSvg(string $url, int $size = 200): string
    {
        return (string) QrCode::format('svg')
            ->size($size)
            ->margin(1)
            ->generate($url);
    }
}
