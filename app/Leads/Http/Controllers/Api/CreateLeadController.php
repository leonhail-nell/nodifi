<?php

declare(strict_types=1);

namespace App\Leads\Http\Controllers\Api;

use App\Enums\RequestHeader;
use App\Http\Controllers\Controller;
use App\Http\Resources\CreateLeadResponse;
use App\Leads\Actions\CreateLead;
use App\Leads\Http\Requests\Api\CreateLeadRequest;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Attributes\HeaderParameter;
use Illuminate\Http;

#[Group('Leads')]
class CreateLeadController extends Controller
{
    /**
     * Create a Lead.
     */
    #[
        HeaderParameter(
            name: RequestHeader::NodifiGroupId->value,
            description: 'The Nodifi group the application will be assigned to.',
            required: false,
            type: 'integer',
            example: 1032149329925259264
        ),
        HeaderParameter(
            name: RequestHeader::NodifiUserId->value,
            description: 'The Nodifi user the application will be assigned to.',
            required: false,
            type: 'integer',
            example: 1032149333775630336
        )
    ]
    public function __invoke(CreateLeadRequest $leadRequest, CreateLead $createLead): CreateLeadResponse
    {
        abort_if(! $lead = $createLead($leadRequest->dto()), Http\Response::HTTP_UNPROCESSABLE_ENTITY);

        return CreateLeadResponse::make($lead);
    }
}
