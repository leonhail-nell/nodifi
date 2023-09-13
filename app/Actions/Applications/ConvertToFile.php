<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Models\Application\Application;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Services\MakeFileService;

class ConvertToFile
{
    use Makeable;

    public function __invoke(Application $application): string
    {
        MakeFileService::$routeName = 'make-file';
        $serviceObject = tap(new MakeFileService([
            'data' => [
                'application-id' => $application->id,
                'file' => 'application-pdf',
            ],
        ], false))->run();

        return data_get($serviceObject, 'responseData.file-path', '');
    }
}
