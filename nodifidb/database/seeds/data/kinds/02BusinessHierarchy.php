<?php

use App\Http\Helpers\ClassHelpers as ClassHelpers;

$modelClass = ClassHelpers::getModelName('businesses');

return array([
    'record_type' => (new $modelClass)->getTable(),
    'name' => class_basename($modelClass),
    'children' => array(
        ['name' => 'Company'],
        ['name' => 'Partnership'],
        ['name' => 'Trust'],
    )
]);