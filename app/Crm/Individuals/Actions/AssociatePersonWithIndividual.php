<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Actions;

use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\User;

final readonly class AssociatePersonWithIndividual
{
    public function __construct(
        private CreateIndividual $createIndividual,
    ) {}

    public function __invoke(
        User $owner,
        Group $ownerGroup,
        Person $person,
        bool $duplicateChecked = false,
        ?Individual $individual = null,
    ): Person {
        $individual ??= $this->createIndividual->__invoke(
            ownedByUser: $owner,
            ownedByBrokerGroup: $ownerGroup,
            firstName: $person->first_name ?? '',
            lastName: $person->last_name ?? '',
            middleName: $person->middle_name,
            phone: $person->mobile_phone,
            email: $person->email,
            duplicatesChecked: $duplicateChecked,
        );

        $person->update([
            'individual_id' => $individual->id,
        ]);

        return $person;
    }
}
