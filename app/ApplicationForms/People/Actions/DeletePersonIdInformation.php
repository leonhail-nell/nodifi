<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Actions;

use App\ApplicationForms\Enums\IdInformationType;
use App\Models\Application\Person;

final readonly class DeletePersonIdInformation
{
    public function __invoke(Person $person, IdInformationType $idInformationType): Person
    {
        return match ($idInformationType) {
            IdInformationType::DriversLicence => $this->deleteDriversLicence($person),
            IdInformationType::Medicare => $this->deleteMedicare($person),
            IdInformationType::Passport => $this->deletePassport($person),
            IdInformationType::ProofOfAge => $this->deleteProofOfAge($person),
        };
    }

    private function deleteDriversLicence(Person $person): Person
    {
        $person->update([
            'drivers_licence_number' => null,
            'drivers_licence_expiry' => null,
            'drivers_licence_state' => null,
            'drivers_licence_card_number' => null,
        ]);

        return $person->refresh();
    }

    private function deleteMedicare(Person $person): Person
    {
        $person->update([
            'medicare_number' => null,
            'medicare_expiry' => null,
            'medicare_position_on_card' => null,
            'medicare_colour_of_card' => null,
        ]);

        return $person->refresh();
    }

    private function deletePassport(Person $person): Person
    {
        $person->update([
            'passport_number' => null,
            'passport_country_of_issue' => null,
            'passport_issue_date' => null,
            'passport_expiry' => null,
        ]);

        return $person->refresh();
    }

    private function deleteProofOfAge(Person $person): Person
    {
        $person->update([
            'proof_of_age_card_number' => null,
            'proof_of_age_card_state' => null,
        ]);

        return $person->refresh();
    }
}
