<?php

namespace Tests\Fakes\Nodifi\Assisters;

use App\Nodifi\Service;
use Illuminate\Support\Facades\Log;

class MappingService extends Service
{
    protected $name = 'mapping';

    public bool $success;

    public function __construct($data, $success = true)
    {
        Log::info('It uses the FakeMappingService');

        parent::__construct($data);

        $this->success = $success;
    }

    protected function runService()
    {
        Log::info('It uses the FakeMappingService runService');
        return "runService";
    }

    public function runProcess()
    {
        Log::info('It uses the FakeMappingService runProcess');
        return "runProcess";
       
    }

}
