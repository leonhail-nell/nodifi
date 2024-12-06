<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Events\SpvRemovedFromRoleTree;
use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Nodifi\Support\PartTree\PartTree;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Validation\ValidationException;

class RemoveNodeFromRoleTreeController extends Controller
{
    #[Operation('Remove Node From Role Tree')]
    #[Tag(ApiGroup::ApplicationFormsRoleTree->value)]
    #[Response(status: HttpResponse::HTTP_NO_CONTENT)]
    public function __invoke(Application $application, Part $part)
    {
        $this->authorize('update', $application);

        throw_if(
            $part->parent->is($application->loan) && $part->isApplicant(),
            ValidationException::withMessages([
                'node' => sprintf("Cannot remove part node {$part->kind->name} as it is the applicant node."),
            ])
        );

        SpvRemovedFromRoleTree::dispatchIf($part->isSpecialPurposeVehicle() && $part->child instanceof Business, $application, $part->child);

        PartTree::make($application)->remove($part);

        return response()->noContent();
    }
}
