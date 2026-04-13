<?php

declare(strict_types=1);

namespace App\Models\Webhooks;

use App\Models\Application\Group;
use App\User;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class WebhookSubscription extends Model
{
    use HasFactory;
    use HasSnowflakes;
    use SoftDeletes;

    /** @var list<string> */
    protected $fillable = [
        'user_id',
        'group_id',
        'active',
        'url',
        'signing_key',
        'events',
    ];

    public function scopeActive(Builder $query): void
    {
        $query->where('active', true);
    }

    /**
     * @return HasMany<WebhookNotification, $this>
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(WebhookNotification::class);
    }

    /**
     * @return BelongsTo<Group, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForEvent(Builder $query, string $event): void
    {
        $query->whereJsonContains('events', $event);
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
            'user_id' => 'string',
            'group_id' => 'string',
            'events' => 'array',
        ];
    }
}
