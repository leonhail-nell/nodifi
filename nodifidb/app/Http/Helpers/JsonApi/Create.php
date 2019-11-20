<?php

namespace App\Http\Helpers\JsonApi;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Create extends Controller
{

    private $model;
    private $type;
    private $attributes;
    private $relationships;
    private $userId;
    protected $modelBag;

    public function __construct($model, $userId, $inputs)
    {

        $this->modelBag      = Config::get('jsonapi.models');
        $this->userId        = $userId;
        $this->model         = $model;
        $this->attributes    = isset($inputs['data']['attributes']) && (is_object($inputs['data']['attributes']) || is_array($inputs['data']['attributes'])) ? $inputs['data']['attributes'] : [];
        $this->relationships = isset($inputs['data']['relationships']) && (is_object($inputs['data']['relationships']) || is_array($inputs['data']['relationships'])) ? $inputs['data']['relationships'] : [];
    }

    private function create()
    {
        $model = new $this->model;
        $model = $this->mapInputToModelFields($model, $this->attributes);


        // TODO: make helper for identifying and saving creator id

        if (Schema::hasColumn($model->getTable(), 'user_id')) {
            $model->user_id = $this->userId;
        }

        if (Schema::hasColumn($model->getTable(), 'created_by_user_id')) {
            $model->created_by_user_id = $this->userId;
        }

        $model->save();

        return $model;
    }


    private function createRelationships($id, $fkColumn)
    {
        foreach ($this->relationships as $k => $vals) {
            if (array_key_exists($k, $this->modelBag)) {
                foreach ($vals as $v) {
                    $v[$fkColumn] = $id;
                    $model = new $this->modelBag[$k];
                    $model = $this->mapInputToModelFields($model, $v);
                    $model->save();
                }
            }
        }
    }

    public function make()
    {
        $foreign_key_column = $this->model::FOREIGN_KEY_NAME;
        $model              = $this->create();

        if (count($this->relationships) > 0) {
            $this->createRelationships($model->id, $foreign_key_column);
        }

        return $model;
    }
}
