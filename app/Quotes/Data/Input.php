<?php

declare(strict_types=1);

namespace App\Quotes\Data;

use App\Data\Data;
use App\Enums\YesNo;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\IncomeVerificationMethod;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\SaleType;
use App\Quotes\Enums\EmploymentType;
use ArrayAccess;
use BackedEnum;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Spatie\Enum\Enum;

class Input extends Data implements ArrayAccess
{
    public function __construct(
        public string $quoteType,
        public ?LoanProduct $loanProduct,
        public float $amountRequired,
        public int $termRequested,
        public int $balloonRequested,
        public string $paymentTerms,
        public ?ResidentialSituation $residentialStatus,
        public string $employmentType,
        public string $creditHistory,
        public string $businessIncomeVerificationMethod,
        public int $creditScoreRange,
        public string $assetType,
        public string $subAssetType,
        public ?SaleType $vendorType,
        public ?Condition $vehicleCondition,
        public int $vehicleYear,
        public string $nvic,
        public float $tradeLow,
        public float $tradeValue,
        public float $retailValue,
        public float $dealerRetail,
        public string $vehicleMake,
        public string $vehicleModel,
        public string $vehicleVariant,
        public string $vehicleSeries,
        public string $vehicleTransmission,
        public string $vehicleFuelType,
        public string $vehicleBodyType,
        public string $vehicleGlassesDescription,
        public string $vehicleDoors,
        public float $vehicleGrossMass,
        public float $vehicleRrp,
        public string $guid,
        public string $quoteId,
        public int $page,
        public float $requestedBrokerFee,
        public float $requestedWritingRate,
        public float $customerDiscountRate,
        public float $brokerageAmount,
        public int $termCurrentEmployment,
        public YesNo $previousBankrupt,
        public YesNo $propertyOwner,
        public float $abnRegisteredTerm,
        public float $gstRegisteredTerm,
        public int $gapBetweenJobs,
        public int $deposit,
        public float $vehiclePurchasePrice,
        public float $payoutAmount,
        public float $tradeInAmount,
        public int $termPreviousEmployment,
        public int $termCurrentResidential,
        public int $termPreviousResidential,
        public ?int $clientAge,
        public ?CarbonInterface $dateOfBirth,
        public YesNo $useDefaults,
        public YesNo $assetBroker,
        public string $electricVehicle,
    ) {}

    public static function fromArray(array $input): self
    {
        return new self(
            quoteType: $input['quote_type'] ?? '',
            loanProduct: LoanProduct::tryFrom($input['loan_product'] ?? ''),
            amountRequired: (float) ($input['amount_required'] ?? 0),
            termRequested: (int) ($input['term_requested'] ?? 0),
            balloonRequested: (int) ($input['balloon_requested'] ?? 0),
            paymentTerms: $input['payment_terms'] ?? '',
            residentialStatus: ResidentialSituation::tryFrom($input['residential_status'] ?? ''),
            employmentType: $input['employment_type'] ?? '',
            creditHistory: $input['credit_history'] ?? '',
            businessIncomeVerificationMethod: $input['business_income_verification_method'] ?? '',
            creditScoreRange: (int) ($input['credit_score_range'] ?? 0),
            assetType: $input['asset_type'] ?? '',
            subAssetType: $input['sub_asset_type'] ?? '',
            vendorType: SaleType::tryFrom($input['vendor_type'] ?? ''),
            vehicleCondition: Condition::tryFrom($input['vehicle_condition'] ?? ''),
            vehicleYear: (int) ($input['vehicle_year'] ?? 0),
            nvic: $input['nvic'] ?? '',
            tradeLow: (float) ($input['trade_low'] ?? 0),
            tradeValue: (float) ($input['trade_value'] ?? 0),
            retailValue: (float) ($input['retail_value'] ?? 0),
            dealerRetail: (float) ($input['dealer_retail'] ?? 0),
            vehicleMake: $input['vehicle_make'] ?? '',
            vehicleModel: $input['vehicle_model'] ?? '',
            vehicleVariant: $input['vehicle_variant'] ?? '',
            vehicleSeries: $input['vehicle_series'] ?? '',
            vehicleTransmission: $input['vehicle_transmission'] ?? '',
            vehicleFuelType: $input['vehicle_fuel_type'] ?? '',
            vehicleBodyType: $input['vehicle_body_type'] ?? '',
            vehicleGlassesDescription: $input['vehicle_glasses_description'] ?? '',
            vehicleDoors: $input['vehicle_doors'] ?? '',
            vehicleGrossMass: (float) ($input['vehicle_gross_mass'] ?? 0),
            vehicleRrp: (float) ($input['vehicle_rrp'] ?? 0),
            guid: $input['guid'] ?? '',
            quoteId: $input['quote_id'] ?? '',
            page: (int) ($input['page'] ?? 0),
            requestedBrokerFee: (float) ($input['requested_broker_fee'] ?? 0),
            requestedWritingRate: (float) ($input['requested_writing_rate'] ?? ''),
            customerDiscountRate: (float) ($input['customer_discount_rate'] ?? ''),
            brokerageAmount: (float) ($input['brokerage_amount'] ?? 0),
            termCurrentEmployment: (int) ($input['term_current_employment'] ?? 0),
            previousBankrupt: YesNo::fromBooleanValue($input['previous_bankrupt'] ?? false) ?: YesNo::No,
            propertyOwner: YesNo::fromBooleanValue($input['property_owner'] ?? false) ?: YesNo::No,
            abnRegisteredTerm: (float) static::resolveTerm($input['abn_registered_term'] ?? ''),
            gstRegisteredTerm: (float) static::resolveTerm($input['gst_registered_term'] ?? ''),
            gapBetweenJobs: (int) ($input['gap_between_jobs'] ?? 0),
            deposit: (int) ($input['deposit'] ?? 0),
            vehiclePurchasePrice: (float) ($input['vehicle_purchase_price'] ?? 0),
            payoutAmount: (float) ($input['payout_amount'] ?? 0),
            tradeInAmount: (float) ($input['trade_in_amount'] ?? 0),
            termPreviousEmployment: (int) ($input['term_previous_employment'] ?? 0),
            termCurrentResidential: (int) ($input['term_current_residential'] ?? 0),
            termPreviousResidential: (int) ($input['term_previous_residential'] ?? 0),
            clientAge: isset($input['client_age']) ? (int) $input['client_age'] : null,
            dateOfBirth: static::resolveDate($input['date_of_birth'] ?? ''),
            useDefaults: YesNo::fromBooleanValue($input['use_defaults'] ?? false) ?: YesNo::No,
            assetBroker: YesNo::fromBooleanValue($input['asset_broker'] ?? false) ?: YesNo::No,
            electricVehicle: ($input['electric_vehicle'] ?? '') ?: 'No',
        );
    }

