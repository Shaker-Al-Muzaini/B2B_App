<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'user_id',
    'company_name',
    'entity_type',
    'commercial_registration',
    'national_id',
    'address',
    'verification_status',
    'rejection_reason',
    'verified_at',
    'total_requests',
    'total_deals_completed',
])]
class BuyerProfile extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
            'total_requests' => 'integer',
            'total_deals_completed' => 'integer',
        ];
    }

    /* ==================== العلاقات ==================== */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /* ==================== Scopes ==================== */

    public function scopeApproved($query)
    {
        return $query->where('verification_status', 'approved');
    }

    public function scopePendingVerification($query)
    {
        return $query->where('verification_status', 'pending');
    }

    /* ==================== Helpers ==================== */

    public function isVerified(): bool
    {
        return $this->verification_status === 'approved';
    }

    public function isCompany(): bool
    {
        return $this->entity_type === 'company';
    }

    public function requests(): HasMany
    {
        return $this->hasMany(Request::class);
    }
    public function deals(): HasMany
    {
        return $this->hasMany(Deal::class);
    }
    public function evaluationsGiven(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'buyer_profile_id');
    }
}
