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
                name: $individual->phone->formatted(),
                mobilePhone: $individual->phone->value(),
            ));
        }

        if (! $individual->is_sole_trader) {
            $introducerRecipients = $individual
                ->loadMissing('introducerUsers.userSetting', 'introducerUsers.defaultGroup.introducerOrganisations')
                ->introducerUsers
                ->filter(fn (User $user) => filled($user->userSetting?->introducer_phone) && $user->userSetting->introducer_phone->value() !== $individual->phone?->value())
                ->map(function (User $user) {
                    $introducerPhone = $user->userSetting?->introducer_phone;
                    $organisationName = $user->defaultGroup?->introducerOrganisations->first()?->display_name;

                    return new RecipientData(
                        id: $user->id,
                        name: filled($organisationName)
                            ? "{$introducerPhone->formatted()} ({$organisationName})"
                            : $introducerPhone->formatted(),
                        mobilePhone: $introducerPhone->value(),
                    );
                });

            $recipients = $recipients->merge($introducerRecipients);
        }

        return RecipientData::collect($recipients->values());
    }
}
