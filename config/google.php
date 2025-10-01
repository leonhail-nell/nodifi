<?php

use App\Nodifi\BrokerBible\Enums\Category;
use App\Nodifi\BrokerBible\Enums\Industry;
use App\Nodifi\BrokerBible\Parser;

return [
    /*
    |--------------------------------------------------------------------------
    | CONFIG USE MAINLY FOR NODIFI EXPORT AND IMPORT COMMAND
    |--------------------------------------------------------------------------
    |
    */
    'bid_documents' => [
        'document_id' => env('GOOGLE_BID_DOCUMENT_ID'),
        'sheets' => [
            'range' => env('GOOGLE_BID_SHEET_RANGE'),
            'params' => ['valueInputOption' => env('GOOGLE_BID_VALIDATION_OPTION')],
        ],
    ],

    'product_bible' => [
        'sheets' => [
            [
                'document_id' => '1e7Rwcr310WlnfdkdeNdTHUWyoa1nZ9ahu_ckkuIqXOY',
                'id' => 999742605,
                'type' => Parser::CONSUMER_SECURED,
            ],
            [
                'document_id' => '1e7Rwcr310WlnfdkdeNdTHUWyoa1nZ9ahu_ckkuIqXOY',
                'id' => 1474328516,
                'type' => Parser::CONSUMER_UNSECURED,
            ],
            [
                'document_id' => '1e7Rwcr310WlnfdkdeNdTHUWyoa1nZ9ahu_ckkuIqXOY',
                'id' => 1537895899,
                'type' => Parser::CONSUMER_OTHER_INCOME,
            ],
            [
                'document_id' => '1e7Rwcr310WlnfdkdeNdTHUWyoa1nZ9ahu_ckkuIqXOY',
                'id' => 1008896120,
                'type' => Parser::COMMERCIAL_SECURED,
            ],
            [
                'document_id' => '1e7Rwcr310WlnfdkdeNdTHUWyoa1nZ9ahu_ckkuIqXOY',
                'id' => 912757133,
                'type' => Parser::COMMERCIAL_UNSECURED,
            ],
            [
                'document_id' => '1e7Rwcr310WlnfdkdeNdTHUWyoa1nZ9ahu_ckkuIqXOY',
                'id' => 791931757,
                'type' => Parser::COMMERCIAL_LOW_DOC,
            ],
            [
                'document_id' => '1e7Rwcr310WlnfdkdeNdTHUWyoa1nZ9ahu_ckkuIqXOY',
                'id' => 1003590678,
                'type' => Parser::SETTLEMENT_GUIDES,
            ],

            //
            // Commercial facilities config
            //

            // Health
            [
                'document_id' => '1L_2nW5nUFu2JFXqEfZs-Xgh9uCb2g5vt',
                'id' => 216731384,
                'type' => Parser::COMMERCIAL_FACILITY,
                'category' => Category::Health,
                'industry' => Industry::Medical,
            ],
            [
                'document_id' => '1L_2nW5nUFu2JFXqEfZs-Xgh9uCb2g5vt',
                'id' => 1218782122,
                'type' => Parser::COMMERCIAL_FACILITY,
                'category' => Category::Health,
                'industry' => Industry::AlliedHealth,
            ],
            [
                'document_id' => '1L_2nW5nUFu2JFXqEfZs-Xgh9uCb2g5vt',
                'type' => Parser::COMMERCIAL_FACILITY,
                'id' => 886464078,
                'category' => Category::Health,
                'industry' => Industry::Specialist,
            ],
            [
                'document_id' => '1L_2nW5nUFu2JFXqEfZs-Xgh9uCb2g5vt',
                'id' => 492112286,
                'type' => Parser::COMMERCIAL_FACILITY,
                'category' => Category::Health,
                'industry' => Industry::Pharmacy,
            ],
            // Professional Services
            [
                'document_id' => '1U6fX-U5cFRN6nR56Zert61Pdd_WibTGL',
                'id' => 295813565,
                'type' => Parser::COMMERCIAL_FACILITY,
                'category' => Category::ProfessionalServices,
                'industry' => Industry::Accounting,
            ],
            [
                'document_id' => '1U6fX-U5cFRN6nR56Zert61Pdd_WibTGL',
                'id' => 1953484719,
                'type' => Parser::COMMERCIAL_FACILITY,
                'category' => Category::ProfessionalServices,
                'industry' => Industry::FinancialPlanning,
            ],
            [
                'document_id' => '1U6fX-U5cFRN6nR56Zert61Pdd_WibTGL',
                'id' => 1197864429,
                'type' => Parser::COMMERCIAL_FACILITY,
                'category' => Category::ProfessionalServices,
                'industry' => Industry::Legal,
            ],
            [
                'document_id' => '1U6fX-U5cFRN6nR56Zert61Pdd_WibTGL',
                'id' => 1948685182,
                'type' => Parser::COMMERCIAL_FACILITY,
                'category' => Category::ProfessionalServices,
                'industry' => Industry::InsuranceBroking,
            ],
            [
                'document_id' => '1U6fX-U5cFRN6nR56Zert61Pdd_WibTGL',
                'id' => 790943002,
                'type' => Parser::COMMERCIAL_FACILITY,
                'category' => Category::ProfessionalServices,
                'industry' => Industry::FinanceBroking,
            ],
            [
                'document_id' => '1U6fX-U5cFRN6nR56Zert61Pdd_WibTGL',
                'id' => 409273921,
                'type' => Parser::COMMERCIAL_FACILITY,
                'category' => Category::ProfessionalServices,
                'industry' => Industry::RealEstate,
            ],
            // Property Development
            [
                'document_id' => '1crQ41c9g5VjYFGs3744LIYtQ2XybtBdMrWOgKF_0eEw',
                'id' => 0,
                'type' => Parser::COMMERCIAL_FACILITY,
                'category' => Category::PropertyDevelopment,
                'industry' => Industry::CommercialConstruction,
            ],
            [
                'document_id' => '1crQ41c9g5VjYFGs3744LIYtQ2XybtBdMrWOgKF_0eEw',
                'id' => 1829144285,
                'type' => Parser::COMMERCIAL_FACILITY,
                'category' => Category::PropertyDevelopment,
                'industry' => Industry::PreDevelopment,
            ],
            [
                'document_id' => '1crQ41c9g5VjYFGs3744LIYtQ2XybtBdMrWOgKF_0eEw',
                'id' => 1045145470,
                'type' => Parser::COMMERCIAL_FACILITY,
                'category' => Category::PropertyDevelopment,
                'industry' => Industry::VacantLand,
            ],
            [
                'document_id' => '1crQ41c9g5VjYFGs3744LIYtQ2XybtBdMrWOgKF_0eEw',
                'id' => 781139420,
                'type' => Parser::COMMERCIAL_FACILITY,
                'category' => Category::PropertyDevelopment,
                'industry' => Industry::ResidualStock,
            ],
            // Commercial Investment
            [
                'document_id' => '1v3VSBuQFiXtZiYm_XRpf0Sp26RUJJn-xneumybHoRq4',
                'id' => 551354074,
                'type' => Parser::COMMERCIAL_FACILITY,
                'category' => Category::CommercialInvestment,
                'industry' => Industry::LeaseDoc,
            ],
            [
                'document_id' => '1v3VSBuQFiXtZiYm_XRpf0Sp26RUJJn-xneumybHoRq4',
                'id' => 72265919,
                'type' => Parser::COMMERCIAL_FACILITY,
                'category' => Category::CommercialInvestment,
                'industry' => Industry::SmallBusiness,
            ],
            [
                'document_id' => '1v3VSBuQFiXtZiYm_XRpf0Sp26RUJJn-xneumybHoRq4',
                'id' => 818323315,
                'type' => Parser::COMMERCIAL_FACILITY,
                'category' => Category::CommercialInvestment,
                'industry' => Industry::Commercial,
            ],
        ],
    ],
];
