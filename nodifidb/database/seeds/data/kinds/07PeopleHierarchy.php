<?php

use App\Http\Helpers\JsonApi\Resources;

$resourceType = 'people');

return array([
    'record_type' => Resources::getTable($resourceType),
    'name' => class_basename(Resources::getClass($resourceType)),
    'children' => array(
        ['name' => 'Individual'],
    )
]);