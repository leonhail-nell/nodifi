<?php

declare(strict_types=1);

namespace App\Nodifi\Support\AddCrmPart;

use App\Models\Application\Group;
use App\Models\Application\Part;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;

class AddCrmPart
{
    private Organisation|Individual $child;

    private Organisation|Individual $parent;

    private Kinds\Part $part;

    private ?int $priority = null;

    /** @var string[] */
    private ?array $parentKeyIndividuals = null;

    /** @var string[] */
    private ?array $childKeyIndividuals = null;

    public function __construct(private Group $group) {}

    public static function make(Group $group)
    {
        return new self($group);
    }

    public function add(Individual|Organisation $model): self
    {
        $this->child = $model;

        return $this;
    }

    public function to(Individual|Organisation $model): self
    {
        $this->parent = $model;

        return $this;
    }

    public function as(Kinds\Part $part): self
    {
        $this->part = $part;

        return $this;
    }

    public function withPriority(int $priority): self
    {
        $this->priority = $priority;

        return $this;
    }

    public function withParentKeyIndividuals(Individual ...$individuals): self
    {
        $this->parentKeyIndividuals = array_column($individuals, 'id');

        return $this;
    }

    public function withChildKeyIndividuals(Individual ...$individuals): self
    {
        $this->childKeyIndividuals = array_column($individuals, 'id');

        return $this;
    }

    public function save(): Part
    {
        return $this
            ->validateModels()
            ->attachModelsToGroup()
            ->createPart();
    }

    private function validateModels(): self
    {
        throw_if(
            ! isset($this->parent) || ! isset($this->child) || ! isset($this->part),
            AddCrmPartException::unsetModels()
        );

        return $this;
    }

    private function attachModelsToGroup(): self
    {
        $this
            ->child
            ->owningBrokerGroup()
            ->associate($this->group->id)
            ->save();

        $this
            ->parent
            ->owningBrokerGroup()
            ->associate($this->group->id)
            ->save();

        return $this;
    }

    private function createPart(): Part
    {
        $part = Part::forceCreate([
            'kind_id' => $this->part->value,
            'priority' => $this->priority,
            'metadata->parentKeyIndividuals' => $this->parentKeyIndividuals ?: [],
            'metadata->childKeyIndividuals' => $this->childKeyIndividuals ?: [],
        ]);

        $part
            ->parent()
            ->associate($this->parent);

        $part
            ->child()
            ->associate($this->child);

        return tap($part)->save();
    }
}
