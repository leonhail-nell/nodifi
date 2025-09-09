<?php

declare(strict_types=1);

namespace App\Models\Knowledge;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LenderContact extends Model
{
    use HasFactory;

    public const TYPE_BROKER_SUPPORT = 'Broker Support';

    public const TYPE_CUSTOMER_SUPPORT = 'Customer Support';

    public const TYPE_INDIVIDUAL = 'Individual';

    protected $casts = [
        'state' => 'array',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Knowledge\Lender, $this>
     */
    public function lender(): BelongsTo
    {
        return $this->belongsTo(Lender::class);
    }

    public function isBrokerSupport(): bool
    {
        return $this->type === static::TYPE_BROKER_SUPPORT;
    }

    public function isCustomerSupport(): bool
    {
        return $this->type === static::TYPE_CUSTOMER_SUPPORT;
    }

    public function isIndividual(): bool
    {
        return $this->type === static::TYPE_INDIVIDUAL;
    }
}
