<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Application\Builders\KycLookupBuilder;
use App\Models\Model;
use App\Nodifi\Enum\Kyc\LookupStatus;
use App\Nodifi\Enum\Kyc\Source;
use App\User;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class KycLookup extends Model
{
    use HasFactory;
    use HasSnowflakes;

    public const EXPIRE_IN_MINUTES = 5;

    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (KycLookup $model): void {
            $model->guid ??= Str::ulid()->toBase58();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'guid';
    }

    public function newEloquentBuilder($query)
    {
        return new KycLookupBuilder($query);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function isComplete(): bool
    {
        return $this->status === LookupStatus::Complete;
    }

    public function isFinalised(): bool
    {
        return $this->status->isFinal();
    }

    public function shouldExpire(): bool
    {
        return $this->created_at->addMinutes(
            static::EXPIRE_IN_MINUTES
        )->isPast();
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
            'source' => Source::class,
            'status' => LookupStatus::class,
        ];
    }
}
