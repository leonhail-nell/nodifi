<?php

declare(strict_types=1);

namespace App\Lodata\Models;

use App\Models\Application as Models;
use App\Observers\Application\LeadObserver;
use Flat3\Lodata\Attributes\LodataBoolean;
use Flat3\Lodata\Attributes\LodataDateTimeOffset;
use Flat3\Lodata\Attributes\LodataIdentifier;
use Flat3\Lodata\Attributes\LodataInt64;
use Flat3\Lodata\Attributes\LodataRelationship;
use Flat3\Lodata\Attributes\LodataString;
use Flat3\Lodata\Attributes\LodataTypeIdentifier;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[
    LodataIdentifier('Leads'),
    LodataTypeIdentifier('Lead'),
    LodataInt64(name: 'id', key: true, computed: true),
    LodataInt64(name: 'application_id', source: 'application_id'),
    LodataString(name: 'name', source: 'leadName', computed: true),
    LodataString(name: 'loan_type', source: 'loan_type'),
    LodataString(name: 'lead_type', source: 'lead_type'),
    LodataString(name: 'application_type', source: 'application_type'),
    LodataString(name: 'form', source: 'form'),
    LodataString(name: 'source', source: 'source'),
    LodataBoolean(name: 'expanded', source: 'expanded'),
    LodataBoolean(name: 'should_expand', source: 'should_expand'),
    LodataString(name: 'finance_for_business_purposes', source: 'finance_for_business_purposes'),
    LodataString(name: 'financials_available', source: 'financials_available'),
    LodataString(name: 'person_1_first_name', source: 'person_1_first_name'),
    LodataString(name: 'person_1_middle_name', source: 'person_1_middle_name'),
    LodataString(name: 'person_1_last_name', source: 'person_1_last_name'),
    LodataString(name: 'person_1_email', source: 'person_1_email'),
    LodataString(name: 'person_1_mobile', source: 'person_1_mobile'),
    LodataString(name: 'person_1_other_phone', source: 'person_1_other_phone'),
    LodataString(name: 'person_1_address_1_street_number', source: 'person_1_address_1_street_number'),
    LodataString(name: 'person_1_address_1_street_name', source: 'person_1_address_1_street_name'),
    LodataString(name: 'person_1_address_1_street_type', source: 'person_1_address_1_street_type'),
    LodataString(name: 'person_1_address_1_suburb', source: 'person_1_address_1_suburb'),
    LodataString(name: 'person_1_address_1_state', source: 'person_1_address_1_state'),
    LodataString(name: 'person_1_address_1_postcode', source: 'person_1_address_1_postcode'),
    LodataString(name: 'person_1_address_1_country', source: 'person_1_address_1_country'),
    LodataString(name: 'business_1_abn_number', source: 'business_1_abn_number'),
    LodataString(name: 'business_1_gst_registered', source: 'business_1_gst_registered'),
    LodataString(name: 'purchase_1_purchase_price', source: 'purchase_1_purchase_price'),
    LodataString(name: 'purchase_1_nvic', source: 'purchase_1_nvic'),
    LodataString(name: 'purchase_1_year_of_manufacture', source: 'purchase_1_year_of_manufacture'),
    LodataString(name: 'purchase_1_make', source: 'purchase_1_make'),
    LodataString(name: 'purchase_1_model', source: 'purchase_1_model'),
    LodataString(name: 'purchase_1_variant', source: 'purchase_1_variant'),
    LodataString(name: 'purchase_1_kind', source: 'purchase_1_kind'),
    LodataString(name: 'notes', source: 'notes'),
    LodataString(name: 'name', source: 'name'),
    LodataString(name: 'description', source: 'description'),
    LodataString(name: 'strengths', source: 'strengths'),
    LodataString(name: 'concerns', source: 'concerns'),
    LodataString(name: 'notes', source: 'notes'),
    LodataDateTimeOffset(name: 'created_at', source: 'created_at'),
    LodataDateTimeOffset(name: 'updated_at', source: 'updated_at'),
    ObservedBy(LeadObserver::class)
]
class Lead extends Models\Lead
{
    protected $attributes = [
        'form' => 'Nodifi CRM',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Lodata\Models\Application, $this>
     */
    #[LodataRelationship(name: 'Application')]
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}
