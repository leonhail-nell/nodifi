<?php

declare(strict_types=1);

namespace App\Leads\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Leads\Actions\CreateLead;
use App\Leads\Data\LeadResponse;
use App\Leads\Http\Requests\Api\Embr\CreateLeadRequest;

class CreateEmbrLeadController extends Controller
{
    public function __invoke(CreateLeadRequest $leadRequest, CreateLead $action)
    {
        return LeadResponse::from(
            $action($leadRequest->dto()),
        );
    }
}
