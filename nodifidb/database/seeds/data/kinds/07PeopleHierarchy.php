<?php

$modelClass = App\Http\Helpers\ClassHelpers::getModelClass('people');

return array([
    'record_type' => (new $modelClass)->getTable(),
    'name' => class_basename($modelClass),
    'children' => array(
        ['name' => 'Individual'],
    )
]);