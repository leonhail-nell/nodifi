<?php

declare(strict_types=1);

namespace App\Lodata\Models;

use App\Models\Application\Purchase as NodifiPurchase;
use App\Observers\Application\PurchaseObserver;
use Flat3\Lodata\Attributes\LodataBoolean;
use Flat3\Lodata\Attributes\LodataIdentifier;
use Flat3\Lodata\Attributes\LodataInt64;
use Flat3\Lodata\Attributes\LodataRelationship;
use Flat3\Lodata\Attributes\LodataString;
use Flat3\Lodata\Attributes\LodataTypeIdentifier;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[
    LodataIdentifier('Purchases'),
    LodataTypeIdentifier('Purchase'),
    LodataInt64(name: 'id', key: true, computed: true),
    LodataInt64(name: 'application_id', source: 'application_id'),
    LodataString(name: 'name', source: 'name'),
    LodataString(name: 'description', source: 'formatted_description'),
    LodataInt64(name: 'purchase_price', source: 'purchase_price'),
    LodataInt64(name: 'cash_deposit', source: 'cash_deposit'),
    LodataInt64(name: 'trade_in_amount', source: 'trade_in_amount'),
    LodataString(name: 'trade_in_description', source: 'trade_in_description'),
    LodataInt64(name: 'payout_amount', source: 'payout_amount'),
    LodataString(name: 'payout_to', source: 'payout_to'),
    LodataString(name: 'condition', source: 'condition'),
    LodataString(name: 'year', source: 'year_of_manufacture'),
    LodataString(name: 'make', source: 'make'),
    LodataString(name: 'model', source: 'model'),
    LodataString(name: 'variant', source: 'variant'),
    LodataString(name: 'vin', source: 'vin'),
    LodataString(name: 'hin', source: 'hin'),
    LodataString(name: 'engine_number', source: 'engine_number'),
    LodataString(name: 'registration_number', source: 'registration_number'),
    LodataString(name: 'registration_state', source: 'registration_state'),
    LodataString(name: 'nvic', source: 'nvic'),
    LodataString(name: 'transmission', source: 'transmission'),
    LodataString(name: 'fuel_type', source: 'fuel_type'),
    LodataString(name: 'body_type', source: 'body_type'),
    LodataString(name: 'colour', source: 'colour'),
    LodataString(name: 'odometer', source: 'odometer'),
    LodataString(name: 'hours', source: 'hours'),
    LodataInt64(name: 'retail_value', source: 'retail_value'),
    LodataInt64(name: 'dealer_retail', source: 'dealer_retail'),
    LodataString(name: 'vendor_name', source: 'vendor_name'),
    LodataString(name: 'vendor_type', source: 'vendor_type'),
    LodataString(name: 'vendor_business', source: 'vendor_business'),
    LodataString(name: 'vendor_contact_name', source: 'vendor_contact_name'),
    LodataString(name: 'vendor_phone', source: 'vendor_phone'),
    LodataString(name: 'vendor_email', source: 'vendor_email'),
    LodataString(name: 'build_date', source: 'build_date'),
    LodataString(name: 'compliance_date', source: 'compliance_date'),
    LodataBoolean(name: 'lct_applies', source: 'lct_applies'),
    LodataBoolean(name: 'is_fuel_efficient', source: 'is_fuel_efficient'),
]
#[ObservedBy(PurchaseObserver::class)]
class Purchase extends NodifiPurchase
{
    #[LodataRelationship(name: 'Application')]
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    #[LodataRelationship(name: 'Kind')]
    public function kind(): BelongsTo
    {
        return parent::kind();
    }
}
