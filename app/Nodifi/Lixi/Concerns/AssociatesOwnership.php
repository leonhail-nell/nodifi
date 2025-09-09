<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Concerns;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

trait AssociatesOwnership
{
    protected function associateOwnership(Collection $owners, Model $record): void
    {
        [$people, $businesses] = $owners
            ->filter(fn (float $percent, string $owner) => $this->hasFamResource($owner))
            ->partition(function (float $percent, string $owner) {
                return $this->getPackage()->resource($owner) instanceof PersonApplicant
                    || $this->getPackage()->resource($owner) instanceof RelatedPerson;
            });

        $this->associatePeople($people ?? collect(), $record);
        $this->associateBusinesses($businesses ?? collect(), $record);
    }

    protected function associateBusinesses(Collection $businesses, Model $record): void
    {
        if (! method_exists($record, 'businesses') && ! method_exists($record, 'business')) {
            return;
        }

        [$method, $relation] = $this->identifyBusinessRelationship($record);

        $businesses
            ->filter(fn ($percent, $party) => $this->hasFamResource($party))
            ->each(fn ($percent, $party) => $record->{$method}()->{$relation}($this->getFamResource($party)));
    }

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

    protected function identifyBusinessRelationship(Model $record): array
    {
        if (method_exists($record, 'businesses')) {
            return ['businesses', 'attach'];
        }

        return ['business', 'associate'];
    }

    protected function identifyPeopleRelationship(Model $record): array
    {
        if (method_exists($record, 'people')) {
            return ['people', 'attach'];
        }

        return ['person', 'associate'];
    }
}
