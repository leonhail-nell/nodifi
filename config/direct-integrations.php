<?php

use App\Enums\LenderFeature;
use App\Enums\LenderSlug;

return [
    'supported_lenders' => [
        LenderSlug::Pepper->value => [
            LenderFeature::ConsumerSecured,
        ],
        LenderSlug::Westpac->value => [
            LenderFeature::CommercialSecured,
        ],
        LenderSlug::Capital->value => [
            LenderFeature::CommercialSecured,
        ],
    ],
];
