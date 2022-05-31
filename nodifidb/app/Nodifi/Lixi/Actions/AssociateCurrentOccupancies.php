<?php

namespace App\Nodifi\Lixi\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

class AssociateCurrentOccupancies extends LixiAction
{
    public function execute(): void
    {
        collect($this->getPackage()->application()->personApplicant)
            ->whereKeyExists('contact.currentAddress')
            ->reject(fn (PersonApplicant $applicant) => blank($applicant->uniqueID))
            ->reject(fn (PersonApplicant $applicant) => blank($applicant->contact->currentAddress->x_ResidentialAddress))
            ->each(function (PersonApplicant $applicant) {
                Resources::getModel('occupancies')
                    ->fill($applicant->contact->currentAddress->toNodifi())
                    ->application()->associate($this->getApplication())
                    ->person()->associate(Resources::getModel('people')->forceFill([
                        'id' => $this->getFamResource($applicant->uniqueID),
                    ]))
                    ->address()->associate(Resources::getModel('addresses')->forceFill([
                        'id' => $this->getFamResource($applicant->contact->currentAddress->x_ResidentialAddress),
                    ]))->save();
            });
    }
}
