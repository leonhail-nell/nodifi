<?php

declare(strict_types=1);

namespace App\Models\Webhooks;

use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WebhookNotification extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected $guarded = [];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'subscription_id' => 'string',
        'payload' => AsArrayObject::class,
        'headers' => AsArrayObject::class,
        'meta' => AsArrayObject::class,
        'tags' => AsArrayObject::class,
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Webhooks\WebhookSubscription, $this>
     */
    public function subscription(): HasMany
    {
        return $this->hasMany(WebhookSubscription::class);
    }
}
