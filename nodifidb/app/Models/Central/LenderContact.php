<?php

namespace App\Models\Central;

use App\Models\Model;
use App\Nodifi\Enum\Values\State;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class LenderContact extends Model
{
    use HasFactory;

    protected $connection = 'central';

    public const TYPE_BROKER_SUPPORT = 'Broker Support';

    public const TYPE_CUSTOMER_SUPPORT = 'Customer Support';

    public const TYPE_INDIVIDUAL = 'Individual';

    protected $casts = [
        'state' => 'array',
    ];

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

    public function perStates(): ?Collection
    {
        return collect($this->state)->mapWithKeys(function ($state) {
            $state = State::fromAbbreviation(Str::upper($state))?->value;

            return [$state => $this];
        });
    }
}
