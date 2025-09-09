<?php

namespace App\Models\Application;

use App\DataTransferObjects\Lender\Expense as LenderExpense;
use App\Enums\LivingExpenseType;
use App\Models\Application\Concerns\ExternallyIdentifiable;
use App\Models\Application\Concerns\InteractsWithKinds;
use App\Models\Concerns\CastsEnums;
use App\Models\Model;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Kinds\Expense as ExpenseEnum;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

/**
 * @property \App\DataTransferObjects\Lender\Expense $lender
 * @property-read \App\Nodifi\Money\Money $monthly_amount
 */
class Expense extends Model
{
    use CastsEnums;
    use ExternallyIdentifiable;
    use HasFactory;
    use HasSnowflakes;
    use InteractsWithKinds;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'expense_id';

    // default `type`
    public $type = 'expenses';

    // base `route`
    public $baseRoute = 'expenses';

    /** @var list<string> */
    protected $fillable = [
        'kind_id',
        'expense_group',
        'payment_amount',
        'payment_frequency',
        'financial_institution',
        'other_institution',
        'to_be_paid_out',
        'living_food_and_clothing',
        'living_transport',
        'living_utilities_and_rates',
        'living_lifestyle',
        'living_tv_and_communications',
        'living_child_care_fees',
        'living_family_maintenance',
        'living_insurance',
        'living_education',
        'living_other_living_expenses',
        'lender',
        'lender_now_finance_accommodations_payed_by_partner',
        'lender_now_finance_living_expenses_payed_by_partner',
        'lender_pepper_living_basic',
        'lender_pepper_living_clothing',
        'lender_pepper_living_household',
        'lender_pepper_living_travel',
        'lender_pepper_living_additional_vehicle',
        'lender_pepper_living_utilities',
        'lender_pepper_living_owner_occupied',
        'lender_pepper_living_investment',
        'lender_pepper_living_home_insurance',
        'lender_pepper_living_vehicle_insurance',
        'lender_pepper_living_life_insurance',
        'lender_pepper_living_medical',
        'lender_pepper_living_description',
        'lender_wisr_living_car_home_insurance',
        'lender_wisr_living_car_motorbike_registration',
        'lender_wisr_living_clothing',
        'lender_wisr_living_council_rates',
        'lender_wisr_living_entertainment',
        'lender_wisr_living_basic',
        'lender_wisr_living_household',
        'lender_wisr_living_health_insurance',
        'lender_wisr_living_petrol_maintenance',
        'lender_wisr_living_phone_internet',
        'lender_wisr_living_second_car_motorbike',
        'lender_wisr_living_transportation_other',
        'lender_wisr_living_utilities',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'kind_id' => 'string',
        'expense_group' => 'string',
        'payment_amount' => 'double',
        'payment_frequency' => 'string',
        'financial_institution' => 'string',
        'other_institution' => 'string',
        'to_be_paid_out' => 'string',
        'living_food_and_clothing' => 'double',
        'living_transport' => 'double',
        'living_utilities_and_rates' => 'double',
        'living_lifestyle' => 'double',
        'living_tv_and_communications' => 'double',
        'living_child_care_fees' => 'double',
        'living_family_maintenance' => 'double',
        'living_insurance' => 'double',
        'living_education' => 'double',
        'living_other_living_expenses' => 'double',
        'lender' => 'array',
        'lender_now_finance_accommodations_payed_by_partner' => 'double',
        'lender_now_finance_living_expenses_payed_by_partner' => 'double',
        'lender_pepper_living_basic' => 'double',
        'lender_pepper_living_clothing' => 'double',
        'lender_pepper_living_household' => 'double',
        'lender_pepper_living_travel' => 'double',
        'lender_pepper_living_additional_vehicle' => 'double',
        'lender_pepper_living_utilities' => 'double',
        'lender_pepper_living_owner_occupied' => 'double',
        'lender_pepper_living_investment' => 'double',
        'lender_pepper_living_home_insurance' => 'double',
        'lender_pepper_living_vehicle_insurance' => 'double',
        'lender_pepper_living_life_insurance' => 'double',
        'lender_pepper_living_medical' => 'double',
        'lender_pepper_living_description' => 'string',
        'lender_wisr_living_car_home_insurance' => 'double',
        'lender_wisr_living_car_motorbike_registration' => 'double',
        'lender_wisr_living_clothing' => 'double',
        'lender_wisr_living_council_rates' => 'double',
        'lender_wisr_living_entertainment' => 'double',
        'lender_wisr_living_basic' => 'double',
        'lender_wisr_living_household' => 'double',
        'lender_wisr_living_health_insurance' => 'double',
        'lender_wisr_living_petrol_maintenance' => 'double',
        'lender_wisr_living_phone_internet' => 'double',
        'lender_wisr_living_second_car_motorbike' => 'double',
        'lender_wisr_living_transportation_other' => 'double',
        'lender_wisr_living_utilities' => 'double',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function foreignKeyName()
    {
        return Expense::FOREIGN_KEY_NAME;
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
            'liabilities' => null,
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
        return $this->morphedByMany(Business::class, 'expenseable');
    }

    /**
     * Return people attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Person, $this>
     */
    public function people(): MorphToMany
    {
        return $this->morphedByMany(Person::class, 'expenseable');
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
     * Return liabilities attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Liability, $this>
     */
    public function liabilities(): MorphToMany
    {
        return $this->morphedByMany(Liability::class, 'expenseable');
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
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\LivingExpense, $this>
     */
    public function livingExpenses(): HasMany
    {
        return $this->hasMany(LivingExpense::class);
    }

    /**
     * @param  \App\Models\Application\Person|int  $person
     */
    public function hasPerson($person): bool
    {
        $person = $person instanceof Person ? $person->getKey() : $person;

        return $this->people()->where('expenseable_id', $person)->exists();
    }

    /**
     * @param  \App\Models\Application\Person|int  $person
     */
    public function doesntHavePerson($person): bool
    {
        return ! $this->hasPerson($person);
    }

    public function isLivingExpenses(): bool
    {
        return ExpenseEnum::tryFrom($this->kind_id)?->equals(ExpenseEnum::livingExpenses()) ?: false;
    }

    public function isRental(): bool
    {
        return in_array(ExpenseEnum::tryFrom($this->kind_id), [
            ExpenseEnum::renterAgent(),
            ExpenseEnum::renterPrivate(),
        ]);
    }

    public function isShared(): bool
    {
        return $this->people->count() > 1;
    }

    public function getExpenseKindAttribute(): ?ExpenseEnum
    {
        return $this->getEnum(ExpenseEnum::class, $this->kind_id);
    }

    public function isMortgageInvestment(): bool
    {
        return ExpenseEnum::tryFrom($this->kind_id)?->equals(ExpenseEnum::mortgageInvestment()) ?: false;
    }

    public function scopeWhereNotOrphaned(Builder $query): void
    {
        $query->where(fn ($query) => $query->whereHas('people', fn ($query) => $query->has('parentParts')));
    }

    public function scopeForPersonAndAddress(Builder $query, Person $person, Address $address)
    {
        $query
            ->where('address_id', $address->id)
            ->where('application_id', $address->application_id)
            ->whereHas('people', fn ($query) => $query->where('id', $person->id));
    }

    public function scopeLiving(Builder $query): void
    {
        $query->where('kind_id', ExpenseEnum::livingExpenses()->value);
    }

    public function isOwnOutright(): bool
    {
        return ExpenseEnum::tryFrom($this->kind_id)?->equals(ExpenseEnum::ownOutright()) ?: false;
    }

    public function isLivingExpense(): bool
    {
        return $this->kind_id === ExpenseEnum::livingExpenses()->value;
    }

    public function isAccommodationExpense(): bool
    {
        // This represents expenses that are *solely* for accommodation. i.e.
        // They do not exist to pay a liability, as is the case with
        // payments like property mortgages.
        return in_array($this->kind_id, [
            Kinds\Expense::boarder()->value,
            Kinds\Expense::employerProvided()->value,
            Kinds\Expense::livingWithParents()->value,
            Kinds\Expense::renterAgent()->value,
            Kinds\Expense::renterPrivate()->value,
        ]);
    }

    public function requiresLiability(): bool
    {
        return ! $this->isAccommodationExpense() && ! $this->isLivingExpense();
    }

    public function doesntHaveLiability(): bool
    {
        return $this->liabilities->isEmpty();
    }

    public function livingExpenseFields(): array
    {
        return [
            'living_food_and_clothing',
            'living_transport',
            'living_utilities_and_rates',
            'living_lifestyle',
            'living_tv_and_communications',
            'living_child_care_fees',
            'living_family_maintenance',
            'living_insurance',
            'living_education',
            'living_other_living_expenses',
        ];
    }

    /**
     * @param  array<array-key, \App\Enums\LivingExpenseType>|null  $types
     */
    public function sumLivingExpenseTypes(?array $types = null): Money
    {
        // If no types are explicitly provided, we want to sum all of them
        $types = blank($types) ? LivingExpenseType::cases() : $types;

        return Money::make(0)
            ->add(...$this->livingExpenses
                ->filter(fn (LivingExpense $livingExpense) => in_array($livingExpense->type, $types, true))
                ->map->monthly_amount
            );
    }

    public function livingExpenseByType(LivingExpenseType $type): LivingExpense
    {
        return $this->livingExpenses->first(fn (LivingExpense $livingExpense) => $livingExpense->type === $type) ?: LivingExpense::make([
            'expense_id' => $this->id,
            'type' => $type,
            'frequency' => Frequency::monthly(),
            'amount' => Money::make(0),
        ]);
    }

    protected function lender(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): LenderExpense => LenderExpense::fromLenderField($attributes),
            set: fn (LenderExpense|array|null $value) => [
                'lender' => $value ? json_encode((array) $value) : $value,
            ]
        );
    }

    protected function sharedPaymentAmount(): Attribute
    {
        return Attribute::make(
            get: fn () => Money::make($this->payment_amount)
                ->toRational()
                ->dividedBy($this->people->count() + $this->businesses->count())
                ->toMoney()
                ->toFloat()
        );
    }

    protected function monthlyAmount(): Attribute
    {
        return Attribute::make(
            get: fn () => Money::make($this->payment_amount)->normaliseFrequency(
                current: Frequency::tryFrom($this->payment_frequency) ?: Frequency::monthly(),
                new: Frequency::monthly()
            )
        );
    }
}
