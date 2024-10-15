<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Box\Box;
use App\Models\Application\Application;

class GetBoxTokenForApplication
{
    public function __construct(
        private Box $boxClient,
    ) {}

    public function __invoke(Application $application, array $boxScopes = [])
    {
        $folderId = (string) $application->box?->folder;

        if (! $folderId) {
            return null;
        }

        return $this->boxClient->scopedToken($folderId, $boxScopes);
    }
}
