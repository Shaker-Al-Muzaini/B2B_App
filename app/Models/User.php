<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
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
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string $account_type
 * @property string|null $phone
 * @property bool $phone_verified
 * @property string $status
 * @property Carbon|null $last_login_at
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
#[Fillable([
    'name', 'email', 'password',
    'account_type', 'phone', 'phone_verified', 'status', 'last_login_at',
])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable, PasskeyAuthenticatable, SoftDeletes, TwoFactorAuthenticatable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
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

    // الطلبات (RFQs) تمر عبر buyer_profile (لا يوجد user_id مباشر في requests)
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

    public function hiddenEvaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'hidden_by');
    }
}
