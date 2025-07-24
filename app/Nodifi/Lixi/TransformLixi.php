<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi;

use App\Models\Application\Application;
use App\Models\Application\ReferralHub;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Lixi\Actions\AssociateAddresses;
use App\Nodifi\Lixi\Actions\AssociateApplicationQuote;
use App\Nodifi\Lixi\Actions\AssociateAttachments;
use App\Nodifi\Lixi\Actions\AssociateCommercialLendingApplication;
use App\Nodifi\Lixi\Actions\AssociateCompanyApplicantIncome;
use App\Nodifi\Lixi\Actions\AssociateCompanyApplicants;
use App\Nodifi\Lixi\Actions\AssociateCreditReports;
use App\Nodifi\Lixi\Actions\AssociateDefaultPerson;
use App\Nodifi\Lixi\Actions\AssociateLead;
use App\Nodifi\Lixi\Actions\AssociateLiabilities;
use App\Nodifi\Lixi\Actions\AssociateLivingExpenses;
use App\Nodifi\Lixi\Actions\AssociateLoan;
use App\Nodifi\Lixi\Actions\AssociateNonRealEstateAssets;
use App\Nodifi\Lixi\Actions\AssociateOccupancies;
use App\Nodifi\Lixi\Actions\AssociateOtherCommitments;
use App\Nodifi\Lixi\Actions\AssociateOtherIncome;
use App\Nodifi\Lixi\Actions\AssociatePersonApplicantIncome;
use App\Nodifi\Lixi\Actions\AssociatePersonApplicants;
use App\Nodifi\Lixi\Actions\AssociatePreferencesAndPriorities;
use App\Nodifi\Lixi\Actions\AssociateRealEstateAssets;
use App\Nodifi\Lixi\Actions\AssociateRealEstateIncome;
use App\Nodifi\Lixi\Actions\AssociatesCalculation;
use App\Nodifi\Lixi\Actions\AssociateSecurities;
use App\Nodifi\Lixi\Actions\AssociateTrustApplicants;
use App\Nodifi\Lixi\Actions\BroadcastsCreation;
use App\Nodifi\Lixi\Actions\CreateApplication;
use App\Nodifi\Lixi\Actions\HydrateRoleTree;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\App;

/**
 * @method static \App\Nodifi\Lixi\TransformLixi make(\App\Nodifi\Lixi\LixiPackage $package, \App\Models\Application\ReferralHub|null $referralHub = null, \App\Nodifi\Enum\Values\Form|null $referralType = null, int|null $groupId = null, int|null $ownerId = null)
 */
class TransformLixi
{
    use Makeable;

    protected LixiTraveler $traveler;

    public function __construct(
        LixiPackage $package,
        ?ReferralHub $referralHub = null,
        ?Form $referralType = null,
        ?int $groupId = null,
        ?int $ownerId = null,
    ) {
        $this->traveler = LixiTraveler::make()
            ->setLixiPackage($package)
            ->setReferralHub($referralHub)
            ->setReferralType($referralType ?? Form::myCrmTickFlick())
            ->setOwner($ownerId)
            ->setGroup($groupId);
    }

    public function toNodifi(): Application
    {
        return App::make(Pipeline::class)
            ->send($this->traveler)
            ->through([
                CreateApplication::class,
                AssociateLead::class,
                AssociateLoan::class,
                AssociatePreferencesAndPriorities::class,
                AssociateAddresses::class,
                AssociatePersonApplicants::class,
                AssociateCompanyApplicants::class,
                AssociateTrustApplicants::class,
                AssociateDefaultPerson::class,
                HydrateRoleTree::class,
                AssociateCreditReports::class,
                AssociateCommercialLendingApplication::class,
                AssociateNonRealEstateAssets::class,
                AssociateRealEstateAssets::class,
                AssociateRealEstateIncome::class,
                AssociateSecurities::class,
                AssociatePersonApplicantIncome::class,
                AssociateCompanyApplicantIncome::class,
                AssociateOtherIncome::class,
                AssociateLivingExpenses::class,
                AssociateOtherCommitments::class,
                AssociateOccupancies::class,
                AssociateLiabilities::class,
                AssociateApplicationQuote::class,
                BroadcastsCreation::class,
                AssociatesCalculation::class,
                AssociateAttachments::class,
            ])
            ->thenReturn()->getApplication();
    }
}
