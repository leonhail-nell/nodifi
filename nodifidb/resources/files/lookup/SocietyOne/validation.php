<?php 
return[
    "amount" => [
        "rules"     => "required|min:5000|max:70000",
    ],
    "purpose" => [
        "rules"     => "required",
    ],
    "term" => [
        "rules"     => "required",
    ],
    "repaymentFrequency" => [
        "rules"     => "required",
    ],
    "creditScore" => [
        "rules"     => "required",
    ],
    "relationshipStatus" => [
        "rules"     => "required",
    ],
    "residenceType" => [
        "rules"     => "required",
    ],
    "timeAtAddressMonths" => [
        "rules"     => "required",
    ],
    "timeAtAddressYears" => [
        "rules"     => "required",
    ],
    "currentEmploymentTimeYears" => [
        "rules"     => "required",
    ],
    "currentEmploymentTimeMonths" => [
        "rules"     => "required",
    ]
];