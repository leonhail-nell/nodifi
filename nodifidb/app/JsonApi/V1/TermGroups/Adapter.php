<?php

namespace App\JsonApi\V1\TermGroups;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'term-groups';

    protected function creating($record)
    {
        $this->setSourceToApi($record);
    }

    private function setSourceToApi($record)
    {
        $record->source = 'api';
        $record->save();
    }

    protected function terms()
    {
        return $this->hasMany();
    }
}
