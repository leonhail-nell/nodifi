<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Enums\RequestHeader;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Note;
use App\ReferralHubs\Http\Requests\GetReferralNoteRequest;
use App\ReferralHubs\Http\Responses\GetReferralNoteResponse;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Attributes\HeaderParameter;
use Dedoc\Scramble\Attributes\PathParameter;
use Illuminate\Support\Facades\Gate;

#[Group('Asset Finance Exchange API')]
final class GetReferralNoteController extends Controller
{
    #[
        HeaderParameter(
            name: RequestHeader::NodifiGroupId->value,
            description: 'The Nodifi group the application will be assigned to.',
            required: true,
            type: 'integer',
            example: 1032149329925259264
        ),
        HeaderParameter(
            name: RequestHeader::NodifiUserId->value,
            description: 'The Nodifi user the application will be assigned to.',
            required: true,
            type: 'integer',
            example: 1032149333775630336
        ),
        PathParameter(
            name: 'referral',
            description: 'Referral guid from create referral response',
            required: true,
            type: 'string',
            format: 'guid',
            example: '21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98'
        ),
        PathParameter(
            name: 'brokerNote',
            description: 'Note guid from either the `notes` endpoint or provided in a webhook',
            required: true,
            type: 'string',
            format: 'uuid',
            example: '252d7ec4-3076-4482-a04f-358d9c12640c'
        )
    ]
    public function __invoke(
        GetReferralNoteRequest $request,
        Application $referral,
        Note $brokerNote,
    ) {
        Gate::forUser($request->referrer())
            ->authorize('view', $referral);

        // Don't allow access to private notes
        Gate::allowIf($brokerNote->public);

        return GetReferralNoteResponse::make($brokerNote);
    }
}
