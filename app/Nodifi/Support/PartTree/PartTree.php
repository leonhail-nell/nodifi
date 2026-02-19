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
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use RuntimeException;

final readonly class PartTree
{
    use InteractsWithPartTree;

    private Loan|Individual|Business|Person|Organisation|Reference $root;

    private function __construct(
        private readonly Application|Loan|Individual|Business|Person|Organisation|Reference $entity,
        private CyclicDependencyStrategy $strategy = CyclicDependencyStrategy::Fail,
        private ?int $depth = null,
        private array $traversablePartKinds = [],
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
            depth: $depth,
            traversablePartKinds: $this->traversablePartKinds,
        );
    }

    public function withTraversalOfParts(array $kinds): self
    {
        return new self(
            entity: $this->entity,
            strategy: $this->strategy,
            depth: $this->depth,
            traversablePartKinds: $kinds,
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
            ->mapAndReduce(
                mapFn: fn (Part $part) => collect([$part->child]),
                reduceFn: fn (Collection $acc, Collection $child) => $acc->concat($child),
            )
            ->flatten(1)
            ->filter()
            ->unique->id
            ->values();
    }

    /**
     *  Provides an abstract method of traversing the part tree. First, maps a
     *  part to the intended data structure, then reduces the children of
     *  the mapped data structure.
     *
     * @template TReturnType
     *
     * @param  callable(\App\Models\Application\Part $part): TReturnType  $mapFn
     * @param  callable(TReturnType $parent, TReturnType $child, \App\Models\Application\Part $part): TReturnType  $reduceFn
     * @return \Illuminate\Support\Collection<array-key, TReturnType>
     */
    public function mapAndReduce(callable $mapFn, callable $reduceFn): Collection
    {
        return self::childPartsForModel($this->root)
            ->filter(fn ($part) => blank($this->traversablePartKinds) || $part->hasKind(...$this->traversablePartKinds))
            ->map(fn ($rootPart) => $this->traverse(
                part: $rootPart,
                mapFn: $mapFn,
                reduceFn: $reduceFn,
            ))
            ->filter()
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
            ->mapAndReduce(
                mapFn: fn (Part $part) => collect([$part]),
                reduceFn: fn (Collection $acc, Collection $child) => $acc->concat($child),
            )
            ->flatten(1)
            ->filter()
            ->unique->id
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
     *
     * @template TReturnType
     *
     * @param  callable(\App\Models\Application\Part $part): TReturnType  $mapFn
     * @param  callable(TReturnType $parent, TReturnType $child, \App\Models\Application\Part $part): TReturnType  $reduceFn
     * @return TReturnType
     */
    private function traverse(
        Part $part,
        callable $mapFn,
        callable $reduceFn,
        array $visited = [],
        int $depth = 1,
    ) {
        $partKey = $part::class.$part->id;
        $entityKey = $part->child ? $part->child::class.$part->child->id : null;
        $isCyclicDependency = ($visited[$partKey] ?? false) || ($visited[$entityKey] ?? false);

        // Detect if we have moved to another application or group's part tree.
        throw_if(
            filled($part->child) && self::ownerFingerprint($part->child) !== self::ownerFingerprint($this->root),
            PartTreeException::traversalBetweenUnrelatedTrees($part),
        );

        // Process the node.
        $traveller = $mapFn($part);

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
        $visited[$this->root::class.$this->root->id] = true;

        // Process the children.
        $traveller = self::childPartsForModel($part->child)
            ->filter(fn ($part) => blank($this->traversablePartKinds) || in_array($part->kind_id, $this->traversablePartKinds))
            ->reduce(
                fn ($acc, $child) => $reduceFn(
                    $acc,
                    $this->traverse($child, $mapFn, $reduceFn, $visited, $depth + 1),
                    $child,
                ),
                $traveller
            ) ?: $traveller;

        // Reset cyclic dependency detection flags.
        $visited[$partKey] = false;
        $visited[$entityKey] = false;

        return $traveller;
    }
}
