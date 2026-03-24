<?php

declare(strict_types=1);

namespace App\SMS\Controllers\Individual;

use App\Models\Crm\Individual;
use App\SMS\Data\Responses\RecipientData;
use App\User;

final class GetIndividualAvailableRecipientsController
{
    public function __invoke(Individual $individual)
    {
        $recipients = collect();

        if (filled($individual->phone)) {
            $recipients->push(new RecipientData(
                id: $individual->id,
                name: $individual->display_name,
                mobilePhone: $individual->phone->value(),
            ));
        }

        if (! $individual->is_sole_trader) {
            $introducerRecipients = $individual
                ->loadMissing('introducerUsers.userSetting', 'introducerUsers.defaultGroup.introducerOrganisations')
                ->introducerUsers
                ->filter(fn (User $user) => filled($user->userSetting?->introducer_phone))
                ->map(fn (User $user) => new RecipientData(
                    id: $user->id,
                    name: $user->defaultGroup?->introducerOrganisations->first()?->display_name ?: '',
                    mobilePhone: $user->userSetting?->introducer_phone?->value() ?? '',
                ));

            $recipients = $recipients->merge($introducerRecipients);
        }

        return RecipientData::collect($recipients->values());
    }
}
