<?php

namespace App\Nodifi\Lixi\Actions;

use App\Nodifi\Enum\Kinds\Income;
use App\Nodifi\Lixi\Concerns\AssociatesIncome;
use App\Nodifi\Lixi\LixiTraveler;
use Illuminate\Support\Arr;

class AssociatePersonApplicantIncome
{
    use AssociatesIncome;

    protected LixiTraveler $traveler;

    public function __invoke(LixiTraveler $traveler, callable $next)
    {
        $this->traveler = $traveler;

        collect($this->traveler->getPackage()->application()->personApplicant)
            ->map->income()
            ->flatten(1)
            ->transform(function ($income) {
                /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany $employer */
                $employer = $this->traveler->getPackage()->resource(Arr::pull($income, 'employer_id'));

                /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson $contact */
                $contact = $this->traveler->getPackage()->resource(Arr::get($employer, 'contact.contactPerson.x_ContactPerson'));

                $kind = Income::tryFrom(Arr::get($income, 'kind_id'));

                $isPAYG = optional($kind)->isPAYGEmployment() ?: false;
                $isSelfEmployed = optional($kind)->isSelfEmployed() ?: false;

                return array_merge($income, [
                    'abn' => data_get($employer, 'ABN'),
                    'business_name' => $isSelfEmployed ? data_get($income, 'businessName') : null,
                    'contact_person_direct_mobile' => data_get($contact, 'contact.mobile.number'),
                    'employment_contact_phone' => data_get($employer, 'contact.officePhone.number'),
                    'employer_name' => $isPAYG ? data_get($employer, 'businessName') : null,
                    'employment_contact_person' => $isPAYG ? optional(data_get($contact, 'personName'))->name() : null,
                ]);
            })
            ->each(fn ($income) => $this->associateIncome($income));

        return $next($traveler);
    }
}
