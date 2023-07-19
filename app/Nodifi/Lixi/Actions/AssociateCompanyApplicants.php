<?php

namespace App\Nodifi\Lixi\Actions;

use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

class AssociateCompanyApplicants extends LixiAction
{
    public function execute(): void
    {
        collect($this->getPackage()->application()->companyApplicant)
            ->reject(fn (UniquelyIdentifiable $r) => blank($r->identifier()))
            ->reject(fn (UniquelyIdentifiable $r) => $this->hasFamResource($r->identifier()))
            ->each(function (CompanyApplicant $applicant, int $index) {
                $this->setFamResource(
                    $applicant->identifier(),
                    /** @var \App\Models\Application\Business $business */
                    ($business = $this->getApplication()->businesses()->save(
                        Business::make()->forceFill($applicant->toNodifi())
                    ))->getKey()
                );

                $this->associateAddresses($applicant, $business);
                $this->associatePeople($applicant);

                /** @var \App\Models\Application\Part */
                $part = $business->parentParts()->forceCreate([
                    'application_id' => $this->getApplication()->id,
                    'kind_id' => Kinds\Part::applicant()->value,
                    'priority' => ++$index,
                ]);

                $part->parent()->associate($this->getApplication()->loan)->save();
            });
    }

    private function associateAddresses(CompanyApplicant $applicant, Business $business): void
    {
        collect([
            $applicant->contact->x_PrincipalTradingAddress ?? null,
            $applicant->contact->x_RegisteredAddress ?? null,
            $applicant->contact->x_PreviousRegisteredAddress ?? null,
        ])
            ->filter()
            ->filter(fn (string $address) => $this->hasFamResource($address))
            ->each(fn (string $address) => $business->addresses()->attach($this->getFamResource($address)));
    }

    private function associatePeople(CompanyApplicant $applicant): void
    {
        if (! $applicant->contact && empty($applicant->director)) {
            return;
        }

        /**
         * We need to check the CompanyApplicant and any RelatedPerson records
         * in order to create the relevant person records for the applicant.
         * We also ensure we set the director roles for people as needed.
         */
        collect($applicant->contact?->contactPerson?->x_ContactPerson)
            ->merge($directors = array_column($applicant->director ?: [], 'x_Director'))
            ->unique()
            ->mapWithKeys(fn (string $identifier) => [
                $identifier => $this->getApplication()->people()->save(
                    Person::make($this->getPackage()->resource($identifier)->toNodifi()),
                ),
            ])
            ->each(function (Person $person, string $identifier) use ($directors) {
                $this->setFamResource($identifier, $person->getKey());

                if (in_array($identifier, $directors)) {
                    /** @var \App\Models\Application\Part */
                    $part = $person->parentParts()->make()->forceFill([
                        'kind_id' => Part::director(),
                        'priority' => null,
                    ]);

                    $part->application()->associate($this->getApplication());
                    $part->parent()->associate(Business::make()->forceFill([
                        'id' => $person->getKey(),
                    ]));
                    $part->save();
                }
            });
    }
}
