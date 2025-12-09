<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\AzoraCommercial;

interface Definitions
{
    public const int ACCELERATE_MONTHLY_FEE = 15;

    public const int ACCELERATE_NON_PROPERTY_OWNER_LIMIT = 50_000;

    public const int ACCELERATE_PROPERTY_OWNER_LIMIT = 100_000;

    public const float ACTUAL_BROKER_FEE = 990.0;

    /** @var array<string, int> */
    public const array ASSET_TYPE_LOOKUP = [
        'Motor Vehicle' => 1,
        'Agricultural Machinery' => 2,
        'Yellow Goods' => 2,
    ];

    /** @var array<string, float> */
    public const array BROKERAGE_LOADING_TABLE = [
        '0.00' => 0.0,
        '0.50' => 0.0,
        '1.00' => 0.0,
        '1.50' => 0.0,
        '2.00' => 0.0,
        '2.50' => 0.0,
        '3.00' => 0.0,
        '3.50' => 0.0,
        '4.00' => 0.0,
        '4.50' => 0.25,
        '5.00' => 0.50,
        '5.50' => 0.75,
        '6.00' => 1.0,
        '6.50' => 1.25,
        '7.00' => 1.50,
        '7.50' => 1.75,
        '8.00' => 2.0,
        '8.50' => 2.25,
        '9.00' => 2.50,
        '9.50' => 2.75,
        '10.00' => 3.0,
    ];

    public const int DEALER_FEE_STREAMLINE = 550;

    public const float DEPOSIT_PERCENTAGE = -100.0;

    public const float GST_PERCENTAGE = 0.02538;

    public const float HIGH_BROKERAGE_PERCENT = 0.10;

    public const float LOW_BROKERAGE_PERCENT = 0.08;

    public const int MAX_ALLOWABLE_LTV = 140;

    public const int MAXIMUM_BORROWER_AGE = 65;

    public const float MINIMUM_ABN_TERM = 0.5;

    public const int MINIMUM_BORROWER_AGE = 26;

    public const int MINIMUM_CREDIT_SCORE_STANDARD = 600;

    public const int MINIMUM_CREDIT_SCORE_STREAMLINE = 550;

    public const int MINIMUM_NAF = 10000;

    public const float MINIMUM_NAF_DEPOSIT = 150_000;

    public const int MINIMUM_TERM = 24;

    public const int NAF_THRESHOLD_FOR_BROKERAGE_PERCENT = 80_000;

    public const int NON_DEALER_FEE_STREAMLINE = 750;

    public const int PAYMENT_TERMS = 1;

    public const int PPSR_FEE = 0;

    public const float PRIVATE_SALE_LOADINGS = 1.0;

    public const int REDUCED_MAX_LOAN_AMOUNT = 150_000;

    public const float RISK_FEE = 0.0;

    public const int STANDARD_ACTUAL_BROKER_FEE = 1395;

    public const int STANDARD_FEE = 1395;

    public const int STANDARD_MAX_LOAN_AMOUNT = 250_000;

    public const int STREAMLINE_CREDIT_SCORE_NAF_THRESHOLD = 150_000;

    public const int STREAMLINE_MONTHLY_FEE = 8;

    public const int STREAMLINE_TERM_NAF_THRESHOLD = 50_000;

    public const float TRAILER_DISCOUNT_NON_PROPERTY_OWNER = -1.0;

    public const float TRAILER_DISCOUNT_PROPERTY_OWNER = -0.5;

    /** @var array<string, int> */
    public const array SUB_ASSET_TYPE_LOOKUP = [
        'Prime Mover' => 2,
        'Rigid Truck (> 4.5t)' => 2,
        'Trailer (truck)' => 2,
        'Bus' => 2,
        'Crane' => 2,
        'Industrial Plant - Lathes, Presses, etc' => 3,
        'Material Handling - Fork Lifts, Scissor Lifts, etc' => 3,
    ];
}
