<?php

namespace App\Models\Application;

use App\DataTransferObjects\Lender\Income as LenderIncome;
use App\Models\Application\Concerns\ExternallyIdentifiable;
use App\Models\Application\Concerns\InteractsWithKinds;
use App\Models\Concerns\CalculatesAge;
use App\Models\Concerns\CastsEnums;
use App\Models\Model;
use App\Nodifi\Enum\Kinds\Income as IncomeKind;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\IncomeAmounts\IncomeAmounts;
use Carbon\CarbonInterval;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;

/**
 * @property string|null $abn
 * @property \App\DataTransferObjects\Lender\Income $lender
 * @property-read float $income_amount
 * @property-read \App\Nodifi\Enum\Values\Frequency|null $income_frequency
 * @property-read \App\Nodifi\Money\Money $monthly_amount
 * @property-read \App\Nodifi\Money\Money $total_monthly_amount
 * @property-read \Carbon\CarbonInterval $duration
 * @property-read int $months_active
 * @property-read int $duration_in_months
 * @property-read string $occupation
 * @property-read string $display_name
 */
class Income extends Model
{
    use CalculatesAge;
    use CastsEnums;
    use ExternallyIdentifiable;
    use HasFactory;
    use HasSnowflakes;
    use InteractsWithKinds;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'income_id';

    // default `type`
    public $type = 'incomes';

    // base `route`
    public $baseRoute = 'incomes';

