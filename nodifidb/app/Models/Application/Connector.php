<?php

namespace App\Models\Application;

use App\Models\Concerns\EncryptedTenantString;
use App\Nodifi\Lenders\Credentials\Credentials;
use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Connector extends Model
{
    use EncryptedTenantString;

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

    /**
     * @param  mixed  $value  Anything that can be passed through json_encode will do.
     */
    public function setSettingsAttribute($value): void
    {
        $this->attributes['settings'] = $this->setEncryptedString($value);
    }

    /**
     * @return mixed
     */
    public function getSettingsAttribute()
    {
        return $this->getEncryptedString($this->attributes['settings']);
    }

    public function credentials(): Credentials
    {
        return Credentials::fromConnector($this);
    }
}
