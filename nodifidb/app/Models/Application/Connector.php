<?php

namespace App\Models\Application;

use App\Models\Concerns\EncryptedTenantString;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Connector extends Model
{
    use EncryptedTenantString;

    protected $fillable = [
        'settings',
    ];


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
}
