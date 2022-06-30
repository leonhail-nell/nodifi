<?php

namespace App\Nodifi\Lixi;

use App\Models\Application\Application;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Lixi\Actions\AssociateCompanyApplicantIncome;
use App\Nodifi\Lixi\Actions\AssociateCompanyApplicants;
use App\Nodifi\Lixi\Actions\AssociateLiabilities;
use App\Nodifi\Lixi\Actions\AssociateLivingExpenses;
use App\Nodifi\Lixi\Actions\AssociateLoan;
use App\Nodifi\Lixi\Actions\AssociateNonRealEstateAssets;
use App\Nodifi\Lixi\Actions\AssociateOccupancies;
use App\Nodifi\Lixi\Actions\AssociateOtherCommitments;
use App\Nodifi\Lixi\Actions\AssociatePersonApplicantIncome;
use App\Nodifi\Lixi\Actions\AssociatePersonApplicants;
use App\Nodifi\Lixi\Actions\AssociateRealEstateAssets;
use App\Nodifi\Lixi\Actions\AssociateRealEstateIncome;
use App\Nodifi\Lixi\Actions\AssociateResources;
use App\Nodifi\Lixi\Actions\AssociatesCalculation;
use App\Nodifi\Lixi\Actions\AssociateTrustApplicants;
use App\Nodifi\Lixi\Actions\BroadcastsCreation;
use App\Nodifi\Lixi\Actions\CreateApplication;
use App\User;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\App;

class TransformLixi
{
    use Makeable;

    protected LixiTraveler $traveler;

    public function __construct(LixiPackage $package, User $user)
    {
        $this->traveler = LixiTraveler::make()->setLixiPackage($package)->setUser($user);
    }

    public function toNodifi(): Application
    {
        return App::make(Pipeline::class)
            ->send($this->traveler)
            ->through([
                CreateApplication::class,
                AssociateLoan::class,
                AssociateResources::class,
                AssociatePersonApplicants::class,
                AssociateCompanyApplicants::class,
                AssociateTrustApplicants::class,
                AssociateNonRealEstateAssets::class,
                AssociateRealEstateAssets::class,
                AssociateRealEstateIncome::class,
                AssociatePersonApplicantIncome::class,
                AssociateCompanyApplicantIncome::class,
                AssociateLivingExpenses::class,
                AssociateOtherCommitments::class,
                AssociateOccupancies::class,
                AssociateLiabilities::class,
                BroadcastsCreation::class,
                AssociatesCalculation::class,
            ])
            ->thenReturn()->getApplication();
    }
}
