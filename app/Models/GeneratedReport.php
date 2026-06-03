<?php

namespace App\Models;

use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class GeneratedReport extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'format',
        'status',
        'disk',
        'path',
        'original_filename',
        'filters',
        'error_message',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => ReportStatus::class,
            'filters' => 'array',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'items' => 'Laporan Barang',
            'low_stock' => 'Stok Menipis',
            'transactions' => 'Riwayat Transaksi',
            default => ucfirst($this->type),
        };
    }

    public function isDownloadable(): bool
    {
        return $this->status === ReportStatus::Completed
            && $this->path
            && Storage::disk($this->disk)->exists($this->path);
    }
}
