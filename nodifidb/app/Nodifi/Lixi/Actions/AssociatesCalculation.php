<?php

namespace App\Nodifi\Lixi\Actions;

use App\Nodifi\Service;
use App\Nodifi\Services\CalculateService;

class AssociatesCalculation extends LixiAction
{
    public function execute(): void
    {
        Service::$routeName = 'calculate';

        (new CalculateService([
            'data' => [
                'application-id' => $this->getApplication()->getKey(),
            ],
        ], false))->run();
    }
}
