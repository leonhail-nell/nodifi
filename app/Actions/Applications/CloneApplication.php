<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Models\Application\Application;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Services\AppCloneService;

class CloneApplication
{
    use Makeable;

    public function __invoke(Application $application): Application
    {
        AppCloneService::$routeName = 'clone';
        $serviceObject = tap(new AppCloneService([
            'data' => [
                'source-application-id' => $application->id,
            ],
        ], false))->run();

        return Application::findOrFail(data_get($serviceObject, 'responseData.data.clone-application-id'));
    }
}
