<?php

declare(strict_types=1);

namespace App\Leads\Http\Controllers\Api;

use App\Enums\ClientApi\Scope;
use App\Http\Controllers\Controller;
use App\Leads\Actions\CreateLead;
use App\Leads\Data\LeadResponse;
use App\Leads\Http\Requests\Api\CreateLeadRequest;
use App\OpenApi\Attributes\Authentication;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http as Http;

class CreateLeadController extends Controller
{
    #[Operation('Create LeadData Record')]
    #[Tag('Leads')]
    #[Authentication(scopes: [Scope::SubmitLeads->value])]
    #[Request(CreateLeadRequest::class)]
    #[Response(schema: LeadResponse::class, status: Http\Response::HTTP_CREATED)]
    public function __invoke(CreateLeadRequest $leadRequest, CreateLead $createLead): LeadResponse
    {
        abort_if(! ($lead = $createLead($leadRequest->dto())), Http\Response::HTTP_UNPROCESSABLE_ENTITY);

        return LeadResponse::fromLead($lead);
    }
}
