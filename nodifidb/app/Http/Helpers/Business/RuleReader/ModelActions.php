<?php

namespace App\Http\Helpers\Business\RuleReader;

use Doctrine\Common\Inflector\Inflector;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Config;

class ModelActions
{
    protected $actor;

    protected $target;

    protected $ruleBag;

    protected $actorFields;

    protected $referenceFields;

    //
    protected $attributes;

    protected $relationships;

    public function init($ruleBag, Model $actor)
    {
        $this->actor = $actor;
        $this->ruleBag = $ruleBag ?: [];

        $this->attributes = isset(request()->all()['data']['attributes']) ? request()->all()['data']['attributes'] : [];
        $this->relationships = isset(request()->all()['data']['relationships']) ? request()->all()['data']['relationships'] : [];

        return $this;
    }

    public function allow()
    {
        $rules = $this->mergeApplicableRules($this->getApplicableRules());

        return $this->validateRules($rules);
    }

    private function validateRules($rules)
    {
        foreach ($rules as $k => $v) {
            if (strpos($k, '_r_') !== false) {
                $kBag = explode('_r_', $k);
                $relationship = Inflector::pluralize($kBag[0]);
                $relationshipField = $kBag[1];
                // TODO: make helper to determine if the user is a tenant level or central level
                $configModel = Config::get('models.tenants.'.$relationship.'.class');

                if (isset($this->relationships[$relationship]) || isset($this->relationships[Inflector::singularize($relationship)])) {
                    if (isset($this->relationships[Inflector::pluralize($relationship)])) {
                        $rel = Inflector::pluralize($relationship);
                    } else {
                        $rel = Inflector::singularize($relationship);
                    }

                    if ($this->isAssoc($this->relationships[$rel]['data'])) {
                        $toFind = $this->relationships[$rel]['data']['id'];
                    } else {
                        $toFind = $this->relationships[$rel]['data'][0]['id'];
                    }

                    if (isset($configModel::find($toFind)->$relationshipField)) {
                        $fieldValue = $configModel::find($toFind)->$relationshipField;
                        if (! in_array($fieldValue, $v)) {
                            return false;
                        }
                    } else {
                        return false;
                    }
                } else {
                    return false;
                }
            } else {
                if (isset($this->attributes[$k])) {
                    if (! in_array($this->attributes[$k], $v)) {
                        return false;
                    }
                } else {
                    return false;
                }
            }
        }

        return true;
    }

    private function isAssoc(array $arr)
    {
        if ([] === $arr) {
            return false;
        }

        return array_keys($arr) !== range(0, count($arr) - 1);
    }

    private function mergeApplicableRules($applicableRules)
    {
        $rules = [];

        foreach ($applicableRules as $ar) {
            $arBag = explode('=', $ar);
            $arValues = explode(',', $arBag[1]);
            foreach ($arValues as $av) {
                $rules[$arBag[0]][] = $av;
            }
        }

        return $rules;
    }

    private function getApplicableRules()
    {
        $applicableRules = [];

        foreach ($this->ruleBag as $k => $v) {
            if ($this->isActorRuleFieldQualified($k)) {
                $applicableRules[] = $v;
            }
        }

        return $applicableRules;
    }

    private function isActorRuleFieldQualified($actorRuleField)
    {
        $arfBag = explode('=', $actorRuleField);
        $field = $arfBag[0];
        switch ($field) {
            case '*':
                return true;
                break;
            default:
                $value = $arfBag[1];
                if (strpos($field, '_r_') !== false) {
                    $fieldBag = explode('_r_', $field);
                    $relationship = $fieldBag[0];
                    $relationshipField = $fieldBag[1];

                    return data_get($this->actor->$relationship, $relationshipField) == $value;
                }

                return $this->actor->$field == $value;
                break;
        }
    }
}
