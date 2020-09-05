<?php

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */

$resource = 'assets';

return array(
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'value' => 'required',
        'field' => 'being_sold_traded', // field name will be converted to id in seeder
        'name' => 'being_sold_traded_required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "14", "16", "18", "19", "20", "21", "22", "26", "27", "28",
                "29", "33", "34", "35", "36", "37", "38", "39", "40", "41",
                "42", "43", "44", "45", "46", "47", "48", "49"
            ],
        ],
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'value' => 'required',
        'field' => 'covered_by_insurance', // field name will be converted to id in seeder
        'name' => 'covered_by_insurance_required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "14", "16", "18", "19", "20", "21", "22", "23", "24", "25", "26", "27", "28",
                "29", "30", "31", "32", "33", "34", "35", "36", "37", "38", "39", "40", "41",
                "42", "43", "44", "45", "46", "47", "48", "49"
            ]
        ],
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'value' => 'required',
        'field' => 'description_other', // field name will be converted to id in seeder
        'name' => 'description_other_required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["8", "9", "10", "11", "12", "26", "45"]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'value' => 'required',
        'field' => 'financial_institution', // field name will be converted to id in seeder
        'name' => 'financial_institution_required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["3", "4", "5"]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'value' => 'required',
        'field' => 'make', // field name will be converted to id in seeder
        'name' => 'make_required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "18", "19", "20", "21", "27", "28", "29",
                "33", "34", "35", "36", "37", "38", "39",
                "40", "41", "42", "43", "44", "45", "46",
                "47", "48", "49"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'value' => 'required',
        'field' => 'model', // field name will be converted to id in seeder
        'name' => 'model_required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "18", "19", "20", "21", "27", "28", "29",
                "33", "34", "35", "36", "37", "38", "39",
                "40", "41", "42", "43", "44", "45", "46",
                "47", "48", "49"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'value' => 'required',
        'field' => 'year_of_manufacture', // field name will be converted to id in seeder
        'name' => 'year_required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "18", "19", "20", "21", "27", "28", "29",
                "33", "34", "35", "36", "37", "38", "39",
                "40", "41", "42", "43", "44", "45", "46",
                "47", "48", "49"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'value' => 'validator',
        'field' => 'other_institution', // field name will be converted to id in seeder
        'name' => 'other_institution_conditionally_required',
        'validator' => 'IfThenElseCondition',
        'data' => [
            "if" => [
                "function" => "and",
                "conditions" => [
                    ["field" => "kind.id", "value" => ["3", "4", "5"], "operator" => "eq"],
                    ["field" => "financial_institution", "value" => "Other Institution", "operator" => "eq"]
                ]
            ],
            "else" => [
                "field" => "other_institution", "value" => "", "operator" => "empty"
            ],
            "then" => [
                "field" => "other_institution", "value" => "", "operator" => "required"
            ],
            "error" =>  "Assets of this kind require the 'other_institution' field to be populated if 'financial_institution' is set to 'Other Institution'." .
                        "Otherwise, 'other_institution' must be left blank."
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'property_address_required',
        'validator' => 'RelatedRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["14","16"]],
            "related" => [
                "relationship" => "address",
                "min" => 1,
                "max" => 1
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'investment_property_rental_income_incomes_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["14"]],
            "related" => [
                "relationship" => "incomes",
                "min" => 0,
                "max" => null,
                "kinds" => ["108"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'investment_property_mortgage_investment_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["14"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => null,
                "kinds" => ["136"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'investment_property_line_of_credit_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["14"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => null,
                "kinds" => ["135"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'owner_occupied_mortgage_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["14"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => null,
                "kinds" => ["137"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'owner_occupied_line_of_credit_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["16"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => null,
                "kinds" => ["135"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'industrial_plant_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["19"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'material_handling_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["20"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'medical_equipment_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["21"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'office_equipment_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["22"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'computer_hardware_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["23"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'pos_systems_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["24"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'solar_equipment_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["25"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'other_not_listed_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["26"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'agricultural_machinery_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["28"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'yellow_goods_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["29"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'motor_vehicle_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["33"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'boat_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["35"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'camper_trailer_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["36"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'caravan_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["37"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'prime_mover_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["39"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'rigid_truck_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["40"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'trailer_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["41"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'bus_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["42"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'crane_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["43"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'motor_bike_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["44"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'other_vehicle_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["45"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'jetski_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["46"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'motor_home_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["47"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'light_trailer_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["48"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'horse_float_other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["49"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'investment_property_owner_occupied_address_required',
        'validator' => 'RelatedRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["14","16"]],
            "related" => [
                "relationship" => "address",
                "min" => 1,
                "max" => 1
            ]
        ]
    ]
);