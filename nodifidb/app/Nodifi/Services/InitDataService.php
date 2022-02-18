<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;

class InitDataService extends Service
{
    protected $name = 'init-data';

    protected function runService()
    {
        $data = $this->data();
    }
}
