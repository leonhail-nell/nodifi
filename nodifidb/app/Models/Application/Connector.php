<?php

namespace App\Models\Application;

use App\Nodifi\Lenders\Credentials\Credentials;
use App\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Connector extends Model
{
    protected $fillable = [
        'active',
        'settings',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    protected $hidden = [
        'settings',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id', 'id');
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(ConnectorType::class, 'connector_type_id', 'id');
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('active', true);
    }

    public function setSettingsAttribute(?Credentials $credentials): void
    {
        if (is_null($credentials)) {
            $this->attributes['settings'] = null;

            return;
        }

        $this->attributes['settings'] = $credentials->lock();
    }

    public function getSettingsAttribute(): ?Credentials
    {
        if (blank($this->attributes['settings'] ?? null)) {
            return null;
        }

        return Credentials::unlock($this->attributes['settings']);
    }
}
