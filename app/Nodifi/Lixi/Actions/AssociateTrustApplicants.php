<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\ApplicationForms\RoleTree\Events\BusinessAddedToRoleTree;
use App\Enums\YesNo;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

class AssociateTrustApplicants extends LixiAction
{
    public function execute(): void
    {
        if (empty($this->getPackage()->application()->trustApplicant)) {
            return;
        }

        collect($this->getPackage()->application()->trustApplicant)
            ->reject(fn (UniquelyIdentifiable $r) => blank($r->identifier()))
            ->reject(fn (UniquelyIdentifiable $r) => $this->hasFamResource($r->identifier()))
            ->each(function (TrustApplicant $applicant, int $key) {
                $this->setFamResource(
                    $applicant->identifier(),
                    ($trust = $this->getApplication()->businesses()->create($applicant->toNodifi()))->getKey()
                );

                $part = AddApplicationPart::make($this->getApplication())
                    ->add($trust)
                    ->toLoan()
                    ->as(Kinds\Part::applicant())
                    ->withPriority($key + 1)
                    ->save();

                BusinessAddedToRoleTree::dispatch($this->getApplication(), $part);
            });

        $this->getApplication()->loan?->forceFill([
            'kind_id' => Kinds\Loan::trust(),
            'finance_for_business_purposes' => YesNo::Yes->value,
        ])->save();
    }
}
