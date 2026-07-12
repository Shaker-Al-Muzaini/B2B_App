<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'reference_no',
    'request_id',
    'offer_id',
    'buyer_profile_id',
    'supplier_profile_id',
    'final_price',
    'final_duration_days',
    'status',
    'started_at',
    'delivered_at',
    'completed_at',
])]
class Deal extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'final_price'          => 'decimal:2',
            'final_duration_days'  => 'integer',
            'started_at'           => 'datetime',
            'delivered_at'         => 'datetime',
            'completed_at'         => 'datetime',
        ];
    }

    /* ==================== العلاقات ==================== */

    public function request(): BelongsTo
    {
        return $this->belongsTo(Request::class);
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class);
    }

    public function buyerProfile(): BelongsTo
    {
        return $this->belongsTo(BuyerProfile::class);
    }

    public function supplierProfile(): BelongsTo
    {
        return $this->belongsTo(SupplierProfile::class);
    }

    /* ==================== Scopes ==================== */

    public function scopeAwaitingContract($query)
    {
        return $query->where('status', 'awaiting_contract');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeDisputed($query)
    {
        return $query->where('status', 'disputed');
    }

    /* ==================== Helpers ==================== */

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isDisputed(): bool
    {
        return $this->status === 'disputed';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    public function evaluation(): HasOne
    {
        return $this->hasOne(Evaluation::class);
    }
}
