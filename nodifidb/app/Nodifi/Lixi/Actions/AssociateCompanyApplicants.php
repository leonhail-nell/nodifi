<?php

namespace App\Nodifi\Lixi\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Business;
use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

class AssociateCompanyApplicants extends LixiAction
{
    public function execute(): void
    {
        collect($this->getPackage()->application()->companyApplicant)
            ->reject(fn (UniquelyIdentifiable $r) => blank($r->identifier()))
            ->reject(fn (UniquelyIdentifiable $r) => $this->hasFamResource($r->identifier()))
            ->each(function (CompanyApplicant $applicant) {
                $this->setFamResource(
                    $applicant->identifier(),
                    /** @var \App\Models\Application\Business $business */
                    ($business = $this->getApplication()->businesses()->save(
                        Resources::getModel('businesses')->forceFill($applicant->toNodifi())
                    ))->getKey()
                );

                $this->associateAddresses($applicant, $business);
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
}
