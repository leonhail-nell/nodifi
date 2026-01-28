<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Controllers;

use App\Enums\RequestHeader;
use App\ExternalApi\Crm\Exceptions\CrmException;
use App\ExternalApi\Http\Requests\Crm\ShowOrganisationRequest;
use App\ExternalApi\Http\Resources\OrganisationResource;
use App\ExternalApi\Organisations\Actions\GetOrganisation;
use App\Scramble\Attributes\HiddenFromPublicDocs;
use App\User;
use Dedoc\Scramble\Attributes as Scramble;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Container\Attributes\CurrentUser;

/**
 * Retrieve an organisation.
 */
#[Scramble\Group('Organisations')]
#[HiddenFromPublicDocs]
class ShowOrganisationController extends Controller
{
    public function __construct(private GetOrganisation $getOrganisation) {}

    /**
     * Show an organisation.
     *
     * Retrieves an organisation record by its unique identifier.
     * Supports both CRM (numeric ID) and Salesforce (18-character ID) identifiers.
     *
     * The organisation must be accessible to the authenticated user and belong to a group
     * using a supported CRM system.
     */
    #[Scramble\HeaderParameter(
        name: RequestHeader::NodifiGroupId->value,
        description: 'The broker group identifier that owns or has access to the organisation.',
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
        description: 'Access forbidden. User cannot view this organisation or the broker group is not linked to the client.',
    )]
    #[Scramble\Response(
        status: 404,
        description: 'Organisation not found with the provided identifier.',
    )]
    #[Scramble\Response(
        status: 422,
        description: "Organisation retrieval is not available for the group's CRM type. Only CRM and Salesforce are supported.",
    )]
    public function __invoke(
        ShowOrganisationRequest $request,
        #[CurrentUser('api')] User $user,
        string $organisation,
    ): OrganisationResource {
        try {
            return $this->getOrganisation->__invoke(
                user: $user,
                organisationId: $organisation,
            );
        } catch (CrmException $e) {
            abort(404, $e->getMessage());
        } catch (AuthorizationException $e) {
            abort(403, $e->getMessage());
        }
    }
}
