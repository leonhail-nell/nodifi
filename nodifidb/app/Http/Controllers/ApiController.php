<?php

namespace App\Http\Controllers;

use App\Http\Helpers\Business\RuleReader\AuthScope;
use App\Http\Helpers\Response\Format\JsonApi\Response as JsonApiResponse;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class ApiController extends Controller
{
    protected $jsonApi;

    public function __construct()
    {
        $this->jsonApi = new JsonApiResponse();
        // Filter EP's authentication scope | set middleware(s) to use
        $authScope = new AuthScope();
        $this->middleware($authScope->middlewares());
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
