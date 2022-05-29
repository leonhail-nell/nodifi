<?php

namespace App\Nodifi\Lixi\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Nodifi\Lixi\LixiTraveler;

class CreateApplication
{
    public function __invoke(LixiTraveler $traveler, callable $next)
    {
        $application = tap(Resources::getModel('applications'), function (Application $application) use ($traveler) {
            $application->owner()->associate($traveler->getUser());
            $application->group()->associate($traveler->getUser()->groups()->first());

            $application->save();
        });

        $traveler->setApplication($application);

        return $next($traveler);
    }
}
