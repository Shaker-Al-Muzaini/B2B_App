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
    'website',
    'category_id',
    'verification_status',
    'rejection_reason',
    'verified_at',
    'average_rating',
    'total_evaluations',
])]
class SupplierProfile extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
            'average_rating' => 'decimal:2',
            'total_evaluations' => 'integer',
        ];
    }

    /* ==================== العلاقات ==================== */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(SupplierDocument::class);
    }

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class);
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
    public function deals(): HasMany
    {
        return $this->hasMany(Deal::class);
    }
    public function evaluationsReceived(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'supplier_profile_id');
    }
}
