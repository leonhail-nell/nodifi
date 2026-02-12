<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Controllers;

use App\Crm\Individuals\Actions\CreateIndividual;
use App\Crm\Individuals\Exceptions\UnacknowledgedDuplicateIndividualException;
use App\Enums\RequestHeader;
use App\ExternalApi\Http\Requests\Crm\CreateIndividualRequest;
use App\ExternalApi\Http\Resources\IndividualResource;
use App\Scramble\Attributes\HiddenFromPublicDocs;
use Dedoc\Scramble\Attributes as Scramble;
use Illuminate\Validation\ValidationException;

/**
 * Create a new individual contact.
 */
#[Scramble\Group('Individuals')]
#[HiddenFromPublicDocs]
class CreateIndividualController extends Controller
{
    /**
     * Create an individual.
     *
     * Creates a new individual contact record in the CRM.
     * This endpoint is not available for groups using Salesforce.
     *
     * The system performs duplicate detection based on name and contact details.
     * If potential duplicates are found, you must acknowledge them by setting
     * `duplicatesAcknowledged` to `true` in your request.
     */
    #[Scramble\HeaderParameter(
        name: RequestHeader::NodifiGroupId->value,
        description: 'The broker group identifier that will own the individual.',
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
        description: 'Individual created successfully.',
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
        description: 'Duplicate individuals detected. Set duplicatesAcknowledged to true to proceed.',
    )]
    #[Scramble\Response(
        status: 422,
        description: 'Validation failed. Individual creation is only available for CRM.',
    )]
    public function __invoke(
        CreateIndividualRequest $request,
        CreateIndividual $action,
    ) {
        try {
            return IndividualResource::make(
                $action->__invoke(
                    ownedByUser: $request->authenticatedUser(),
                    ownedByBrokerGroup: $request->group(),
                    firstName: $request->validated('firstName'),
                    lastName: $request->validated('lastName'),
                    duplicatesChecked: $request->validated('duplicatesAcknowledged', false),
                    middleName: $request->validated('middleName'),
                    preferredName: $request->validated('preferredName'),
                    phone: $request->validated('phone'),
                    email: $request->validated('email'),
                )->load(['owner', 'owningBrokerGroup'])
            )->response()->setStatusCode(201);
        } catch (UnacknowledgedDuplicateIndividualException) {
            throw ValidationException::withMessages([
                'individual' => 'Duplicates exist for the provided details and have not been acknowledged.',
            ])->status(409);
        }
    }
}
