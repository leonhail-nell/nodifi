<?php

declare(strict_types=1);

namespace App\Models\Webhooks;

use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Unguarded]
class WebhookNotification extends Model
{
    use HasFactory;
    use HasSnowflakes;

    /**
     * @return HasMany<WebhookSubscription, $this>
     */
    public function subscription(): HasMany
    {
        return $this->hasMany(WebhookSubscription::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'subscription_id' => 'string',
            'payload' => AsArrayObject::class,
            'headers' => AsArrayObject::class,
            'meta' => AsArrayObject::class,
            'tags' => AsArrayObject::class,
        ];
    }
}
