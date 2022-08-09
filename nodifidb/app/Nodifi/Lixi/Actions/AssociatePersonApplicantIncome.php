<?php

namespace App\Nodifi\Lixi\Actions;

use App\Nodifi\Enum\Kinds\Income;
use App\Nodifi\Lixi\Concerns\AssociatesIncome;
use App\Nodifi\Lixi\Concerns\IdentifiesAddress;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson;
use Illuminate\Support\Arr;

class AssociatePersonApplicantIncome extends LixiAction
{
    use AssociatesIncome;
    use IdentifiesAddress;

    public function execute(): void
    {
        collect($this->getPackage()->application()->personApplicant)
            ->map->income()
            ->flatten(1)
            ->reject(fn ($income) => blank(data_get($income, 'kind_id')))
            ->transform(function ($income) {
                $kind = Income::tryFrom(Arr::get($income, 'kind_id'));

                $isPAYG = optional($kind)->isPAYGEmployment() ?: false;
                $employer = $this->employer($income);
                $contact = $this->contactPerson($employer);

                $this->associateIncome(array_merge(Arr::except($income, ['employer_id']), [
                    'abn' => $employer->ABN ?? null,
                    'address_id' => $this->identifyAddress(optional(optional($contact)->contact)->x_Address),
                    'business_name' => ! $isPAYG ? ($employer->businessName ?? null) : null,
                    'contact_person_direct_mobile' => ! $isPAYG ? (optional(optional(optional($contact)->contact)->mobile)->number ?: null) : null,
                    'employment_contact_phone' => $isPAYG ? optional(optional($contact)->contact)->number() : null,
                    'employer_name' => $isPAYG ? ($employer->companyName ?? null) : null,
                    'employment_contact_person' => $isPAYG ? optional($contact)->name() : null,
                ]));
            });
    }

    private function employer(?array &$income): ?RelatedCompany
    {
        if (blank($income)) {
            return null;
        }

        return $this->getPackage()->resource(Arr::pull($income, 'employer_id'));
    }

    private function contactPerson(?RelatedCompany $relatedCompany): ?RelatedPerson
    {
        if (blank($relatedCompany)) {
            return null;
        }

        return $this->getPackage()->resource(
            optional($relatedCompany->contact->contactPerson)->x_ContactPerson
        );
    }
}
