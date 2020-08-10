<?php

use App\Http\Helpers\JsonApi\Resources;

$resourceType = 'references';

return array([
    'record_type' => Resources::getTable($resourceType),
    'name' => class_basename(Resources::getClass($resourceType)),
    'children' => array(
        ['name' => 'Accountant'],
        ['name' => 'Business'],
        ['name' => 'Landlord'],
        ['name' => 'Personal'],
    )
]);