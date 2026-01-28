<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Controllers;

use App\Enums\RequestHeader;
use App\ExternalApi\Actions\CreatePartnerAction;
use App\ExternalApi\Http\Requests\Partners\CreatePartnerRequest;
use App\ExternalApi\Http\Resources\PartnerResource;
use App\Scramble\Attributes\HiddenFromPublicDocs;
use Dedoc\Scramble\Attributes as Scramble;

/**
 * Create a new partner organisation.
 */
#[Scramble\Group('Partners')]
#[HiddenFromPublicDocs]
class CreatePartnerController extends Controller
{
    /**
     * Create a new partner.
     *
     * Creates a new partner organisation associated with the specified broker group.
     * The partner will be available for integrations and white-label portal configuration.
     */
    #[Scramble\HeaderParameter(
        name: RequestHeader::NodifiGroupId->value,
        description: 'The broker group identifier the partner refers to.',
        required: true,
        type: 'string'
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
        CreatePartnerRequest $request,
        CreatePartnerAction $action,
    ) {
        return PartnerResource::make($action->__invoke(
            group: $request->group(),
            externalId: $request->input('externalId'),
            name: $request->input('name'),
        ));
    }
}
