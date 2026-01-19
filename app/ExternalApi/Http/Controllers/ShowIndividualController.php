<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Controllers;

use App\Enums\RequestHeader;
use App\ExternalApi\Http\Requests\Crm\ShowIndividualRequest;
use App\ExternalApi\Http\Resources\IndividualResource;
use App\ExternalApi\Individuals\Actions\GetIndividual;
use App\ExternalApi\Individuals\Exceptions\IndividualException;
use App\Salesforce\Exceptions\UnexpectedRecordsException;
use App\User;
use Dedoc\Scramble\Attributes as Scramble;
use Illuminate\Container\Attributes\CurrentUser;

/**
 * Retrieve an individual contact.
 */
#[Scramble\Group('Individuals')]
class ShowIndividualController extends Controller
{
    public function __construct(private GetIndividual $getIndividual) {}

    /**
     * Show an individual.
     *
     * Retrieves an individual contact record by their unique identifier.
     * Supports both NewCRM (numeric ID) and NodifiCRM/Salesforce (18-character ID) identifiers.
     *
     * The individual must be accessible to the authenticated user and belong to a group
     * using a supported CRM system.
     */
    #[Scramble\HeaderParameter(
        name: RequestHeader::NodifiGroupId->value,
        description: 'The broker group identifier that owns or has access to the individual.',
        required: true,
        type: 'string'
    )]
    #[Scramble\HeaderParameter(
        name: RequestHeader::NodifiUserId->value,
        description: 'The user identifier performing the request. Used for authorisation checks.',
        required: true,
        type: 'string'
    )]
    #[Scramble\Response(
        status: 401,
        description: 'The action is unauthorised. Missing or invalid access token.',
    )]
    #[Scramble\Response(
        status: 403,
        description: 'Access forbidden. User cannot view this individual or the broker group is not linked to the client.',
    )]
    #[Scramble\Response(
        status: 404,
        description: 'Individual not found with the provided identifier.',
    )]
    #[Scramble\Response(
        status: 422,
        description: "Individual retrieval is not available for the group's CRM type. Only NewCRM and NodifiCRM are supported.",
    )]
    public function __invoke(
        ShowIndividualRequest $request,
        #[CurrentUser('api')] User $user,
        string $individual,
    ): IndividualResource {
        try {
            return $this->getIndividual->__invoke(
                user: $user,
                individualId: $individual,
            );
        } catch (IndividualException $e) {
            abort(404, $e->getMessage());
        } catch (UnexpectedRecordsException $e) {
            abort(404, "Individual with ID {$individual} not found");
        }
    }
}
