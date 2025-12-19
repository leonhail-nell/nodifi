<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Data\Responses\BusinessEntityData;
use App\ApplicationForms\RoleTree\Requests\GetBusinessesRequest;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Part;
use Illuminate\Database\Eloquent\Collection;

final readonly class GetBusinessesController
{
    public function __invoke(
        GetBusinessesRequest $request,
        Application $application,
    ) {
        $parent = Part::whereKey($request->input('parentPartId'))
            ->first()
            ?->child;

        return BusinessEntityData::collection(
            $application
                ->businesses
                ->reject(fn ($business) => is_null($business->kind_id))
                ->reject->detectCyclicDependency($parent)
                ->when(
                    $request->boolean('excludeRootBusinesses'),
                    fn ($businesses) => $this->rejectRootBusinesses($application->loanOrFail(), $businesses),
                )
                ->values()
        );
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Collection<int, \App\Models\Application\Business>  $businesses
     * @return \Illuminate\Database\Eloquent\Collection<int, \App\Models\Application\Business>
     */
    private function rejectRootBusinesses(Loan $loan, Collection $businesses): Collection
    {
        $rootPartIds = $loan
            ->businessRoots()
            ->pluck('id');

        return $businesses->reject(fn ($business) => $rootPartIds->contains($business->id));
    }
}
