<?php

namespace App\Nodifi\Lixi\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Lixi\Resources\Contracts\FingerprintsResource;
use App\Nodifi\Lixi\Resources\Contracts\ResidentialAddress;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

class AssociateOccupancies extends LixiAction
{
    /** @var string[] */
    protected array $sources = [
        'currentAddress',
        'previousAddress',
    ];

    public function execute(): void
    {
        collect($this->getPackage()->application()->personApplicant)
            ->reject(fn (PersonApplicant $applicant) => blank($applicant->uniqueID))
            ->filter(fn (PersonApplicant $applicant) => $this->hasFamResource($applicant->uniqueID))
            ->each(function (PersonApplicant $personApplicant) {
                collect([
                    optional($personApplicant->contact)->currentAddress,
                    optional($personApplicant->contact)->previousAddress,
                    optional($personApplicant->contact)->priorAddress ?: [],
                ])
                    ->filter()
                    ->flatten(1)
                    ->unique(fn (FingerprintsResource $fingerprinted) => $fingerprinted->fingerprint())
                    ->filter(fn (ResidentialAddress $address) => $this->hasFamResource($address->residentialAddressId()))
                    ->each(function (ResidentialAddress $address) use ($personApplicant) {
                        $this->associateOccupancy($personApplicant, $address);
                    });
            });
    }

    private function associateOccupancy(PersonApplicant $applicant, ResidentialAddress $address)
    {
        Resources::getModel('occupancies')
            ->fill($address->toNodifi())
            ->application()->associate($this->getApplication()->getKey())
            ->person()->associate($this->getFamResource($applicant->uniqueID))
            ->address()->associate($this->getFamResource($address->residentialAddressId()))
            ->save();
    }
}
