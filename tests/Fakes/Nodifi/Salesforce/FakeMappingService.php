<?php

namespace Tests\Fakes\Nodifi\Salesforce;

use App\Models\Application\Mapping;
use App\Nodifi\Services\MappingService;

class FakeMappingService extends MappingService
{
    public function runProcess()
    {
        Mapping::query()
            ->whereIn('id', $this->data('data.1') ?: [])
            ->get()
            ->each(function (Mapping $mapping) {
                $this->createOrUpdate($this->data('data.0'), $mapping, json_encode([
                    'FirstName' => 'This is a Joy Test',
                    'LastName' => 'PGATEST',
                    'MobilePhone' => '0484371494',
                    'Email' => 'joy.tapar@test.com',
                    'Lead_Loan_Amount__c' => 32000,
                ]));
            });
    }

    protected function runService()
    {
    }
}
