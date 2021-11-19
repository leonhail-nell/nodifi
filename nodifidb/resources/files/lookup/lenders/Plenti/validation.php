<?php 
return[
    "amount" => [
        "rules"     => "required|gt:2000|lte:40000",
    ],
    "creditScore" => [
        "rules"     => "required|gte:700",
    ],
    "employmentType" => [
        "rules"     => "required",
    ],
    "years" => [
        "rules"     => "required",
    ],
    "months" => [
        "rules"     => "required",
    ],
    "isCurrent" => [
        "rules"     => "required",
    ],
    "ownershipStatus" => [
        "rules"     => "required",
    ]
];