<?php

$modelClass = config('models.tenants.people.class');

return array([
    'record_type' => (new $modelClass)->getTable(),
    'name' => class_basename($modelClass),
    'children' => array(
        ['name' => 'Individual'],
    )
]);