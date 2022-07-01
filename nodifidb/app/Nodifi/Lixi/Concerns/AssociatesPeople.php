<?php

namespace App\Nodifi\Lixi\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

trait AssociatesPeople
{
    protected function associatePeople(Collection $people, Model $record): void
    {
        if (! method_exists($record, 'people') && ! method_exists($record, 'person')) {
            return;
        }

        [$method, $relation] = $this->identifyPeopleRelationship($record);

        $people
            ->filter(fn ($percent, $party) => $this->hasFamResource($party))
            ->each(fn ($percent, $party) => $record->{$method}()->{$relation}($this->getFamResource($party)));
    }

    protected function identifyPeopleRelationship(Model $record): array
    {
        if (method_exists($record, 'people')) {
            return ['people', 'attach'];
        }

        return ['person', 'associate'];
    }
}
