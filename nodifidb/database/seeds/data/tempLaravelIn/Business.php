<?php

$resource = 'addresses';

return array(
    [
        "id" => "",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "", // deposit_available
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', ['Yes', 'No'])
        ]
    ],
    [
        "id" => "",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "", // last_tax_return_available
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', ['Yes', 'No'])
        ]
    ],
    [
        "id" => "",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "", // cash_flow_forecast_available
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', ['Yes', 'No'])
        ]
    ],
);
