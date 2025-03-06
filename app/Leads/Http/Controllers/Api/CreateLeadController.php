<?php

declare(strict_types=1);

namespace App\Leads\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CreateLeadResponse;
use App\Leads\Actions\CreateLead;
use App\Leads\Http\Requests\Api\CreateLeadRequest;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http as Http;

#[Group('Leads API')]
class CreateLeadController extends Controller
{
    public function __invoke(CreateLeadRequest $leadRequest, CreateLead $createLead): CreateLeadResponse
    {
        abort_if(! $lead = $createLead($leadRequest->dto()), Http\Response::HTTP_UNPROCESSABLE_ENTITY);

        return CreateLeadResponse::make($lead);
    }
}
