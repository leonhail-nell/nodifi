<?php

namespace App\Nodifi\Lixi\Actions;

use App\Nodifi\Enum\Kinds\Income;
use App\Nodifi\Lixi\Concerns\AssociatesIncome;
use Illuminate\Support\Arr;

class AssociatePersonApplicantIncome extends LixiAction
{
    use AssociatesIncome;

    public function execute(): void
    {
        collect($this->getPackage()->application()->personApplicant)
            ->map->income()
            ->flatten(1)
            ->transform(function ($income) {
                $kind = Income::tryFrom(Arr::get($income, 'kind_id'));

                $isPAYG = optional($kind)->isPAYGEmployment() ?: false;
                $isSelfEmployed = optional($kind)->isSelfEmployed() ?: false;

                $this->associateIncome(array_merge(Arr::except($income, ['employer_id']), [
                    'abn' => $this->employer($income, 'ABN'),
                    'business_name' => $isSelfEmployed ? $this->employer($income, 'businessName') : null,
                    'contact_person_direct_mobile' => $this->contactPerson($income, 'contact.mobile.number'),
                    'employment_contact_phone' => $this->contactPerson($income, 'contact.officePhone.number'),
                    'employer_name' => $isPAYG ? $this->contactPerson($income, 'businessName') : null,
                    'employment_contact_person' => $isPAYG ? optional($this->contactPerson($income, 'personName'))->name() : null,
                ]));
            });
    }

    private function employer(?array $income, ?string $key): ?string
    {
        if (blank($income)) {
            return null;
        }

        if (blank($employer = $this->getPackage()->resource(Arr::get($income, 'employer_id')))) {
            return null;
        }

        return Arr::get($employer, $key);
    }

    private function contactPerson(?array $employer, string $key): ?string
    {
        if (blank($employer) || blank($key)) {
            return null;
        }

        return $this->getPackage()->resource(Arr::get($employer, "contact.contactPerson.x_ContactPerson.{$key}"));
    }
}