    protected static function resolveDate(?string $date): ?CarbonInterface
    {
        if (blank($date)) {
            return null;
        }

        $result = rescue(
            callback: fn () => Date::createFromFormat('d/m/Y', $date),
            rescue: fn () => rescue(fn () => Date::parse($date), report: false),
            report: false,
        );

        return $result instanceof CarbonInterface ? $result : null;
    }

    protected static function resolveTerm(string|float $term): float
    {
        if (is_float($term)) {
            return $term;
        }

        return static::resolveDate($term)?->diffInYears(Date::today(), absolute: true) ?: 0;
    }

    public function applicantAge(): int
    {
        if (filled($this->clientAge)) {
            return $this->clientAge;
        }

        if (blank($this->dateOfBirth)) {
            return 0;
        }

        return (int) $this->dateOfBirth->diffInYears(Date::today(), absolute: true);
    }

    public function isAssetBroker(): bool
    {
        return $this->assetBroker === YesNo::Yes;
    }

    public function isPrivateSale(): bool
    {
        return $this->vendorType?->isPrivateSale() ?: false;
    }

    public function isPropertyOwner(): bool
    {
        return $this->propertyOwner === YesNo::Yes || $this->residentialStatus?->isPropertyOwner() === true;
    }

    public function isRenter(): bool
    {
        return in_array($this->residentialStatus, [
            ResidentialSituation::renterAgent(),
            ResidentialSituation::renterPrivate(),
        ]);
    }

    public function isLivingWithOthers(): bool
    {
        return in_array($this->residentialStatus, [
            ResidentialSituation::boarder(),
            ResidentialSituation::livingWithParents(),
        ]);
    }

    public function securityAge(): int
    {
        if (blank($this->vehicleYear) || $this->vehicleYear === 0) {
            return 0;
        }

        return (int) Date::now()->format('Y') - $this->vehicleYear;
    }

    public function offsetExists(mixed $offset): bool
    {
        return property_exists($this, Str::of($offset)->camel()->toString());
    }

    public function offsetGet(mixed $offset): mixed
    {
        if (! $this->offsetExists($offset)) {
            throw new InvalidArgumentException(vsprintf('Property `%s` does not exist on `%s`', [
                $offset,
                class_basename($this),
            ]));
        }

        $offset = Str::of($offset)->camel()->toString();

        $value = $this->{$offset};

        return match (true) {
            $value instanceof CarbonInterface => $value->toDateString(),
            $value instanceof BackedEnum => $value->value,
            $value instanceof Enum => $value->value,
            default => $value
        };
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        if (! $this->offsetExists($offset)) {
            throw new InvalidArgumentException(vsprintf('Property `%s` does not exist on `%s`', [
                $offset,
                class_basename($this),
            ]));
        }

        $offset = Str::of($offset)->camel()->toString();

        $this->{$offset} = $value;
    }

    public function offsetUnset(mixed $offset): void
    {
        if (! $this->offsetExists($offset)) {
            throw new InvalidArgumentException(vsprintf('Property `%s` does not exist on `%s', [
                $offset,
                class_basename($this),
            ]));
        }

        $offset = Str::of($offset)->camel()->toString();

        unset($this->{$offset});
    }

    public function toArray(): array
    {
        return collect(parent::toArray())
            ->mapWithKeys(fn ($value, $key) => [Str::of($key)->snake()->toString() => $value])
            ->toArray();
    }

    public function hasRequestedWritingRate(): bool
    {
        return $this->requestedWritingRate > 0;
    }

    public function ageAtEndOfTerm(): float
    {
        return $this->termInYears() + $this->securityAge();
    }

    public function termInYears(): int
    {
        return $this->termRequested / 12;
    }

    public function wasPreviouslyBankrupt(): bool
    {
        return $this->previousBankrupt->toBoolean();
    }

    public function businessIncomeVerificationMethod(): ?IncomeVerificationMethod
    {
        return IncomeVerificationMethod::tryFromNull($this->businessIncomeVerificationMethod);
    }

    public function employmentType(): ?EmploymentType
    {
        return EmploymentType::tryFromNull($this->employmentType);
    }
}
