<?php

namespace App\Models\Application;

use App\Lenders\Credentials\Credentials;
use App\Models\Model;
use App\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Connector extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'settings',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    protected $hidden = [
        'settings',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id', 'id');
    }

    public function lenderSubmissions(): HasMany
    {
        return $this->hasMany(LenderSubmission::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(ConnectorType::class, 'connector_type_id', 'id');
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
