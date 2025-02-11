<?php

declare(strict_types=1);

namespace App\Models\Webhooks;

use App\Models\Application\Event;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WebhookSubscription extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected $fillable = [
        'user_id',
        'active',
        'url',
        'signing_key',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'user_id' => 'string',
    ];

    public function scopeActive(Builder $query): void
    {
        $query->where('active', true);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(WebhookNotification::class);
    }

    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class);
    }
}
