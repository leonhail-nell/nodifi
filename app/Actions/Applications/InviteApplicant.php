<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Models\Application\Application;
use App\Nodifi\Services\InviteApplicantService;

class InviteApplicant
{
    public function __invoke(Application $application, string $email): Application
    {
        InviteApplicantService::$routeName = 'invite';
        (new InviteApplicantService([
            'data' => [
                'application' => $application->guid,
                'email' => $email,
                'email-template' => 'tenant-default',
                'redirect-url' => getNodifiCloudUrl(($application->group->slug ?? 'default') . "/applications/invite-landing"),
            ],
        ], false))->run();

        return $application;
    }
}
