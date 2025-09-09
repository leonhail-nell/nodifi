<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Nodifi\Enum\Kinds\Income;
use App\Nodifi\Lixi\Concerns\AssociatesIncome;
use App\Nodifi\Lixi\Concerns\IdentifiesAddress;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson;
use App\Nodifi\Lixi\Resources\Types\Phone;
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
                $contactPerson = $this->contactPerson($employer);
                $contactPhone = $this->contactPhone($employer);

                $this->associateIncome(array_merge(Arr::except($income ?: [], ['employer_id']), [
                    'abn' => $employer->ABN ?? null,
                    'address_id' => $this->identifyAddress($contactPerson?->contact?->x_Address),
                    'business_name' => ($isPAYG === false) ? ($employer?->businessName ?: $employer?->companyName) : null,
                    'contact_person_direct_mobile' => ($isPAYG === false) ? $contactPhone?->number : null,
                    'employment_contact_phone' => $isPAYG ? $contactPerson?->contact?->number() : null,
                    'employer_name' => $isPAYG ? $employer?->companyName : null,
                    'employment_contact_person' => $isPAYG ? $contactPerson?->name() : null,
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

    private function contactPhone(?RelatedCompany $relatedCompany): ?Phone
    {
        if (blank($relatedCompany)) {
            return null;
        }

        if (blank($relatedCompany->contact)) {
            return null;
        }

        return match (true) {
            ! is_null($person = $this->contactPerson($relatedCompany)) => $person->contact?->mobile,
            filled($relatedCompany->contact->officeMobile) => $relatedCompany->contact->officeMobile,
            filled($relatedCompany->contact->officePhone) => $relatedCompany->contact->officePhone,
            default => null,
        };
    }
}
