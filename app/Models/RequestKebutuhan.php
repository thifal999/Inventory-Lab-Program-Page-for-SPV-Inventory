<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class RequestKebutuhan extends Model
{
    protected $fillable = [
        'user_id',
        'lab_id',
        'tanggal_req',
        'status_req',
        // CATATAN: aset_id, jumlah_request, keterangan_request sudah TIDAK ADA di sini
        // Semua data item ada di pivot table aset_request
    ];

    // ── Relasi ke User (M:1) ──────────────────────────────────
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    // ── Relasi ke Lab (M:1) ───────────────────────────────────
    public function lab(): BelongsTo
    {
        return $this->belongsTo(Lab::class, 'lab_id', 'lab_id');
    }

    // ── Relasi ke Aset (M:N via pivot aset_request) ───────────
    // Akses item: $request->asets
    // Akses pivot: $aset->pivot->jumlah_request
    //              $aset->pivot->keterangan_request
    //              $aset->pivot->status_item
    public function asets(): BelongsToMany
    {
        return $this->belongsToMany(
            Aset::class,
            'aset_request',   // Nama pivot table
            'request_id',     // FK di pivot → ke RequestKebutuhan
            'aset_id'         // FK di pivot → ke Aset
        )->withPivot('jumlah_request', 'keterangan_request', 'status_item')
         ->withTimestamps();
    }

    // ── Helper: Hitung status keseluruhan dari semua item ─────
    // Dipanggil setiap kali status item berubah
    public function computeStatus(): string
    {
        // Reload relasi biar data segar dari DB
        $this->load('asets');
        $statuses = $this->asets->pluck('pivot.status_item');

        if ($statuses->isEmpty()) {
            return 'Pending';
        }

        $unique = $statuses->unique()->values();

        // Kalau semua item statusnya sama
        if ($unique->count() === 1) {
            return match ($unique[0]) {
                'Approved' => 'Approved',
                'Rejected' => 'Rejected',
                default    => 'Pending',
            };
        }

        // Ada campuran Approved + Pending/Rejected = Partially Approved
        return 'Partially Approved';
    }
}
