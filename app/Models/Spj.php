<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Spj extends Model
{
    use HasFactory;

    protected $table = 'spj';

    protected $fillable = [
        'sp2d_id', 'opd_id', 'sp2d_budget_code_id', 'nomor_spj', 'tanggal', 'jumlah',
        'status', 'reviewed_by', 'reviewed_at', 'review_notes'
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'reviewed_at' => 'datetime',
            'jumlah' => 'decimal:2',
        ];
    }

    public function sp2d(): BelongsTo
    {
        return $this->belongsTo(Sp2d::class);
    }

    public function opd(): BelongsTo
    {
        return $this->belongsTo(Opd::class);
    }

    public function budgetCode(): BelongsTo
    {
        return $this->belongsTo(Sp2dBudgetCode::class, 'sp2d_budget_code_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(SpjDocument::class, 'spj_id');
    }

    public function sp2dScanDocuments(): HasMany
    {
        return $this->hasMany(SpjDocument::class, 'spj_id')->where('document_type', 'sp2d_scan');
    }

    public function buktiBelanjaDocuments(): HasMany
    {
        return $this->hasMany(SpjDocument::class, 'spj_id')->where('document_type', 'bukti_belanja');
    }

    public function otherDocuments(): HasMany
    {
        return $this->hasMany(SpjDocument::class, 'spj_id')->where('document_type', 'lainnya');
    }

    public function findings(): HasMany
    {
        return $this->hasMany(SpjFinding::class, 'spj_id');
    }
}