<?php

namespace App\Models\Application;

use App\Data\UserListData;
use App\Enums\LenderSlug;
use App\Lenders\Integrations\Pepper\Actions\ExtractErrorFromPepperResponse;
use App\Lenders\Integrations\Westpac\Actions\ExtractErrorFromWestpacResponse;
use App\Models\Concerns\CastsEnums;
use App\Models\Model;
use App\Nodifi\Encryption\Encrypter;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use App\Traits\PatchesJsonAttribute;
use App\User;
use Flat3\Lodata\Attributes\LodataBoolean;
use Flat3\Lodata\Attributes\LodataIdentifier;
use Flat3\Lodata\Attributes\LodataInt64;
use Flat3\Lodata\Attributes\LodataRelationship;
use Flat3\Lodata\Attributes\LodataString;
use Flat3\Lodata\Attributes\LodataTypeIdentifier;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * @property-read string $external_identifier
 * @property-read ?UserListData $owner
 * @property-read ?UserListData $submitted_by
 * @property-read ?string $lender_portal_link
 * @property-read ?string $human_readable_error
 * @property-read array $submission_response
 */
#[
    LodataIdentifier('LenderSubmissions'),
    LodataTypeIdentifier('LenderSubmission'),
    LodataInt64(name: 'id', key: true, computed: true),
    LodataBoolean(name: 'active', source: 'active'),
    LodataString(name: 'status', source: 'status'),
    LodataString(name: 'external_reference', source: 'external_reference')
]
class LenderSubmission extends Model
{
    use CastsEnums;
    use HasFactory;
    use HasSnowflakes;
    use PatchesJsonAttribute;

    const EVENTS = [
        'submitted' => 'run.lenderSubmit',
    ];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'lender_submission_id';

    public static array $excludeFromSchemaAttributes = [
        'failure_reason',
    ];

    // default `type`
    public $type = 'lender_submissions';

    // base `route`
    public $baseRoute = 'lender_submissions';

    /** @var list<string> */
    protected $fillable = [
        'connector_id',
        'submitted_by',
        'other_lender_name',
        'external_reference',
        'active',
        'status',
        'external_data',
        'failure_reason',
        'lender_quote_algorithm_slug',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'lender_id' => 'string',
        'connector_id' => 'string',
        'submitted_by' => 'string',
        'other_lender_name' => 'string',
        'active' => 'integer',
        'status' => 'string',
        'external_reference' => 'string',
        'external_data' => 'array',
        'failure_reason' => 'string',
        'lender_quote_algorithm_slug' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }

    /*
    * ****************************************
    ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
    'relationshipName' => 'relationship-name'
    * ****************************************
    */
    public function getRelated()
    {
        return [
            'application' => null,
            'lender' => null,
            'validations' => null,
            'connector' => null,
        ];
    }

    /**
     * @param  \App\Nodifi\Enum\Values\LenderSubmissionStatus|string|null  $status
     *
     * @throws \BadMethodCallException
     */
    public function setStatusAttribute($status)
    {
        $this->attributes['status'] = $this->setEnum(LenderSubmissionStatus::class, $status);
    }

    /**
     * @throws \BadMethodCallException
     */
    public function getStatusAttribute(): ?LenderSubmissionStatus
    {
        return $this->getEnum(LenderSubmissionStatus::class, data_get($this->attributes, 'status'));
    }

