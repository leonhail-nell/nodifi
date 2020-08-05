<?php

use App\Http\Helpers\ClassHelpers as ClassHelpers;

$modelClass = ClassHelpers::getModelName('references');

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