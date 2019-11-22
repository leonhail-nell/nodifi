<?php

namespace App\Http\Helpers\JsonApi;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;

class Update extends Controller
{

    private $model;
    private $type;
    private $attributes;
    private $relationships;
    private $userId;
    protected $modelBag;
    protected $recordId;

    public function __construct($model, $userId, $inputs, $recordId)
    {
        $this->recordId      = $recordId;
        $this->modelBag      = Config::get('jsonapi.models');
        $this->userId        = $userId;
        $this->model         = $model;
        $this->attributes    = isset($inputs['data']['attributes']) && (is_object($inputs['data']['attributes']) || is_array($inputs['data']['attributes'])) ? $inputs['data']['attributes'] : [];
        $this->relationships = isset($inputs['data']['relationships']) && (is_object($inputs['data']['relationships']) || is_array($inputs['data']['relationships'])) ? $inputs['data']['relationships'] : [];
    }

    private function update()
    {
        $model = $this->model::find($this->recordId);
        $model = $this->mapInputToModelFields($model, $this->attributes);

        if (Schema::hasColumn($model->getTable(), 'user_id')) {
            $model->user_id = $this->userId;
        }

        $model->update();

        return $model;
    }

    private function createRelationships($id, $fkColumn)
    {
        foreach ($this->relationships as $k => $vals) {
            if (array_key_exists($k, $this->modelBag)) {
                foreach ($vals as $v) {
                    $v[$fkColumn] = $id;
                    $model        = new $this->modelBag[$k];
                    $model        = $this->mapInputToModelFields($model, $v);
                    $model->save();
                }
            }
        }
    }

    public function make()
    {
        $foreign_key_column = $this->model::FOREIGN_KEY_NAME;
        $model              = $this->update();

        if (count($this->relationships) > 0) {
            $this->createRelationships($model->id, $foreign_key_column);
        }

        return $model;
    }
}
