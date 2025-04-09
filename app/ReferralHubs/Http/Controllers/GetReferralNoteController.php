<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Note;
use App\ReferralHubs\Http\Responses\GetReferralNoteResponse;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Attributes\PathParameter;
use Gate;

#[Group('Asset Finance Exchange API')]
final class GetReferralNoteController extends Controller
{
    #[
        PathParameter(
            name: 'referral',
            description: 'Referral guid from create referral response',
            required: true,
            type: 'string',
            format: 'guid',
            example: '21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98'
        ),
        PathParameter(
            name: 'note',
            description: 'Note guid from either the `notes` endpoint or provided in a webhook',
            required: true,
            type: 'string',
            format: 'guid',
            example: '252d7ec4-3076-4482-a04f-358d9c12640c'
        )
    ]
    public function __invoke(
        Application $referral,
        Note $note,
    ) {
        $this->authorize('view', $referral);

        // Don't allow access to private notes
        Gate::allowIf($note->public);

        return GetReferralNoteResponse::make($note);
    }
}
