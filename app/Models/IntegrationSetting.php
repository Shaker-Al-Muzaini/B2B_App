<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'service_type',
    'provider_name',
    'api_key',
    'api_secret',
    'base_url',
    'additional_settings',
    'environment',
    'is_active',
    'last_synced_at',
    'last_sync_status',
    'last_sync_message',
    'created_by',
    'updated_by',
])]
class IntegrationSetting extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'additional_settings' => 'array',
            'is_active' => 'boolean',
            'last_synced_at' => 'datetime',
            'api_key' => 'encrypted',
            'api_secret' => 'encrypted',
        ];
    }

    /* ==================== العلاقات ==================== */

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /* ==================== Scopes ==================== */

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAccounting($query)
    {
        return $query->where('service_type', 'accounting');
    }

    public function scopeSms($query)
    {
        return $query->where('service_type', 'sms');
    }

    public function scopeProduction($query)
    {
        return $query->where('environment', 'production');
    }

    /* ==================== Helpers ==================== */

    public function isActive(): bool
    {
        return $this->is_active;
    }

    public function lastSyncFailed(): bool
    {
        return $this->last_sync_status === 'failed';
    }
}
