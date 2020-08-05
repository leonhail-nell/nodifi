<?php

use App\Http\Helpers\ClassHelpers as ClassHelpers;

$modelClass = ClassHelpers::getModelName('people');

return array([
    'record_type' => (new $modelClass)->getTable(),
    'name' => class_basename($modelClass),
    'children' => array(
        ['name' => 'Individual'],
    )
]);