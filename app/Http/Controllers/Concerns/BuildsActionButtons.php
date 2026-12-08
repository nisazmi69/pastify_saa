<?php

namespace App\Http\Controllers\Concerns;

trait BuildsActionButtons
{
    /**
     * Menghasilkan tombol aksi standar (Lihat, Ubah, Hapus dengan modal konfirmasi) untuk DataTables.
     */
    protected function renderActionButtons(string $showUrl, string $editUrl, string $deleteUrl, string $itemName): string
    {
        $escapedName = e($itemName);

        return '<div class="d-flex flex-wrap gap-1">'
            . '<a href="' . e($showUrl) . '" class="btn btn-sm btn-outline-primary" title="Lihat"><i class="bi bi-eye"></i> Lihat</a>'
            . '<a href="' . e($editUrl) . '" class="btn btn-sm btn-outline-secondary" title="Ubah"><i class="bi bi-pencil"></i> Ubah</a>'
            . '<button type="button" class="btn btn-sm btn-outline-danger btn-delete-confirm" '
            . 'data-bs-toggle="modal" data-bs-target="#deleteConfirmModal" '
            . 'data-delete-url="' . e($deleteUrl) . '" '
            . 'data-delete-name="' . $escapedName . '" title="Hapus">'
            . '<i class="bi bi-trash"></i> Hapus</button>'
            . '</div>';
    }
}
