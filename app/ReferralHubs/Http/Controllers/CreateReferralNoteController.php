<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Enums\RequestHeader;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\ReferralHubs\Actions\CreateNote;
use App\ReferralHubs\Http\Requests\CreateNoteRequest;
use App\ReferralHubs\Http\Responses\ReferralNoteResponse;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Attributes\HeaderParameter;
use Dedoc\Scramble\Attributes\PathParameter;
use Illuminate\Support\Facades\Gate;

#[Group('Asset Finance Exchange API')]
final class CreateReferralNoteController extends Controller
{
    #[
        HeaderParameter(
            name: RequestHeader::NodifiUserId->value,
            description: 'The Nodifi user the application will be assigned to.',
            required: true,
            type: 'integer',
            example: 1032149333775630336
        ),
        HeaderParameter(
            name: RequestHeader::NodifiGroupId->value,
            description: 'The Nodifi group id of the user.',
            required: true,
            type: 'integer',
            example: 1032149329925259264
        ),
        PathParameter(
            name: 'referral',
            description: 'Referral guid from create referral response',
            required: true,
            type: 'string',
            format: 'guid',
            example: '21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98'
        ),
    ]
    public function __invoke(
        CreateNoteRequest $request,
        CreateNote $createNote,
        Application $referral,
    ) {
        Gate::forUser($request->referrer())
            ->authorize('view', $referral);

        return ReferralNoteResponse::make(
            $createNote(
                referral: $referral,
                creator: $request->referrer(),
                content: $request->input('content', ''),
                subject: $request->input('subject'),
            )
        );
    }
}
