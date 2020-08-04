<?php

$modelClass = config('models.tenants.businesses.class');

return array([
    'record_type' => (new $modelClass)->getTable(),
    'name' => class_basename($modelClass),
    'children' => array(
        ['name' => 'Company'],
        ['name' => 'Partnership'],
        ['name' => 'Trust'],
    )
]);