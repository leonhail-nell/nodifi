<?php 
return[
    "amount" => [
        "rules"     => "required|gte:5000|lte:50000",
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
    ],
    "term" => [
        "rules"     => "required|in:24,36,60,84",
    ]
];