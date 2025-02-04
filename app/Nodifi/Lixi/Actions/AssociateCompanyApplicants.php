<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\ApplicationForms\RoleTree\Events\BusinessAddedToRoleTree;
use App\Enums\YesNo;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

class AssociateCompanyApplicants extends LixiAction
{
    public function execute(): void
    {
        if (empty($this->getPackage()->application()->companyApplicant)) {
            return;
        }

        collect($this->getPackage()->application()->companyApplicant)
            ->reject(fn (UniquelyIdentifiable $r) => blank($r->identifier()))
            ->reject(fn (UniquelyIdentifiable $r) => $this->hasFamResource($r->identifier()))
            ->each(function (CompanyApplicant $applicant, int $index) {
                $this->setFamResource(
                    $applicant->identifier(),
                    /** @var \App\Models\Application\Business $business */
                    ($business = $this->getApplication()->businesses()->create($applicant->toNodifi()))->getKey()
                );

                $part = AddApplicationPart::make($this->getApplication())
                    ->add($business)
                    ->toLoan()
                    ->as(Kinds\Part::applicant())
                    ->withPriority(++$index)
                    ->save();

                BusinessAddedToRoleTree::dispatch($this->getApplication(), $part);

                $this->associateAddresses($applicant, $business);
            });

        $this->getApplication()->loan?->forceFill([
            'kind_id' => Kinds\Loan::company(),
            'finance_for_business_purposes' => YesNo::Yes->value,
        ])->save();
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
