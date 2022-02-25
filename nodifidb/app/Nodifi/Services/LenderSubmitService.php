<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;

class LenderSubmitService extends Service
{
    protected $name = 'lender-submit';
    protected $allowedActions = ['update'];

    private const LENDERS_PATH = 'App\Nodifi\Lenders\\';

    protected function runService()
    {
        $data = $this->meta();

        if (! isset($data['lenders'])) {
            abort('400', 'No Lenders Attribute');
        }

        $lenderSelected = $data['lenders']['name'];

        [$logo, $lender, $class] = config('lenders.'.$lenderSelected);

        $lenderServiceFolder = self::LENDERS_PATH.str_replace(' ', '', $lender);

        //$lenderServiceClass = $lenderServiceFolder.'\\Application\\'.$assetType;
        $lenderServiceClass = $lenderServiceFolder.'\\'.$class;

        if (! class_exists($lenderServiceClass)) {
            return false;
        }

        $request = $this->data();
        $application = $request['record'];

        $lenderService = new $lenderServiceClass($application);

        return $lenderService->run();
    }
}
