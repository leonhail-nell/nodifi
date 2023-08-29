<?php

declare(strict_types=1);

namespace App\Models\Webhooks;

use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WebhookNotification extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'payload' => AsArrayObject::class,
        'headers' => AsArrayObject::class,
        'meta' => AsArrayObject::class,
        'tags' => AsArrayObject::class,
    ];

    public function subscription(): HasMany
    {
        return $this->hasMany(WebhookSubscription::class);
    }
}
