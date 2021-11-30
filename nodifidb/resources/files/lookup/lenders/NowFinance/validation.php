<?php 
return[
    "score" => [
        "rules"     => "required",
    ],
    "loan_amount" => [
        "rules"     => "required|gte:8000|lte:40000",
    ],
    "term_in_months" => [
        "rules"     => "required",
    ],
    "billing_frequency" => [
        "rules"     => "required",
    ]
];