<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;
use App\Nodifi\Services\CalculateService;
use App\Http\Helpers\JsonApi\Resources;

class InitDataService extends Service
{
    protected $name = 'init-data';

    protected function runService()
    {
        $this->setClassVars();
        $this->runCalculate();
    }

    private function setClassVars()
    {
        $this->app = $this->getApp();
        dd($this->app);
    }

    private function getApp()
    {
        return Resources::getClass('applications')::guid($this->data()['data']['input']['guid']);
    }

    private function runCalculate()
    {
        $calculate = new CalculateService(["data" => ["application-id" => $this->app->id]]);
        $calculate->runService();
    }
}
