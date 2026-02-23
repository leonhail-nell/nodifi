<?php

declare(strict_types=1);

namespace App\Crm\Actions;

use App\Crm\Individuals\Actions\CreateIndividual;
use App\Data\FullAddress;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\User;

final readonly class SaveIndividualFromPerson
{
    public function __construct(
        private CreateIndividual $createIndividual,
    ) {}

    public function __invoke(
        Person $person,
        User $owner,
        Group $ownerGroup,
        bool $duplicateChecked,
    ): Individual {
        $individual = $this->createIndividual->__invoke(
            ownedByUser: $owner,
            ownedByBrokerGroup: $ownerGroup,
            firstName: $person->first_name ?? '',
            lastName: $person->last_name ?? '',
            duplicatesChecked: $duplicateChecked,
            middleName: $person->middle_name,
            phone: $person->mobile_phone,
            email: $person->email,
            dateOfBirth: $person->date_of_birth,
            isSoleTrader: $person->is_sole_trader ?: false,
            abn: $person->abn,
            abnRegistrationDate: $person->abn_registration_date,
            gstRegistrationDate: $person->gst_registration_date,
            residentialAddress: filled($person->current_address)
                ? FullAddress::fromAddressModel($person->current_address)
                : null,
        );

        $person->forceFill([
            'individual_id' => $individual->id,
        ])->save();

        return $individual->refresh();
    }
}
