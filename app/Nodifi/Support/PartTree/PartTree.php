<?php

declare(strict_types=1);

namespace App\Nodifi\Support\PartTree;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Loan;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\Reference;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Nodifi\Support\PartTree\Concerns\InteractsWithPartTree;
use App\Nodifi\Support\PartTree\Enums\CyclicDependencyStrategy;
use Closure;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use RuntimeException;

final readonly class PartTree
{
    use InteractsWithPartTree;

    private Loan|Individual|Business|Person|Organisation|Reference $root;

    public function __construct(
        private readonly Application|Loan|Individual|Business|Person|Organisation|Reference $entity,
        private CyclicDependencyStrategy $strategy = CyclicDependencyStrategy::Fail,
        private ?int $depth = null,
    ) {
        $this->root = match (true) {
            $entity instanceof Application => $entity->loan ?: throw PartTreeException::applicationRequiresLoan($entity),
            default => $entity,
        };
    }

    public static function make(
        Application|Loan|Individual|Business|Person|Organisation|Reference $entity,
    ): self {
        return new self($entity);
    }

    public function withCyclicDependencyStrategy(
        CyclicDependencyStrategy $strategy,
        ?int $depth = null,
    ): self {
        throw_if(
            condition: $strategy === CyclicDependencyStrategy::Continue && is_null($depth),
            exception: PartTreeException::depthIsRequired(),
        );

        return new self(
            entity: $this->entity,
            strategy: $strategy,
            depth: $depth
        );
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
        return $this
            ->entities()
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
        return $this
            ->entities()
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
        return $this
            ->childPartsForModel($this->root)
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
        return $this
            ->childPartsForModel($this->root)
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
    public function has(Individual|Business|Person|Organisation|Reference|null $model): bool
    {
        if (is_null($model)) {
            return false;
        }

        return $this
            ->entities()
            ->containsStrict('id', $model->id);
    }

    /**
     * Checks if a model is not in the part tree.
     */
    public function doesntHave(Individual|Business|Person|Organisation|Reference|null $model): bool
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
        throw_unless(
            $this->entity instanceof Application,
            new RuntimeException('Not implemented.'),
        );

        return AddApplicationPart::make($this->entity)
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
        $this->root->refresh();

        return $this;
    }

    /**
     * Traverse the part tree using a pre-order, depth-first search algorithm. While
     * doing this it also checks for and detects cyclic dependencies. If a cyclic
     * dependency is identified, an exception is thrown for a manual follow up.
     *
     * https://en.wikipedia.org/wiki/Tree_traversal#Pre-order,_NLR
     */
    private function traverse(
        Part $part,
        Closure $fn,
        array $visited = [],
        array $traveller = [],
        int $depth = 1,
    ) {
        $partKey = $part::class.$part->id;
        $entityKey = $part->child ? $part->child::class.$part->child->id : null;
        $isCyclicDependency = ($visited[$partKey] ?? false) || ($visited[$entityKey] ?? false);

        // Detect if we have moved to another application or group's part tree.
        throw_if(
            filled($part->child) && $this->ownerFingerprint($part->child) !== $this->ownerFingerprint($this->root),
            PartTreeException::traversalBetweenUnrelatedTrees($part),
        );

        // Process the node.
        $traveller[] = $fn($part);

        // Throw on cyclic dependencies to prevent infinite loops.
        throw_if(
            $this->strategy === CyclicDependencyStrategy::Fail && $isCyclicDependency,
            PartTreeException::cyclicDependency($part, $part->child)
        );

        // Stop on cyclic dependencies to prevent infinite loops.
        if (
            ($isCyclicDependency && $this->strategy === CyclicDependencyStrategy::Stop)
            || (filled($depth) && $depth === $this->depth)
        ) {
            return $traveller;
        }

        // Set cyclic dependency detection flags.
        $visited[$partKey] = true;
        $visited[$entityKey] = (bool) $entityKey;

        // Process the children.
        $traveller = $this
            ->childPartsForModel($part->child)
            ->reduce(
                fn ($acc, $child) => $this->traverse($child, $fn, $visited, $acc, $depth + 1),
                $traveller
            ) ?: $traveller;

        // Reset cyclic dependency detection flags.
        $visited[$partKey] = false;
        $visited[$entityKey] = false;

        return $traveller;
    }
}
