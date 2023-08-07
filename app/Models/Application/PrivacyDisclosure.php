<?php

declare(strict_types=1);

namespace App\Models\Application;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;

/**
 * @property \Carbon\CarbonInterface|null $created_at
 * @property \Carbon\CarbonInterface|null $updated_at
 */
class PrivacyDisclosure extends Model
{
    use HasFactory;

    /**
     * Because we want to regenerate on or after 30 days, we
     * set the expiration days to one before i.e. 29 days
     */
    public const EXPIRATION_DAYS = 29;

    protected $guarded = [];

    protected $casts = [
        'person_id' => 'integer',
        'sent_at' => 'datetime',
        'signed_at' => 'datetime',
    ];

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'person_id');
    }

    public function isCurrent(): bool
    {
        return $this->created_at->startOfDay()->gte(
            static::expiration()
        );
    }

    public function isExpired(): bool
    {
        return $this->created_at->startOfDay()->lt(
            static::expiration()
        );
    }

    public function isSigned(): bool
    {
        return ! is_null($this->signed_at);
    }

    public function scopeCurrent(Builder $query): void
    {
        $query->where('created_at', '>=', static::expiration()->toDateTimeString());
    }

    public function scopeExpired(Builder $query): void
    {
        $query->where('created_at', '<', static::expiration()->toDateTimeString());
    }

    protected static function expiration(): CarbonInterface
    {
        return Date::today()->subDays(static::EXPIRATION_DAYS);
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn () => Str::of("{$this->first_name} {$this->last_name}")->squish()->toString()
        );
    }
}
