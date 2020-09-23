<?php

use App\Http\Helpers\JsonApi\Resources;

$resourceType = 'parts';

return array([
    'record_type' => Resources::getTable($resourceType),
    'name' => class_basename(Resources::getClass($resourceType)),
    'children' => array(
        [ 'name' => 'Applicant' ],
        [ 'name' => 'Beneficial Owner' ],
        [ 'name' => 'Director' ],
        [ 'name' => 'Guarantor' ],
        [ 'name' => 'Non-Borrowing Spouse' ],
        [ 'name' => 'Partner' ],
        [ 'name' => 'Purchaser - Sourcing' ],
        [ 'name' => 'Reference - Accountant' ],
        [ 'name' => 'Reference - Business' ],
        [ 'name' => 'Reference - Landlord' ],
        [ 'name' => 'Reference - Personal' ],
        [ 'name' => 'Trustee' ],
    )
]);