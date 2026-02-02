<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\ApplicationForms\RoleTree\Events\BusinessAddedToRoleTree;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Models\Application\Trust;
use App\Nodifi\Contracts\ReferencesEntity;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Guarantor;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

class HydrateRoleTree extends LixiAction
{
    public function execute(): void
    {
        $this->hydrateCompanyApplicants();
        $this->hydrateTrustApplicants();
        $this->hydrateLoanGuarantors();
    }

    private function hydrateCompanyApplicants(): void
    {
        collect($this->getPackage()->application()->companyApplicant)
            ->each(function (CompanyApplicant $applicant) {
                $business = Business::findOrFail($this->getFamResource($applicant->uniqueID));

                collect($applicant->partner)->each(
                    fn (ReferencesEntity $partner) => $this->addRelatedPart($partner, $business, Part::partner())
                );

                collect($applicant->director)->each(
                    fn (ReferencesEntity $director) => $this->addRelatedPart($director, $business, Part::director())
                );

                collect($applicant->shareholder)->each(
                    fn (ReferencesEntity $shareholder) => $this->addRelatedPart($shareholder, $business)
                );
            });
    }

    private function hydrateLoanGuarantors(): void
    {
        if (($applicant = $this->getPackage()->applicant()) instanceof PersonApplicant) {
            return;
        }

        $business = Business::findOrFail($this->getFamResource($applicant->identifier()));

        collect($this->getPackage()->loanDetails()->guarantor)
            ->each(fn (Guarantor $guarantor) => $this->addRelatedPart($guarantor, $business, Part::guarantor()));
    }

    private function hydrateTrustApplicants(): void
    {
        collect($this->getPackage()->application()->trustApplicant)
            ->each(function (TrustApplicant $applicant) {
                $trust = Trust::findOrFail($this->getFamResource($applicant->uniqueID));

                collect($applicant->beneficiary)->each(
                    fn (ReferencesEntity $beneficiary) => $this->addRelatedPart($beneficiary, $trust)
                );

                collect($applicant->trustee)->each(
                    fn (ReferencesEntity $trustee) => $this->addRelatedPart($trustee, $trust, Part::trustee())
                );
            });
    }

    /**
     * Attach a beneficiary to the parent on the application role tree.
     *
     * While the parent could be a Person for type-safety, the reality is that a
     * resolved related entity that is a Person will never have a shareholder
     * or beneficiary related to them, so this state should be unreachable.
     */
    private function addRelatedPart(
        ReferencesEntity $entity,
        Trust|Business|Person $parent,
        Part $part = new Part('Beneficial Owner'),
    ): void {
        $related = $this->getRelatedEntity($entity->reference());

        if (is_null($related) || ($related instanceof RelatedCompany && $related->isSoleTrader())) {
            return;
        }

        $child = $this->ensureRelatedEntityExists($related);

        $part = AddApplicationPart::make($this->getApplication())
            ->add($child)
            ->as($part)
            ->withPriority(null)
            ->to($parent)
            ->save();

        if ($related instanceof RelatedCompany) {
            BusinessAddedToRoleTree::dispatch($this->getApplication(), $part);
        }

        collect($related->director ?? [])->each(
            fn (ReferencesEntity $director) => $this->addRelatedPart($director, $child, Part::director())
        );

        collect($related->partner ?? [])->each(
            fn (ReferencesEntity $entity) => $this->addRelatedPart($entity, $child, Part::partner())
        );

        collect($related->shareholder ?? [])->each(
            fn (ReferencesEntity $shareholder) => $this->addRelatedPart($shareholder, $child)
        );

        collect($related->beneficiary ?? [])->each(
            fn (ReferencesEntity $beneficiary) => $this->addRelatedPart($beneficiary, $child)
        );

        collect($related->trustee ?? [])->merge($related->trustees ?? [])->each(
            fn (ReferencesEntity $trustee) => $this->addRelatedPart($trustee, $child, Part::trustee())
        );
    }
}