    /** @var list<string> */
    protected $fillable = [
        'kind_id',
        'abn',
        'additional_notes',
        'benefit_amount',
        'bonus_monthly_net',
        'business_name',
        'commission_monthly_net',
        'contact_person_direct_mobile',
        'employment_contact_phone',
        'depreciation',
        'employer_name',
        'employment_contact_person',
        'employment_job_status',
        'employment_on_probation',
        'gross_annual_income',
        'income_additional_comments',
        'income_period',
        'income_verification_method',
        'income_situation',
        'situation_casual_under_20_hours',
        'investment_income',
        'job_title',
        'nature_of_business',
        'net_income',
        'net_monthly_amount',
        'net_standard_pay',
        'no_income_reason',
        'other_benefit_description',
        'overtime_pay_monthly_net',
        'profit_before_tax_annual',
        'reporting_period',
        'revenue',
        'same_industry',
        'self_employed_date_registered_abn',
        'self_employed_date_registered_gst',
        'self_employed_gst_registered',
        'work_allowance_net_monthly',
        'estimated_term_in_months',
        'estimated_gap_before_in_weeks',
        'start_date',
        'end_date',
        'lender',
        'lender_plenti_industry',
        'lender_plenti_occupation',
        'lender_now_finance_partner_employed',
        'lender_society_one_occupation',
        'lender_pepper_industry',
        'lender_pepper_occupation',
        'lender_wisr_occupation',
        'lender_wisr_industry',
        'primary_income_split',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'kind_id' => 'string',
        'abn' => 'string',
        'additional_notes' => 'string',
        'benefit_amount' => 'double',
        'bonus_monthly_net' => 'double',
        'business_name' => 'string',
        'commission_monthly_net' => 'double',
        'contact_person_direct_mobile' => 'string',
        'employment_contact_phone' => 'string',
        'depreciation' => 'double',
        'employer_name' => 'string',
        'employment_contact_person' => 'string',
        'employment_job_status' => 'string',
        'employment_on_probation' => 'string',
        'end_date' => 'datetime:Y-m-d',
        'gross_annual_income' => 'double',
        'income_additional_comments' => 'string',
        'income_period' => 'string',
        'income_situation' => 'string',
        'situation_casual_under_20_hours' => 'string',
        'income_verification_method' => 'string',
        'investment_income' => 'double',
        'job_title' => 'string',
        'nature_of_business' => 'string',
        'net_income' => 'double',
        'net_monthly_amount' => 'double',
        'net_standard_pay' => 'double',
        'no_income_reason' => 'string',
        'other_benefit_description' => 'string',
        'overtime_pay_monthly_net' => 'double',
        'profit_before_tax_annual' => 'double',
        'reporting_period' => 'string',
        'revenue' => 'double',
        'same_industry' => 'string',
        'self_employed_date_registered_abn' => 'datetime:Y-m-d',
        'self_employed_date_registered_gst' => 'datetime:Y-m-d',
        'self_employed_gst_registered' => 'string',
        'start_date' => 'datetime:Y-m-d',
        'estimated_term_in_months' => 'integer',
        'estimated_gap_before_in_weeks' => 'integer',
        'work_allowance_net_monthly' => 'double',
        'lender' => 'array',
        'lender_plenti_industry' => 'string',
        'lender_plenti_occupation' => 'string',
        'lender_now_finance_partner_employed' => 'string',
        'lender_pepper_industry' => 'string',
        'lender_pepper_occupation' => 'string',
        'lender_society_one_occupation' => 'string',
        'lender_wisr_occupation' => 'string',
        'lender_wisr_industry' => 'string',
        'primary_income_split' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function foreignKeyName()
    {
        return Income::FOREIGN_KEY_NAME;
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
            'address' => null,
            'assets' => null,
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
        return $this->morphedByMany(Business::class, 'incomeable');
    }

    /**
     * Return people attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Person, $this>
     */
    public function people(): MorphToMany
    {
        return $this->morphedByMany(Person::class, 'incomeable');
    }

    /**
     * Return addresses attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Address, $this>
     */
    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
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
     * Return validations attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<\App\Models\Application\Validation, $this>
     */
    public function validations(): MorphMany
    {
        return $this->morphMany(Validation::class, 'validatable');
    }

    /**
     * Return kind attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Kind, $this>
     */
    public function kind(): BelongsTo
    {
        return $this->belongsTo(Kind::class);
    }

    public function entityName(): ?string
    {
        return match (true) {
            $this->isCentrelink() => IncomeKind::centrelink()->label,
            $this->isSelfEmployed() => $this->business_name,
            $this->isNoIncome() => $this->no_income_reason,
            default => $this->employer_name ?: $this->income_kind?->label,
        };
    }

    public function scopeCurrent(Builder $query): void
    {
        $query->where('income_situation', IncomeSituation::current()->value);
    }

    public function getPeriodInMonthsAttribute(): int
    {
        if (! empty($this->estimated_term_in_months)) {
            return $this->estimated_term_in_months;
        }

        return (int) $this->start_date?->diffInMonths($this->end_date, absolute: true) ?: 0;
    }

    public function getYearsAttribute(): int
    {
        return $this->diffDates($this->start_date, $this->end_date);
    }

    public function getMonthsAttribute(): int
    {
        return $this->diffDates($this->start_date, $this->end_date ?: Date::now(), true);
    }

    public function getTotalMonthsAttribute(): int
    {
        return $this->diffDatesAsMonths($this->start_date, $this->end_date ?: Date::now());
    }

    public function isCurrent(): bool
    {
        return IncomeSituation::tryFrom($this->income_situation)?->equals(IncomeSituation::current()) ?: false;
    }

    public function isSecondary(): bool
    {
        return IncomeSituation::tryFrom($this->income_situation)?->equals(IncomeSituation::secondary()) ?: false;
    }

    public function isPrevious(): bool
    {
        return IncomeSituation::tryFrom($this->income_situation)?->equals(IncomeSituation::previous()) ?: false;
    }

    public function isCentrelink(): bool
    {
        return IncomeKind::tryFrom($this->kind?->parent?->name)?->equals(IncomeKind::centrelink()) ?: false;
    }

    public function isEmployed(): bool
    {
        return in_array(
            $this->income_kind,
            [
                IncomeKind::PAYGEmployment(),
                IncomeKind::selfEmployed(),
            ]
        );
    }

    public function getIncomeKindAttribute(): ?IncomeKind
    {
        return $this->getEnum(IncomeKind::class, $this->kind_id);
    }

    public function isOtherIncome(): bool
    {
        return IncomeKind::tryFrom($this->kind?->parent?->name)?->equals(IncomeKind::otherIncome()) ?: false;
    }

    public function isSelfEmployed(): bool
    {
        return $this->income_kind?->equals(IncomeKind::selfEmployed()) ?: false;
    }

    public function isPAYGEmployment(): bool
    {
        return IncomeKind::tryFrom($this->income_kind)?->equals(IncomeKind::PAYGEmployment()) ?: false;
    }

    public function getEmployerContactPhoneAttribute(): ?string
    {
        return $this->employment_contact_phone ?: $this->contact_person_direct_mobile;
    }

    public function isNoIncome(): bool
    {
        return IncomeKind::tryFrom($this->income_kind)?->equals(IncomeKind::noIncome()) ?: false;
    }

    public function scopeWhereNotOrphaned(Builder $query)
    {
        $query->where(fn ($query) => $query->whereHas('people', fn ($query) => $query->has('parentParts')));
    }

    public function isApplicantOwner(): bool
    {
        return $this->people->filter->isApplicant()->isNotEmpty();
    }

    public function isSecondaryNonEmployed(): bool
    {
        return ! $this->isEmployed() && $this->isSecondary();
    }

    protected function monthsActive(): Attribute
    {
        return Attribute::make(
            get: fn () => (int) Date::parse($this->end_date)->diffInMonths(
                Date::parse($this->start_date),
                absolute: true
            )
        );
    }

    protected function durationInMonths(): Attribute
    {
        return Attribute::make(
            get: fn () => (int) round(Date::parse($this->end_date)->diffInMonths(
                Date::parse($this->start_date),
                absolute: true
            ))
        );
    }

    protected function occupation(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->isSelfEmployed() ? $this->nature_of_business : $this->job_title
        );
    }

