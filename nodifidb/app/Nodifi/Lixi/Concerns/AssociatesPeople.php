<?php

namespace App\Nodifi\Lixi\Concerns;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Contracts\IdentifiesOwnership;
use Illuminate\Database\Eloquent\Model;

trait AssociatesPeople
{
    protected function associatePeople(LixiDataTransferObject $object, Model $record): void
    {
        if (! $object instanceof IdentifiesOwnership) {
            return;
        }

        if (! method_exists($record, 'people') && ! method_exists($record, 'person')) {
            return;
        }

        [$method, $relation] = $this->identifyPeopleRelationship($record);

        $object
            ->ownership()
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
