<?php

namespace App\Http\Controllers;

use http\Env\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Helpers\Response\Format\JsonApi\Response as JsonApiResponse;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

class Controller extends BaseController
{

    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    protected $jsonApi;

    public function __construct()
    {
        $this->jsonApi = new JsonApiResponse();
    }

    protected function mapInputToModelFields(Model $model, $input)
    {
        $fields = Schema::getColumnListing($model->getTable());
        foreach ($input as $k => $v) {
            if (in_array($k, $fields)) {
                if($k == 'password') {
                    $model->$k = Hash::make($v);
                } else {
                    $model->$k = $v;
                }
            }
        }
        return $model;
    }
}
