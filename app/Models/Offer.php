<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'request_id',
    'supplier_profile_id',
    'price',
    'duration_days',
    'notes',
    'attachments',
    'status',
    'responded_at',
])]
class Offer extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'duration_days' => 'integer',
            'attachments' => AsArrayObject::class,
            'responded_at' => 'datetime',
        ];
    }

    /* ==================== العلاقات ==================== */

    public function request(): BelongsTo
    {
        return $this->belongsTo(Request::class);
    }

    public function supplierProfile(): BelongsTo
    {
        return $this->belongsTo(SupplierProfile::class);
    }

    public function deal(): HasOne
    {
        return $this->hasOne(Deal::class);
    }

    /* ==================== Scopes ==================== */

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeWithdrawn($query)
    {
        return $query->where('status', 'withdrawn');
    }

    /* ==================== Helpers ==================== */

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isAccepted(): bool
    {
        return $this->status === 'accepted';
    }

    public function canBeWithdrawn(): bool
    {
        return $this->status === 'pending';
    }
}
