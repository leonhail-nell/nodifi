<?php

$modelClass = App\Http\Helpers\ClassHelpers::getModelClass('references');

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