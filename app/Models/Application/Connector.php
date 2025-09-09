<?php

namespace App\Models\Application;

use App\Enums\ConnectorTypeSlug;
use App\Lenders\Credentials\Credentials;
use App\Models\Model;
use App\User;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Connector extends Model
{
    use HasFactory;
    use HasSnowflakes;
    use SoftDeletes;

    /** @var list<string> */
    protected $fillable = [
        'settings',
    ];

    /** @var list<string> */
    protected $hidden = [
        'settings',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'connector_type_id' => 'string',
        'owner_user_id' => 'string',
        'deleted_at' => 'datetime',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User, $this>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\LenderSubmission, $this>
     */
    public function lenderSubmissions(): HasMany
    {
        return $this->hasMany(LenderSubmission::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\ConnectorType, $this>
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(ConnectorType::class, 'connector_type_id', 'id');
    }

    public function isType(ConnectorType|ConnectorTypeSlug|string $connectorType): bool
    {
        return match (true) {
            $connectorType instanceof ConnectorType => $this->connector_type_id === $connectorType->id,
            $connectorType instanceof ConnectorTypeSlug => $this->type->slug === $connectorType->value,
            default => $this->connector_type_id === $connectorType,
        };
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
