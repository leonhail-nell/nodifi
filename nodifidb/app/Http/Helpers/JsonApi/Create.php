<?php

namespace App\Http\Helpers\JsonApi;

use App\Http\Controllers\Controller;
use App\Http\Helpers\GroupTenantHelpers;
use App\Models\Application\Group;
use Doctrine\Common\Inflector\Inflector;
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
    private $group;
    protected $modelBag;

    public function __construct($model, $userId, $inputs)
    {

        $this->modelBag      = Config::get('models.tenants');
        $this->userId        = $userId;
        $this->model         = $model;
        $this->attributes    = isset($inputs['data']['attributes']) && (is_object($inputs['data']['attributes']) || is_array($inputs['data']['attributes'])) ? $inputs['data']['attributes'] : [];
        $this->relationships = isset($inputs['data']['relationships']) && (is_object($inputs['data']['relationships']) || is_array($inputs['data']['relationships'])) ? $inputs['data']['relationships'] : [];
        // group tenant
        $gtHelper      = new GroupTenantHelpers();
        $this->group = $gtHelper->getGroup();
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


    private function createRelationships($parentModel, $fkColumn)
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
        $model              = $this->create();

        if (count($this->relationships) > 0) {
            $model = $this->createRelationships($model, $foreign_key_column);
        }

        if($this->group instanceof Group) {
            $model = $this->addGroupToModel($model);
        }

        return $model;
    }

    private function addGroupToModel($model)
    {
        if(method_exists($model, 'groups')) {
            $model->groups()->save($this->group);
            $model->save();
        } elseif(method_exists($model, 'group')) {
            $model->group()->associate($this->group);
            $model->save();
        }

        return $model;
    }
}
