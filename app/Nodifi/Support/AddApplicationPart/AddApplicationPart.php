<?php

declare(strict_types=1);

namespace App\Nodifi\Support\AddApplicationPart;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Loan;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\Reference;
use App\Models\Model;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Enum\Kinds;

/**
 * @method static self make(\App\Models\Application\Application $application)
 */
class AddApplicationPart
{
    use Makeable;

    protected Model $child;

    protected Model $parent;

    protected Kinds\Part $kind;

    protected ?int $priority = null;

    protected bool $skipEnsureParentIsInPartTree = false;

    public function __construct(
        protected Application $application,
    ) {
        throw_if(
            is_null($application->loan),
            AddApplicationPartException::noAttachedLoan()
        );
    }

    public function save(): Part
    {
        return $this
            ->ensureNotCyclicDependency()
            ->ensureParentIsInPartTree()
            ->addParentToApplication()
            ->addChildToApplication()
            ->handleSave();
    }

    public function add(Person|Business|Reference $child): self
    {
        $this->child = $child;

        return $this;
    }

    public function toLoan(): self
    {
        $this->parent = $this->application->loan;

        return $this;
    }

    public function to(Model $parent): self
    {
        $this->parent = $parent;

        return $this;
    }

    public function as(Kinds\Part $kind): self
    {
        $this->kind = $kind;

        return $this;
    }

    public function withPriority(?int $priority): self
    {
        $this->priority = $priority;

        return $this;
    }

    public function asPrimaryApplicant(): self
    {
        $this->kind = Kinds\Part::applicant();
        $this->priority = 1;

        return $this;
    }

    /**
     * Skips the check that prevents parts being added between different
     * application entity structures. This should only be used when
     * creating parts that are not yet attached to a loan, usually
     * because a tree structure is being created bottom-to-top.
     */
    public function skipEnsureParentIsInPartTree(): self
    {
        $this->skipEnsureParentIsInPartTree = true;

        return $this;
    }

    protected function handleSave(): Part
    {
        return tap(Part::make([
            'priority' => $this->priority,
        ])
            ->kind()->associate($this->kind)
            ->parent()->associate($this->parent)
            ->child()->associate($this->child)
            ->application()->associate($this->application))
            ->save();
    }

    private function ensureNotCyclicDependency(): self
    {
        throw_if(
            $this->isCyclicDependency($this->parent),
            AddApplicationPartException::addingCyclicDependency()
        );

        return $this;
    }

    private function ensureParentIsInPartTree(): self
    {
        if ($this->skipEnsureParentIsInPartTree) {
            return $this;
        }

        $loan = $this->findTreeRoot($this->parent);

        if (is_null($loan) || $loan->isNot($this->application->loan)) {
            throw AddApplicationPartException::parentNotInPartTree();
        }

        return $this;
    }

    private function addParentToApplication(): self
    {
        $this->parent->application()->associate($this->application)->save();

        return $this;
    }

    private function addChildToApplication(): self
    {
        $this->child->application()->associate($this->application)->save();

        return $this;
    }

    private function findTreeRoot(?Model $model): ?Loan
    {
        return match (true) {
            $model instanceof Loan => $model,
            is_null($model) => null,
            default => $model->parentParts->reduce(
                fn ($acc, $part) => $acc instanceof Loan
                    ? $acc
                    : $this->findTreeRoot($part->parent),
                null
            ),
        };
    }

    private function isCyclicDependency(Model $model): bool
    {
        return match (true) {
            $model->id === $this->child->id => true,
            is_null($model) || is_null($model->parentParts) => false,
            default => $model->parentParts->reduce(
                fn ($acc, $part) => $acc || (filled($part->parent) && $this->isCyclicDependency($part->parent)),
                false
            ),
        };
    }
}
