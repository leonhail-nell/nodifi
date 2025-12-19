<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Data\Responses\PersonEntityData;
use App\ApplicationForms\RoleTree\Requests\GetPeopleRequest;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Part;
use Illuminate\Database\Eloquent\Collection;

final readonly class GetPeopleController
{
    public function __invoke(
        GetPeopleRequest $request,
        Application $application,
    ) {
        $parent = Part::find($request->input('parentPartId'))?->child;

        return PersonEntityData::collection(
            $application
                ->people
                ->reject->detectCyclicDependency($parent)
                ->when(
                    $request->boolean('excludeRootPeople'),
                    fn ($people) => $this->rejectRootPeople($application->loanOrFail(), $people),
                )
                ->values()
        );
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Collection<int, \App\Models\Application\Person>  $people
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\Application\Person>
     */
    private function rejectRootPeople(Loan $loan, Collection $people): Collection
    {
        $rootPartIds = $loan
            ->peopleRoots()
            ->pluck('id');

        return $people->reject(fn ($person) => $rootPartIds->contains($person->id));
    }
}
