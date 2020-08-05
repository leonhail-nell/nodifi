<?php

namespace App\Http\Helpers;

class ClassHelpers
{

    public function getProperties($class)
    {
        $reference = new \ReflectionClass($class);
        $props     = array_filter($reference->getProperties(), function ($props) use ($class) {
            return $props->class == $class;
        });
        return $props;
    }
    
    public function getModelClass($name)
    {
        $models = config('models.tenants');
        $modelClass = null;

        foreach ($models as $model) {
            if(($name == $model['name'])){
                $modelClass = $model['class'];
                break;
            }
        }
        
        return $modelClass;
    }
}