    protected function lender(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): LenderIncome => LenderIncome::fromLenderField($attributes),
            set: fn (LenderIncome|array|null $value) => [
                'lender' => $value ? json_encode((array) $value) : $value,
            ]
        );
    }

    protected function contactPhone(): Attribute
    {
        return Attribute::make(
            get: fn () => Str::of(match (true) {
                $this->isSelfEmployed() => $this->people->first()->mobile_phone,
                default => $this->employer_contact_phone
            }
                ?: '')->toAustralianPhoneNumber(false)->toString() ?: null
        );
    }

    protected function abn(): Attribute
    {
        return Attribute::make(
            get: fn ($abn) => Str::of($abn)->toAbn()->toString() ?: null,
            set: fn ($abn) => Str::of($abn)->toAbn()->toString() ?: null
        );
    }

    protected function incomeAmount(): Attribute
    {
        return Attribute::make(
            get: fn () => IncomeAmounts::make($this)
                ->amount()
                ->toFloat()
        );
    }

    protected function incomeFrequency(): Attribute
    {
        return Attribute::make(
            get: fn () => IncomeAmounts::make($this)->frequency()
        );
    }

    protected function monthlyAmount(): Attribute
    {
        return Attribute::make(
            get: fn () => IncomeAmounts::make($this)->monthlyAmount()
        );
    }

    protected function totalMonthlyAmount(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->monthly_amount
                ->add(
                    Money::make($this->overtime_pay_monthly_net),
                    Money::make($this->bonus_monthly_net),
                    Money::make($this->commission_monthly_net),
                    Money::make($this->work_allowance_net_monthly)
                )
        );
    }

    protected function duration(): Attribute
    {
        return Attribute::make(
            get: fn () => match (true) {
                filled($this->start_date) && filled($this->end_date) => CarbonInterval::make(
                    $this->start_date->diff($this->end_date)
                ),
                filled($this->start_date) => CarbonInterval::make(
                    $this->start_date->diff(Date::now())
                ),
                default => CarbonInterval::years(0),
            },
        );
    }

    protected function displayName(): Attribute
    {
        return Attribute::get(
            fn () => collect([
                $this->isPAYGEmployment() || $this->isSelfEmployed() ? $this->occupation : null,
                $this->entityName(),
            ])->filter()->join(' - ')
                ?: $this->kind?->name
                ?: "Income {$this->id}",
        );
    }
}
