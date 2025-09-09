<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Enums\PrivacyDisclosureStatus;
use App\Models\Application\Contracts\FamResource;
use App\Models\Model;
use App\Observers\Application\PrivacyDisclosureObserver;
use App\User;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use Vinkla\Hashids\Facades\Hashids;

/**
 * @property \Carbon\CarbonInterface|null $created_at
 * @property \Carbon\CarbonInterface|null $updated_at
 * @property-read \Carbon\CarbonInterface $expiration
 * @property-read string|null $name
 * @property-read string $short_url
 */
#[ObservedBy(PrivacyDisclosureObserver::class)]
class PrivacyDisclosure extends Model implements FamResource
{
    use HasFactory;
    use HasSnowflakes;

    /**
     * Because we want to regenerate on or after 30 days, we
     * set the expiration days to one before i.e. 29 days
     */
    public const EXPIRATION_DAYS = 29;

    protected $guarded = [];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'person_id' => 'string',
        'loan_writer_id' => 'string',
        'status' => PrivacyDisclosureStatus::class,
        'sent_at' => 'datetime',
        'signed_at' => 'datetime',
        'expires_at' => 'date',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Person, $this>
     */
    public function recipient(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'person_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User, $this>
     */
    public function loanWriter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'loan_writer_id');
    }

    public function expire(): void
    {
        if (! $this->isExpiring()) {
            return;
        }

        $this->update(['status' => PrivacyDisclosureStatus::Expired]);
    }

    public function isCurrent(): bool
    {
        return $this->status === PrivacyDisclosureStatus::Current;
    }

    public function isExpired(): bool
    {
        return $this->status === PrivacyDisclosureStatus::Expired;
    }

    public function isExpiring(): bool
    {
        return $this->status === PrivacyDisclosureStatus::Current
            && $this->expires_at?->lt(Date::today());
    }

    public function isSigned(): bool
    {
        return ! is_null($this->signed_at);
    }

    public function isVoid(): bool
    {
        return $this->status === PrivacyDisclosureStatus::Void;
    }

    public function void(): void
    {
        if ($this->status !== PrivacyDisclosureStatus::Current) {
            return;
        }

        $this->update(['status' => PrivacyDisclosureStatus::Void]);
    }

    public function willBeVoid(array $changes): bool
    {
        return (clone $this)->fill($changes)->isDirty([
            'first_name',
            'middle_name',
            'last_name',
            'phone',
            'email',
            'loan_writer_id',
        ]);
    }

    public function scopeCurrent(Builder $query): void
    {
        $query->where('status', PrivacyDisclosureStatus::Current->name);
    }

    public function scopeExpired(Builder $query): void
    {
        $query->where('status', PrivacyDisclosureStatus::Expired->name);
    }

    public function scopeExpiring(Builder $query): void
    {
        $query
            ->where('status', PrivacyDisclosureStatus::Current->name)
            ->where('expires_at', '<', Date::today());
    }

    public function isSent(): bool
    {
        return filled($this->sent_at);
    }

    protected function shortUrl(): Attribute
    {
        return Attribute::get(fn () => vsprintf('%s/%s/%s', [
            getNodifiDataUrl(),
            'privacy',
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
