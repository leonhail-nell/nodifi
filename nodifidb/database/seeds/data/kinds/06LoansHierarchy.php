<?php

$modelClass = App\Http\Helpers\ClassHelpers::getModelClass('loans');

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