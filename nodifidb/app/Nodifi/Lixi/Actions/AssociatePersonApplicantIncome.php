<?php

namespace App\Nodifi\Lixi\Actions;

use App\Nodifi\Enum\Kinds\Income;
use App\Nodifi\Lixi\Concerns\AssociatesIncome;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson;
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

                $isSelfEmployed = optional($kind)->isSelfEmployed() ?: false;
                $employer = $this->employer($income);
                $contact = $this->contactPerson($employer);

                $this->associateIncome(array_merge(Arr::except($income, ['employer_id']), [
                    'abn' => $employer->ABN ?? null,
                    'address_id' => $contact->contact->x_Address ?? null,
                    'business_name' => $isSelfEmployed ? ($employer->businessName ?? null) : null,
                    'contact_person_direct_mobile' => $contact->contact->mobile->number ?? null,
                    'employment_contact_phone' => optional($contact->contact)->number(),
                    'employer_name' => $employer->companyName ?? null,
                    'employment_contact_person' => $contact->name(),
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
            $relatedCompany->contact->contactPerson->x_ContactPerson
        );
    }
}
