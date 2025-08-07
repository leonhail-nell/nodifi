<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\BankStatements\Enums\RequestType;
use App\BankStatements\Enums\StatementPeriod;
use App\Enums\Platform;
use App\Features\BankStatementsInReact;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use RuntimeException;
use Vinkla\Hashids\Facades\Hashids;

/**
 * @property-read string $link
 * @property-read string $title
 * @property-read string $external_reference
 * @property-read bool $is_expired
 * @property-read bool $is_completed
 * @property-read bool $is_void
 * @property-read \App\Models\Application\BankStatementCallback|null $callback
 */
class BankStatementRequest extends Model
{
    /** @use HasFactory<\Database\Factories\Application\BankStatementRequestFactory> */
    use HasFactory;

    use HasSnowflakes;
    use SoftDeletes;

    public const int DEFAULT_EXPIRATION_DAYS = 7;

    protected $fillable = [
        'recipient_id',
        'application_id',
        'is_revoked',
        'via_sms',
        'statement_period',
        'request_type',
        'expires_at',
    ];

    protected $casts = [
        'id' => 'string',
        'is_revoked' => 'boolean',
        'via_sms' => 'boolean',
        'statement_period' => StatementPeriod::class,
        'request_type' => RequestType::class,
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function sendToIndividualOnApplication(Person $recipient, Application $application): self
    {
        return self::make([
            'application_id' => $application->id,
            'recipient_id' => $recipient->id,
            'expires_at' => Date::now()->addDays(self::DEFAULT_EXPIRATION_DAYS),
        ]);
    }

    public function callbacks(): HasMany
    {
        return $this->hasMany(BankStatementCallback::class)->oldest();
    }

    public function forPeriod(StatementPeriod $statementPeriod): self
    {
        return $this->fill([
            'statement_period' => $statementPeriod,
        ]);
    }

    public function revoke(): self
    {
        $this->update([
            'is_revoked' => true,
        ]);

        return $this;
    }

    public function sendViaSms(bool $viaSms): self
    {
        $this->fill([
            'via_sms' => $viaSms,
        ])->save();

        return $this;
    }

    /**
     * @param  \Illuminate\Support\Collection<\App\Models\Application\Person>  $individuals
     */
    public function withIndividualSubjects(Collection $individuals): self
    {
        // Ensure the model is saved and has an ID
        $this->fill([
            'request_type' => RequestType::Individual,
        ])->save();

        $this->individuals()->sync($individuals);

        return $this;
    }

    public function withBusinessSubject(Business $business): self
    {
        // Ensure the model is saved and has an ID
        $this->fill([
            'request_type' => RequestType::BusinessEntity,
        ])->save();

        $this->businesses()->sync([$business->id]);

        return $this;
    }

    /**
     * @return BelongsTo<\App\Models\Application\Application, \App\Models\Application\BankStatementRequest>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return BelongsTo<\App\Models\Application\Person, \App\Models\Application\BankStatementRequest>
     */
    public function recipient(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'recipient_id');
    }

    /**
     * @return BelongsToMany<\App\Models\Application\Person>
     */
    public function individuals(): BelongsToMany
    {
        return $this->belongsToMany(Person::class, 'bank_statement_request_individual_subjects');
    }

    /**
     * @return BelongsToMany<\App\Models\Application\Business>
     */
    public function businesses(): BelongsToMany
    {
        return $this->belongsToMany(Business::class, 'bank_statement_request_business_subjects');
    }

    protected function callback(): Attribute
    {
        return Attribute::get(fn () => $this
            ->callbacks
            ->reject(fn ($callback) => is_null($callback->raw_data) || $callback->asDto()?->isCentrelink())
            ->first()
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<\App\Models\Application\Business, never>
     */
    protected function business(): Attribute
    {
        return Attribute::get(fn () => $this->businesses()->sole());
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<string, never>
     */
    protected function link(): Attribute
    {
        return Attribute::get(function () {
            if ($this->application?->owner?->features()->active(BankStatementsInReact::class)) {
                return vsprintf('https://%s/bank-statement-requests/%s', [
                    PlatformDomain::firstWhere('platform_id', Platform::Nodifi->id())?->domain
                        ?: throw new RuntimeException('Unable to resolve domain for nodifi portal!'),
                    Hashids::encode($this->id),
                ]);
            }

            return route('bank-statements', ['hashId' => Hashids::encode($this->id)]);
        });
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<bool, never>
     */
    protected function isExpired(): Attribute
    {
        return Attribute::get(fn () => $this->expires_at && Date::now()->isAfter($this->expires_at));
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<bool, never>
     */
    protected function isCompleted(): Attribute
    {
        return Attribute::get(fn () => filled($this->callback));
    }

    protected function title(): Attribute
    {
        return Attribute::get(fn () => vsprintf('%s - %s - %s', [
            $this->statement_period->toLabel(),
            $this->callback?->created_at?->format('d/m/Y'),
            collect()
                ->merge($this->individuals)
                ->merge($this->businesses)
                ->map->display_name
                ->join(', '),
        ]));
    }

    protected function externalReference(): Attribute
    {
        return Attribute::get(fn () => collect([
            Hashids::encode($this->id),
            $this->application?->group?->mycrm_id,
        ])
            ->filter()
            ->values()
            ->join('-')
        );
    }

    protected function isVoid(): Attribute
    {
        return Attribute::get(fn () => $this->is_expired
            || $this->is_revoked
            || $this->is_completed
            || $this->application?->isClosed()
        );
    }

    protected function scopeWhereCallbackExists(Builder $query): void
    {
        $query->whereHas('callbacks', fn (Builder $subquery) => $subquery
            ->whereNot('referral_code', config('services.bank_statements.centrelink.referral_code'))
            ->whereNotNull('raw_data')
        );
    }

    protected function scopeWhereHasSubjects(Builder $query, Collection $subjects): void
    {
        $query->where(fn (Builder $query2) => $query2
            ->whereHas('individuals', fn ($query3) => $query3->whereIn('id', $subjects->map->id))
            ->orWhereHas('businesses', fn ($query3) => $query3->whereIn('id', $subjects->map->id))
        );
    }
}
