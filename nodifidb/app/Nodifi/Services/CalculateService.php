<?php

namespace App\Nodifi\Services;

use App\Nodifi\CalculationEngine;
use App\Nodifi\Service;

class CalculateService extends Service
{
    protected $name = 'calculate';

    protected function runService()
    {
        $allowedResources = CalculationEngine::getCalculableResources();

        $data = $this->data();

        $resource = $data['resource'];
        $record   = $data['record'];

        if (!in_array($resource, $allowedResources)) return;

        CalculationEngine::calculateValuesInApplication($record);
    }
}