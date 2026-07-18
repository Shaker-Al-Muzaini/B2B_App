<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property int $id
 * ...
 */
#[Fillable([
    'name', 'email', 'password',
    'account_type', 'phone', 'phone_verified', 'status', 'last_login_at',
])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements PasskeyUser
{
    use HasFactory, HasRoles, Notifiable, PasskeyAuthenticatable, SoftDeletes, TwoFactorAuthenticatable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
            'phone_verified' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    /* ==================== العلاقات ==================== */

    public function supplierProfile(): HasOne
    {
        return $this->hasOne(SupplierProfile::class);
    }

    public function buyerProfile(): HasOne
    {
        return $this->hasOne(BuyerProfile::class);
    }

    public function requests(): HasManyThrough
    {
        return $this->hasManyThrough(Request::class, BuyerProfile::class);
    }

    public function reviewedSupplierDocuments(): HasMany
    {
        return $this->hasMany(SupplierDocument::class, 'reviewed_by');
    }

    public function createdIntegrationSettings(): HasMany
    {
        return $this->hasMany(IntegrationSetting::class, 'created_by');
    }

    public function updatedIntegrationSettings(): HasMany
    {
        return $this->hasMany(IntegrationSetting::class, 'updated_by');
    }

    public function hiddenEvaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'hidden_by');
    }

    public function offers(): HasManyThrough
    {
        return $this->hasManyThrough(Offer::class, SupplierProfile::class);
    }

    /**
     * جلب كافة العقود الخاصة بالمورد بالربط: User -> SupplierProfile -> Deal -> Contract
     */
    public function contracts()
    {
        return $this->hasManyThrough(
            Contract::class,
            Deal::class,
            'supplier_profile_id', // المفتاح الخارجي في جدول deals يشير إلى جدول supplier_profiles
            'deal_id',             // المفتاح الخارجي في جدول contracts يشير إلى جدول deals
            'id',                  // المفتاح المحلي في جدول users (يتم تجاوزه بالربط أدناه)
            'id'                   // المفتاح المحلي في جدول deals
        )->whereHas('deal.supplierProfile', function ($query) {
            $query->where('user_id', $this->id);
        });
    }

    /* ==================== Scopes ==================== */

    public function scopeSuppliers($query)
    {
        return $query->where('account_type', 'supplier');
    }

    public function scopeBuyers($query)
    {
        return $query->where('account_type', 'buyer');
    }

    public function scopeAdmins($query)
    {
        return $query->where('account_type', 'admin');
    }

    /* ==================== Helpers ==================== */

    public function isSupplier(): bool
    {
        return $this->account_type === 'supplier';
    }

    public function isBuyer(): bool
    {
        return $this->account_type === 'buyer';
    }

    public function isAdmin(): bool
    {
        return $this->account_type === 'admin';
    }
}
