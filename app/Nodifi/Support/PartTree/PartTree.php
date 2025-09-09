<?php

declare(strict_types=1);

namespace App\Nodifi\Support\PartTree;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\Reference;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Closure;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

/**
 * @method static self make(\App\Models\Application\Application $application)
 */
final readonly class PartTree
{
    use Makeable;

    public function __construct(
        public readonly Application $application,
    ) {
        throw_if(is_null($this->application->loan), 'Application does not have associated loan.');
    }

    /**
     * Checks if this part tree requires a consolidated group.
     */
    public function hasConsolidatedGroup(): bool
    {
        return $this->application->loan?->hasConsolidatedGroup() ?: false;
    }

    /**
     * Get the consolidated group name if this part tree requires one.
     */
    public function consolidatedGroupName(): string
    {
        return $this->hasConsolidatedGroup()
            ? $this->application->loan->consolidated_group_name
            : '';
    }

    /**
     * Get the primary borrower.
     */
    public function primaryBorrower(): Person|Business|null
    {
        return $this->application->primaryApplicant() ?: $this->application->primaryBusiness();
    }

    /**
     * Get the primary borrower's tree structure.
     */
    public function primaryStructure(): ?Part
    {
        return $this->application
            ->loan
            ?->childParts
            ->filter->isApplicant()
            ->first();
    }

    /**
     * Get the SPV structures attached to this part tree.
     *
     * @return \Illuminate\Support\Collection<\App\Models\Application\Part>
     */
    public function specialPurposeVehicles(): Collection
    {
        return $this->application
            ->loan
            ->childParts
            ->filter->isSpecialPurposeVehicle()
            ->values();
    }

    /**
     * Get the Guarantors structures attached to this part tree.
     *
     * @return \Illuminate\Support\Collection<\App\Models\Application\Part>
     */
    public function guarantors(): ?Collection
    {
        return $this->application
            ->loan
            ?->childParts
            ->filter->isGuarantor()
            ->values();
    }

    /**
     * Get the key contacts attached to this part tree.
     *
     * @return \Illuminate\Support\Collection<\App\Models\Application\Person>
     */
    public function keyContacts(): Collection
    {
        return $this->application
            ->loan
            ->childParts
            ->filter->isKeyContact()
            ->map->child
            ->values();
    }

    /**
     * Get all people attached to this part tree.
     *
     * @return \Illuminate\Support\Collection<\App\Models\Application\Person>
     *
     * @throws \App\Nodifi\Support\PartTree\PartTreeException If the tree has a cyclic dependency.
     */
    public function people(): Collection
    {
        return $this->entities()
            ->whereInstanceOf(Person::class)
            ->values();
    }

    /**
     * Get all businesses attached to this part tree.
     *
     * @return \Illuminate\Support\Collection<\App\Models\Application\Business>
     *
     * @throws \App\Nodifi\Support\PartTree\PartTreeException If the tree has a cyclic dependency.
     */
    public function businesses(): Collection
    {
        return $this->entities()
            ->whereInstanceOf(Business::class)
            ->values();
    }

    /**
     * Get all entities attached to this part tree.
     *
     * @return \Illuminate\Support\Collection<\App\Models\Application\Person|\App\Models\Application\Business|\App\Models\Application\Reference>
     *
     * @throws \App\Nodifi\Support\PartTree\PartTreeException If the tree has a cyclic dependency.
     */
    public function entities(): Collection
    {
        return $this->application->loan->childParts
            ->map(fn ($rootPart) => $this->traverse(
                $rootPart,
                fn (Part $part) => $part->child
            ))
            ->flatten(1)
            ->keyBy->id
            ->values();
    }

    /**
     * Get all entities, optionally of a specific type, eligible to be considered as applicants.
     *
     * @template TWhereInstanceOf
     *
     * @param  array<array-key, class-string<TWhereInstanceOf>>  $type
     * @return \Illuminate\Support\Collection<\App\Models\Application\Person|\App\Models\Application\Business>
     */
    public function applicants(array|string $type = []): Collection
    {
        // We only ever want to allow Person or Business entities to be considered as applicants
        $eligible = [
            Business::class,
            Person::class,
        ];

        $type = array_filter(
            Arr::wrap($type),
            fn (string $type) => in_array($type, $eligible)
        ) ?: $eligible;

        return $this->entities()->whereInstanceOf($type);
    }

    /**
     * Get all parts currently used in this part tree.
     *
     * @return \Illuminate\Support\Collection<\App\Models\Application\Part>
     *
     * @throws \App\Nodifi\Support\PartTree\PartTreeException If the tree has a cyclic dependency.
     */
    public function parts(): Collection
    {
        return $this->application->loan->childParts
            ->map(fn ($rootPart) => $this->traverse(
                $rootPart,
                fn (Part $part) => $part
            ))
            ->flatten(1)
            ->keyBy->id
            ->values();
    }

    /**
     * Checks if a model is in the part tree.
     *
     * @throws \App\Nodifi\Support\PartTree\PartTreeException If the tree has a cyclic dependency.
     */
    public function has(Person|Business|Reference $model): bool
    {
        return $this
            ->entities()
            ->containsStrict('id', $model->id);
    }

    /**
     * Checks if a model is not in the part tree.
     */
    public function doesntHave(Person|Business|Reference $model): bool
    {
        return ! $this->has($model);
    }

    /**
     * A builder for adding a part to the tree.
     *
     * @throws \App\Nodifi\Support\AddApplicationPart\AddApplicationPartException If adding the entity would cause a cyclic dependency.
     */
    public function add(Person|Business|Reference $child): AddApplicationPart
    {
        return AddApplicationPart::make($this->application)
            ->add($child);
    }

    /**
     * Removes a part from the tree.
     *
     * @throws \App\Nodifi\Support\PartTree\PartTreeException If the part is not in the tree.
     */
    public function remove(Part $part): void
    {
        throw_unless(
            $this->parts()->containsStrict('id', $part->id),
            PartTreeException::partNotInTree($part)
        );

        $part->delete();
    }

    /**
     * Checks if this part tree currently has a cyclic dependency issue.
     */
    public function hasCyclicDepencency(): bool
    {
        try {
            $this->entities();
        } catch (PartTreeException $ex) {
            return $ex->isCyclicDependency();
        }

        return false;
    }

    /**
     * Refreshes the database records currently loaded in memory.
     */
    public function refresh(): self
    {
        $this->application->refresh();

        return $this;
    }

    /**
     * Checks if this part tree application has summarized financials.
     */
    public function hasSummarisedFinancials(): bool
    {
        if (! $this->hasConsolidatedGroup()) {
            return false;
        }

        return $this->application->calculators->filter(fn (Calculator $calculator) => $calculator->isFinancialScorecard() && $calculator->isForApplication())
            ->isNotEmpty();
    }

    /**
     * Traverse the part tree using a pre-order, depth-first search algorithm. While
     * doing this it also checks for and detects cyclic dependencies. If a cyclic
     * dependency is identified, an exception is thrown for a manual follow up.
     *
     * https://en.wikipedia.org/wiki/Tree_traversal#Pre-order,_NLR
     */
    private function traverse(Part $part, Closure $fn, array $visited = [], array $traveller = [])
    {
        $partKey = $part::class.$part->id;
        $entityKey = $part->child ? $part->child::class.$part->child->id : null;

        // Detect cyclic dependencies to prevent infinite loops.
        throw_if(
            ($visited[$partKey] ?? false) || ($visited[$entityKey] ?? false),
            PartTreeException::cyclicDependency($part, $part->child)
        );

        // Process the node.
        $traveller[] = $fn($part);

        // Set cyclic dependency detection flags.
        $visited[$partKey] = true;
        $visited[$entityKey] = (bool) $entityKey;

        // Process the children.
        $traveller = $part->child
            ?->childParts
            ?->reduce(
                fn ($acc, $child) => $this->traverse($child, $fn, $visited, $acc),
                $traveller
            ) ?: $traveller;

        // Reset cyclic dependency detection flags.
        $visited[$partKey] = false;
        $visited[$entityKey] = false;

        return $traveller;
    }
}
