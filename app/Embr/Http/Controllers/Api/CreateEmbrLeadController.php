<?php

declare(strict_types=1);

namespace App\Embr\Http\Controllers\Api;

use App\Data\LeadData;
use App\Embr\Actions\CreateEmbrLead;
use App\Embr\Http\Requests\Api\LeadRequest;
use App\Enums\ClientApi\Scope;
use App\Http\Controllers\Controller;
use App\OpenApi\Attributes\Authentication;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http as Http;

class CreateEmbrLeadController extends Controller
{
    #[Operation('Create EMBR Lead Record')]
    #[Tag('Leads')]
    #[Authentication(scopes: [Scope::SubmitLeads->value])]
    #[Response(schema: LeadData::class, status: Http\Response::HTTP_CREATED)]
    public function __invoke(LeadRequest $leadRequest, CreateEmbrLead $action)
    {
        return response(
            content: LeadData::from($action($leadRequest->dto())),
            status: Http\Response::HTTP_CREATED
        );
    }
}
