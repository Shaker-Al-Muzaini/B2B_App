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
    'buyer_profile_id',
    'category_id',
    'title',
    'description',
    'budget_min',
    'budget_max',
    'required_by',
    'offers_deadline',
    'status',
    'offers_count',
])]
class Request extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'budget_min'      => 'decimal:2',
            'budget_max'      => 'decimal:2',
            'required_by'     => 'date',
            'offers_deadline' => 'date',
            'offers_count'    => 'integer',
        ];
    }

    /* ==================== العلاقات ==================== */

    public function buyerProfile(): BelongsTo
    {
        return $this->belongsTo(BuyerProfile::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class);
    }

    /* ==================== Scopes ==================== */

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function scopeOpenForOffers($query)
    {
        return $query->where('status', 'published')
            ->where(function ($q) {
                $q->whereNull('offers_deadline')
                    ->orWhere('offers_deadline', '>=', now()->toDateString());
            });
    }

    /* ==================== Helpers ==================== */

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function isClosed(): bool
    {
        return $this->status === 'closed';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function isOffersDeadlinePassed(): bool
    {
        return $this->offers_deadline !== null
            && $this->offers_deadline->isPast();
    }

    public function deal(): HasOne
    {
        return $this->hasOne(Deal::class);
    }
}