    // Relationships
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    #[LodataRelationship('Application')]
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Connector, $this>
     */
    public function connector(): BelongsTo
    {
        return $this->belongsTo(Connector::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Lender, $this>
     */
    public function lender(): BelongsTo
    {
        return $this->belongsTo(Lender::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\LenderQuoteAlgorithm, $this>
     */
    public function lenderQuoteAlgorithm(): BelongsTo
    {
        return $this->belongsTo(LenderQuoteAlgorithm::class, 'lender_quote_algorithm_slug', 'slug');
    }

    // ---------------------------------------------

    public function getCasts()
    {
        return $this->casts;
    }

    public function setExternalDataAttribute($value)
    {
        $this->attributes['external_data'] = $this->patchField('external_data', $value);
    }

    /**
     * Return validations attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<\App\Models\Application\Validation, $this>
     */
    public function validations(): MorphMany
    {
        return $this->morphMany(Validation::class, 'validatable');
    }

    public function scopeActive($query)
    {
        return $query->where('active', 1);
    }

    public function payload(string $direction = 'request'): string
    {
        return rescue(
            fn () => Cache::rememberForever("lendersubmission:{$this->external_identifier}:{$direction}", fn () => app(Encrypter::class)->decryptString(Storage::get("traces/{$this->external_identifier}-{$direction}") ?: '')),
            ''
        );
    }

    public function traces(): Collection
    {
        $traces = collect(Storage::files("traces/{$this->external_identifier}"));

        // Handle legacy traces
        if ($traces->isEmpty()) {
            $traces = collect([
                "traces/{$this->external_identifier}-request",
                "traces/{$this->external_identifier}-response",
            ]);
        }

        return $traces;
    }

    public function isPending(): bool
    {
        return LenderSubmissionStatus::tryFrom($this->status)?->equals(LenderSubmissionStatus::lenderSubmissionPending()) ?: false;
    }

    public function isSuccessful(): bool
    {
        return LenderSubmissionStatus::tryFrom($this->status)?->equals(LenderSubmissionStatus::lenderSubmissionSuccessful()) ?: false;
    }

    public function isActive(): bool
    {
        return (bool) $this->active;
    }

    public function isForLender(LenderSlug $lender): bool
    {
        return $this->lender?->slug === $lender->value;
    }

    protected function externalIdentifier(): Attribute
    {
        return Attribute::make(
            get: fn () => "{$this->application?->guid}-{$this->id}"
        );
    }

    protected function owner(): Attribute
    {
        return Attribute::make(fn () => $this->connector?->owner ? UserListData::fromUser($this->connector->owner) : null);
    }

    protected function submittedBy(): Attribute
    {
        return Attribute::make(fn () => filled($id = $this->attributes['submitted_by'] ?? null)
        ? ($user = User::find($id)) instanceof User
            ? UserListData::fromUser($user)
            : null
        : null);
    }

    protected function lenderPortalLink(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->lender?->slug) {
                LenderSlug::Capital->value => 'https://driveonline.westpac.com.au/',
                LenderSlug::Plenti->value => 'https://portal.plenti.com.au/',
                LenderSlug::MoneyPlace->value => 'https://moneyplace.com.au/login',
                LenderSlug::Westpac->value => 'https://driveonline.westpac.com.au/',
                LenderSlug::Money3->value => 'https://auth.money3.com.au/',
                LenderSlug::NowFinance->value => 'https://nowfinance.ibszone.com',
                LenderSlug::Pepper->value => 'https://appflow.pepper.com.au/suite/sites/pepper-home?signin=native',
                LenderSlug::FinanceOne->value => 'https://prime.financeone.com.au/',
                LenderSlug::SocietyOne->value => 'https://broker.societyone.com.au/login/',
                LenderSlug::Wisr->value => 'https://broker.wisr.com.au/',
                default => null
            }
        );
    }

    protected function directApplicationLink(): Attribute
    {
        return Attribute::make(
            get: fn () => ! is_null($this->external_reference) ? match ($this->lender?->slug) {
                LenderSlug::Capital->value => data_get($this->external_data, 'url'),
                LenderSlug::Plenti->value => sprintf('https://portal.plenti.com.au/application/detail/%s', $this->external_reference),
                LenderSlug::NowFinance->value => sprintf('https://nowfinance.ibszone.com/finance_applications/%s', $this->external_reference),
                LenderSlug::FinanceOne->value => sprintf('https://prime.financeone.com.au/applications/submitted/%s', $this->external_reference),
                LenderSlug::Wisr->value => sprintf('https://broker.wisr.com.au/loans/details/%s', $this->external_reference),
                LenderSlug::Westpac->value => data_get($this->external_data, 'url'),
                default => null
            } : null
        );
    }

    protected function submissionResponse(): Attribute
    {
        return Attribute::make(fn () => $this->external_data ?? []);
    }

    protected function humanReadableError(): Attribute
    {
        return Attribute::get(function () {
            if ($this->status !== LenderSubmissionStatus::lenderSubmissionFailed()) {
                return null;
            }

            return match ($this->lender?->slug) {
                LenderSlug::Pepper->value => new ExtractErrorFromPepperResponse()
                    ->__invoke($this->getRawOriginal('external_data') ?: ''),
                LenderSlug::Westpac->value,
                LenderSlug::Capital->value => (new ExtractErrorFromWestpacResponse())
                    ->__invoke($this->submission_response['response'] ?? ''),
                default => $this->failure_reason,
            };
        });
    }
}
