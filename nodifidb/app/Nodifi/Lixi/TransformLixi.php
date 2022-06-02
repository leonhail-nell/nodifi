<?php

namespace App\Nodifi\Lixi;

use App\Events\Application\Created;
use App\Models\Application\Application;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Lixi\Actions\AssociateCompanyApplicantIncome;
use App\Nodifi\Lixi\Actions\AssociateCurrentOccupancies;
use App\Nodifi\Lixi\Actions\AssociateLivingExpenses;
use App\Nodifi\Lixi\Actions\AssociateLoan;
use App\Nodifi\Lixi\Actions\AssociateNonRealEstateAssets;
use App\Nodifi\Lixi\Actions\AssociatePersonApplicantIncome;
use App\Nodifi\Lixi\Actions\AssociatePersonApplicants;
use App\Nodifi\Lixi\Actions\AssociateRealEstateAssets;
use App\Nodifi\Lixi\Actions\AssociateRealEstateIncome;
use App\Nodifi\Lixi\Actions\AssociateResources;
use App\Nodifi\Lixi\Actions\AssociatesCalculation;
use App\Nodifi\Lixi\Actions\CreateApplication;
use App\User;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Event;

class TransformLixi
{
    use Makeable;

    protected LixiPackage $package;

    protected User $user;

    public function __construct(LixiPackage $package, User $user)
    {
        $this->package = $package;
        $this->user = $user;
    }

    public function toNodifi(): Application
    {
        return App::make(Pipeline::class)
            ->send(LixiTraveler::make()->setLixiPackage($this->package)->setUser($this->user))
            ->through([
                CreateApplication::class,
                AssociateLoan::class,
                AssociateResources::class,
                AssociatePersonApplicants::class,
                AssociateNonRealEstateAssets::class,
                AssociateRealEstateAssets::class,
                AssociateRealEstateIncome::class,
                AssociatePersonApplicantIncome::class,
                AssociateCompanyApplicantIncome::class,
                AssociateLivingExpenses::class,
                AssociateCurrentOccupancies::class,
                AssociatesCalculation::class,
            ])
            ->then(function (LixiTraveler $traveler) {
                Event::dispatch(new Created($traveler->getApplication(), []));

                return $traveler->getApplication();
            });
    }
}
