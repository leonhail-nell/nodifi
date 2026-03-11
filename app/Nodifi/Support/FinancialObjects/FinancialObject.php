<?php

declare(strict_types=1);

namespace App\Nodifi\Support\FinancialObjects;

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use Illuminate\Support\Collection;
use Illuminate\Support\HigherOrderTapProxy;
use Illuminate\Support\Traits\Tappable;

/**
 * @property \Illuminate\Support\Collection<array-key, \App\Models\Application\Liability> $liabilities
 * @property \Illuminate\Support\Collection<array-key, \App\Models\Application\Expense> $expenses
 */
final readonly class FinancialObject
{
    use Tappable;

    public function __construct(
        public ?Asset $asset = null,
        public Collection $liabilities = new Collection(),
        public Collection $expenses = new Collection(),
        public ?Income $income = null,
    ) {}

    public static function empty(): self
    {
        return new self();
    }

    public static function tryFrom(Asset|Liability|Expense|Income|null $entity): ?self
    {
        if (is_null($entity)) {
            return null;
        }

        return self::from($entity);
    }

    public static function from(Asset|Liability|Expense|Income $entity): self
    {
        return match (true) {
            $entity instanceof Asset => self::fromAsset($entity),
            $entity instanceof Liability => self::fromLiablity($entity),
            $entity instanceof Expense => self::fromExpense($entity),
            $entity instanceof Income => self::fromIncome($entity),
        };
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, self>
     */
    public static function collection(Asset|Liability|Expense|Income ...$entities): Collection
    {
        return collect($entities)
            ->unique('id')
            ->values()
            ->map(fn (Asset|Liability|Expense|Income $entity): FinancialObject => self::from($entity))
            ->unique(fn (FinancialObject $financialObject): ?string => $financialObject->fingerprint())
            ->values();
    }

    private static function fromAsset(Asset $asset): self
    {
        return new self(
            asset: $asset,
            liabilities: $asset->liabilities,
            expenses: $asset->liabilities->flatMap->expenses,
            income: $asset->incomes->first()
        );
    }

    private static function fromLiablity(Liability $liability): self
    {
        return new self(
            asset: $asset = $liability->assets->first(),
            liabilities: $asset ? $asset->liabilities : collect([$liability]),
            expenses: $asset?->liabilities->flatMap->expenses ?: $liability->expenses,
            income: $asset?->incomes->first()
        );
    }

    private static function fromExpense(Expense $expense): self
    {
        return new self(
            asset: $asset = $expense->liabilities->first()?->assets->first(),
            liabilities: $asset?->liabilities ?: $expense->liabilities,
            expenses: $asset?->liabilities->flatMap->expenses ?: collect([$expense]),
            income: $asset?->incomes->first()
        );
    }

    private static function fromIncome(Income $income): self
    {
        return new self(
            asset: $asset = $income->assets->first(),
            liabilities: $asset?->liabilities ?: collect(),
            expenses: $asset?->liabilities->flatMap->expenses ?: collect(),
            income: $income
        );
    }

    public function application(): ?Application
    {
        return $this->income?->application
            ?: $this->asset?->application
            ?: $this->liabilities->first()?->application
            ?: $this->expenses->first()?->application;
    }

    public function people(): Collection
    {
        $people = $this->asset?->people
            ?: $this->liabilities->first()?->people
            ?: $this->expenses->first()?->people
            ?: collect();

        return filled($this->application()) && filled($this->application()->loan)
            ? $this
                ->application()
                ->peopleOnPartTree()
                ->filter(fn ($person) => $people->contains('id', $person->id))
                ->values()
            : $people;
    }

    public function businesses(): Collection
    {
        return $this->asset?->businesses
            ?: $this->liabilities->first()?->businesses
            ?: $this->expenses->first()?->businesses
            ?: collect();
    }

    public function address(): ?Address
    {
        return $this->asset?->address
            ?: $this->income?->address
            ?: $this->liabilities->map->address->filter()->first();
    }

    public function assetOwnership(): ?HigherOrderTapProxy
    {
        return $this->asset
            ? tap(AssetOwnership::make($this->asset))
            : null;
    }

    public function incomeSplit(): ?HigherOrderTapProxy
    {
        return $this->income
            ? tap(IncomeSplit::make($this->income))
            : null;
    }

    /**
     * @param  array<\App\Models\Application\Business|\App\Models\Application\Person>  $parties
     */
    public function attachParties(iterable $parties): self
    {
        foreach ($parties as $party) {
            $this->attachParty($party);
        }

        return $this;
    }

    public function attachParty(Person|Business $entity): self
    {
        if ($this->asset !== null) {
            $entity->assets()->syncWithoutDetaching($this->asset->id);
        }
        $entity->liabilities()->syncWithoutDetaching($this->liabilities->pluck('id'));
        $entity->expenses()->syncWithoutDetaching($this->expenses->pluck('id'));

        return $this;
    }

    public function attachAddress(?Address $address): self
    {
        if (is_null($address)) {
            return $this;
        }

        $this->application()?->addresses()->save($address);
        $this->asset && $address->assets()->save($this->asset);
        $this->income && $address->incomes()->save($this->income);
        $address->expenses()->saveMany($this->expenses);

        return $this;
    }

    public function attachApplication(Application $application): self
    {
        $this->asset && $application->assets()->save($this->asset);
        $this->income && $application->incomes()->save($this->income);
        $application->expenses()->saveMany($this->expenses);
        $application->liabilities()->saveMany($this->liabilities);

        return $this;
    }

    public function detachApplicant(Person|Business $entity): self
    {
        $entity->assets()->detach($this->asset);
        $entity->incomes()->detach($this->income);
        $entity->liabilities()->detach($this->liabilities->pluck('id'));
        $entity->expenses()->detach($this->expenses->pluck('id'));

        return $this;
    }

    public function detachAddress(): self
    {
        $this->asset->address()->dissociate()->save();
        $this->income->address()->dissociate()->save();
        $this->expenses->each(fn ($expense) => $expense->address()->dissociate()->save());

        return $this;
    }

    public function add(Asset|Liability|Expense|Income|null $entity, Liability|Expense|null $attachedEntity = null): self
    {
        return match (true) {
            $entity instanceof Asset => $this->addAsset($entity),
            $entity instanceof Liability && $attachedEntity instanceof Expense => $this->addLiability($entity, $attachedEntity),
            $entity instanceof Expense && $attachedEntity instanceof Liability => $this->addExpense($entity, $attachedEntity),
            $entity instanceof Income => $this->addIncome($entity),
            default => $this
        };
    }

    public function addAsset(Asset $asset): self
    {
        FinancialObjectMapping::from($asset)
            ->to($this->income)
            ->and($this->liabilities)
            ->throwUnless()
            ->isValid();

        throw_if(
            filled($this->asset) && ! $this->asset->is($asset),
            FinancialObjectException::assetAlreadyExists($this->asset)
        );

        throw_if(
            $this->expenses->isNotEmpty() && $this->liabilities->isEmpty(),
            FinancialObjectException::detachedEntity($asset, Liability::class)
        );

        $this->income?->assets()->sync($asset);

        $this->liabilities->each(fn ($liability) => $liability->assets()->sync($asset));

        $this->syncEntityRelationships($asset);

        return self::from($asset);
    }

    public function addIncome(Income $income): self
    {
        FinancialObjectMapping::from($income)
            ->to($this->asset)
            ->throwUnless()
            ->isValid();

        throw_if(
            filled($this->income) && ! $this->income->is($income),
            FinancialObjectException::incomeAlreadyExists($this->income)
        );

        throw_if(
            ($this->expenses->isNotEmpty() || $this->liabilities->isNotEmpty()) && is_null($this->asset),
            FinancialObjectException::detachedEntity($income, Asset::class)
        );

        $this->asset?->incomes()->sync($income);

        $this->syncEntityRelationships($income);

        return self::from($income);
    }

    public function addLiability(Liability $liability, ?Expense $attachedExpense = null): self
    {
        FinancialObjectMapping::from($liability)
            ->to($this->asset)
            ->and($attachedExpense)
            ->throwUnless()
            ->isValid();

        throw_if(
            ($this->isNotEmpty() && (empty($attachedExpense) || $this->doesntHave($attachedExpense))) && is_null($this->asset),
            FinancialObjectException::detachedEntity($liability, Asset::class)
        );

        $this->asset?->liabilities()->syncWithoutDetaching($liability);

        $this->syncEntityRelationships($liability);

        if (filled($attachedExpense) && $this->doesntHave($attachedExpense)) {
            return self::from($liability)->addExpense($attachedExpense, $liability);
        }

        $liability->expenses()->sync($attachedExpense);

        return self::from($liability);
    }

    public function addExpense(Expense $expense, ?Liability $attachedLiability = null): self
    {
        FinancialObjectMapping::from($expense)
            ->to($attachedLiability)
            ->throwUnless()
            ->isValid();

        throw_if(
            $this->isNotEmpty() && is_null($attachedLiability),
            FinancialObjectException::detachedEntity($expense, Liability::class)
        );

        if (filled($attachedLiability) && $this->doesntHave($attachedLiability)) {
            return $this->addLiability($attachedLiability, $expense);
        }

        if (filled($attachedLiability)) {
            $expense->liabilities()->sync($attachedLiability);
        }

        $this->syncEntityRelationships($expense);

        return self::from($expense);
    }

    public function delete(): self
    {
        $this->expenses->each->delete();
        $this->liabilities->each->delete();
        $this->asset?->delete();
        $this->income?->delete();

        return self::empty();
    }

    public function has(Asset|Income|Liability|Expense $entity): bool
    {
        return $this->asset?->id === $entity->id
            || $this->income?->id === $entity->id
            || $this->liabilities->containsStrict(fn (Liability $l) => $l->id === $entity->id)
            || $this->expenses->containsStrict(fn (Expense $e) => $e->id === $entity->id);
    }

    public function doesntHave(Asset|Income|Liability|Expense $entity): bool
    {
        return ! $this->has($entity);
    }

    public function isEmpty(): bool
    {
        return is_null($this->income)
            && is_null($this->asset)
            && $this->liabilities->isEmpty()
            && $this->expenses->isEmpty();
    }

    public function isNotEmpty(): bool
    {
        return ! $this->isEmpty();
    }

    public function isForPeople(): bool
    {
        return $this->people()->isNotEmpty();
    }

    private function syncEntityRelationships(Asset|Income|Liability|Expense $entity): self
    {
        return $this
            ->syncApplicationWithEntity($entity)
            ->syncAddressWithEntity($entity)
            ->syncPeopleWithEntity($entity)
            ->syncBusinessesWithEntity($entity);
    }

    private function syncApplicationWithEntity(Asset|Income|Liability|Expense $entity): self
    {
        if ($this->application()) {
            $entity->application()->associate($this->application())->save();
        }

        if (is_null($this->application()) && $entity->application) {
            $this->attachApplication($entity->application);
        }

        return $this;
    }

    private function syncAddressWithEntity(Asset|Income|Liability|Expense $entity): self
    {
        if ($entity instanceof Liability) {
            return $this;
        }

        if ($this->address()) {
            $entity->address()->associate($this->address())->save();
        }

        if (is_null($this->address()) && $entity->address) {
            $this->attachAddress($entity->address);
        }

        return $this;
    }

    private function syncPeopleWithEntity(Asset|Income|Liability|Expense $entity): self
    {
        if ($this->people()->isNotEmpty()) {
            $entity->people()->sync($this->people());
        }

        if ($this->people()->isEmpty() && $entity->people) {
            $entity->people->each(fn ($person) => $this->attachParty($person));
        }

        return $this;
    }

    private function syncBusinessesWithEntity(Asset|Income|Liability|Expense $entity): self
    {
        if ($this->businesses()->isNotEmpty()) {
            $entity->businesses()->sync($this->businesses());
        }

        if ($this->businesses()->isEmpty() && $entity->businesses) {
            $entity->businesses->each(fn ($business) => $this->attachParty($business));
        }

        return $this;
    }

    private function fingerprint(): ?string
    {
        return $this->asset?->id ?: $this->income?->id ?: $this->liabilities->first()?->id ?: $this->expenses->first()?->id;
    }
}
