<?php

use App\Http\Helpers\JsonApi\Resources;

$resourceType = 'loans';

return array([
    'record_type' => Resources::getTable($resourceType),
    'name' => class_basename(Resources::getClass($resourceType)),
    'children' => array(
        ['name' => 'Company'],
        ['name' => 'Partnership'],
        ['name' => 'Trust'],
        ['name' => 'Individual'],
        ['name' => 'Sole Trader'],
    )
]);