<?php

declare(strict_types=1);

namespace App\Leads\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Leads\Actions\CreateLead;
use App\Leads\Data\LeadResponse;
use App\Leads\Http\Requests\Api\CreateLeadRequest;
use Illuminate\Http as Http;

class CreateLeadController extends Controller
{
    public function __invoke(CreateLeadRequest $leadRequest, CreateLead $createLead): LeadResponse
    {
        abort_if(! ($lead = $createLead($leadRequest->dto())), Http\Response::HTTP_UNPROCESSABLE_ENTITY);

        return LeadResponse::fromLead($lead);
    }
}
