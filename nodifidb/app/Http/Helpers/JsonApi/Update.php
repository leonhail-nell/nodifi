<?php

namespace App\Http\Helpers\JsonApi;

use App\Http\Controllers\ApiController;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Doctrine\Common\Inflector\Inflector;

class Update extends ApiController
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
        $this->modelBag      = Config::get('models.tenants');
        $this->userId        = $userId;
        $this->model         = $model;
        $this->attributes    = isset($inputs['data']['attributes']) && (is_object($inputs['data']['attributes']) || is_array($inputs['data']['attributes'])) ? $inputs['data']['attributes'] : [];
        $this->relationships = isset($inputs['data']['relationships']) && (is_object($inputs['data']['relationships']) || is_array($inputs['data']['relationships'])) ? $inputs['data']['relationships'] : [];
    }

    private function update()
    {
        $model = $this->model::find($this->recordId);
        $model = $this->mapInputToModelFields($model, $this->attributes);

        $model->update();

        return $model;
    }

    private function updateRelationships($parentModel, $fkColumn)
    {
        foreach ($this->relationships as $k => $vals) {
            if (array_key_exists($k, $this->modelBag)) {
                foreach ($vals as $v) {
                    if ( ! isset($v['id'])) {
                        $v[$fkColumn] = $parentModel->id;
                        $model        = new $this->modelBag[$k];
                        $model        = $this->mapInputToModelFields($model, $v);
                        $model->save();
                    } else {
                        if (method_exists($parentModel, $v['type'])) {
                            $relationship = $v['type'];
                            $parentModel  = $this->saveRelationship($parentModel, $relationship, $v['id'], 'save');
                        } elseif (method_exists($parentModel, Inflector::singularize($v['type']))) {
                            $relationship = Inflector::singularize($v['type']);
                            $parentModel  = $this->saveRelationship($parentModel, $relationship, $v['id'], 'associate');
                        }
                    }
                }
            }
        }

        return $parentModel;
    }

    private function saveRelationship($parentModel, $relationship, $id, $method)
    {
        $relModel = new $this->modelBag[Inflector::pluralize($relationship)];
        $parentModel->$relationship()->$method($relModel->where('id', $id)->first());
        $parentModel->save();

        return $parentModel;
    }

    public function make()
    {
        $foreign_key_column = $this->model::FOREIGN_KEY_NAME;
        $model              = $this->update();

        if (count($this->relationships) > 0) {
            $model = $this->updateRelationships($model, $foreign_key_column);
        }

        return $model;
    }
}
