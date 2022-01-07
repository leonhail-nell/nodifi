<?php

namespace App\Nodifi\Services;

use App\Models\Application\Mapping;
use App\Models\Application\MappingResult;
use App\Nodifi\Service;

class MappingService extends Service
{
    protected $name = 'mapping';

    protected function runService()
    {
        $data = $this->data();
        $application = $data['record'];
        $paramValue = explode(',', $this->paramValue());
        $mapping_ids = str_replace(['[', ']'], '', $paramValue);

        $flowStatus = $application->getMostRecentFlowStatus();

        if ($flowStatus->completed == 1) {
            $this->map($application, $mapping_ids);
        } else {
            abort(400, 'Mapping Service cannot be run as the Application has not yet completed.');
        }
    }

    public function runProcess()
    {
        [$application, $mapping_ids] = $this->data();
        $this->map($application, $mapping_ids);
    }

    private function map($application, $mapping_ids)
    {
        $mappings = Mapping::whereIn('id', $mapping_ids)->get();

        foreach ($mappings as $mapping) {
            [$className, $method] = explode('@', $mapping['method']);
            $mappingClass = new $className($application->id);
            $jsonData = $mappingClass->$method();

            $this->createOrUpdate($application, $mapping, $jsonData);
        }
    }

    private function createOrUpdate($application, $mapping, $result)
    {
        $mapping_result = $application->mappingResults()->where('mapping_id', $mapping->id)->first();

        if (empty($mapping_result)) {
            $mapping_result = new MappingResult(['output' => $result]);
            $mapping_result->application()->associate($application);
            $mapping_result->mapping()->associate($mapping);
        } else {
            $mapping_result->output = $result;
        }

        $mapping_result->save();
    }
}
