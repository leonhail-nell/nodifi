<?php

/**
 * This configuration is for the mapping of columns from DAT to NOD
 *
 */

$quotes = [

    // loan
    "loan_product" => [
        "resource" => "loan",
        "field" => null,
        "function" => "getLoanProduct"
    ],
    "term_requested" => [
        "resource" => "loan",
        "field" => "quoted_term_months",
        "function" => null
    ],
    "amount_required" => [
        "resource" => "loan",
        "field" => "lead_loan_amount",
        "function" => null
    ],
    "balloon_requested" => [
        "resource" => "loan",
        "field" => "quoted_balloon",
        "function" => null
    ],
    "vendor_type" => [
        "resource" => "loan",
        "field" => "sale_type",
        "function" => null
    ],
    "payment_terms" => [
        "resource" => "loan",
        "field" => "quoted_payment_terms",
        "function" => null
    ],
    "requested_broker_fee" => [
        "resource" => "loan",
        "field" => "requested_broker_fee",
        "function" => null
    ],
    "requested_writing_rate" => [
        "resource" => "loan",
        "field" => "requested_writing_rate",
        "function" => null
    ],
    "customer_discount_rate" => [
        "resource" => "loan",
        "field" => "customer_discount_rate",
        "function" => null
    ],

    // purchases
    "asset_type" => [
        "resource" => "purchases",
        "field" => "parent",
        "function" => "getKindName"
    ],
    "sub_asset_type" => [
        "resource" => "purchases",
        "field" => "child",
        "function" => "getKindName"
    ],
    "vehicle_purchase_price" => [
        "resource" => "purchases",
        "field" => "purchase_price",
        "function" => null
    ],
    "deposit" => [
        "resource" => "purchases",
        "field" => "cash_deposit",
        "function" => null
    ],
    "trade_in_amount" => [
        "resource" => "purchases",
        "field" => "trade_in_amount",
        "function" => null
    ],
    "payout_amount" => [
        "resource" => "purchases",
        "field" => "payout_amount",
        "function" => null
    ],
    "vehicle_condition" => [
        "resource" => "purchases",
        "field" => "condition",
        "function" => null
    ],
    "vehicle_year" => [
        "resource" => "purchases",
        "field" => "year_of_manufacture",
        "function" => null
    ],
    "nvic" => [
        "resource" => "purchases",
        "field" => "nvic",
        "function" => null
    ],
    "trade_low" => [
        "resource" => "purchases",
        "field" => "trade_low",
        "function" => null
    ],
    "trade_value" => [
        "resource" => "purchases",
        "field" => "trade_value",
        "function" => null
    ],
    "retail_value" => [
        "resource" => "purchases",
        "field" => "retail_value",
        "function" => null
    ],
    "vehicle_rrp" => [
        "resource" => "purchases",
        "field" => "vehicle_rrp",
        "function" => null
    ],
    "dealer_retail" => [
        "resource" => "purchases",
        "field" => "dealer_retail",
        "function" => null
    ],

    // incomes
    "business_income_verification_method" => [
        "resource" => "incomes",
        "field" => "income_verification_method",
        "function" => "getCurrentIncome"
    ],
    "employment_type" => [
        "resource" => "incomes",
        "field" => "employment_job_status",
        "function" => "getCurrentIncome"
    ],
    "term_current_employment" => [
        "resource" => "incomes",
        "field" => null,
        "function" => "getTimeInEmploymentMonths"
    ],
    "abn_registered_term" => [
        "resource" => "incomes",
        "field" => null,
        "function" => "getAbnRegisteredTerm"
    ],
    "gst_registered_term" => [
        "resource" => "incomes",
        "field" => null,
        "function" => "getGstRegisteredTerm"
    ],
    "term_previous_employment" => [
        "resource" => "incomes",
        "field" => null,
        "function" => "getTimeInPreviousEmploymentMonths"
    ],
    "gap_between_jobs" => [
        "resource" => "incomes",
        "field" => null,
        "function" => "getHowLongWasTheGapWeeks"
    ],

    // occupancies
    "residential_status" => [
        "resource" => "occupancies",
        "field" => "residential_situation",
        "function" => "getCurrentOccupancy"
    ],
    "term_current_residential" => [
        "resource" => "occupancies",
        "field" => null,
        "function" => "getTermCurrentResidential"
    ],
    "term_previous_residential" => [
        "resource" => "occupancies",
        "field" => null,
        "function" => "getTermPreviousResidential"
    ],

    // people
    "client_age" => [
        "resource" => "people",
        "field" => "date_of_birth",
        "function" => "getClientAge"
    ],
    "date_of_birth" => [
        "resource" => "people",
        "field" => "date_of_birth",
        "function" => null
    ],
    "credit_history" => [
        "resource" => "people",
        "field" => "credit_status",
        "function" => null
    ],
    "previous_bankrupt" => [
        "resource" => "people",
        "field" => "previous_bankrupt",
        "function" => null
    ]

];

