<?php

namespace App\Http\Controllers;

use http\Env\Request;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Helpers\Response\Format\JsonApi\Response as JsonApiResponse;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    protected $jsonApi;

    public function __construct()
    {
        $this->jsonApi = new JsonApiResponse();
    }

    protected function mapInputToModelFields($model, $input)
    {
        foreach ($input as $k => $v) {
            $model->$k = $v;
        }
        return $model;
    }
}
