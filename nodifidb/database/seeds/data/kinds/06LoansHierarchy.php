<?php

$models = config('models.tenants');
$name = 'loans';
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
        ['name' => 'Company'],
        ['name' => 'Partnership'],
        ['name' => 'Trust'],
        ['name' => 'Individual'],
        ['name' => 'Sole Trader'],
    )
]);