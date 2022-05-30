<?php

namespace App\Nodifi\Lixi\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;

class CreateApplication extends LixiAction
{
    public function execute(): void
    {
        $application = tap(Resources::getModel('applications'), function (Application $application) {
            $application->owner()->associate($this->getUser());
            $application->group()->associate($this->getUser()->groups()->first());

            $application->save();
        });

        $this->setApplication($application);
    }
}
