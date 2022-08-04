<?php

namespace Tests\Fakes\Nodifi\Salesforce;

use App\Models\Application\Mapping;
use App\Nodifi\Services\MappingService;

class FakeMappingService extends MappingService
{
    public function __construct($data)
    {
        parent::__construct($data); 
    }

    public function runProcess()
    {
        $mappings = Mapping::whereIn('id', $this->data('data.1'))->get();

        foreach ($mappings as $mapping) {

            $jsonData = json_encode([
                'FirstName' => 'This is Joy Test',
                'LastName' => 'PGATEST',
            ]);

            $this->createOrUpdate($this->data('data.0'), $mapping, $jsonData);
        }
    }

    protected function runService()
    {
    }
}
