<?php

namespace App\Nodifi\Lixi\Actions;

use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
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
                $this->associatePerson($applicant);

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

    private function associatePerson(CompanyApplicant $applicant): void
    {
        if (! $applicant->contact) {
            return;
        }

        $this->getApplication()->people()->create(
            Person::make($applicant->contact->toNodifi())->toArray()
        );
    }
}
