<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Controllers;

use App\Enums\RequestHeader;
use App\ExternalApi\Actions\CreatePartnerUserAction;
use App\ExternalApi\Http\Requests\Partners\CreatePartnerUserRequest;
use App\ExternalApi\Http\Resources\PartnerUserResource;
use App\Models\Application\Group;
use App\Scramble\Attributes\HiddenFromPublicDocs;
use Dedoc\Scramble\Attributes as Scramble;
use Dedoc\Scramble\Attributes\PathParameter;

/**
 * Create a new user account for an existing partner organisation.
 */
#[Scramble\Group('Partners')]
#[HiddenFromPublicDocs]
class CreatePartnerUserController extends Controller
{
    /**
     * Create a new partner user.
     *
     * Creates a new user account for an existing partner organisation.
     * The user will be able to access the partner portal using the provided credentials.
     */
    #[Scramble\HeaderParameter(
        name: RequestHeader::NodifiGroupId->value,
        description: 'The broker group identifier the partner refers to.',
        required: true,
        type: 'string'
    )]
    #[PathParameter(
        name: 'partner',
        description: 'The unique identifier of the partner organisation.',
        type: 'integer',
        example: 12345
    )]
    #[Scramble\Response(
        status: 401,
        description: 'The action is unauthorised.',
    )]
    #[Scramble\Response(
        status: 403,
        description: 'Request headers missing or the broker group is inaccessible.'
    )]
    public function __invoke(
        CreatePartnerUserRequest $request,
        Group $partner,
        CreatePartnerUserAction $action,
    ) {
        return PartnerUserResource::make($action->__invoke(
            partner: $partner,
            externalId: $request->input('externalId'),
            firstName: $request->input('firstName'),
            lastName: $request->input('lastName'),
            email: $request->input('email'),
            mobile: $request->input('mobile'),
        ));
    }
}
