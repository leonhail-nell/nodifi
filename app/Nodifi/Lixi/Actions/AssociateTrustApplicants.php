<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Models\Application\Business;
use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;

class AssociateTrustApplicants extends LixiAction
{
    public function execute(): void
    {
        collect($this->getPackage()->application()->trustApplicant)
            ->reject(fn (UniquelyIdentifiable $r) => blank($r->identifier()))
            ->reject(fn (UniquelyIdentifiable $r) => $this->hasFamResource($r->identifier()))
            ->each(function (TrustApplicant $applicant) {
                $this->setFamResource(
                    $applicant->identifier(),
                    $this->getApplication()->businesses()->save(
                        Business::make()->forceFill($applicant->toNodifi())
                    )->getKey()
                );
            });
    }
}
