<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Models\Application\Trust;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\Beneficiary as TrustBeneficiary;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\Trustee;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

class HydrateRoleTree extends LixiAction
{
    public function execute(): void
    {
        $this->hydrateCompanyApplicants();
        $this->hydrateTrustApplicants();
    }

    private function hydrateCompanyApplicants(): void
    {
        collect($this->getPackage()->application()->companyApplicant)
            ->each(function (CompanyApplicant $applicant) {
                $business = Business::findOrFail($this->getFamResource($applicant->uniqueID));

                collect($applicant->director)->each(function (CompanyApplicant\Director $director) use ($business) {
                    if (is_null($entity = $this->getRelatedEntity($director->x_Director))) {
                        return;
                    }

                    $director = $this->ensureRelatedEntityExists($entity);

                    AddApplicationPart::make($this->getApplication())
                        ->add($director)
                        ->as(Part::director())
                        ->withPriority(null)
                        ->to($business)
                        ->save();
                });

                collect($applicant->shareholder)->each(
                    fn (CompanyApplicant\Shareholder $shareholder) => $this->addBeneficialOwner($shareholder, $business)
                );
            });
    }

    private function hydrateTrustApplicants(): void
    {
        collect($this->getPackage()->application()->trustApplicant)
            ->each(function (TrustApplicant $applicant) {
                $trust = Trust::findOrFail($this->getFamResource($applicant->uniqueID));

                collect($applicant->beneficiary)->each(
                    fn (TrustBeneficiary $beneficiary) => $this->addBeneficialOwner($beneficiary, $trust)
                );

                collect($applicant->trustee)->each(function (Trustee $trustee) use ($trust) {
                    if (is_null($entity = $this->getRelatedEntity($trustee->x_Trustee))) {
                        return;
                    }

                    $child = $this->ensureRelatedEntityExists($entity);

                    AddApplicationPart::make($this->getApplication())
                        ->add($child)
                        ->to($trust)
                        ->as(Part::trustee())
                        ->withPriority(null)
                        ->save();
                });
            });
    }

    /**
     * Attach a beneficiary to the parent on the application role tree.
     *
     * While the parent could be a Person for type-safety, the reality is that a
     * resolved related entity that is a Person will never have a shareholder
     * or beneficiary related to them, so this state should be unreachable.
     */
    private function addBeneficialOwner(
        CompanyApplicant\Shareholder|RelatedCompany\Shareholder|RelatedCompany\Beneficiary|TrustBeneficiary $beneficiary,
        Trust|Business|Person $parent,
    ): void {
        // We consider shareholders and trust beneficiaries both to be beneficial owners
        $entity = $this->getRelatedEntity(match (true) {
            $beneficiary instanceof CompanyApplicant\Shareholder,
            $beneficiary instanceof RelatedCompany\Shareholder => $beneficiary->x_Shareholder,
            $beneficiary instanceof TrustBeneficiary,
            $beneficiary instanceof RelatedCompany\Beneficiary => $beneficiary->x_Beneficiary,
        });

        if (is_null($entity)) {
            return;
        }

        AddApplicationPart::make($this->getApplication())
            ->add($child = $this->ensureRelatedEntityExists($entity))
            ->as(Part::beneficialOwner())
            ->withPriority(null)
            ->to($parent)
            ->save();

        collect($entity->shareholder ?? [])->each(
            fn (RelatedCompany\Shareholder $shareholder) => $this->addBeneficialOwner($shareholder, $child)
        );

        collect($entity->beneficiary ?? [])->each(
            fn (RelatedCompany\Beneficiary $beneficiary) => $this->addBeneficialOwner($beneficiary, $child)
        );
    }
}
