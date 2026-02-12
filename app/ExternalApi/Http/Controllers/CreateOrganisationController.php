<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Controllers;

use App\Crm\Organisations\Actions\CreateOrganisation;
use App\Crm\Organisations\Exceptions\UnacknowledgedDuplicateOrganisationException;
use App\Enums\RequestHeader;
use App\Enums\TrustType;
use App\ExternalApi\Http\Requests\Crm\CreateOrganisationRequest;
use App\ExternalApi\Http\Resources\OrganisationResource;
use App\Nodifi\Enum\Kinds;
use App\Scramble\Attributes\HiddenFromPublicDocs;
use Dedoc\Scramble\Attributes as Scramble;
use Illuminate\Validation\ValidationException;

/**
 * Create a new organisation.
 */
#[Scramble\Group('Organisations')]
#[HiddenFromPublicDocs]
class CreateOrganisationController extends Controller
{
    /**
     * Create an organisation.
     *
     * Creates a new organisation record in the CRM.
     * This endpoint is not available for groups using Salesforce.
     *
     * The system performs duplicate detection based on ABN, ACN, and name.
     * If potential duplicates are found, you must acknowledge them by setting
     * `duplicatesAcknowledged` to `true` in your request.
     */
    #[Scramble\HeaderParameter(
        name: RequestHeader::NodifiGroupId->value,
        description: 'The broker group identifier that will own the organisation.',
        required: true,
        type: 'string'
    )]
    #[Scramble\HeaderParameter(
        name: RequestHeader::NodifiUserId->value,
        description: 'The user identifier performing the request.',
        required: true,
        type: 'string'
    )]
    #[Scramble\Response(
        status: 201,
        description: 'Organisation created successfully.',
    )]
    #[Scramble\Response(
        status: 401,
        description: 'The action is unauthorised. Missing or invalid access token.',
    )]
    #[Scramble\Response(
        status: 403,
        description: 'Access forbidden. The broker group is not linked to the client.',
    )]
    #[Scramble\Response(
        status: 409,
        description: 'Duplicate organisations detected. Set duplicatesAcknowledged to true to proceed.',
    )]
    #[Scramble\Response(
        status: 422,
        description: 'Validation failed. Organisation creation is only available for CRM.',
    )]
    public function __invoke(
        CreateOrganisationRequest $request,
        CreateOrganisation $action,
    ) {
        try {
            return OrganisationResource::make(
                $action->__invoke(
                    ownedByUser: $request->authenticatedUser(),
                    ownedByBrokerGroup: $request->group(),
                    entityType: Kinds\Business::from($request->validated('entityType')),
                    duplicatesChecked: $request->validated('duplicatesAcknowledged', false),
                    trustType: $request->validated('trustType') ? TrustType::from($request->validated('trustType')) : null,
                    abn: $request->validated('abn'),
                    acn: $request->validated('acn'),
                    legalName: $request->validated('legalName'),
                    businessName: $request->validated('businessName'),
                )->load(['owner', 'owningBrokerGroup'])
            )->response()->setStatusCode(201);
        } catch (UnacknowledgedDuplicateOrganisationException) {
            throw ValidationException::withMessages([
                'organisation' => 'Duplicates exist for the provided details and have not been acknowledged.',
            ])->status(409);
        }
    }
}
