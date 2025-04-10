<?php

declare(strict_types=1);

namespace App\Nodifi\Support\FinancialObjects;

use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds;
use Illuminate\Support\Collection;

final readonly class FinancialObjectMapping
{
    public function __construct(
        public Asset|Income|Expense|Liability|null $fromEntity,
        public Collection $toEntities = new Collection(),
        private bool $throwUnlessValid = false,
    ) {}

    public static function from(Asset|Income|Expense|Liability|null $entity): self
    {
        return new self($entity);
    }

    public function to(Asset|Income|Expense|Liability|Collection|null $entity): self
    {
        return new self(
            $this->fromEntity,
            $entity instanceof Collection
                ? $this->toEntities->concat($entity)
                : $this->toEntities->values()->add($entity)
        );
    }

    public function and(Asset|Income|Expense|Liability|Collection|null $entity): self
    {
        return $this->to($entity);
    }

    public function throwUnless(): self
    {
        return new self(
            $this->fromEntity,
            $this->toEntities,
            true
        );
    }

    public function isValid(): bool
    {
        return tap($this->isValidForEntities(), fn ($isValid) => throw_if(
            $this->throwUnlessValid && ! $isValid,
            FinancialObjectException::invalidKindMapping($this->describeFailure())
        ));
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, \App\Nodifi\Enum\Kinds\Kind>
     */
    public function validKinds(): Collection
    {
        return $this->toEntities
            ->flatMap(fn ($toEntity) => $this->mapping($this->fromEntity, $toEntity)[$this->fromEntity->kind_id] ?? [])
            ->map($this->stringToKind(...));
    }

    private function stringToKind(string $kindId): Kinds\Kind
    {
        return Kinds\Asset::tryFrom($kindId)
            ?: Kinds\Expense::tryFrom($kindId)
            ?: Kinds\Income::tryFrom($kindId)
            ?: Kinds\Liability::from($kindId);
    }

    private function isValidForEntities(): bool
    {
        return $this->toEntities
            ->reject(fn ($toEntity) => $this->isValidForEntity($this->fromEntity, $toEntity))
            ->isEmpty();
    }

    private function isValidForEntity(
        Asset|Income|Expense|Liability|null $fromEntity,
        Asset|Income|Expense|Liability|null $toEntity,
    ): bool {
        if (is_null($fromEntity) || is_null($toEntity)) {
            return true;
        }

        if (is_null($fromEntity->kind_id) || is_null($toEntity->kind_id)) {
            return true;
        }

        return filled($mapping = $this->mapping($fromEntity, $toEntity))
            ? in_array($toEntity->kind_id, $mapping[$fromEntity->kind_id] ?? [])
            : true;
    }

    private function getFailingEntity(): Asset|Income|Expense|Liability|null
    {
        return $this->toEntities->first(
            fn ($toEntity) => ! $this->isValidForEntity($this->fromEntity, $toEntity),
        );
    }

    /**
     * Inverts a financial object mapping array. For example, if we have mapped:
     * `Kinds\Income::rentalIncome()->value => Kinds\Asset::investmentProperty()->value`
     * we will return:
     * `Kinds\Asset::investmentProperty()->value => Kinds\Income::rentalIncome()->value`.
     */
    private function invert(array $collection): array
    {
        return collect($collection)
            ->flatten()
            ->unique()
            ->mapWithKeys(fn ($toKind) => [
                $toKind => collect($collection)
                    ->filter(fn ($toKinds) => collect($toKinds)->contains($toKind))
                    ->keys(),
            ])
            ->toArray();
    }

    private function describeFailure(): string
    {
        $to = $this->getFailingEntity();

        if (is_null($this->fromEntity) || is_null($to)) {
            return '';
        }

        return sprintf(
            '`%s` with kind `%s` cannot be attached to `%s` of kind `%s`. Valid `%s` kinds for this relationsip are `%s`.',
            ucfirst(class_basename($this->fromEntity)),
            $this->fromEntity->kind_id,
            strtolower(class_basename($to)),
            $to->kind_id,
            strtolower(class_basename($this->fromEntity)),
            implode('`, `', $this->mapping($to, $this->fromEntity)[$to->kind_id] ?? [])
        );
    }

    private function mapping(
        Asset|Income|Expense|Liability|null $fromEntity,
        Asset|Income|Expense|Liability|null $toEntity,
    ): array {
        return match (true) {
            $fromEntity instanceof Expense && $toEntity instanceof Liability => $this->expenseToLiabilityMap(),
            $fromEntity instanceof Liability && $toEntity instanceof Expense => $this->liabilityToExpenseMap(),
            $fromEntity instanceof Liability && $toEntity instanceof Asset => $this->liabilityToAssetMap(),
            $fromEntity instanceof Income && $toEntity instanceof Asset => $this->incomeToAssetMap(),
            $fromEntity instanceof Asset && $toEntity instanceof Income => $this->assetToIncomeMap(),
            $fromEntity instanceof Asset && $toEntity instanceof Liability => $this->assetToLiabilityMap(),
            default => []
        };
    }

    private function incomeToAssetMap(): array
    {
        return [
            Kinds\Income::rentalIncome()->value => [
                Kinds\Asset::investmentProperty()->value,
            ],
            Kinds\Income::superannuation()->value => [
                Kinds\Asset::superannuation()->value,
            ],
        ];
    }

    private function liabilityToAssetMap(): array
    {
        return [
            Kinds\Liability::carLoan()->value => [
                Kinds\Asset::motorVehicle()->value,
            ],
            Kinds\Liability::lineOfCreditSecured()->value => [
                Kinds\Asset::investmentProperty()->value,
                Kinds\Asset::ownerOccupied()->value,
            ],
            Kinds\Liability::loanAsGuarantor()->value => [
                Kinds\Asset::investmentProperty()->value,
                Kinds\Asset::ownerOccupied()->value,
            ],
            Kinds\Liability::mortgageInvestment()->value => [
                Kinds\Asset::investmentProperty()->value,
            ],
            Kinds\Liability::mortgageOwnerOccupied()->value => [
                Kinds\Asset::ownerOccupied()->value,
            ],
            Kinds\Liability::novatedLease()->value => [
                Kinds\Asset::motorVehicle()->value,
            ],
            Kinds\Liability::otherAssetLoan()->value => [
                Kinds\Asset::boat()->value,
                Kinds\Asset::bus()->value,
                Kinds\Asset::camperTrailer()->value,
                Kinds\Asset::caravan()->value,
                Kinds\Asset::equipment()->value,
                Kinds\Asset::heavyVehicles()->value,
                Kinds\Asset::horseFloat()->value,
                Kinds\Asset::jetski()->value,
                Kinds\Asset::lightTrailer()->value,
                Kinds\Asset::machinery()->value,
                Kinds\Asset::motorBike()->value,
                Kinds\Asset::motorHome()->value,
                Kinds\Asset::otherVehicle()->value,
                Kinds\Asset::agriculturalMachinery()->value,
                Kinds\Asset::yellowGoods()->value,
                Kinds\Asset::industrialPlantLathesEtc()->value,
                Kinds\Asset::materialHandlingForkLiftsEtc()->value,
                Kinds\Asset::officeEquipmentCopiersEtc()->value,
                Kinds\Asset::computerHardware()->value,
                Kinds\Asset::POSSystems()->value,
                Kinds\Asset::solarEquipment()->value,
                Kinds\Asset::otherNotListed()->value,
                Kinds\Asset::primeMover()->value,
                Kinds\Asset::rigidTruck45t()->value,
                Kinds\Asset::trailerTruck()->value,
                Kinds\Asset::crane()->value,
            ],
        ];
    }

    private function liabilityToExpenseMap(): array
    {
        return [
            Kinds\Liability::carLoan()->value => [
                Kinds\Expense::carLoan()->value,
            ],
            Kinds\Liability::creditCard()->value => [
                Kinds\Expense::creditCard()->value,
            ],
            Kinds\Liability::fuelCard()->value => [
                Kinds\Expense::fuelCard()->value,
            ],
            Kinds\Liability::HECSHELP()->value => [
                Kinds\Expense::HECSHelp()->value,
            ],
            Kinds\Liability::interestFreeNonCard()->value => [
                Kinds\Expense::interestFreeFinance()->value,
            ],
            Kinds\Liability::lineOfCreditSecured()->value => [
                Kinds\Expense::lineOfCreditSecured()->value,
            ],
            Kinds\Liability::lineOfCreditUnsecured()->value => [
                Kinds\Expense::lineOfCreditUnsecured()->value,
            ],
            Kinds\Liability::loanAsGuarantor()->value => [
                Kinds\Expense::loanAsGuarantor()->value,
            ],
            Kinds\Liability::mortgageInvestment()->value => [
                Kinds\Expense::mortgageInvestment()->value,
            ],
            Kinds\Liability::mortgageOwnerOccupied()->value => [
                Kinds\Expense::mortgageOwnerOccupied()->value,
            ],
            Kinds\Liability::novatedLease()->value => [
                Kinds\Expense::novatedLease()->value,
            ],
            Kinds\Liability::otherAssetLoan()->value => [
                Kinds\Expense::otherAssetLoan()->value,
            ],
            Kinds\Liability::otherLiability()->value => [
                Kinds\Expense::otherExpense()->value,
            ],
            Kinds\Liability::otherLoan()->value => [
                Kinds\Expense::otherLoan()->value,
                Kinds\Expense::equipmentFinance()->value,
            ],
            Kinds\Liability::outstandingTaxation()->value => [
                Kinds\Expense::outstandingTaxation()->value,
            ],
            Kinds\Liability::overdraft()->value => [
                Kinds\Expense::overdraft()->value,
            ],
            Kinds\Liability::payDayLoan()->value => [
                Kinds\Expense::payDayLoan()->value,
            ],
            Kinds\Liability::storeCard()->value => [
                Kinds\Expense::storeCard()->value,
            ],
            Kinds\Liability::unsecuredPersonalLoan()->value => [
                Kinds\Expense::unsecuredPersonalLoan()->value,
            ],
            Kinds\Liability::interestFreeNonCard()->value => [
                Kinds\Expense::interestFreeFinance()->value,
            ],
            Kinds\Liability::buyNowPayLater()->value => [
                Kinds\Expense::buyNowPayLater()->value,
            ],
        ];
    }

    private function expenseToLiabilityMap(): array
    {
        return $this->invert($this->liabilityToExpenseMap());
    }

    private function assetToIncomeMap(): array
    {
        return $this->invert($this->incomeToAssetMap());
    }

    private function assetToLiabilityMap(): array
    {
        return $this->invert($this->liabilityToAssetMap());
    }
}
