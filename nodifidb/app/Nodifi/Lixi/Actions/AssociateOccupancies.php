<?php

namespace App\Nodifi\Lixi\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact\PriorAddress;

class AssociateOccupancies extends LixiAction
{
    /** @var string[] */
    protected array $sources = [
        'currentAddress',
        'previousAddress',
    ];

    public function execute(): void
    {
        foreach ($this->sources as $source) {
            $this->associateOccupancySource($source);
        }

        $this->associatePriorOccupancies();
    }

    private function associateOccupancySource(string $source): void
    {
        collect($this->getPackage()->application()->personApplicant)
            ->whereKeyExists("contact.{$source}")
            ->reject(fn (PersonApplicant $applicant) => blank($applicant->uniqueID))
            ->reject(fn (PersonApplicant $applicant) => blank($applicant->contact->{$source}->x_ResidentialAddress))
            ->filter(fn (PersonApplicant $applicant) => $this->hasFamResource($applicant->uniqueID))
            ->filter(fn (PersonApplicant $applicant) => $this->hasFamResource($applicant->contact->{$source}->x_ResidentialAddress))
            ->each(function (PersonApplicant $applicant) use ($source) {
                $this->associateOccupancy($applicant, $applicant->contact->{$source});
            });
    }

    private function associatePriorOccupancies(): void
    {
        collect($this->getPackage()->application()->personApplicant)
            ->whereKeyExists('contact.priorAddress')
            ->reject(fn (PersonApplicant $applicant) => blank($applicant->uniqueID))
            ->filter(fn (PersonApplicant $applicant) => $this->hasFamResource($applicant->uniqueID))
            ->each(function (PersonApplicant $applicant) {
                collect($applicant->contact->priorAddress)
                    ->reject(fn (PriorAddress $address) => blank($address->x_ResidentialAddress))
                    ->filter(fn (PriorAddress $address) => $this->hasFamResource($address->x_ResidentialAddress))
                    ->each(function (PriorAddress $address) use ($applicant) {
                        $this->associateOccupancy($applicant, $address);
                    });
            });
    }

    private function associateOccupancy(PersonApplicant $applicant, LixiDataTransferObject $address)
    {
        Resources::getModel('occupancies')
            ->fill($address->toNodifi())
            ->application()->associate($this->getApplication()->getKey())
            ->person()->associate($this->getFamResource($applicant->uniqueID))
            ->address()->associate($this->getFamResource($address->x_ResidentialAddress))
            ->save();
    }
}
