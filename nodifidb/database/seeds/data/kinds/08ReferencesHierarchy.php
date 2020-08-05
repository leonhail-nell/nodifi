<?php

$models = config('models.tenants');
$name = 'references';
$modelClass = null;

foreach ($models as $model) {
    if(($name == $model['name'])){
        $modelClass = $model['class'];
        break;
    }
}

return array([
    'record_type' => (new $modelClass)->getTable(),
    'name' => class_basename($modelClass),
    'children' => array(
        ['name' => 'Accountant'],
        ['name' => 'Business'],
        ['name' => 'Landlord'],
        ['name' => 'Personal'],
    )
]);