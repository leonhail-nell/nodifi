<?php

declare(strict_types=1);

namespace App\Lodata\Models;

use App\Models\Application\Application;
use App\Models\Application\Purchase as NodifiPurchase;
use App\Observers\Application\PurchaseObserver;
use Flat3\Lodata\Attributes\LodataIdentifier;
use Flat3\Lodata\Attributes\LodataInt64;
use Flat3\Lodata\Attributes\LodataRelationship;
use Flat3\Lodata\Attributes\LodataString;
use Flat3\Lodata\Attributes\LodataTypeIdentifier;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[
    LodataIdentifier('Purchases'),
    LodataTypeIdentifier('Purchase'),
    LodataInt64(name: 'id', key: true, computed: true),
    LodataInt64(name: 'application_id', source: 'application_id'),
    LodataString(name: 'name', source: 'name'),
    LodataString(name: 'description', source: 'formatted_description'),
    LodataString(name: 'identifier', source: 'identifier'),
    LodataString(name: 'engine_number', source: 'engine_number'),
    LodataString(name: 'registration_number', source: 'registration_number'),
    LodataInt64(name: 'purchase_price', source: 'purchase_price'),
]
#[ObservedBy(PurchaseObserver::class)]
class Purchase extends NodifiPurchase
{
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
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

    public function identifier(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->vin ?? $this->serial_number ?? $this->hin
        );
    }
}
