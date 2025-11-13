<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\DocumentCollection\Notifications\DocumentsReceived;
use App\Enums\Platform;
use App\Models\Concerns\HashesIds;
use App\Models\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Date;
use RuntimeException;

/**
 * @property-read \App\Models\Application\Application $application
 * @property-read bool $is_for_custom_recipient
 * @property-read bool $is_expired
 * @property-read bool $is_revoked
 * @property-read bool $is_void
 * @property-read bool $is_active
 * @property-read string $recipient_phone_or_email
 * @property-read string $public_link
 */
class DocumentCollectionRequest extends Model
{
    use HasFactory;
    use HashesIds;
    use Notifiable;
    use SoftDeletes;

    public const int DEFAULT_EXPIRATION_DAYS = 7;

    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'id' => 'integer',
        'application_id' => 'string',
        'recipient_id' => 'string',
        'recipient_email' => 'string',
        'recipient_phone' => 'string',
        'via_phone' => 'boolean',
        'is_enabled_in_client_portal' => 'boolean',
        'revoked_at' => 'datetime',
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(
            related: Application::class,
            foreignKey: 'application_id'
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Person, $this>
     */
    public function recipient(): BelongsTo
    {
        return $this->belongsTo(
            related: Person::class,
            foreignKey: 'recipient_id'
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\DocumentCollectionSubject, $this>
     */
    public function subjects(): HasMany
    {
        return $this->hasMany(
            related: DocumentCollectionSubject::class,
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Application\Business, $this>
     */
    public function businesses(): BelongsToMany
    {
        return $this
            ->belongsToMany(
                related: Business::class,
                table: DocumentCollectionSubject::class,
            )
            ->distinct();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Application\Person, $this>
     */
    public function people(): BelongsToMany
    {
        return $this
            ->belongsToMany(
                related: Person::class,
                table: DocumentCollectionSubject::class,
            )
            ->distinct();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasManyThrough<\App\Models\Application\DocumentCollectionDocument, \App\Models\Application\DocumentCollectionSubject, $this>
     */
    public function documents(): HasManyThrough
    {
        return $this->hasManyThrough(
            related: DocumentCollectionDocument::class,
            through: DocumentCollectionSubject::class,
        );
    }

    public function files(): HasMany
    {
        return $this->hasMany(
            related: DocumentCollectionFile::class,
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Commitment, $this>
     */
    public function commitments(): MorphToMany
    {
        return $this->morphToMany(
            related: Commitment::class,
            name: 'commitmentable',
        );
    }

    public function revoke(): self
    {
        $this->update([
            'revoked_at' => Date::now(),
        ]);

        return $this;
    }

    public function routeNotificationForMail(): array
    {
        if ($this->is_for_custom_recipient) {
            return [$this->recipient_email ?: ''];
        }

        return $this->recipient?->routeNotificationForMail() ?: [''];
    }

    public function routeNotificationForSms(): string
    {
        if ($this->is_for_custom_recipient) {
            return $this->recipient_phone ?: '';
        }

        return $this->recipient?->routeNotificationForSms() ?: '';
    }

    public function shouldNotifyOwnerOfNewUploads(): bool
    {
        if (is_null($this->application->owner)) {
            return false;
        }

        return $this
            ->application
            ->owner
            ->notifications
            ->filter(fn ($notification) => $notification->type === DocumentsReceived::class)
            ->filter(fn ($notification) => $this->id === ($notification->data['documentCollectionRequest'] ?? 0))
            ->filter(fn ($notification) => Date::parse($notification->created_at)->isAfter(Date::now()->subHour()))
            ->isEmpty();
    }

    protected function publicLink(): Attribute
    {
        return Attribute::get(fn () => vsprintf('https://%s/document-collection/%s', [
            PlatformDomain::firstWhere('platform_id', Platform::Nodifi->id())?->domain
                ?: throw new RuntimeException('Unable to resolve domain for nodifi portal!'),
            $this->hashed_id,
        ]));
    }

    protected function recipientPhoneOrEmail(): Attribute
    {
        return Attribute::get(fn () => match (true) {
            $this->is_for_custom_recipient && $this->via_phone => $this->recipient_phone ?: '',
            $this->is_for_custom_recipient && ! $this->via_phone => $this->recipient_email ?: '',
            $this->recipient_id && $this->via_phone => $this->recipient?->mobile_phone ?: '',
            $this->recipient_id && ! $this->via_phone => $this->recipient?->email ?: '',
            default => '',
        });
    }

    protected function isVoid(): Attribute
    {
        return Attribute::get(fn () => $this->is_expired
            || $this->is_revoked
            || $this->application->isClosed()
        );
    }

    protected function isActive(): Attribute
    {
        return Attribute::get(fn () => ! $this->is_void);
    }

    protected function isExpired(): Attribute
    {
        return Attribute::get(fn () => ! $this->is_enabled_in_client_portal && filled($this->expires_at)
            && Date::now()->isAfter($this->expires_at)
        );
    }

    protected function isRevoked(): Attribute
    {
        return Attribute::get(fn () => filled($this->revoked_at));
    }

    protected function isForCustomRecipient(): Attribute
    {
        return Attribute::get(fn () => is_null($this->recipient_id));
    }
}
