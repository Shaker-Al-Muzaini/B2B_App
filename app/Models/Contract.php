<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'reference_no',
    'deal_id',
    'type',
    'file_path',
    'file_hash',
    'status',
])]
class Contract extends Model
{
    use HasFactory, SoftDeletes;

    /* ==================== العلاقات ==================== */

    public function deal(): BelongsTo
    {
        return $this->belongsTo(Deal::class);
    }

    public function signatures(): HasMany
    {
        return $this->hasMany(NdaSignature::class);
    }

    /* ==================== Scopes ==================== */

    public function scopeNda($query)
    {
        return $query->where('type', 'nda');
    }

    public function scopeExecutionContracts($query)
    {
        return $query->where('type', 'execution_contract');
    }

    public function scopeFullySigned($query)
    {
        return $query->where('status', 'fully_signed');
    }

    public function scopeAwaitingSignature($query)
    {
        return $query->whereIn('status', ['awaiting_buyer', 'awaiting_supplier']);
    }

    /* ==================== Helpers ==================== */

    public function isNda(): bool
    {
        return $this->type === 'nda';
    }

    public function isExecutionContract(): bool
    {
        return $this->type === 'execution_contract';
    }

    public function isFullySigned(): bool
    {
        return $this->status === 'fully_signed';
    }

    public function isVoided(): bool
    {
        return $this->status === 'voided';
    }
}
