<?php

namespace App\Models\Application;

use App\DataTransferObjects\Lender\Liability as LenderLiability;
use App\Models\Application\Concerns\ExternallyIdentifiable;
use App\Models\Application\Concerns\InteractsWithKinds;
use App\Models\Concerns\CastsEnums;
use App\Models\Model;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Flat3\Lodata\Attributes\LodataRelationship;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Str;

/**
 * @property \App\DataTransferObjects\Lender\Liability $lender
 * @property \App\Nodifi\Money\Money $amount_borrowed
 * @property-read string $description
 * @property-read string $financial_institution_name
 */
class Liability extends Model
{
    use CastsEnums;
    use ExternallyIdentifiable;
    use HasFactory;
    use HasSnowflakes;
    use InteractsWithKinds;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'liability_id';

    // default `type`
    public $type = 'liabilities';

    // base `route`
    public $baseRoute = 'liabilities';

    /** @var list<string> */
    protected $fillable = [
        'kind_id',
        'amount_financed',
        'amount_owing',
        'credit_limit',
        'description_other',
        'end_date',
        'financial_institution',
        'interest_rate',
        'liability_description',
        'loan_account_number',
        'mortgage_structure',
        'other_institution',
        'to_be_paid_out',
        'lender',
        'lender_wisr_close_account',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'kind_id' => 'string',
        'amount_financed' => 'double',
        'amount_owing' => 'double',
        'credit_limit' => 'double',
        'description_other' => 'string',
        'end_date' => 'datetime:Y-m-d',
        'financial_institution' => 'string',
        'interest_rate' => 'double',
        'liability_description' => 'string',
        'loan_account_number' => 'string',
        'mortgage_structure' => 'string',
        'other_institution' => 'string',
        'to_be_paid_out' => 'string',
        'lender' => 'array',
        'lender_wisr_close_account' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function foreignKeyName()
    {
        return Liability::FOREIGN_KEY_NAME;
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
            'businesses' => null,
            'people' => null,
            'assets' => null,
            'expenses' => null,
            'kind' => null,
            'validations' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * Return Application attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * Return businesses attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Business, $this>
     */
    public function businesses(): MorphToMany
    {
        return $this->morphedByMany(Business::class, 'liabilityable');
    }

    /**
     * Return people attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Person, $this>
     */
    public function people(): MorphToMany
    {
        return $this->morphedByMany(Person::class, 'liabilityable');
    }

    /**
     * Return assets attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Asset, $this>
     */
    public function assets(): MorphToMany
    {
        return $this->morphToMany(Asset::class, 'assetable');
    }

    /**
     * Return expenses attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Expense, $this>
     */
    public function expenses(): MorphToMany
    {
        return $this->morphToMany(Expense::class, 'expenseable');
    }

    /**
     * Return kind attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Kind, $this>
     */
    #[LodataRelationship(name: 'Kind')]
    public function kind(): BelongsTo
    {
        return $this->belongsTo(Kind::class);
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

    public function isCreditCard(): bool
    {
        return Kinds\Liability::tryFrom($this->kind?->parent?->name)?->equals(
            Kinds\Liability::cardsCredit()
        ) ?: false;
    }

    public function isUnsecuredPersonalLoan(): bool
    {
        return Kinds\Liability::tryFrom($this->kind_id)?->equals(Kinds\Liability::unsecuredPersonalLoan()) ?: false;
    }

    public function isProperty(): bool
    {
        return in_array($this->liability_kind, [
            Kinds\Liability::mortgageOwnerOccupied(),
            Kinds\Liability::mortgageInvestment(),
        ]);
    }

    public function isForPeople(): bool
    {
        return $this->people->isNotEmpty();
    }

    public function isRealEstate(): bool
    {
        return Kinds\Liability::tryFrom($this->kind?->parent?->name)?->equals(
            Kinds\Liability::loanRealEstate()
        ) ?: false;
    }

    public function getLiabilityKindAttribute(): ?Kinds\Liability
    {
        return $this->getEnum(Kinds\Liability::class, $this->kind_id);
    }

    public function monthlyExpensePayment(): float
    {
        return $this->expenses->bcsum(
            fn (Expense $expense) => NormalisePaymentFrequency::make(
                Frequency::tryFrom($expense->payment_frequency),
                $expense->payment_amount ?: 0,
            )->toMonthly()
        );
    }

    public function isMortgageInvestment(): bool
    {
        return Kinds\Liability::tryFrom($this->kind_id)?->equals(Kinds\Liability::mortgageInvestment()) ?: false;
    }

    public function isSecured(): bool
    {
        return in_array($this->liability_kind, [
            Kinds\Liability::carLoan(),
            Kinds\Liability::otherAssetLoan(),
            Kinds\Liability::novatedLease(),
            Kinds\Liability::lineOfCreditSecured(),
            Kinds\Liability::mortgageInvestment(),
            Kinds\Liability::mortgageOwnerOccupied(),
        ]);
    }

    public function isToBePaidOut(): bool
    {
        return filter_var($this->to_be_paid_out, FILTER_VALIDATE_BOOLEAN) ?: false;
    }

    public function hasAsset(): bool
    {
        return $this->assets->isNotEmpty();
    }

    public function scopeWhereNotOrphaned(Builder $query)
    {
        $query->where(fn ($query) => $query->whereHas('people', fn ($query) => $query->has('parentParts')));
    }

    public function scopeForPersonAndAsset(Builder $query, Person $person, Asset $asset)
    {
        $query
            ->where('application_id', $person->application_id)
            ->whereHas('people', fn ($query) => $query->where('id', $person->id))
            ->whereHas('assets', fn ($query) => $query->where('id', $asset?->id));
    }

    public function isShared(): bool
    {
        return $this->people->count() > 1;
    }

    protected function lender(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): LenderLiability => LenderLiability::fromLenderField($attributes),
            set: fn (LenderLiability|array|null $value) => [
                'lender' => $value ? json_encode((array) $value) : $value,
            ]
        );
    }

    protected function financialInstitutionName(): Attribute
    {
        return Attribute::make(fn ($value) => ($this->financial_institution === FinancialInstitution::other()->value || is_null($this->financial_institution)
            ? $this->other_institution
            : $this->financial_institution
        ) ?: '');
    }

    protected function amountBorrowed(): Attribute
    {
        return Attribute::make(
            get: fn () => match (true) {
                in_array($this->kind_id, [
                    Kinds\Liability::creditCard()->value,
                    Kinds\Liability::fuelCard()->value,
                    Kinds\Liability::storeCard()->value,
                    Kinds\Liability::overdraft()->value,
                    Kinds\Liability::buyNowPayLater()->value,
                    Kinds\Liability::lineOfCreditUnsecured()->value,
                ]) => Money::make($this->credit_limit),
                default => Money::make($this->amount_financed),
            }
        );
    }

    protected function description(): Attribute
    {
        return Attribute::get(fn () => match (true) {
            filled($this->financial_institution_name) => Str::of($this->liability_kind?->label ?: 'Liability')
                ->append(" ({$this->financial_institution_name})")
                ->toString(),
            filled($this->liability_description) => $this->liability_description,
            default => $this->liability_kind?->label ?: 'Liability',
        });
    }
}
