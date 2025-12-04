<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\Calculators\FinancialScorecards\Actions\RemoveEntityScorecard;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Support\PartTree\PartTree;
use Illuminate\Validation\ValidationException;

class RemoveNodeFromRoleTreeController extends Controller
{
    public function __invoke(
        Application $application,
        Part $part,
        RemoveEntityScorecard $removeEntityScorecard,
    ) {
        $this->authorize('update', $application);

        throw_if(
            $part->parent?->is($application->loan) && $part->isApplicant(),
            ValidationException::withMessages([
                'node' => sprintf("Cannot remove part node {$part->kind->name} as it is the applicant node."),
            ])
        );

        PartTree::make($application)->remove($part);

        if ($part->child instanceof Business || $part->child instanceof Person) {
            $removeEntityScorecard->__invoke($part->child->refresh());
        }

        return response()->noContent();
    }
}
