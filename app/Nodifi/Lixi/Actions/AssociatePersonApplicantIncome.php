<?php

declare(strict_types=1);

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
            ->transform(function (array $income) {
                $kind = Income::tryFrom(Arr::get($income, 'kind_id'));

                $isPAYG = $kind?->equals(Income::PAYGEmployment()) ?: false;
                $employer = $this->employer($income);
                $contact = $this->contactPerson($employer);

                $this->associateIncome(array_merge(Arr::except($income, ['employer_id']), [
                    'abn' => $employer->ABN ?? null,
                    'address_id' => $this->identifyAddress($contact?->contact?->x_Address),
                    'business_name' => ($isPAYG === false) ? $employer?->businessName : null,
                    'contact_person_direct_mobile' => ($isPAYG === false) ? $contact?->contact?->mobile?->number : null,
                    'employment_contact_phone' => $isPAYG ? $contact?->contact?->number() : null,
                    'employer_name' => $isPAYG ? $employer?->companyName : null,
                    'employment_contact_person' => $isPAYG ? $contact?->name() : null,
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
            $relatedCompany->contact->contactPerson?->x_ContactPerson
        );
    }
}
