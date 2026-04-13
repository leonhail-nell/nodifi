<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Enums\BrokerAcknowledgementStatus;
use App\Models\Model;
use Carbon\CarbonInterface;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use Vinkla\Hashids\Facades\Hashids;

/**
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property-read CarbonInterface $expiration
 * @property-read string|null $name
 * @property-read string $short_url
 */
class BrokerAcknowledgement extends Model
{
    use HasFactory;
    use HasSnowflakes;
    use SoftDeletes;

    public const EXPIRATION_DAYS = 29;

    protected $guarded = [];

    /**
     * @return BelongsTo<Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return BelongsTo<Person, $this>
     */
    public function recipient(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function expire(): void
    {
        if (! $this->isExpiring()) {
            return;
        }

        $this->update(['status' => BrokerAcknowledgementStatus::Expired]);
    }

    public function isCurrent(): bool
    {
        return $this->status === BrokerAcknowledgementStatus::Current;
    }

    public function isExpired(): bool
    {
        return $this->status === BrokerAcknowledgementStatus::Expired;
    }

    public function isExpiring(): bool
    {
        return $this->status === BrokerAcknowledgementStatus::Current
            && $this->expires_at?->lt(Date::today());
    }

    public function isSigned(): bool
    {
        return filled($this->signed_at);
    }

    public function isSent(): bool
    {
        return filled($this->sent_at);
    }

    public function isVoid(): bool
    {
        return $this->status === BrokerAcknowledgementStatus::Void;
    }

    public function void(): void
    {
        if ($this->status !== BrokerAcknowledgementStatus::Current) {
            return;
        }

        $this->update(['status' => BrokerAcknowledgementStatus::Void]);
    }

    public function willBeVoid(array $changes): bool
    {
        return (clone $this)->fill($changes)->isDirty([
            'first_name',
            'last_name',
            'phone',
            'email',
            'lender',
            'business_name',
        ]);
    }

    public function scopeCurrent(Builder $query): void
    {
        $query->where('status', BrokerAcknowledgementStatus::Current->name);
    }

    public function scopeExpired(Builder $query): void
    {
        $query->where('status', BrokerAcknowledgementStatus::Expired->name);
    }

    public function scopeExpiring(Builder $query): void
    {
        $query
            ->where('status', BrokerAcknowledgementStatus::Current->name)
            ->where('expires_at', '<', Date::today());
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
            'application_id' => 'string',
            'person_id' => 'string',
            'lender' => 'string',
            'business_name' => 'string',
            'document_id' => 'string',
            'status' => BrokerAcknowledgementStatus::class,
            'sent_at' => 'datetime',
            'signed_at' => 'datetime',
            'expires_at' => 'date',
            'deleted_at' => 'datetime',
        ];
    }

    protected function shortUrl(): Attribute
    {
        return Attribute::get(fn () => vsprintf('%s/%s/%s', [
            getNodifiDataUrl(),
            'broker-acknowledgement',
            Hashids::encode($this->id),
        ])
        );
    }

    protected function expiration(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->expires_at
        );
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn () => Str::of("{$this->first_name} {$this->last_name}")->squish()->toString()
        );
    }
}
