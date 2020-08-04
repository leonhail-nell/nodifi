<?php

$modelClass = config('models.tenants.references.class');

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