$glassesGuides = [

    "GetListOfYears" => [
        "model-type-code"     => "ModelTypeCode",
    ],

    "GetListOfMakesYearFromTo" => [
        "model-type-code"     => "ModelTypeCode",
        "year-from"           => "YearFrom",
        "year-to"             => "YearTo"
    ],

    "GetListOfModelsYearFromTo" => [
        "model-type-code"     => "ModelTypeCode",
        "year-from"           => "YearFrom",
        "year-to"             => "YearTo",
        "manufacturer-code"   => "ManufacturerCode"
    ],

    "GetListOfSeriesYearFromTo" => [
        "model-type-code"     => "ModelTypeCode",
        "year-from"           => "YearFrom",
        "year-to"             => "YearTo",
        "manufacturer-code"   => "ManufacturerCode",
        "familycode"          => "Familycode",
        "variant-name"        => "VariantName"
    ],

    "GetListOfVariants" => [
        "model-type-code"     => "ModelTypeCode",
        "manufacturer-code"   => "ManufacturerCode",
        "family-code"          => "FamilyCode",
        "year-create"         => "YearCreate"
    ],

    "GetAutoDetailsSpeByMake" => [
        "model-type-code"     => "ModelTypeCode",
        "keyword"             => "Keyword",
        "make"                => "make",
        "model"               => "model",
        "series"              => "series",
        "variant-name"         => "variantName",
        "year-create"          => "yearCreate"
    ],

    "GetAutoDetailsSpecification" => [
        "nvic" => "NVIC"
    ],

    "GetKilometerAdjustment" => [
        "model-type-code"     => "ModelTypeCode",
        "actual-km"           => "ActualKM",
        "average-km"          => "AverageKM",
        "nvic"                => "NVIC"
    ]

];

// LIST DOWN ONLY THE FIELDS AND VALUES THAT NEEDS MAPPING TO NOD : DAT (KEY) | NOD (VALUE)

$dropdown = [

        "employment_type" => [
            "Full-Time" => "Full Time",
            "Part-Time" => "Part Time",
            "Self-Employed - Sole-Trader" => "Self Employed - Sole Trader",
            "Self-Employed - Company" => "Self Employed - Company",
            "Self-Employed - Other" => "Self Employed - Company",
        ],
        "sale_type" => [
            "Sale & Buyback" => "Sale & Buy Back",
            "Refinance" => "Refinance",
            "Private Sale" => "Private Sale",
        ],
        "sub_asset_type" => [
            "Trailer (Truck)" => "Trailer (truck)",
            "Industrial Plant (Lathes etc)" => "Industrial Plant - Lathes, Presses, etc",
            "Material Handling (Fork Lifts etc)" => "Material Handling - Fork Lifts, Scissor Lifts, etc",
            "Office Equipment (Copiers etc)" => "Office Equipment - Copiers, Printers, etc",
            "Other (Not Listed)" => "Other - Not Listed",
            "Boat (Moared)" => "Boat - Moared",
            "Boat (Trailered)" => "Boat - Trailered",
            "Camper Trailer" => "Camper Trailer",
            "Motorbike (Road Registered)" => "Motorbike - Road Registered"
        ],
        "residential_status" => [
            "Living With Parents" => "Living with Parents",
            "Mortgage - Owner Occupied" => "Mortgage",
            "Renter - Agent" => "Renter Agent"
        ]
];

return [
    "mapColumns" => [
        "quotes"        => $quotes,
        "glassesGuides" => $glassesGuides,
        "dropdown"      => $dropdown
    ],
    
    "lenders" => [
        "nod-asset" => [
            "nod-asset-anz-edge",
            "nod-asset-anz-other-wheels",
            "nod-asset-macquarie",
            "nod-asset-pepper",
            "nod-asset-metro",
            "nod-asset-capital",
            "nod-asset-first-mac",
            "nod-asset-nab",
            "nod-asset-westpac",
            "nod-asset-plenti",
            "nod-asset-pepper-consumer",
            "nod-asset-liberty",
            "nod-asset-ammf",
            "nod-asset-afs",
            "nod-asset-latitude",
            "nod-asset-wisr-auto",
            "nod-asset-resimac"
        ],
        "nod-personal" => [
            "nod-personal-wisr"
        ],
        "api-personal" => [
            "api-personal-society-one",
            "api-personal-plenti"
        ]
    ],
    
    "requiredFields" => [
        "quotes"  =>  [
            "loan_product" => [
                "rules"     => "required",
            ],
            "amount_required" => [
                "rules"     => "required|numeric|gt:0",
            ],
            "term_requested" => [
                "rules"     => "required",
            ],
            "asset_type" => [
                "rules"     => "required_unless:loan_product,Consumer Unsecured",
            ],
            "sub_asset_type" => [
                "rules"     => "sometimes|required_unless:asset_type,Motor Vehicle,Yellow Goods,Agricultural Machinery"
            ],
            "vendor_type" => [
                "rules"     => "required_unless:loan_product,Consumer Unsecured",
            ],
            "vehicle_condition" => [
                "rules"     => "required_unless:loan_product,Consumer Unsecured",
            ],
            "vehicle_year" => [
                "rules"     => "required_unless:loan_product,Consumer Unsecured",
            ],
            "residential_status" => [
                "rules"     => "required",
            ],
            "employment_type" => [
                "rules"     => "required",
            ],
            "credit_history" => [
                "rules"     => "required"
            ],
            "customer_discount_rate" => [
                "rules"     => "numeric"
            ]
        ]
    ]
];